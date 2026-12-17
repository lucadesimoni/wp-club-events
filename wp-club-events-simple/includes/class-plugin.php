<?php
defined( 'ABSPATH' ) || exit;

class CE_Plugin {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->boot();
        }
        return self::$instance;
    }

    private function boot() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    private function load_dependencies() {
        require_once CE_PLUGIN_DIR . 'includes/class-safe.php';
        require_once CE_PLUGIN_DIR . 'includes/class-style.php';
        require_once CE_PLUGIN_DIR . 'includes/class-cpt.php';
        require_once CE_PLUGIN_DIR . 'includes/class-google-calendar.php';
        require_once CE_PLUGIN_DIR . 'includes/class-ics-export.php';
        require_once CE_PLUGIN_DIR . 'includes/class-mailer.php';
        require_once CE_PLUGIN_DIR . 'includes/class-subscription.php';
        require_once CE_PLUGIN_DIR . 'includes/class-shortcodes.php';
        require_once CE_PLUGIN_DIR . 'includes/class-rest-api.php';
        require_once CE_PLUGIN_DIR . 'includes/class-data-api.php';
        require_once CE_PLUGIN_DIR . 'includes/class-frontend-submit.php';
        require_once CE_PLUGIN_DIR . 'includes/class-astra-compat.php';
        require_once CE_PLUGIN_DIR . 'includes/class-patterns.php';
        require_once CE_PLUGIN_DIR . 'admin/class-admin.php';

    }

    private function init_hooks() {
        // Plugin updates (zip upload, auto-update) do not re-run activation,
        // so bring the database schema up to date whenever the version changes.
        add_action( 'init', CE_Safe::action( 'ce_upgrade_schema', [ __CLASS__, 'maybe_upgrade_schema' ] ), 1 );
        add_action( 'init', CE_Safe::action( 'init', [ $this, 'load_textdomain' ] ) );
        // Registered early so blocks can name the handles and the block-editor
        // iframe can load them.
        add_action( 'init', CE_Safe::action( 'init', [ $this, 'register_public_assets' ] ), 5 );
        add_action( 'wp_enqueue_scripts', CE_Safe::action( 'wp_enqueue_scripts', [ $this, 'enqueue_public_assets' ] ) );
        add_action( 'enqueue_block_assets', CE_Safe::action( 'enqueue_block_assets', [ $this, 'enqueue_editor_canvas_assets' ] ) );
        add_filter( 'block_categories_all', CE_Safe::filter( 'block_categories_all', [ $this, 'register_block_category' ] ), 10, 2 );

        new CE_CPT();
        new CE_Google_Calendar();
        new CE_ICS_Export();
        new CE_Subscription();
        new CE_Shortcodes();
        new CE_REST_API();
        new CE_Data_API();
        new CE_Frontend_Submit();
        new CE_Astra_Compat();
        new CE_Patterns();

        if ( did_action( 'elementor/loaded' ) ) {
            require_once CE_PLUGIN_DIR . 'includes/class-elementor.php';
            new CE_Elementor();
        }

        if ( is_admin() ) {
            new CE_Admin();
        }

        self::legacy_package_hooks();
    }

    /**
     * Moving from the "club-events" package (up to 1.9) to this one.
     *
     * Its uninstall.php deleted every event, so removing the old copy from the
     * plugin list would wipe the data this copy now uses. Before WordPress runs
     * that file, it is removed; the old folder is then deleted like any plugin.
     * The activation routine of this copy runs once after the takeover.
     */
    private static function legacy_package_hooks() {
        add_action( 'pre_uninstall_plugin', function ( $plugin ) {
            if ( 'club-events/club-events.php' !== $plugin ) {
                return;
            }
            $legacy_uninstall = WP_PLUGIN_DIR . '/club-events/uninstall.php';
            if ( is_file( $legacy_uninstall ) ) {
                wp_delete_file( $legacy_uninstall );
            }
        } );
        add_action( 'admin_init', function () {
            if ( '1' === get_option( 'ce_run_activation' ) && current_user_can( 'activate_plugins' ) ) {
                delete_option( 'ce_run_activation' );
                self::activate();
            }
        } );
    }

    public function load_textdomain() {
        load_plugin_textdomain( 'wp-club-events-simple', false, dirname( CE_PLUGIN_BASE ) . '/languages' );
    }

    public function register_public_assets() {
        wp_register_style(
            'club-events',
            CE_PLUGIN_URL . 'public/css/club-events-public.css',
            [],
            CE_VERSION
        );
        wp_register_script(
            'club-events',
            CE_PLUGIN_URL . 'public/js/club-events-public.js',
            [],
            CE_VERSION,
            true
        );
        wp_localize_script( 'club-events', 'CE', [
            'restUrl'   => esc_url_raw( rest_url( 'club-events/v1' ) ),
            'nonce'     => wp_create_nonce( 'wp_rest' ),
            'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
            'pluginUrl' => CE_PLUGIN_URL,
            'i18n'      => [
                'noEvents'    => __( 'No events found.', 'wp-club-events-simple' ),
                'loading'     => __( 'Loading…', 'wp-club-events-simple' ),
                'subscribe'   => __( 'Subscribe', 'wp-club-events-simple' ),
                'subscribed'  => __( 'Subscribed!', 'wp-club-events-simple' ),
                'addToCalendar' => __( 'Add to Calendar', 'wp-club-events-simple' ),
                'share'       => __( 'Share', 'wp-club-events-simple' ),
                'copyLink'    => __( 'Copy link', 'wp-club-events-simple' ),
                'linkCopied'  => __( 'Link copied!', 'wp-club-events-simple' ),
                'subscribing' => __( 'Subscribing…', 'wp-club-events-simple' ),
                'submitting'  => __( 'Submitting…', 'wp-club-events-simple' ),
                'submitEvent' => __( 'Submit Event', 'wp-club-events-simple' ),
                'error'       => __( 'Something went wrong. Please try again.', 'wp-club-events-simple' ),
                'confirmDelete' => __( 'Delete this event?', 'wp-club-events-simple' ),
            ],
        ] );
    }

    public function enqueue_public_assets() {
        wp_enqueue_style( 'club-events' );
        wp_enqueue_script( 'club-events' );
    }

    /**
     * Load the public styles into the block editor canvas (the iframe), so
     * server-rendered previews look like the front end — including the Astra
     * palette bridge. `enqueue_block_assets` also fires on the front end,
     * where enqueue_public_assets() already covers it.
     */
    public function enqueue_editor_canvas_assets() {
        if ( is_admin() ) {
            wp_enqueue_style( 'club-events' );
        }
    }

    public function register_block_category( $categories, $context ) {
        return array_merge( [
            [
                'slug'  => 'club-events',
                'title' => __( 'Club Events', 'wp-club-events-simple' ),
                'icon'  => 'calendar-alt',
            ],
        ], $categories );
    }

    public static function activate() {
        self::create_tables();
        self::maybe_upgrade_db();
        update_option( 'ce_db_version', CE_VERSION );
        self::set_defaults();
        flush_rewrite_rules();

        if ( ! wp_next_scheduled( 'ce_google_calendar_sync' ) ) {
            wp_schedule_event( time(), 'hourly', 'ce_google_calendar_sync' );
        }
    }

    public static function deactivate() {
        wp_clear_scheduled_hook( 'ce_google_calendar_sync' );
        flush_rewrite_rules();
    }

    private static function create_tables() {
        global $wpdb;
        $charset = $wpdb->get_charset_collate();

        $sql = "
        CREATE TABLE {$wpdb->prefix}ce_subscribers (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            email varchar(200) NOT NULL,
            name varchar(200) DEFAULT '',
            token varchar(64) NOT NULL,
            categories varchar(500) DEFAULT '',
            types varchar(500) DEFAULT '',
            confirmed tinyint(1) DEFAULT 0,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY email (email),
            KEY token (token)
        ) $charset;

        CREATE TABLE {$wpdb->prefix}ce_calendars (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name varchar(200) NOT NULL,
            calendar_id varchar(500) NOT NULL,
            api_key varchar(500) DEFAULT '',
            color varchar(20) DEFAULT '#3b82f6',
            event_types varchar(500) DEFAULT '',
            sync_enabled tinyint(1) DEFAULT 1,
            last_sync datetime DEFAULT NULL,
            last_sync_status varchar(20) DEFAULT '',
            last_sync_message varchar(500) DEFAULT '',
            PRIMARY KEY  (id)
        ) $charset;";

        // dbDelta() parses the statement itself: it needs plain CREATE TABLE
        // (IF NOT EXISTS makes it read the table name as "IF") and two spaces
        // after PRIMARY KEY, or it cannot diff and upgrade the schema.
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    /**
     * Create or upgrade the tables once per plugin version. Also repairs sites
     * where 1.4.0 and earlier never created them (see create_tables()).
     */
    public static function maybe_upgrade_schema() {
        if ( get_option( 'ce_db_version' ) === CE_VERSION ) {
            return;
        }
        self::create_tables();
        self::maybe_upgrade_db();
        update_option( 'ce_db_version', CE_VERSION );
    }

    public static function maybe_upgrade_db() {
        global $wpdb;
        $cols = $wpdb->get_col( "SHOW COLUMNS FROM {$wpdb->prefix}ce_calendars" );
        if ( ! in_array( 'event_types', $cols, true ) ) {
            $wpdb->query( "ALTER TABLE {$wpdb->prefix}ce_calendars ADD COLUMN event_types varchar(500) DEFAULT '' AFTER color" );
        }
        if ( ! in_array( 'last_sync_status', $cols, true ) ) {
            $wpdb->query( "ALTER TABLE {$wpdb->prefix}ce_calendars ADD COLUMN last_sync_status varchar(20) DEFAULT '' AFTER last_sync" );
        }
        if ( ! in_array( 'last_sync_message', $cols, true ) ) {
            $wpdb->query( "ALTER TABLE {$wpdb->prefix}ce_calendars ADD COLUMN last_sync_message varchar(500) DEFAULT '' AFTER last_sync_status" );
        }
    }

    private static function set_defaults() {
        $defaults = [
            'ce_sync_interval'          => 'hourly',
            'ce_ics_feed_enabled'       => '1',
            'ce_subscription_enabled'   => '1',
            'ce_subscribe_on_event'     => '1',
            'ce_subscribe_plain_choices'=> '0',
            'ce_live_search_grouped'    => '1',
            'ce_hide_past_in_search'    => '1',
            'ce_subscription_from_name' => get_bloginfo( 'name' ),
            'ce_subscription_from_email'=> get_option( 'admin_email' ),
            'ce_future_months'          => '6',
            'ce_past_months'            => '1',
            'ce_self_service_enabled'   => '0',
            'ce_self_service_role'      => 'subscriber',
            'ce_self_service_auto_publish_role' => 'editor',
        ];
        foreach ( $defaults as $key => $value ) {
            if ( false === get_option( $key ) ) {
                add_option( $key, $value );
            }
        }
    }
}
