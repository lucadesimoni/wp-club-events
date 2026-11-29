<?php
defined( 'ABSPATH' ) || exit;

class CE_Google_Calendar {

    const API_BASE = 'https://www.googleapis.com/calendar/v3/calendars/';

    public function __construct() {
        add_action( 'ce_google_calendar_sync', [ $this, 'sync_all' ] );
        add_action( 'wp_ajax_ce_sync_now', [ $this, 'ajax_sync_now' ] );
    }

    public function ajax_sync_now() {
        check_ajax_referer( 'ce_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Insufficient permissions.', 'wp-club-events-simple' ) );
        }
        $results = $this->sync_all();
        wp_send_json_success( $results );
    }

    public function sync_all() {
        global $wpdb;
        $calendars = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}ce_calendars WHERE sync_enabled = 1" );

        if ( empty( $calendars ) ) {
            return [ 'message' => __( 'No calendars configured.', 'wp-club-events-simple' ) ];
        }

        $global_api_key = get_option( 'ce_google_api_key', '' );
        $results        = [];

        foreach ( $calendars as $cal ) {
            $api_key = $cal->api_key ?: $global_api_key;
            if ( empty( $api_key ) ) {
                $results[] = [
                    'calendar' => $cal->name,
                    'status'   => 'skipped',
                    'message'  => __( 'No API key configured.', 'wp-club-events-simple' ),
                ];
                continue;
            }

            $result = $this->sync_with_retry( $cal, $api_key );
            $results[] = $result;

            $update_data = [ 'last_sync' => current_time( 'mysql' ) ];
            $update_fmt  = [ '%s' ];

            if ( $this->has_status_columns() ) {
                $update_data['last_sync_status']  = $result['status'];
                $update_data['last_sync_message'] = mb_substr( $result['message'] ?? '', 0, 500 );
                $update_fmt[] = '%s';
                $update_fmt[] = '%s';
            }

            $wpdb->update(
                $wpdb->prefix . 'ce_calendars',
                $update_data,
                [ 'id' => $cal->id ],
                $update_fmt,
                [ '%d' ]
            );

            if ( 'error' === $result['status'] ) {
                $this->notify_admin_sync_failure( $cal->name, $result['message'] ?? '' );
            }
        }

        return $results;
    }

    private function sync_with_retry( $cal, $api_key, $max_attempts = 3 ) {
        $result = null;
        for ( $attempt = 1; $attempt <= $max_attempts; $attempt++ ) {
            $result = $this->sync_calendar( $cal, $api_key );
            if ( 'error' !== $result['status'] ) {
                return $result;
            }
            if ( $attempt < $max_attempts ) {
                sleep( pow( 2, $attempt ) );
            }
        }
        return $result;
    }

    private function has_status_columns() {
        global $wpdb;
        static $checked = null;
        if ( null === $checked ) {
            $cols    = $wpdb->get_col( "SHOW COLUMNS FROM {$wpdb->prefix}ce_calendars" );
            $checked = in_array( 'last_sync_status', $cols, true );
        }
        return $checked;
    }

    private function notify_admin_sync_failure( $calendar_name, $error_message ) {
        /* translators: 1: site name, 2: calendar name. */
        $subject = sprintf( __( '[%1$s] Google Calendar sync failed: %2$s', 'wp-club-events-simple' ), get_bloginfo( 'name' ), $calendar_name );

        CE_Mailer::send( get_option( 'admin_email' ), $subject, [
            'heading'    => __( 'Google Calendar sync failed', 'wp-club-events-simple' ),
            /* translators: %s: calendar name. */
            'paragraphs' => [ sprintf( __( 'The Google Calendar sync for "%s" has failed after 3 attempts.', 'wp-club-events-simple' ), $calendar_name ) ],
            'details'    => [ __( 'Error', 'wp-club-events-simple' ) => $error_message ],
            'button'     => [ 'label' => __( 'Check settings', 'wp-club-events-simple' ), 'url' => admin_url( 'admin.php?page=ce-calendars' ) ],
            'footer'     => __( 'Administrator notification from WP Club Events.', 'wp-club-events-simple' ),
            'use_from'   => false,
        ] );
    }

    private function sync_calendar( $cal, $api_key ) {
        $future_months = (int) get_option( 'ce_future_months', 6 );
        $past_months   = (int) get_option( 'ce_past_months', 1 );

        $time_min = gmdate( 'c', strtotime( "-{$past_months} months" ) );
        $time_max = gmdate( 'c', strtotime( "+{$future_months} months" ) );

        $url = add_query_arg( [
            'key'          => $api_key,
            'timeMin'      => $time_min,
            'timeMax'      => $time_max,
            'singleEvents' => 'true',
            'orderBy'      => 'startTime',
            'maxResults'   => 500,
        ], self::API_BASE . rawurlencode( $cal->calendar_id ) . '/events' );

        $response = wp_remote_get( $url, [ 'timeout' => 20 ] );

        if ( is_wp_error( $response ) ) {
            return [
                'calendar' => $cal->name,
                'status'   => 'error',
                'message'  => $response->get_error_message(),
            ];
        }

        $code = wp_remote_retrieve_response_code( $response );
        $body = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( 200 !== $code ) {
            $msg = isset( $body['error']['message'] ) ? $body['error']['message'] : "HTTP {$code}";
            return [
                'calendar' => $cal->name,
                'status'   => 'error',
                'message'  => $msg,
            ];
        }

        $items        = $body['items'] ?? [];
        $synced_ids   = [];
        $created      = 0;
        $updated      = 0;

        foreach ( $items as $item ) {
            if ( 'cancelled' === ( $item['status'] ?? '' ) ) {
                continue;
            }

            $google_id = $item['id'];
            $synced_ids[] = $google_id;

            $start   = $this->parse_date( $item['start'] ?? [] );
            $end     = $this->parse_date( $item['end'] ?? [], true );
            $all_day = isset( $item['start']['date'] ) && ! isset( $item['start']['dateTime'] );

            $existing = $this->find_by_google_id( $google_id );

            $post_data = [
                'post_type'    => 'club_event',
                'post_status'  => 'publish',
                'post_title'   => sanitize_text_field( $item['summary'] ?? __( '(No title)', 'wp-club-events-simple' ) ),
                'post_content' => wp_kses_post( $item['description'] ?? '' ),
            ];

            if ( $existing ) {
                $post_data['ID'] = $existing;
                wp_update_post( $post_data );
                $post_id = $existing;
                $updated++;
            } else {
                $post_id = wp_insert_post( $post_data );
                $created++;
            }

            if ( is_wp_error( $post_id ) || ! $post_id ) {
                continue;
            }

            update_post_meta( $post_id, '_ce_source', 'google' );
            update_post_meta( $post_id, '_ce_google_event_id', $google_id );
            update_post_meta( $post_id, '_ce_calendar_id', (string) $cal->id );
            update_post_meta( $post_id, '_ce_start_date', $start );
            update_post_meta( $post_id, '_ce_end_date', $end );
            update_post_meta( $post_id, '_ce_all_day', $all_day ? '1' : '0' );
            update_post_meta( $post_id, '_ce_location', sanitize_text_field( $item['location'] ?? '' ) );
            update_post_meta( $post_id, '_ce_color', sanitize_hex_color( $cal->color ) ?: '#3b82f6' );
            update_post_meta( $post_id, '_ce_ical_uid', sanitize_text_field( $item['iCalUID'] ?? '' ) );

            if ( ! empty( $cal->event_types ) ) {
                $type_slugs = array_filter( array_map( 'trim', explode( ',', $cal->event_types ) ) );
                wp_set_object_terms( $post_id, $type_slugs, 'event_type' );
            }
        }

        $this->delete_stale_events( (string) $cal->id, $synced_ids, $time_min, $time_max );

        return [
            'calendar' => $cal->name,
            'status'   => 'success',
            'message'  => sprintf( '%d created, %d updated', $created, $updated ),
            'created'  => $created,
            'updated'  => $updated,
        ];
    }

    /**
     * Convert a Google start/end field to the stored site-local format.
     *
     * Timed values carry their own offset (`2026-11-24T19:30:00+01:00`) and
     * are converted to the site timezone; storing them as UTC showed every
     * synced event one or two hours early. Google's all-day end date is
     * exclusive, so it is moved back to 23:59:59 of the last day, matching
     * events entered in WordPress.
     */
    private function parse_date( $date_field, $is_end = false ) {
        try {
            if ( isset( $date_field['dateTime'] ) ) {
                $dt = new DateTimeImmutable( $date_field['dateTime'] );
                return $dt->setTimezone( wp_timezone() )->format( 'Y-m-d H:i:s' );
            }
            if ( isset( $date_field['date'] ) ) {
                $dt = new DateTimeImmutable( $date_field['date'], wp_timezone() );
                if ( $is_end ) {
                    return $dt->modify( '-1 day' )->format( 'Y-m-d' ) . ' 23:59:59';
                }
                return $dt->format( 'Y-m-d' ) . ' 00:00:00';
            }
        } catch ( Exception $e ) {
            return '';
        }
        return '';
    }

    private function find_by_google_id( $google_id ) {
        global $wpdb;
        return (int) $wpdb->get_var( $wpdb->prepare(
            "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_ce_google_event_id' AND meta_value = %s LIMIT 1",
            $google_id
        ) );
    }

    private function delete_stale_events( $cal_db_id, array $synced_ids, $time_min, $time_max ) {
        if ( empty( $synced_ids ) ) {
            return;
        }

        $placeholders = implode( ',', array_fill( 0, count( $synced_ids ), '%s' ) );
        global $wpdb;

        // One %s placeholder per synced ID is built above and the values are
        // passed as an array, which PHPCS cannot count statically.
        // phpcs:disable WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $stale_ids = $wpdb->get_col( $wpdb->prepare(
            "SELECT p.ID FROM {$wpdb->posts} p
             INNER JOIN {$wpdb->postmeta} pm_cal ON p.ID = pm_cal.post_id
                 AND pm_cal.meta_key = '_ce_calendar_id' AND pm_cal.meta_value = %s
             INNER JOIN {$wpdb->postmeta} pm_gid ON p.ID = pm_gid.post_id
                 AND pm_gid.meta_key = '_ce_google_event_id'
                 AND pm_gid.meta_value NOT IN ($placeholders)
             INNER JOIN {$wpdb->postmeta} pm_start ON p.ID = pm_start.post_id
                 AND pm_start.meta_key = '_ce_start_date'
                 AND pm_start.meta_value BETWEEN %s AND %s
             WHERE p.post_type = 'club_event' AND p.post_status = 'publish'",
            array_merge( [ $cal_db_id ], $synced_ids, [
                ( new DateTimeImmutable( $time_min ) )->setTimezone( wp_timezone() )->format( 'Y-m-d H:i:s' ),
                ( new DateTimeImmutable( $time_max ) )->setTimezone( wp_timezone() )->format( 'Y-m-d H:i:s' ),
            ] )
        ) );
        // phpcs:enable WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

        foreach ( $stale_ids as $id ) {
            wp_trash_post( (int) $id );
        }
    }

    public static function get_calendar_list() {
        global $wpdb;
        return $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}ce_calendars ORDER BY name ASC" );
    }

    public static function add_calendar( $data ) {
        global $wpdb;
        return $wpdb->insert(
            $wpdb->prefix . 'ce_calendars',
            [
                'name'         => sanitize_text_field( $data['name'] ),
                'calendar_id'  => sanitize_text_field( $data['calendar_id'] ),
                'api_key'      => sanitize_text_field( $data['api_key'] ?? '' ),
                'color'        => sanitize_hex_color( $data['color'] ?? '#3b82f6' ) ?: '#3b82f6',
                'event_types'  => sanitize_text_field( $data['event_types'] ?? '' ),
                'sync_enabled' => empty( $data['sync_enabled'] ) ? 0 : 1,
            ],
            [ '%s', '%s', '%s', '%s', '%s', '%d' ]
        );
    }

    public static function update_calendar( $id, $data ) {
        global $wpdb;
        return $wpdb->update(
            $wpdb->prefix . 'ce_calendars',
            [
                'name'         => sanitize_text_field( $data['name'] ),
                'calendar_id'  => sanitize_text_field( $data['calendar_id'] ),
                'api_key'      => sanitize_text_field( $data['api_key'] ?? '' ),
                'color'        => sanitize_hex_color( $data['color'] ?? '#3b82f6' ) ?: '#3b82f6',
                'event_types'  => sanitize_text_field( $data['event_types'] ?? '' ),
                'sync_enabled' => empty( $data['sync_enabled'] ) ? 0 : 1,
            ],
            [ 'id' => (int) $id ],
            [ '%s', '%s', '%s', '%s', '%s', '%d' ],
            [ '%d' ]
        );
    }

    public static function delete_calendar( $id ) {
        global $wpdb;
        return $wpdb->delete( $wpdb->prefix . 'ce_calendars', [ 'id' => (int) $id ], [ '%d' ] );
    }
}
