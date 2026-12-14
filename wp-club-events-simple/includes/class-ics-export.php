<?php
defined( 'ABSPATH' ) || exit;

class CE_ICS_Export {

    /** The hooked instance, used by the static helpers below. */
    private static $instance;

    public function __construct() {
        self::$instance = $this;
        add_action( 'init', CE_Safe::action( 'init', [ $this, 'register_rewrite_rules' ] ) );
        // Before redirect_canonical (priority 10), which would add a trailing
        // slash to /events/123.ics and answer with a 301 first.
        add_action( 'template_redirect', CE_Safe::action( 'template_redirect', [ $this, 'handle_feed' ] ), 5 );
        add_filter( 'query_vars', CE_Safe::filter( 'query_vars', [ $this, 'add_query_vars' ] ) );
    }

    public function register_rewrite_rules() {
        add_rewrite_rule( '^events\.ics$', 'index.php?ce_ics_feed=1', 'top' );
        add_rewrite_rule( '^events/([0-9]+)\.ics$', 'index.php?ce_ics_single=$matches[1]', 'top' );
    }

    public function add_query_vars( $vars ) {
        $vars[] = 'ce_ics_feed';
        $vars[] = 'ce_ics_single';
        return $vars;
    }

    public function handle_feed() {
        if ( get_option( 'ce_ics_feed_enabled', '1' ) !== '1' ) {
            return;
        }

        if ( get_query_var( 'ce_ics_feed' ) ) {
            $category = isset( $_GET['category'] ) ? sanitize_text_field( wp_unslash( $_GET['category'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public, read-only feed.
            $this->output_feed( $category );
            exit;
        }

        $single_id = (int) get_query_var( 'ce_ics_single' );
        if ( $single_id ) {
            $this->output_single( $single_id );
            exit;
        }
    }

    private function output_feed( $category = '' ) {
        $args = [
            'from' => gmdate( 'Y-m-d H:i:s', strtotime( '-1 month', current_time( 'timestamp' ) ) ), // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested -- stored dates are site-local.
            'to'   => gmdate( 'Y-m-d H:i:s', strtotime( '+12 months', current_time( 'timestamp' ) ) ), // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested
        ];

        if ( $category ) {
            $args['tax_query'] = [ [
                'taxonomy' => 'event_category',
                'field'    => 'slug',
                'terms'    => $category,
            ] ];
        }

        $posts = CE_CPT::get_events( $args );

        $site_name = get_bloginfo( 'name' );
        $events    = array_map( fn( $p ) => CE_CPT::format_event( $p->ID ), $posts );

        header( 'Content-Type: text/calendar; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename="events.ics"' );
        header( 'Cache-Control: no-cache, no-store, must-revalidate' );

        echo $this->build_ics( $events, $site_name . ' — ' . __( 'Events', 'wp-club-events-simple' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- text/calendar body; values are escaped for RFC 5545 in ics_escape().
    }

    private function output_single( $post_id ) {
        $post = get_post( $post_id );
        if ( ! $post || 'club_event' !== $post->post_type || 'publish' !== $post->post_status ) {
            wp_die( esc_html__( 'Event not found.', 'wp-club-events-simple' ), 404 );
        }

        $event = CE_CPT::format_event( $post_id );

        header( 'Content-Type: text/calendar; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename="event-' . $post_id . '.ics"' );

        echo $this->build_ics( [ $event ], $event['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- text/calendar body; values are escaped for RFC 5545 in ics_escape().
    }

    private function build_ics( array $events, $cal_name ) {
        $lines   = [];
        $lines[] = 'BEGIN:VCALENDAR';
        $lines[] = 'VERSION:2.0';
        $lines[] = 'PRODID:-//WP Club Events Simple//WordPress//EN';
        $lines[] = 'CALSCALE:GREGORIAN';
        $lines[] = 'METHOD:PUBLISH';
        $lines[] = $this->fold_property( 'X-WR-CALNAME', $this->ics_escape( $cal_name ) );
        $lines[] = 'X-WR-TIMEZONE:' . get_option( 'timezone_string', 'UTC' );

        foreach ( $events as $event ) {
            $uid = get_post_meta( $event['id'], '_ce_ical_uid', true );
            if ( ! $uid ) {
                $uid = 'ce-' . $event['id'] . '@' . parse_url( home_url(), PHP_URL_HOST );
            }

            $lines[] = 'BEGIN:VEVENT';
            $lines[] = $this->fold_property( 'UID', $uid );
            $lines[] = $this->fold_property( 'SUMMARY', $this->ics_escape( $event['title'] ) );

            if ( $event['allDay'] ) {
                $lines[] = 'DTSTART;VALUE=DATE:' . gmdate( 'Ymd', strtotime( $event['start'] ) );
                // RFC 5545: an all-day DTEND is exclusive, so it is the day
                // after the last day. A one-day event ends the next day.
                $last_day = $event['end'] ? strtotime( gmdate( 'Y-m-d', strtotime( $event['end'] ) ) ) : strtotime( gmdate( 'Y-m-d', strtotime( $event['start'] ) ) );
                $lines[]  = 'DTEND;VALUE=DATE:' . gmdate( 'Ymd', $last_day + DAY_IN_SECONDS );
            } else {
                $tz = get_option( 'timezone_string', 'UTC' );
                $lines[] = 'DTSTART;TZID=' . $tz . ':' . gmdate( 'Ymd\THis', strtotime( $event['start'] ) );
                if ( $event['end'] ) {
                    $lines[] = 'DTEND;TZID=' . $tz . ':' . gmdate( 'Ymd\THis', strtotime( $event['end'] ) );
                }
            }

            if ( $event['location'] ) {
                $lines[] = $this->fold_property( 'LOCATION', $this->ics_escape( $event['location'] ) );
            }

            if ( $event['excerpt'] ) {
                $lines[] = $this->fold_property( 'DESCRIPTION', $this->ics_escape( $event['excerpt'] ) );
            }

            $lines[] = $this->fold_property( 'URL', $event['url'] );
            $lines[] = 'DTSTAMP:' . gmdate( 'Ymd\THis\Z' );
            $lines[] = 'END:VEVENT';
        }

        $lines[] = 'END:VCALENDAR';

        return implode( "\r\n", $lines ) . "\r\n";
    }

    private function ics_escape( $str ) {
        $str = strip_tags( html_entity_decode( (string) $str, ENT_QUOTES, 'UTF-8' ) );
        // Every kind of line break becomes an escaped \n, so a value can never
        // start a new property of its own.
        $str = str_replace( [ "\r\n", "\r" ], "\n", $str );
        $str = str_replace( [ '\\', ';', ',' ], [ '\\\\', '\;', '\,' ], $str );
        $str = str_replace( "\n", '\n', $str );
        return $str;
    }

    private function fold_property( $name, $value ) {
        return $this->fold_line( $name . ':' . $value );
    }

    private function fold_line( $str ) {
        $result = '';
        $length = 0;
        foreach ( mb_str_split( $str ) as $char ) {
            $char_bytes = strlen( $char );
            if ( $length + $char_bytes > 75 ) {
                $result .= "\r\n ";
                $length  = 1;
            }
            $result .= $char;
            $length += $char_bytes;
        }
        return $result;
    }

    public static function get_feed_url( $category = '' ) {
        $url = home_url( '/events.ics' );
        if ( $category ) {
            $url = add_query_arg( 'category', rawurlencode( $category ), $url );
        }
        return $url;
    }

    public static function get_single_url( $post_id ) {
        return home_url( '/events/' . $post_id . '.ics' );
    }

    /**
     * iCalendar text for one event (e.g. as an e-mail attachment), or ''.
     */
    public static function event_ics( $post_id ): string {
        $instance = self::$instance ?: ( new ReflectionClass( __CLASS__ ) )->newInstanceWithoutConstructor();
        $event    = CE_CPT::format_event( (int) $post_id );
        return empty( $event['start'] ) ? '' : $instance->build_ics( [ $event ], $event['title'] );
    }

    /**
     * "Add to Google Calendar" link for a formatted event, or ''.
     *
     * Timed events use site-local times with the site's timezone (ctz); a
     * missing end means one hour. All-day end dates are exclusive, as in
     * the ICS export.
     */
    public static function google_calendar_url( array $event ): string {
        if ( empty( $event['start'] ) ) {
            return '';
        }
        $start = strtotime( $event['start'] );
        $end   = ! empty( $event['end'] ) ? strtotime( $event['end'] ) : 0;
        if ( ! empty( $event['allDay'] ) ) {
            $last  = $end ? $end : $start;
            $dates = gmdate( 'Ymd', $start ) . '/' . gmdate( 'Ymd', strtotime( gmdate( 'Y-m-d', $last ) ) + DAY_IN_SECONDS );
        } else {
            $dates = gmdate( 'Ymd\\THis', $start ) . '/' . gmdate( 'Ymd\\THis', $end > $start ? $end : $start + HOUR_IN_SECONDS );
        }
        $args = [
            'action'   => 'TEMPLATE',
            'text'     => $event['title'],
            'dates'    => $dates,
            'details'  => trim( ( $event['excerpt'] ?? '' ) . "\n\n" . ( $event['url'] ?? '' ) ),
            'location' => $event['location'] ?? '',
        ];
        $tz = (string) get_option( 'timezone_string', '' );
        if ( $tz && empty( $event['allDay'] ) ) {
            $args['ctz'] = $tz;
        }
        return 'https://calendar.google.com/calendar/render?' . http_build_query( $args, '', '&', PHP_QUERY_RFC3986 );
    }
}
