<?php
defined( 'ABSPATH' ) || exit;

class CE_Admin {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'register_menus' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
        add_action( 'wp_ajax_ce_save_calendar', [ $this, 'ajax_save_calendar' ] );
        add_action( 'wp_ajax_ce_delete_calendar', [ $this, 'ajax_delete_calendar' ] );
        add_action( 'wp_ajax_ce_delete_subscriber', [ $this, 'ajax_delete_subscriber' ] );
        add_action( 'wp_ajax_ce_save_event_type', [ $this, 'ajax_save_event_type' ] );
        add_action( 'wp_ajax_ce_delete_event_type', [ $this, 'ajax_delete_event_type' ] );
        add_action( 'admin_post_ce_save_settings', [ $this, 'handle_save_settings' ] );
        add_action( 'admin_post_ce_save_calendar_settings', [ $this, 'handle_save_calendar_settings' ] );
    }

    public function register_menus() {
        add_menu_page(
            __( 'Club Events', 'wp-club-events-simple' ),
            __( 'Club Events', 'wp-club-events-simple' ),
            'manage_options',
            'club-events',
            [ $this, 'page_dashboard' ],
            'dashicons-calendar-alt',
            30
        );

        add_submenu_page( 'club-events', __( 'All Events', 'wp-club-events-simple' ), __( 'All Events', 'wp-club-events-simple' ), 'edit_posts', 'edit.php?post_type=club_event' );
        add_submenu_page( 'club-events', __( 'Add Event', 'wp-club-events-simple' ), __( 'Add Event', 'wp-club-events-simple' ), 'edit_posts', 'post-new.php?post_type=club_event' );
        add_submenu_page( 'club-events', __( 'Categories (Riegen)', 'wp-club-events-simple' ), __( 'Categories', 'wp-club-events-simple' ), 'manage_categories', 'edit-tags.php?taxonomy=event_category&post_type=club_event' );
        add_submenu_page( 'club-events', __( 'Event Types', 'wp-club-events-simple' ), __( 'Event Types', 'wp-club-events-simple' ), 'manage_categories', 'edit-tags.php?taxonomy=event_type&post_type=club_event' );
        add_submenu_page( 'club-events', __( 'Tags', 'wp-club-events-simple' ), __( 'Tags', 'wp-club-events-simple' ), 'manage_categories', 'edit-tags.php?taxonomy=event_tag&post_type=club_event' );
        add_submenu_page( 'club-events', __( 'Google Calendars', 'wp-club-events-simple' ), __( 'Google Calendars', 'wp-club-events-simple' ), 'manage_options', 'ce-calendars', [ $this, 'page_calendars' ] );
        add_submenu_page( 'club-events', __( 'Subscribers', 'wp-club-events-simple' ), __( 'Subscribers', 'wp-club-events-simple' ), 'manage_options', 'ce-subscribers', [ $this, 'page_subscribers' ] );
        add_submenu_page( 'club-events', __( 'Settings', 'wp-club-events-simple' ), __( 'Settings', 'wp-club-events-simple' ), 'manage_options', 'ce-settings', [ $this, 'page_settings' ] );
    }

    public function enqueue_assets( $hook ) {
        $ce_pages = [ 'toplevel_page_club-events', 'club-events_page_ce-calendars', 'club-events_page_ce-subscribers', 'club-events_page_ce-settings' ];
        if ( ! in_array( $hook, $ce_pages, true ) ) {
            return;
        }

        wp_enqueue_style( 'club-events-admin', CE_PLUGIN_URL . 'public/css/club-events-admin.css', [], CE_VERSION );
        wp_enqueue_script( 'club-events-admin', CE_PLUGIN_URL . 'public/js/club-events-admin.js', [], CE_VERSION, true );
        wp_localize_script( 'club-events-admin', 'CE_ADMIN', [
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'ce_admin_nonce' ),
            'i18n'    => [
                'confirm_delete' => __( 'Are you sure? This cannot be undone.', 'wp-club-events-simple' ),
                'syncing'        => __( 'Syncing…', 'wp-club-events-simple' ),
                'sync_done'      => __( 'Sync complete!', 'wp-club-events-simple' ),
                'sync_error'     => __( 'Sync failed. Check your API key and calendar ID.', 'wp-club-events-simple' ),
                'saving'         => __( 'Saving…', 'wp-club-events-simple' ),
                'saved'          => __( 'Saved!', 'wp-club-events-simple' ),
                'add_type'       => __( 'Add Event Type', 'wp-club-events-simple' ),
                'edit_type'      => __( 'Edit Event Type', 'wp-club-events-simple' ),
                'save_type'      => __( 'Save Type', 'wp-club-events-simple' ),
                'add_calendar'   => __( 'Add Calendar', 'wp-club-events-simple' ),
                'edit_calendar'  => __( 'Edit Calendar', 'wp-club-events-simple' ),
            ],
        ] );
    }

    public function register_settings() {
        $options = [
            'ce_ics_feed_enabled',
            'ce_subscription_enabled',
            'ce_subscribe_on_event',
            'ce_subscribe_plain_choices',
            'ce_subscription_from_name',
            'ce_subscription_from_email',
            'ce_self_service_enabled',
            'ce_self_service_role',
            'ce_self_service_auto_publish_role',
            'ce_events_page',
            'ce_hide_archive',
            'ce_live_search_grouped',
            'ce_hide_past_in_search',
            'ce_delete_data_on_uninstall',
        ];
        foreach ( $options as $opt ) {
            register_setting( 'ce_settings', $opt, [ 'sanitize_callback' => 'sanitize_text_field' ] );
        }
    }

    /** Roles the self-service settings accept. */
    const ROLES = [ 'subscriber', 'contributor', 'author', 'editor', 'administrator' ];

    /** $value when it is one of $allowed, else $default. */
    private static function pick( string $value, array $allowed, string $default ): string {
        return in_array( $value, $allowed, true ) ? $value : $default;
    }

    public function handle_save_settings() {
        if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ce_save_settings' ) ) {
            wp_die( esc_html__( 'Security check failed.', 'wp-club-events-simple' ) );
        }

        $settings = [
            'ce_ics_feed_enabled'        => isset( $_POST['ce_ics_feed_enabled'] ) ? '1' : '0',
            'ce_subscription_enabled'    => isset( $_POST['ce_subscription_enabled'] ) ? '1' : '0',
            'ce_subscribe_on_event'      => isset( $_POST['ce_subscribe_on_event'] ) ? '1' : '0',
            'ce_subscribe_plain_choices' => isset( $_POST['ce_subscribe_plain_choices'] ) ? '1' : '0',
            'ce_subscription_from_name'  => sanitize_text_field( wp_unslash( $_POST['ce_subscription_from_name'] ?? '' ) ),
            'ce_subscription_from_email' => sanitize_email( wp_unslash( $_POST['ce_subscription_from_email'] ?? '' ) ),
            'ce_self_service_enabled'    => isset( $_POST['ce_self_service_enabled'] ) ? '1' : '0',
            'ce_self_service_role'       => self::pick( sanitize_key( wp_unslash( $_POST['ce_self_service_role'] ?? '' ) ), self::ROLES, 'subscriber' ),
            'ce_self_service_auto_publish_role' => self::pick( sanitize_key( wp_unslash( $_POST['ce_self_service_auto_publish_role'] ?? '' ) ), self::ROLES, 'editor' ),
            'ce_events_page'             => (string) max( 0, absint( wp_unslash( $_POST['ce_events_page'] ?? 0 ) ) ),
            'ce_hide_archive'            => isset( $_POST['ce_hide_archive'] ) ? '1' : '0',
            'ce_live_search_grouped'     => isset( $_POST['ce_live_search_grouped'] ) ? '1' : '0',
            'ce_hide_past_in_search'     => isset( $_POST['ce_hide_past_in_search'] ) ? '1' : '0',
            'ce_delete_data_on_uninstall' => isset( $_POST['ce_delete_data_on_uninstall'] ) ? '1' : '0',
        ];

        foreach ( $settings as $key => $value ) {
            update_option( $key, $value );
        }

        wp_safe_redirect( add_query_arg( [ 'page' => 'ce-settings', 'saved' => '1' ], admin_url( 'admin.php' ) ) );
        exit;
    }

    public function handle_save_calendar_settings() {
        if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ce_save_calendar_settings' ) ) {
            wp_die( esc_html__( 'Security check failed.', 'wp-club-events-simple' ) );
        }

        $settings = [
            'ce_google_api_key' => sanitize_text_field( wp_unslash( $_POST['ce_google_api_key'] ?? '' ) ),
            'ce_sync_interval'  => self::pick( sanitize_key( wp_unslash( $_POST['ce_sync_interval'] ?? '' ) ), array_keys( wp_get_schedules() ), 'hourly' ),
            'ce_future_months'  => (string) max( 1, min( 24, absint( wp_unslash( $_POST['ce_future_months'] ?? 6 ) ) ) ),
            'ce_past_months'    => (string) max( 0, min( 12, absint( wp_unslash( $_POST['ce_past_months'] ?? 1 ) ) ) ),
        ];

        foreach ( $settings as $key => $value ) {
            update_option( $key, $value );
        }

        $interval = $settings['ce_sync_interval'];
        wp_clear_scheduled_hook( 'ce_google_calendar_sync' );
        wp_schedule_event( time(), $interval, 'ce_google_calendar_sync' );

        wp_safe_redirect( add_query_arg( [ 'page' => 'ce-calendars', 'saved' => '1' ], admin_url( 'admin.php' ) ) );
        exit;
    }

    public function ajax_save_calendar() {
        check_ajax_referer( 'ce_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Insufficient permissions.' );
        }

        $id   = absint( wp_unslash( $_POST['id'] ?? 0 ) );
        // WordPress slashes request data; unslash before sanitising, or a
        // name like "Kid's Club" is stored as "Kid\'s Club".
        $raw_types = isset( $_POST['event_types'] ) && is_array( $_POST['event_types'] )
            ? array_map( 'sanitize_text_field', wp_unslash( $_POST['event_types'] ) )
            : [];
        $data = [
            'name'         => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
            'calendar_id'  => sanitize_text_field( wp_unslash( $_POST['calendar_id'] ?? '' ) ),
            'api_key'      => sanitize_text_field( wp_unslash( $_POST['api_key'] ?? '' ) ),
            'color'        => sanitize_hex_color( wp_unslash( $_POST['color'] ?? '' ) ) ?: '#3b82f6',
            'event_types'  => implode( ',', $raw_types ),
            'sync_enabled' => ! empty( $_POST['sync_enabled'] ),
        ];

        if ( $id ) {
            CE_Google_Calendar::update_calendar( $id, $data );
            wp_send_json_success( [ 'action' => 'updated' ] );
        } else {
            $new_id = CE_Google_Calendar::add_calendar( $data );
            wp_send_json_success( [ 'action' => 'created', 'id' => $new_id ] );
        }
    }

    public function ajax_delete_calendar() {
        check_ajax_referer( 'ce_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Insufficient permissions.' );
        }
        CE_Google_Calendar::delete_calendar( absint( wp_unslash( $_POST['id'] ?? 0 ) ) );
        wp_send_json_success();
    }

    public function ajax_delete_subscriber() {
        check_ajax_referer( 'ce_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Insufficient permissions.' );
        }
        CE_Subscription::delete_subscriber( absint( wp_unslash( $_POST['id'] ?? 0 ) ) );
        wp_send_json_success();
    }

    public function ajax_save_event_type() {
        check_ajax_referer( 'ce_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Insufficient permissions.' );
        }

        $term_id     = absint( wp_unslash( $_POST['term_id'] ?? 0 ) );
        $name        = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
        $use_theme   = ! empty( $_POST['theme_color'] );
        // Empty stored colour = "use theme" → frontend resolves to var(--ce-primary).
        $color       = $use_theme ? '' : ( sanitize_hex_color( wp_unslash( $_POST['color'] ?? '' ) ) ?: '#3b82f6' );
        // What the frontend/admin should render for this type right now.
        $display     = $color ?: 'var(--ce-primary)';

        if ( empty( $name ) ) {
            wp_send_json_error( __( 'Name is required.', 'wp-club-events-simple' ) );
        }

        if ( $term_id ) {
            $result = wp_update_term( $term_id, 'event_type', [ 'name' => $name ] );
            if ( is_wp_error( $result ) ) {
                wp_send_json_error( $result->get_error_message() );
            }
            update_term_meta( $term_id, '_ce_color', $color );
            $term = get_term( $term_id, 'event_type' );
            wp_send_json_success( [
                'action'   => 'updated',
                'term_id'  => $term_id,
                'name'     => $term->name,
                'slug'     => $term->slug,
                'color'    => $display,
                'is_theme' => $use_theme,
                'count'    => $term->count,
            ] );
        } else {
            $result = wp_insert_term( $name, 'event_type' );
            if ( is_wp_error( $result ) ) {
                wp_send_json_error( $result->get_error_message() );
            }
            $new_id = $result['term_id'];
            update_term_meta( $new_id, '_ce_color', $color );
            $term = get_term( $new_id, 'event_type' );
            wp_send_json_success( [
                'action'   => 'created',
                'term_id'  => $new_id,
                'name'     => $term->name,
                'slug'     => $term->slug,
                'color'    => $display,
                'is_theme' => $use_theme,
                'count'    => 0,
            ] );
        }
    }

    public function ajax_delete_event_type() {
        check_ajax_referer( 'ce_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Insufficient permissions.' );
        }
        $term_id = absint( wp_unslash( $_POST['term_id'] ?? 0 ) );
        if ( $term_id ) {
            wp_delete_term( $term_id, 'event_type' );
        }
        wp_send_json_success();
    }

    public function page_dashboard() {
        $total_events = wp_count_posts( 'club_event' )->publish ?? 0;
        global $wpdb;
        $total_subs    = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}ce_subscribers WHERE confirmed = 1" );
        $total_cals    = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}ce_calendars" );
        $upcoming      = CE_CPT::get_events( [ 'upcoming' => true, 'posts_per_page' => 20 ] );
        $event_types   = get_terms( [ 'taxonomy' => 'event_type', 'hide_empty' => false ] );
        if ( is_wp_error( $event_types ) ) {
            $event_types = [];
        }
        $type_count = count( $event_types );
        require CE_PLUGIN_DIR . 'admin/views/page-dashboard.php';
    }

    public function page_calendars() {
        $calendars   = CE_Google_Calendar::get_calendar_list();
        $event_types = get_terms( [ 'taxonomy' => 'event_type', 'hide_empty' => false ] );
        if ( is_wp_error( $event_types ) ) {
            $event_types = [];
        }
        foreach ( $event_types as $et ) {
            $raw            = get_term_meta( $et->term_id, '_ce_color', true );
            $et->is_theme   = empty( $raw );
            // Stored colour for the picker; theme types fall back to the plugin
            // default in wp-admin (Astra vars aren't loaded here).
            $et->color      = $raw ?: '';
            $et->display    = $raw ?: 'var(--ce-primary)';
        }
        require CE_PLUGIN_DIR . 'admin/views/page-calendars.php';
    }

    public function page_subscribers() {
        $page    = max( 1, absint( wp_unslash( $_GET['paged'] ?? 1 ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only view parameter, nothing is changed.
        $result  = CE_Subscription::get_subscribers( $page );
        require CE_PLUGIN_DIR . 'admin/views/page-subscribers.php';
    }

    public function page_settings() {
        require CE_PLUGIN_DIR . 'admin/views/page-settings.php';
    }
}
