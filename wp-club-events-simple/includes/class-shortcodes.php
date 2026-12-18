<?php
defined( 'ABSPATH' ) || exit;

class CE_Shortcodes {

    public function __construct() {
        add_shortcode( 'club_events_timeline', CE_Safe::renderer( '[club_events_timeline]', [ $this, 'timeline' ] ) );
        add_shortcode( 'club_events_overview', CE_Safe::renderer( '[club_events_overview]', [ $this, 'overview' ] ) );
        add_shortcode( 'club_events_list', CE_Safe::renderer( '[club_events_list]', [ $this, 'list_view' ] ) );
        add_shortcode( 'club_events_cards', CE_Safe::renderer( '[club_events_cards]', [ $this, 'cards' ] ) );
        add_shortcode( 'club_events_subscribe', CE_Safe::renderer( '[club_events_subscribe]', [ $this, 'subscribe_form' ] ) );
        add_shortcode( 'club_events_yearly', CE_Safe::renderer( '[club_events_yearly]', [ $this, 'yearly' ] ) );
        add_shortcode( 'club_events_tiles', CE_Safe::renderer( '[club_events_tiles]', [ $this, 'tiles' ] ) );
        add_shortcode( 'club_events_share', CE_Safe::renderer( '[club_events_share]', [ $this, 'share' ] ) );
        add_shortcode( 'club_events', CE_Safe::renderer( '[club_events]', [ $this, 'hub' ] ) );

        add_action( 'init', [ $this, 'register_blocks' ] );
    }

    public function register_blocks() {
        if ( ! function_exists( 'register_block_type' ) ) {
            return;
        }

        register_block_type( 'club-events/timeline', $this->block_args( [
            'render_callback' => [ $this, 'timeline' ],
            'attributes'      => [
                'category'    => [ 'type' => 'string',  'default' => '' ],
                'event_type'  => [ 'type' => 'string',  'default' => '' ],
                'filter_by'   => [ 'type' => 'string',  'default' => 'category' ],
                'limit'       => [ 'type' => 'number',  'default' => 20 ],
                'show_past'   => [ 'type' => 'boolean', 'default' => false ],
                'show_filter' => [ 'type' => 'boolean', 'default' => true ],
                'show_search' => [ 'type' => 'boolean', 'default' => false ],
                'layout'      => [ 'type' => 'string',  'default' => 'default' ],
                'heading_level' => [ 'type' => 'number', 'default' => 3 ],
            ],
        ] ) );

        register_block_type( 'club-events/overview', $this->block_args( [
            'render_callback' => [ $this, 'overview' ],
            'attributes'      => [
                'category'    => [ 'type' => 'string',  'default' => '' ],
                'event_type'  => [ 'type' => 'string',  'default' => '' ],
                'filter_by'   => [ 'type' => 'string',  'default' => 'category' ],
                'show_filter' => [ 'type' => 'boolean', 'default' => true ],
                'show_search' => [ 'type' => 'boolean', 'default' => false ],
            ],
        ] ) );

        register_block_type( 'club-events/cards', $this->block_args( [
            'render_callback' => [ $this, 'cards' ],
            'attributes'      => [
                'category'    => [ 'type' => 'string',  'default' => '' ],
                'event_type'  => [ 'type' => 'string',  'default' => '' ],
                'filter_by'   => [ 'type' => 'string',  'default' => 'category' ],
                'limit'       => [ 'type' => 'number',  'default' => 6 ],
                'columns'     => [ 'type' => 'number',  'default' => 3 ],
                'show_past'   => [ 'type' => 'boolean', 'default' => false ],
                'show_filter' => [ 'type' => 'boolean', 'default' => true ],
                'show_search' => [ 'type' => 'boolean', 'default' => false ],
                'show_image'  => [ 'type' => 'boolean', 'default' => true ],
            ],
        ] ) );

        register_block_type( 'club-events/list', $this->block_args( [
            'render_callback' => [ $this, 'list_view' ],
            'attributes'      => [
                'category'    => [ 'type' => 'string',  'default' => '' ],
                'event_type'  => [ 'type' => 'string',  'default' => '' ],
                'limit'       => [ 'type' => 'number',  'default' => 5 ],
                'show_past'   => [ 'type' => 'boolean', 'default' => false ],
            ],
        ] ) );

        register_block_type( 'club-events/subscribe', $this->block_args( [
            'render_callback' => [ $this, 'subscribe_form' ],
            'attributes'      => [
                'show_heading'    => [ 'type' => 'boolean', 'default' => true ],
                'title'           => [ 'type' => 'string', 'default' => '' ],
                'description'     => [ 'type' => 'string', 'default' => '' ],
                'show_categories' => [ 'type' => 'boolean', 'default' => true ],
                'show_groups'     => [ 'type' => 'boolean', 'default' => true ],
            ],
        ] ) );

        register_block_type( 'club-events/yearly', $this->block_args( [
            'render_callback' => [ $this, 'yearly' ],
            'attributes'      => [
                'category'   => [ 'type' => 'string',  'default' => '' ],
                'event_type' => [ 'type' => 'string',  'default' => '' ],
                'year'       => [ 'type' => 'number',  'default' => 0 ],
            ],
        ] ) );

        register_block_type( 'club-events/hub', $this->block_args( [
            'render_callback' => [ $this, 'hub' ],
            'attributes'      => [
                'category'       => [ 'type' => 'string',  'default' => '' ],
                'event_type'     => [ 'type' => 'string',  'default' => '' ],
                'filter_by'      => [ 'type' => 'string',  'default' => 'category' ],
                'limit'          => [ 'type' => 'number',  'default' => 60 ],
                'views'          => [ 'type' => 'string',  'default' => 'tiles,list,timeline,calendar' ],
                'default'        => [ 'type' => 'string',  'default' => '' ],
                'columns'        => [ 'type' => 'number',  'default' => 3 ],
                'show_search'    => [ 'type' => 'boolean', 'default' => true ],
                'show_filter'    => [ 'type' => 'boolean', 'default' => true ],
                'show_subscribe' => [ 'type' => 'boolean', 'default' => true ],
                'show_past'      => [ 'type' => 'boolean', 'default' => false ],
            ],
        ] ) );

        register_block_type( 'club-events/tiles', $this->block_args( [
            'render_callback' => [ $this, 'tiles' ],
            'attributes'      => [
                'event_type'    => [ 'type' => 'string',  'default' => '' ],
                'category'      => [ 'type' => 'string',  'default' => '' ],
                'limit'         => [ 'type' => 'number',  'default' => 6 ],
                'columns'       => [ 'type' => 'number',  'default' => 3 ],
                'show_image'    => [ 'type' => 'boolean', 'default' => true ],
                'show_excerpt'  => [ 'type' => 'boolean', 'default' => true ],
                'show_location' => [ 'type' => 'boolean', 'default' => false ],
                'show_time'     => [ 'type' => 'boolean', 'default' => false ],
                'show_types'    => [ 'type' => 'boolean', 'default' => false ],
                'show_share'    => [ 'type' => 'boolean', 'default' => false ],
                'show_ics'      => [ 'type' => 'boolean', 'default' => false ],
                'cta'           => [ 'type' => 'string',  'default' => '' ],
                'mobile_carousel' => [ 'type' => 'boolean', 'default' => false ],
            ],
        ] ) );

        register_block_type( 'club-events/share', $this->block_args( [
            'render_callback' => [ $this, 'share' ],
            'attributes'      => [
                'url'    => [ 'type' => 'string', 'default' => '' ],
                'title'  => [ 'type' => 'string', 'default' => '' ],
                'ics'    => [ 'type' => 'string', 'default' => '' ],
                'labels' => [ 'type' => 'string', 'default' => 'true' ],
            ],
        ] ) );

        register_block_type( 'club-events/submit', $this->block_args( [
            'render_callback' => [ 'CE_Frontend_Submit', 'render_form_static' ],
            'attributes'      => [],
        ] ) );

        register_block_type( 'club-events/my-events', $this->block_args( [
            'render_callback' => [ 'CE_Frontend_Submit', 'render_my_events_static' ],
            'attributes'      => [],
        ] ) );

        wp_register_script(
            'club-events-blocks',
            CE_PLUGIN_URL . 'blocks/index.js',
            [ 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-data', 'wp-core-data', 'wp-html-entities', 'wp-i18n', 'wp-server-side-render' ],
            CE_VERSION,
            true
        );
        if ( function_exists( 'wp_set_script_translations' ) ) {
            wp_set_script_translations( 'club-events-blocks', 'wp-club-events-simple', CE_PLUGIN_DIR . 'languages' );
        }
    }

    /**
     * Shared block registration: API v3 (required for the iframed editor),
     * the design-tool supports every theme and Spectra understand, an accent
     * colour, and a render wrapper that applies them.
     */
    private function block_args( array $args ): array {
        $render = $args['render_callback'];

        $args['api_version']     = 3;
        $args['category']        = 'club-events';
        $args['editor_script']   = 'club-events-blocks';
        $args['style']           = 'club-events';
        $args['attributes']     += [
            'accentColor' => [ 'type' => 'string', 'default' => '' ],
            // Declared here too so server-side-render previews validate it.
            'anchor'      => [ 'type' => 'string' ],
        ];
        $args['supports']        = [
            'html'     => false,
            'align'    => [ 'wide', 'full' ],
            'anchor'   => true,
            'color'    => [ 'background' => true, 'text' => true, 'link' => false ],
            'spacing'  => [ 'margin' => true, 'padding' => true ],
        ];
        $args['render_callback'] = static function ( $attributes, $content = '', $block = null ) use ( $render ) {
            return self::render_block_wrapper( $render, (array) $attributes );
        };

        return $args;
    }

    /**
     * Render a block's shortcode inside a wrapper carrying the block supports
     * (alignment, colours, spacing, custom class, anchor) and the accent.
     */
    public static function render_block_wrapper( callable $render, array $attributes ): string {
        // Only the shortcode's own attributes are forwarded.
        $atts = array_diff_key( $attributes, array_flip( [
            'accentColor', 'align', 'anchor', 'className', 'style',
            'backgroundColor', 'textColor', 'lock', 'metadata',
        ] ) );

        $html = CE_Safe::render( 'block', $render, [ $atts ] );
        if ( '' === trim( $html ) ) {
            return '';
        }

        $extra = [
            'class' => 'ce-block',
            'style' => CE_Style::accent_declarations( $attributes['accentColor'] ?? '' ),
        ];
        if ( ! empty( $attributes['anchor'] ) ) {
            $extra['id'] = sanitize_html_class( $attributes['anchor'] );
        }
        $wrapper = function_exists( 'get_block_wrapper_attributes' ) && class_exists( 'WP_Block_Supports' ) && ! empty( WP_Block_Supports::$block_to_render )
            ? get_block_wrapper_attributes( array_filter( $extra ) )
            : 'class="ce-block"';

        return '<div ' . $wrapper . '>' . $html . '</div>';
    }

    public function timeline( $atts = [], $content = '' ) {
        $atts = is_array( $atts ) ? $atts : [];
        $atts = shortcode_atts( [
            'category'    => '',
            'event_type'  => '',
            'filter_by'   => 'category',
            'limit'       => 20,
            'show_past'   => false,
            'show_filter' => true,
            'show_search' => false,
            'layout'      => 'default',
            'heading_level' => 3,
        ], $atts, 'club_events_timeline' );
        $h_month = self::heading_tag( $atts['heading_level'] );
        $h_title = self::heading_tag( (int) $atts['heading_level'] + 1 );

        $is_center = 'center' === $atts['layout'];

        $query_args = [
            'posts_per_page' => self::limit( $atts['limit'], 20 ),
        ];

        if ( ! $atts['show_past'] ) {
            $query_args['upcoming'] = true;
        }

        if ( $atts['category'] ) {
            $query_args['tax_query'] = [ [
                'taxonomy' => 'event_category',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $atts['category'] ),
            ] ];
        }

        if ( $atts['event_type'] ) {
            $query_args['event_type'] = sanitize_text_field( $atts['event_type'] );
        }

        $posts  = CE_CPT::get_events( $query_args );
        $events = array_map( fn( $p ) => CE_CPT::format_event( $p->ID ), $posts );

        $filters  = self::filter_bars( $atts, $events );
        $wrap_cls = $is_center ? ' ce-timeline-wrap--center' : ( false !== strpos( $filters, 'ce-filter-side' ) ? ' ce-timeline-wrap--side' : '' );

        ob_start();
        ?>
        <div class="ce-timeline-wrap<?php echo esc_attr( $wrap_cls ); ?>" data-ce-component="timeline">
            <?php echo $filters; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by an escaping renderer. ?>

            <div class="ce-timeline<?php echo $is_center ? ' ce-timeline--center' : ''; ?>" id="ce-timeline">
                <?php if ( empty( $events ) ) : ?>
                <p class="ce-empty"><?php esc_html_e( 'No upcoming events.', 'wp-club-events-simple' ); ?></p>
                <?php else : ?>
                    <?php
                    $current_month = '';
                    foreach ( $events as $event ) :
                        $month = $event['start'] ? date_i18n( 'F Y', strtotime( $event['start'] ) ) : '';
                        if ( $month !== $current_month ) :
                            if ( $current_month ) echo '</div>'; // close prev month group
                            $current_month = $month;
                    ?>
                    <div class="ce-month-group" data-month="<?php echo esc_attr( $month ); ?>">
                        <<?php echo $h_month; ?> class="ce-month-label"><?php echo esc_html( $month ); ?></<?php echo $h_month; ?>><?php // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag from heading_tag() whitelist. ?>
                    <?php endif; ?>

                    <div class="ce-timeline-item"<?php echo self::filter_data( $event ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributes escaped in filter_data(). ?>
                         style="--ce-color: <?php echo esc_attr( $event['color'] ); ?>">
                        <div class="ce-timeline-dot"></div>
                        <div class="ce-timeline-content">
                            <div class="ce-timeline-date">
                                <?php if ( $event['start'] ) : ?>
                                <span class="ce-day"><?php echo esc_html( date_i18n( 'd', strtotime( $event['start'] ) ) ); ?></span>
                                <span class="ce-weekday"><?php echo esc_html( date_i18n( 'D', strtotime( $event['start'] ) ) ); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="ce-timeline-body">
                                <<?php echo $h_title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag from heading_tag() whitelist. ?> class="ce-event-title">
                                    <a href="<?php echo esc_url( $event['url'] ); ?>"><?php echo esc_html( $event['title'] ); ?></a>
                                </<?php echo $h_title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag from heading_tag() whitelist. ?>>
                                <div class="ce-event-meta">
                                    <?php if ( $event['start'] && ! $event['allDay'] ) : ?>
                                    <span class="ce-meta-item ce-meta-time">
                                        <svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="7" stroke="currentColor" fill="none"/><path d="M8 4v4l3 2" stroke="currentColor" stroke-linecap="round"/></svg>
                                        <?php echo esc_html( date_i18n( get_option( 'time_format' ), strtotime( $event['start'] ) ) ); ?>
                                        <?php if ( $event['end'] ) : ?>
                                        – <?php echo esc_html( date_i18n( get_option( 'time_format' ), strtotime( $event['end'] ) ) ); ?>
                                        <?php endif; ?>
                                    </span>
                                    <?php endif; ?>
                                    <?php if ( $event['location'] ) : ?>
                                    <span class="ce-meta-item ce-meta-location">
                                        <svg viewBox="0 0 16 16"><path d="M8 1a5 5 0 0 1 5 5c0 4-5 9-5 9S3 10 3 6a5 5 0 0 1 5-5z" stroke="currentColor" fill="none"/><circle cx="8" cy="6" r="1.5" fill="currentColor"/></svg>
                                        <?php if ( $event['locationUrl'] ) : ?>
                                        <a href="<?php echo esc_url( $event['locationUrl'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $event['location'] ); ?></a>
                                        <?php else : ?>
                                        <?php echo esc_html( $event['location'] ); ?>
                                        <?php endif; ?>
                                    </span>
                                    <?php endif; ?>
                                    <?php foreach ( $event['categories'] as $cat ) : ?>
                                    <span class="ce-meta-item ce-category-badge"><?php echo esc_html( $cat['name'] ); ?></span>
                                    <?php endforeach; ?>
                                    <?php foreach ( $event['types'] as $type ) : ?>
                                    <span class="ce-meta-item ce-type-badge" style="--ce-color:<?php echo esc_attr( $type['color'] ); ?>"><?php echo esc_html( $type['name'] ); ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <?php if ( $event['excerpt'] ) : ?>
                                <p class="ce-event-excerpt"><?php echo esc_html( $event['excerpt'] ); ?></p>
                                <?php endif; ?>
                                <div class="ce-event-actions">
                                    <a href="<?php echo esc_url( $event['url'] ); ?>" class="ce-btn ce-btn-primary">
                                        <?php esc_html_e( 'Details', 'wp-club-events-simple' ); ?>
                                    </a>
                                    <a href="<?php echo esc_url( $event['ics'] ); ?>" class="ce-btn ce-btn-outline ce-btn-icon" aria-label="<?php esc_attr_e( 'Add to Calendar', 'wp-club-events-simple' ); ?>" title="<?php esc_attr_e( 'Add to Calendar', 'wp-club-events-simple' ); ?>">
                                        <svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true"><rect x="2" y="3" width="12" height="12" rx="1.5" stroke="currentColor" fill="none"/><path d="M5 2v2M11 2v2M2 7h12" stroke="currentColor" stroke-linecap="round"/></svg>
                                        <span class="ce-btn-label"><?php esc_html_e( 'Add to Calendar', 'wp-club-events-simple' ); ?></span>
                                    </a>
                                    <button type="button" class="ce-btn ce-btn-outline ce-btn-icon ce-action-share"
                                            aria-label="<?php esc_attr_e( 'Share', 'wp-club-events-simple' ); ?>"
                                            title="<?php esc_attr_e( 'Share', 'wp-club-events-simple' ); ?>"
                                            data-share-url="<?php echo esc_attr( $event['url'] ); ?>"
                                            data-share-title="<?php echo esc_attr( $event['title'] ); ?>">
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" aria-hidden="true"><circle cx="18" cy="5" r="3" stroke="currentColor" stroke-width="1.6"/><circle cx="6" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/><circle cx="18" cy="19" r="3" stroke="currentColor" stroke-width="1.6"/><path d="M8.6 10.6l6.8-4.2M8.6 13.4l6.8 4.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                        <span class="ce-btn-label"><?php esc_html_e( 'Share', 'wp-club-events-simple' ); ?></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if ( $current_month ) echo '</div>'; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function overview( $atts = [], $content = '' ) {
        $atts = is_array( $atts ) ? $atts : [];
        $atts = shortcode_atts( [
            'category'    => '',
            'event_type'  => '',
            'filter_by'   => 'category',
            'show_filter' => true,
            'show_search' => false,
        ], $atts, 'club_events_overview' );

        $year  = self::view_year();
        $month = isset( $_GET['ce_month'] ) ? max( 1, min( 12, (int) $_GET['ce_month'] ) ) : (int) current_time( 'n' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only view parameter, nothing is changed.

        $month = max( 1, min( 12, $month ) );

        $first_day   = mktime( 0, 0, 0, $month, 1, $year );
        $days_in_mon = (int) gmdate( 't', $first_day );
        $sow         = (int) get_option( 'start_of_week', 1 ); // 0=Sun, 1=Mon
        $start_dow   = ( (int) gmdate( 'w', $first_day ) - $sow + 7 ) % 7;

        $from = gmdate( 'Y-m-d H:i:s', $first_day );
        $to   = gmdate( 'Y-m-d H:i:s', mktime( 23, 59, 59, $month, $days_in_mon, $year ) );

        $query_args = [ 'from' => $from, 'to' => $to, 'posts_per_page' => 200 ];
        if ( $atts['category'] ) {
            $query_args['tax_query'] = [ [ 'taxonomy' => 'event_category', 'field' => 'slug', 'terms' => sanitize_text_field( $atts['category'] ) ] ];
        }
        if ( $atts['event_type'] ) {
            $query_args['event_type'] = sanitize_text_field( $atts['event_type'] );
        }

        $posts  = CE_CPT::get_events( $query_args );
        $events_by_day = [];
        foreach ( $posts as $post ) {
            $ev  = CE_CPT::format_event( $post->ID );
            $day = (int) gmdate( 'j', strtotime( $ev['start'] ) );
            $events_by_day[ $day ][] = $ev;
        }

        $prev_month = $month === 1 ? 12 : $month - 1;
        $prev_year  = $month === 1 ? $year - 1 : $year;
        $next_month = $month === 12 ? 1 : $month + 1;
        $next_year  = $month === 12 ? $year + 1 : $year;

        $current_url = remove_query_arg( [ 'ce_year', 'ce_month' ] );

        $month_events = $events_by_day ? array_merge( ...array_values( $events_by_day ) ) : [];

        ob_start();
        ?>
        <div class="ce-overview-wrap" data-ce-component="overview">
            <?php echo self::filter_bars( $atts, $month_events ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by an escaping renderer. ?>

            <div class="ce-cal-nav">
                <a href="<?php echo esc_url( add_query_arg( [ 'ce_year' => $prev_year, 'ce_month' => $prev_month ], $current_url ) ); ?>" class="ce-cal-nav-btn">
                    <svg viewBox="0 0 16 16" width="18"><path d="M10 3L5 8l5 5" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"/></svg>
                </a>
                <h3 class="ce-cal-title"><?php echo esc_html( date_i18n( 'F Y', $first_day ) ); ?></h3>
                <a href="<?php echo esc_url( add_query_arg( [ 'ce_year' => $next_year, 'ce_month' => $next_month ], $current_url ) ); ?>" class="ce-cal-nav-btn">
                    <svg viewBox="0 0 16 16" width="18"><path d="M6 3l5 5-5 5" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"/></svg>
                </a>
            </div>

            <div class="ce-calendar-grid">
                <?php
                global $wp_locale;
                for ( $i = 0; $i < 7; $i++ ) {
                    $wd = ( $sow + $i ) % 7;
                    $dn = ( $wp_locale instanceof WP_Locale )
                        ? $wp_locale->get_weekday_abbrev( $wp_locale->get_weekday( $wd ) )
                        : [ 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat' ][ $wd ];
                    echo '<div class="ce-cal-header">' . esc_html( $dn ) . '</div>';
                }

                for ( $i = 0; $i < $start_dow; $i++ ) {
                    echo '<div class="ce-cal-day ce-cal-empty"></div>';
                }

                $today       = (int) current_time( 'j' );
                $today_month = (int) current_time( 'n' );
                $today_year  = (int) current_time( 'Y' );

                for ( $day = 1; $day <= $days_in_mon; $day++ ) {
                    $is_today = ( $day === $today && $month === $today_month && $year === $today_year );
                    $has_events = ! empty( $events_by_day[ $day ] );
                    $classes = 'ce-cal-day' . ( $is_today ? ' ce-cal-today' : '' ) . ( $has_events ? ' ce-cal-has-events' : '' );
                    echo '<div class="' . esc_attr( $classes ) . '">';
                    echo '<span class="ce-cal-day-num">' . esc_html( $day ) . '</span>';
                    if ( $has_events ) {
                        echo '<div class="ce-cal-events">';
                        foreach ( $events_by_day[ $day ] as $ev ) {
                            echo '<a href="' . esc_url( $ev['url'] ) . '" class="ce-cal-event" '
                                . 'style="--ce-color:' . esc_attr( $ev['color'] ) . '"'
                                . self::filter_data( $ev ) . ' ' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributes escaped in filter_data().
                                . 'title="' . esc_attr( $ev['title'] ) . '">'
                                . '<span class="ce-cal-event-dot"></span>'
                                . '<span class="ce-cal-event-title">' . esc_html( $ev['title'] ) . '</span>'
                                . '</a>';
                        }
                        echo '</div>';
                    }
                    echo '</div>';
                }
                ?>
            </div>

            <?php
            // Events list for selected month
            if ( ! empty( $posts ) ) :
            ?>
            <div class="ce-overview-list">
                <h4 class="ce-overview-list-title"><?php echo esc_html( date_i18n( 'F Y', $first_day ) ); ?></h4>
                <?php foreach ( $posts as $post ) :
                    $ev = CE_CPT::format_event( $post->ID );
                ?>
                <div class="ce-list-item"<?php echo self::filter_data( $ev ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributes escaped in filter_data(). ?>
                     style="--ce-color:<?php echo esc_attr( $ev['color'] ); ?>">
                    <div class="ce-list-date">
                        <span class="ce-day"><?php echo esc_html( date_i18n( 'd', strtotime( $ev['start'] ) ) ); ?></span>
                        <span class="ce-weekday"><?php echo esc_html( date_i18n( 'D', strtotime( $ev['start'] ) ) ); ?></span>
                    </div>
                    <div class="ce-list-body">
                        <a href="<?php echo esc_url( $ev['url'] ); ?>" class="ce-list-title"><?php echo esc_html( $ev['title'] ); ?></a>
                        <?php if ( $ev['location'] ) : ?>
                        <span class="ce-list-location"><?php echo esc_html( $ev['location'] ); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="ce-list-actions">
                        <a href="<?php echo esc_url( CE_ICS_Export::get_single_url( $ev['id'] ) ); ?>" class="ce-btn ce-btn-sm ce-btn-outline" title="<?php esc_attr_e( 'Add to Calendar', 'wp-club-events-simple' ); ?>">
                            <svg viewBox="0 0 16 16" width="14" height="14"><rect x="2" y="3" width="12" height="12" rx="1.5" stroke="currentColor" fill="none"/><path d="M5 2v2M11 2v2M2 7h12" stroke="currentColor" stroke-linecap="round"/></svg>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    public function list_view( $atts = [] ) {
        $atts = is_array( $atts ) ? $atts : [];
        $atts = shortcode_atts( [
            'category'   => '',
            'event_type' => '',
            'limit'      => 5,
            'show_past'  => false,
        ], $atts, 'club_events_list' );

        $query_args = [ 'posts_per_page' => self::limit( $atts['limit'], 5 ) ];
        if ( ! $atts['show_past'] ) {
            $query_args['upcoming'] = true;
        }
        if ( $atts['category'] ) {
            $query_args['tax_query'] = [ [ 'taxonomy' => 'event_category', 'field' => 'slug', 'terms' => sanitize_text_field( $atts['category'] ) ] ];
        }
        if ( $atts['event_type'] ) {
            $query_args['event_type'] = sanitize_text_field( $atts['event_type'] );
        }

        $posts = CE_CPT::get_events( $query_args );

        ob_start();
        if ( empty( $posts ) ) {
            echo '<p class="ce-empty">' . esc_html__( 'No upcoming events.', 'wp-club-events-simple' ) . '</p>';
        } else {
            echo '<ul class="ce-event-list">';
            foreach ( $posts as $post ) {
                $ev   = CE_CPT::format_event( $post->ID );
                $date = $ev['start'] ? date_i18n( get_option( 'date_format' ), strtotime( $ev['start'] ) ) : '';
                echo '<li class="ce-event-list-item" style="--ce-color:' . esc_attr( $ev['color'] ) . '">';
                echo '<span class="ce-event-list-date">' . esc_html( $date ) . '</span>';
                echo '<a href="' . esc_url( $ev['url'] ) . '">' . esc_html( $ev['title'] ) . '</a>';
                if ( $ev['location'] ) {
                    echo '<span class="ce-event-list-loc"> · ' . esc_html( $ev['location'] ) . '</span>';
                }
                echo '</li>';
            }
            echo '</ul>';
        }
        return ob_get_clean();
    }

    public function cards( $atts = [], $content = '' ) {
        $atts = is_array( $atts ) ? $atts : [];
        $atts = shortcode_atts( [
            'category'    => '',
            'event_type'  => '',
            'filter_by'   => 'category',
            'limit'       => 6,
            'columns'     => 3,
            'show_past'   => false,
            'show_filter' => true,
            'show_search' => false,
            'show_image'  => true,
        ], $atts, 'club_events_cards' );

        $cols = max( 1, min( 4, (int) $atts['columns'] ) );

        $query_args = [ 'posts_per_page' => self::limit( $atts['limit'], 6 ) ];
        if ( ! $atts['show_past'] ) {
            $query_args['upcoming'] = true;
        }
        if ( $atts['category'] ) {
            $query_args['tax_query'] = [ [
                'taxonomy' => 'event_category',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $atts['category'] ),
            ] ];
        }
        if ( $atts['event_type'] ) {
            $query_args['event_type'] = sanitize_text_field( $atts['event_type'] );
        }

        $posts           = CE_CPT::get_events( $query_args );
        $events          = array_map( fn( $p ) => CE_CPT::format_event( $p->ID ), $posts );
        ob_start();
        ?>
        <div class="ce-cards-wrap" data-ce-component="cards" style="--ce-cols:<?php echo esc_attr( $cols ); ?>">

            <?php echo self::filter_bars( $atts, $events ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by an escaping renderer. ?>

            <?php if ( empty( $events ) ) : ?>
            <p class="ce-empty"><?php esc_html_e( 'No upcoming events.', 'wp-club-events-simple' ); ?></p>
            <?php else : ?>
            <div class="ce-cards-grid">
                <?php foreach ( $events as $event ) :
                    $start_ts   = $event['start'] ? strtotime( $event['start'] ) : null;
                    $end_ts     = $event['end']   ? strtotime( $event['end'] )   : null;
                    $month      = $start_ts ? date_i18n( 'M', $start_ts ) : '';
                    $day        = $start_ts ? date_i18n( 'j', $start_ts ) : '';
                    $weekday    = $start_ts ? date_i18n( 'l', $start_ts ) : '';
                    $time_start = ( $start_ts && ! $event['allDay'] ) ? date_i18n( get_option( 'time_format' ), $start_ts ) : '';
                    $time_end   = ( $end_ts   && ! $event['allDay'] ) ? date_i18n( get_option( 'time_format' ), $end_ts )   : '';
                ?>
                <article class="ce-card-item<?php echo ( ! empty( $atts['show_image'] ) && ! $event['thumbnail'] ) ? ' ce-card-item--no-image' : ''; ?>"<?php echo self::filter_data( $event ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributes escaped in filter_data(). ?>
                         style="--ce-color:<?php echo esc_attr( $event['color'] ); ?>">

                    <div class="ce-card-inner">

                        <?php if ( ! empty( $atts['show_image'] ) && $event['thumbnail'] ) : ?>
                        <div class="ce-card-img">
                            <?php /* The title link is the accessible one; the photo is a mouse/touch shortcut to it. */ ?>
                            <a href="<?php echo esc_url( $event['url'] ); ?>" class="ce-img-link" tabindex="-1" aria-hidden="true">
                                <img src="<?php echo esc_url( $event['thumbnail'] ); ?>"
                                     alt=""
                                     loading="lazy">
                            </a>
                            <?php if ( ! empty( $event['categories'] ) ) : ?>
                            <div class="ce-card-cats">
                                <?php foreach ( $event['categories'] as $cat ) : ?>
                                <span class="ce-category-badge"><?php echo esc_html( $cat['name'] ); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php elseif ( ! empty( $atts['show_image'] ) ) : ?>
                        <div class="ce-card-img ce-card-img--placeholder">
                            <?php /* No photo: the date becomes the visual, in the event's colour. */ ?>
                            <div class="ce-card-placeholder-inner" aria-hidden="true">
                                <?php if ( $start_ts ) : ?>
                                <span class="ce-card-ph-day"><?php echo esc_html( $day ); ?></span>
                                <span class="ce-card-ph-month"><?php echo esc_html( date_i18n( 'F', $start_ts ) ); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if ( ! empty( $event['categories'] ) ) : ?>
                            <div class="ce-card-cats">
                                <?php foreach ( $event['categories'] as $cat ) : ?>
                                <span class="ce-category-badge"><?php echo esc_html( $cat['name'] ); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <div class="ce-card-body">
                            <?php if ( $start_ts ) : ?>
                            <div class="ce-card-date-badge">
                                <span class="ce-card-date-day"><?php echo esc_html( $day ); ?></span>
                                <span class="ce-card-date-month"><?php echo esc_html( $month ); ?></span>
                            </div>
                            <?php endif; ?>

                            <h3 class="ce-card-title"><a href="<?php echo esc_url( $event['url'] ); ?>" class="ce-card-link"><?php echo esc_html( $event['title'] ); ?></a></h3>

                            <div class="ce-card-meta">
                                <?php if ( $weekday && $time_start ) : ?>
                                <div class="ce-card-meta-row">
                                    <svg viewBox="0 0 16 16" width="13" height="13" fill="none"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.2"/><path d="M8 4.5V8l2.5 1.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
                                    <span><?php echo esc_html( $weekday ); ?>, <?php echo esc_html( $time_start ); ?><?php echo $time_end ? ' – ' . esc_html( $time_end ) : ''; ?></span>
                                </div>
                                <?php elseif ( $weekday ) : ?>
                                <div class="ce-card-meta-row">
                                    <svg viewBox="0 0 16 16" width="13" height="13" fill="none"><rect x="2" y="3" width="12" height="11" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M5 2v2M11 2v2M2 7h12" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
                                    <span><?php echo esc_html( $event['allDay'] ? $weekday . ' · ' . esc_html__( 'All day', 'wp-club-events-simple' ) : $weekday ); ?></span>
                                </div>
                                <?php endif; ?>

                                <?php if ( $event['location'] ) : ?>
                                <div class="ce-card-meta-row">
                                    <svg viewBox="0 0 16 16" width="13" height="13" fill="none"><path d="M8 1.5a4.5 4.5 0 0 1 4.5 4.5c0 3.5-4.5 8.5-4.5 8.5S3.5 9.5 3.5 6A4.5 4.5 0 0 1 8 1.5z" stroke="currentColor" stroke-width="1.2"/><circle cx="8" cy="6" r="1.5" fill="currentColor"/></svg>
                                    <span><?php echo esc_html( $event['location'] ); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>

                            <?php if ( $event['excerpt'] ) : ?>
                            <p class="ce-card-excerpt"><?php echo esc_html( $event['excerpt'] ); ?></p>
                            <?php endif; ?>

                            <?php if ( ! empty( $event['types'] ) ) : ?>
                            <div class="ce-card-type-badges">
                                <?php foreach ( $event['types'] as $type ) : ?>
                                <span class="ce-type-badge" style="--ce-color:<?php echo esc_attr( $type['color'] ); ?>"><?php echo esc_html( $type['name'] ); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

                            <div class="ce-card-footer">
                                <span class="ce-card-cta"><?php esc_html_e( 'More details', 'wp-club-events-simple' ); ?> →</span>
                                <?php echo self::event_actions( $event['url'], $event['title'], $event['ics'], [ // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by an escaping renderer.
                                    'labels' => false,
                                    'stop'   => true,
                                    'class'  => 'ce-actions--compact',
                                ] ); ?>
                            </div>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    public function yearly( $atts = [] ) {
        $atts = is_array( $atts ) ? $atts : [];
        $atts = shortcode_atts( [
            'category'   => '',
            'event_type' => '',
            'year'       => 0,
        ], $atts, 'club_events_yearly' );

        $year = (int) $atts['year'];
        if ( ! $year ) {
            $year = self::view_year();
        }

        $from = "$year-01-01 00:00:00";
        $to   = "$year-12-31 23:59:59";

        $query_args = [ 'from' => $from, 'to' => $to, 'posts_per_page' => 500 ];
        if ( $atts['category'] ) {
            $query_args['tax_query'] = [ [ 'taxonomy' => 'event_category', 'field' => 'slug', 'terms' => sanitize_text_field( $atts['category'] ) ] ];
        }
        if ( $atts['event_type'] ) {
            $query_args['event_type'] = sanitize_text_field( $atts['event_type'] );
        }

        $posts = CE_CPT::get_events( $query_args );
        $events_by_month = [];
        foreach ( $posts as $post ) {
            $ev = CE_CPT::format_event( $post->ID );
            $m  = (int) gmdate( 'n', strtotime( $ev['start'] ) );
            $events_by_month[ $m ][] = $ev;
        }

        $current_url = remove_query_arg( 'ce_year' );
        $prev_year   = $year - 1;
        $next_year   = $year + 1;

        ob_start();
        ?>
        <div class="ce-yearly-wrap" data-ce-component="yearly">
            <div class="ce-cal-nav">
                <a href="<?php echo esc_url( add_query_arg( 'ce_year', $prev_year, $current_url ) ); ?>" class="ce-cal-nav-btn">
                    <svg viewBox="0 0 16 16" width="18"><path d="M10 3L5 8l5 5" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"/></svg>
                </a>
                <h3 class="ce-cal-title"><?php echo esc_html( $year ); ?></h3>
                <a href="<?php echo esc_url( add_query_arg( 'ce_year', $next_year, $current_url ) ); ?>" class="ce-cal-nav-btn">
                    <svg viewBox="0 0 16 16" width="18"><path d="M6 3l5 5-5 5" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"/></svg>
                </a>
            </div>

            <?php
            $month_names = [];
            for ( $i = 1; $i <= 12; $i++ ) {
                $month_names[ $i ] = date_i18n( 'F', mktime( 0, 0, 0, $i, 1 ) );
            }

            $today_str = CE_CPT::today();

            foreach ( $month_names as $m => $name ) :
                $events = $events_by_month[ $m ] ?? [];
                $month_class = 'ce-yearly-month' . ( empty( $events ) ? ' ce-yearly-month--empty' : '' );
            ?>
            <div class="<?php echo esc_attr( $month_class ); ?>">
                <h4 class="ce-yearly-month-title"><?php echo esc_html( $name ); ?></h4>
                <?php if ( empty( $events ) ) : ?>
                <p class="ce-yearly-no-events"><?php esc_html_e( 'No events', 'wp-club-events-simple' ); ?></p>
                <?php else : ?>
                <div class="ce-yearly-events">
                    <?php foreach ( $events as $ev ) :
                        $start_ts  = strtotime( $ev['start'] );
                        $day       = date_i18n( 'j', $start_ts );
                        $weekday   = date_i18n( 'D', $start_ts );
                        $time      = ( ! $ev['allDay'] ) ? date_i18n( get_option( 'time_format' ), $start_ts ) : '';
                        $end_ts    = $ev['end'] ? strtotime( $ev['end'] ) : $start_ts;
                        $is_past   = gmdate( 'Y-m-d', $end_ts ) < $today_str;
                        $row_class = 'ce-yearly-event' . ( $is_past ? ' ce-yearly-event--past' : '' );
                    ?>
                    <a href="<?php echo esc_url( $ev['url'] ); ?>" class="<?php echo esc_attr( $row_class ); ?>"
                       style="--ce-color:<?php echo esc_attr( $ev['color'] ); ?>">
                        <span class="ce-yearly-event-dot"></span>
                        <span class="ce-yearly-event-date">
                            <?php echo esc_html( $weekday ); ?>, <?php echo esc_html( $day ); ?>.
                        </span>
                        <span class="ce-yearly-event-title"><?php echo esc_html( $ev['title'] ); ?></span>
                        <?php if ( $time ) : ?>
                        <span class="ce-yearly-event-time"><?php echo esc_html( $time ); ?></span>
                        <?php endif; ?>
                        <?php if ( $ev['location'] ) : ?>
                        <span class="ce-yearly-event-loc"><?php echo esc_html( $ev['location'] ); ?></span>
                        <?php endif; ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>

            <div class="ce-yearly-total">
                <?php
                /* translators: 1: number of events, 2: year. */
                printf( esc_html__( '%1$d events in %2$d', 'wp-club-events-simple' ), (int) count( $posts ), (int) $year );
                ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function tiles( $atts = [], $content = '' ) {
        $atts = is_array( $atts ) ? $atts : [];
        $atts = shortcode_atts( [
            'event_type'    => '',
            'category'      => '',
            'limit'         => 6,
            'columns'       => 3,
            'show_image'    => true,
            'show_excerpt'  => true,
            'show_location' => false,
            'show_time'     => false,
            'show_types'    => false,
            'show_share'    => false,
            'show_ics'      => false,
            'cta'           => '',
            'mobile_carousel' => false,
        ], $atts, 'club_events_tiles' );

        // An empty label (the block/widget default) means the translated default.
        if ( '' === trim( (string) $atts['cta'] ) ) {
            $atts['cta'] = __( 'Read more', 'wp-club-events-simple' );
        }

        $cols = max( 1, min( 4, (int) $atts['columns'] ) );

        $query_args = [
            'posts_per_page' => self::limit( $atts['limit'], 6 ),
            'upcoming'       => true,
        ];
        if ( $atts['event_type'] ) {
            $slugs = array_map( 'trim', explode( ',', sanitize_text_field( $atts['event_type'] ) ) );
            $query_args['event_type'] = $slugs;
        }
        if ( $atts['category'] ) {
            $query_args['tax_query'] = [ [
                'taxonomy' => 'event_category',
                'field'    => 'slug',
                'terms'    => array_map( 'trim', explode( ',', sanitize_text_field( $atts['category'] ) ) ),
            ] ];
        }

        $posts  = CE_CPT::get_events( $query_args );
        $events = array_map( fn( $p ) => CE_CPT::format_event( $p->ID ), $posts );

        ob_start();
        ?>
        <?php $carousel = filter_var( $atts['mobile_carousel'], FILTER_VALIDATE_BOOLEAN ); ?>
        <div class="ce-tiles-wrap<?php echo $carousel ? ' ce-tiles-wrap--carousel' : ''; ?>" data-ce-component="tiles" style="--ce-tile-cols:<?php echo esc_attr( $cols ); ?>">
            <?php if ( empty( $events ) ) : ?>
            <p class="ce-empty"><?php esc_html_e( 'No upcoming events.', 'wp-club-events-simple' ); ?></p>
            <?php else : ?>
            <div class="ce-tiles">
                <?php foreach ( $events as $event ) {
                    echo self::render_tile_card( $event, $atts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by an escaping renderer.
                } ?>
            </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Render a single event tile card. Shared by [club_events_tiles] and the
     * [club_events] hub. Carries a data-search attribute for client-side
     * filtering.
     */
    public static function render_tile_card( $event, $o = [] ) {
        $o = wp_parse_args( $o, [
            'show_image'    => true,
            'show_excerpt'  => true,
            'show_time'     => false,
            'show_location' => false,
            'show_types'    => false,
            'show_share'    => false,
            'show_ics'      => false,
            'cta'           => __( 'Read more', 'wp-club-events-simple' ),
        ] );

        $start_ts   = $event['start'] ? strtotime( $event['start'] ) : null;
        $end_ts     = $event['end']   ? strtotime( $event['end'] )   : null;
        $date_label = $start_ts ? date_i18n( 'j. F Y', $start_ts ) : '';
        $time_start = ( $start_ts && ! $event['allDay'] ) ? date_i18n( get_option( 'time_format' ), $start_ts ) : '';
        $time_end   = ( $end_ts   && ! $event['allDay'] ) ? date_i18n( get_option( 'time_format' ), $end_ts )   : '';
        $search     = strtolower( $event['title'] . ' ' . $event['location'] . ' ' . implode( ' ', array_column( $event['types'], 'name' ) ) . ' ' . implode( ' ', array_column( $event['categories'], 'name' ) ) );
        $cat_slugs  = trim( implode( ' ', array_column( $event['categories'], 'slug' ) ) . ' ' . implode( ' ', array_column( $event['types'], 'slug' ) ) );

        ob_start();
        ?>
        <?php
        // An event without a photo gets no placeholder block (it repeated the
        // date): the card shows a thin top line and the date in the group colour.
        $tile_class = 'ce-tile-card';
        if ( ! empty( $o['show_image'] ) && ! $event['thumbnail'] ) {
            $tile_class .= ' ce-tile-card--no-image';
        }
        ?>
        <div class="<?php echo esc_attr( $tile_class ); ?>" data-search="<?php echo esc_attr( $search ); ?>" data-category="<?php echo esc_attr( $cat_slugs ); ?>"
           style="--ce-color:<?php echo esc_attr( $event['color'] ); ?>">

            <?php if ( ! empty( $o['show_image'] ) && $event['thumbnail'] ) : ?>
            <div class="ce-tile-card-img">
                <a href="<?php echo esc_url( $event['url'] ); ?>" class="ce-img-link" tabindex="-1" aria-hidden="true">
                    <img src="<?php echo esc_url( $event['thumbnail'] ); ?>" alt="" loading="lazy">
                </a>
            </div>
            <?php endif; ?>

            <div class="ce-tile-card-body">
                <?php if ( $date_label ) : ?>
                <span class="ce-tile-card-date"><?php echo esc_html( strtoupper( $date_label ) ); ?></span>
                <?php endif; ?>

                <h3 class="ce-tile-card-title">
                    <a href="<?php echo esc_url( $event['url'] ); ?>" class="ce-tile-card-link"><?php echo esc_html( $event['title'] ); ?></a>
                </h3>

                <?php if ( ! empty( $o['show_time'] ) && $time_start ) : ?>
                <span class="ce-tile-card-time"><?php echo esc_html( $time_start ); ?><?php echo $time_end ? ' – ' . esc_html( $time_end ) : ''; ?></span>
                <?php endif; ?>

                <?php if ( ! empty( $o['show_location'] ) && $event['location'] ) : ?>
                <span class="ce-tile-card-location"><?php echo esc_html( $event['location'] ); ?></span>
                <?php endif; ?>

                <?php if ( ! empty( $o['show_excerpt'] ) && $event['excerpt'] ) : ?>
                <p class="ce-tile-card-excerpt"><?php echo esc_html( $event['excerpt'] ); ?></p>
                <?php endif; ?>

                <?php if ( ! empty( $o['show_types'] ) && ! empty( $event['types'] ) ) : ?>
                <div class="ce-tile-card-types">
                    <?php foreach ( $event['types'] as $type ) : ?>
                    <span class="ce-type-badge" style="--ce-color:<?php echo esc_attr( $type['color'] ); ?>"><?php echo esc_html( $type['name'] ); ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php $show_actions = ! empty( $o['show_share'] ) || ! empty( $o['show_ics'] ); ?>
                <?php if ( $o['cta'] || $show_actions ) : ?>
                <div class="ce-tile-card-footer">
                    <?php if ( $o['cta'] ) : ?>
                    <a href="<?php echo esc_url( $event['url'] ); ?>" class="ce-tile-card-cta"><?php echo esc_html( $o['cta'] ); ?> →</a>
                    <?php endif; ?>
                    <?php if ( $show_actions ) {
                        // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by an escaping renderer.
                        echo self::event_actions( $event['url'], $event['title'], $event['ics'], [ // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by an escaping renderer.
                            'ics'    => ! empty( $o['show_ics'] ),
                            'share'  => ! empty( $o['show_share'] ),
                            'labels' => false,
                            'class'  => 'ce-actions--compact',
                        ] );
                        // phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
                    } ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Compact inline action toolbar — "Add to calendar (.ics)" + "Share".
     *
     * Used inline on overview listings (tiles/cards/timeline/list) and on the
     * single event page. Sharing uses the native Web Share API on supporting
     * devices and a lightweight popover (WhatsApp / Facebook / Email / Copy)
     * elsewhere — no separate share card. Pass $args to toggle each action,
     * choose icon-only vs labelled, and add extra classes.
     */
    public static function event_actions( $url, $title, $ics = '', $args = [] ) {
        $args = wp_parse_args( $args, [
            'ics'     => true,
            'share'   => true,
            'labels'  => true,   // false = icon-only (compact)
            'class'   => '',
            'stop'    => false,  // true when nested inside a clickable card <a>
        ] );

        $url   = esc_url_raw( $url );
        $title = wp_strip_all_tags( $title );
        $stop  = $args['stop'] ? 'event.stopPropagation();' : '';

        $share_svg = '<svg viewBox="0 0 24 24" width="17" height="17" fill="none"><circle cx="18" cy="5" r="3" stroke="currentColor" stroke-width="1.6"/><circle cx="6" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/><circle cx="18" cy="19" r="3" stroke="currentColor" stroke-width="1.6"/><path d="M8.6 10.6l6.8-4.2M8.6 13.4l6.8 4.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
        $ics_svg   = '<svg viewBox="0 0 24 24" width="17" height="17" fill="none"><rect x="4" y="5" width="16" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M8 3v4M16 3v4M4 10h16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M12 17v-4M10 15h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';

        ob_start();
        ?>
        <div class="ce-actions<?php echo $args['class'] ? ' ' . esc_attr( $args['class'] ) : ''; ?>">
            <?php if ( $args['ics'] && $ics ) : ?>
            <a href="<?php echo esc_url( $ics ); ?>" class="ce-action-btn ce-action-ics"
               title="<?php esc_attr_e( 'Add to calendar', 'wp-club-events-simple' ); ?>"
               aria-label="<?php esc_attr_e( 'Add to calendar', 'wp-club-events-simple' ); ?>"
               <?php if ( $stop ) echo 'onclick="' . esc_attr( $stop ) . '"'; ?>>
                <?php echo $ics_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed inline SVG icon. ?>
                <?php if ( $args['labels'] ) : ?><span class="ce-action-label"><?php esc_html_e( 'Add to calendar', 'wp-club-events-simple' ); ?></span><?php endif; ?>
            </a>
            <?php endif; ?>
            <?php if ( $args['share'] ) : ?>
            <button type="button" class="ce-action-btn ce-action-share"
                    data-share-url="<?php echo esc_attr( $url ); ?>"
                    data-share-title="<?php echo esc_attr( $title ); ?>"
                    title="<?php esc_attr_e( 'Share', 'wp-club-events-simple' ); ?>"
                    aria-label="<?php esc_attr_e( 'Share', 'wp-club-events-simple' ); ?>"
                    onclick="event.preventDefault();<?php echo esc_attr( $stop ); ?>">
                <?php echo $share_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed inline SVG icon. ?>
                <?php if ( $args['labels'] ) : ?><span class="ce-action-label"><?php esc_html_e( 'Share', 'wp-club-events-simple' ); ?></span><?php endif; ?>
            </button>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    public function share( $atts = [] ) {
        $atts = is_array( $atts ) ? $atts : [];
        $atts = shortcode_atts( [
            'url'    => '',
            'title'  => '',
            'ics'    => '',
            'labels' => 'true',
        ], $atts, 'club_events_share' );

        $url   = $atts['url']   ?: ( is_singular() ? get_permalink() : home_url( add_query_arg( [] ) ) );
        $title = $atts['title'] ?: ( is_singular() ? get_the_title() : get_bloginfo( 'name' ) );
        $ics   = $atts['ics'];
        if ( ! $ics && is_singular( 'club_event' ) && class_exists( 'CE_ICS_Export' ) ) {
            $ics = CE_ICS_Export::get_single_url( get_the_ID() );
        }

        return self::event_actions( $url, $title, $ics, [
            'labels' => 'false' !== $atts['labels'],
        ] );
    }

    /**
     * [club_events] — the events hub / "Anlässe" page. A search box, a view
     * switcher (list / tiles / timeline / calendar), and a Subscribe (ICS)
     * button. All views are rendered once and switched client-side; the search
     * and filter bar apply across views. Astra-aligned via the --ce-* tokens.
     */
    public function hub( $atts = [], $content = '' ) {
        $atts = is_array( $atts ) ? $atts : [];
        $atts = shortcode_atts( [
            'category'        => '',
            'event_type'      => '',
            'filter_by'       => 'category',
            'limit'           => 60,
            'views'           => 'tiles,list,timeline,calendar',
            'default'         => '',
            'show_search'     => true,
            'show_filter'     => true,
            'show_subscribe'  => true,
            'show_past'       => false,
            'columns'         => 3,
            'heading_level'   => 3,
        ], $atts, 'club_events' );

        $allowed = [ 'tiles', 'list', 'timeline', 'calendar' ];
        $views   = array_values( array_intersect(
            array_map( 'trim', explode( ',', $atts['views'] ) ),
            $allowed
        ) );
        if ( empty( $views ) ) {
            $views = [ 'tiles' ];
        }
        $default_view = in_array( $atts['default'], $views, true ) ? $atts['default'] : $views[0];
        $cols         = max( 1, min( 4, (int) $atts['columns'] ) );

        // Query the events that feed the tiles / list / timeline views.
        $query_args = [ 'posts_per_page' => self::limit( $atts['limit'], 60 ) ];
        if ( ! $atts['show_past'] ) {
            $query_args['upcoming'] = true;
        }
        if ( $atts['event_type'] ) {
            $query_args['event_type'] = array_map( 'trim', explode( ',', sanitize_text_field( $atts['event_type'] ) ) );
        }
        if ( $atts['category'] ) {
            $query_args['tax_query'] = [ [
                'taxonomy' => 'event_category',
                'field'    => 'slug',
                'terms'    => array_map( 'trim', explode( ',', sanitize_text_field( $atts['category'] ) ) ),
            ] ];
        }
        $posts  = CE_CPT::get_events( $query_args );
        $events = array_map( fn( $p ) => CE_CPT::format_event( $p->ID ), $posts );

        $ics_url         = class_exists( 'CE_ICS_Export' ) ? CE_ICS_Export::get_feed_url() : '';
        $filter_taxonomy = ( 'event_type' === $atts['filter_by'] ) ? 'event_type' : 'event_category';
        $filter_terms    = get_terms( [ 'taxonomy' => $filter_taxonomy, 'hide_empty' => true ] );

        $view_meta = [
            'tiles'    => [ 'label' => __( 'Tiles', 'wp-club-events-simple' ),    'icon' => '<svg viewBox="0 0 20 20" width="18" height="18" fill="none"><rect x="2.5" y="2.5" width="6" height="6" rx="1.4" stroke="currentColor" stroke-width="1.5"/><rect x="11.5" y="2.5" width="6" height="6" rx="1.4" stroke="currentColor" stroke-width="1.5"/><rect x="2.5" y="11.5" width="6" height="6" rx="1.4" stroke="currentColor" stroke-width="1.5"/><rect x="11.5" y="11.5" width="6" height="6" rx="1.4" stroke="currentColor" stroke-width="1.5"/></svg>' ],
            'list'     => [ 'label' => __( 'List', 'wp-club-events-simple' ),     'icon' => '<svg viewBox="0 0 20 20" width="18" height="18" fill="none"><path d="M6 5h11M6 10h11M6 15h11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="3" cy="5" r="1" fill="currentColor"/><circle cx="3" cy="10" r="1" fill="currentColor"/><circle cx="3" cy="15" r="1" fill="currentColor"/></svg>' ],
            'timeline' => [ 'label' => __( 'Timeline', 'wp-club-events-simple' ), 'icon' => '<svg viewBox="0 0 20 20" width="18" height="18" fill="none"><path d="M10 3v14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="10" cy="6" r="2" fill="currentColor"/><circle cx="10" cy="14" r="2" fill="currentColor"/><path d="M12 6h4M4 14h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>' ],
            'calendar' => [ 'label' => __( 'Calendar', 'wp-club-events-simple' ), 'icon' => '<svg viewBox="0 0 20 20" width="18" height="18" fill="none"><rect x="3" y="4" width="14" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M3 8h14M7 2v3M13 2v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>' ],
        ];

        ob_start();
        ?>
        <div class="ce-hub" data-ce-component="hub" data-default-view="<?php echo esc_attr( $default_view ); ?>">

            <div class="ce-hub-toolbar">
                <?php if ( self::truthy( $atts['show_search'] ) ) : ?>
                <?php echo self::search_box( '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by an escaping helper. ?>
                <?php endif; ?>

                <div class="ce-hub-tools">
                    <?php if ( count( $views ) > 1 ) : ?>
                    <div class="ce-view-switch" role="tablist" aria-label="<?php esc_attr_e( 'View', 'wp-club-events-simple' ); ?>">
                        <?php foreach ( $views as $v ) : ?>
                        <button type="button" class="ce-view-switch-btn<?php echo $v === $default_view ? ' active' : ''; ?>"
                                data-view="<?php echo esc_attr( $v ); ?>" role="tab"
                                aria-selected="<?php echo $v === $default_view ? 'true' : 'false'; ?>"
                                title="<?php echo esc_attr( $view_meta[ $v ]['label'] ); ?>"
                                aria-label="<?php echo esc_attr( $view_meta[ $v ]['label'] ); ?>">
                            <?php echo $view_meta[ $v ]['icon']; // phpcs:ignore ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php if ( ! empty( $atts['show_subscribe'] ) && $ics_url ) : ?>
                    <a href="<?php echo esc_url( $ics_url ); ?>" class="ce-btn ce-btn-outline ce-hub-subscribe">
                        <svg viewBox="0 0 20 20" width="16" height="16" fill="none"><rect x="3" y="4" width="14" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M3 8h14M7 2v3M13 2v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M10 14v-3M8.5 12.5h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        <?php esc_html_e( 'Subscribe (ICS)', 'wp-club-events-simple' ); ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ( ! empty( $atts['show_filter'] ) && ! is_wp_error( $filter_terms ) && count( $filter_terms ) > 1 ) : ?>
            <div class="ce-filter-bar ce-hub-filter">
                <button type="button" class="ce-filter-btn active" data-category=""><?php esc_html_e( 'All', 'wp-club-events-simple' ); ?></button>
                <?php foreach ( $filter_terms as $term ) : ?>
                <button type="button" class="ce-filter-btn" data-category="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="ce-hub-views">
                <?php foreach ( $views as $v ) : ?>
                <div class="ce-hub-view ce-hub-view--<?php echo esc_attr( $v ); ?>" data-view="<?php echo esc_attr( $v ); ?>" <?php echo $v === $default_view ? '' : 'hidden'; ?>>
                    <?php
                    if ( 'tiles' === $v ) {
                        echo '<div class="ce-tiles" style="--ce-tile-cols:' . esc_attr( $cols ) . '">';
                        foreach ( $events as $event ) {
                            echo self::render_tile_card( $event, [ // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by an escaping renderer.
                                'show_image'    => true,
                                'show_excerpt'  => false,
                                'show_time'     => true,
                                'show_location' => true,
                                'show_types'    => true,
                                'show_ics'      => true,
                                'show_share'    => true,
                            ] );
                        }
                        echo '</div>';
                    } elseif ( 'list' === $v ) {
                        echo self::render_hub_list( $events ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by an escaping renderer.
                    } elseif ( 'timeline' === $v ) {
                        echo self::render_timeline( $events, [ 'layout' => 'center', 'filter_by' => $atts['filter_by'], 'heading_level' => $atts['heading_level'] ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by an escaping renderer.
                    } elseif ( 'calendar' === $v ) {
                        echo do_shortcode( '[club_events_overview show_filter="false"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped by its renderer.
                    }
                    ?>
                </div>
                <?php endforeach; ?>
            </div>

            <p class="ce-hub-empty" hidden><?php esc_html_e( 'No events match your search.', 'wp-club-events-simple' ); ?></p>
        </div>
        <?php
        return ob_get_clean();
    }

    /** Compact list rows for the hub, each filterable via data-search/category. */
    public static function render_hub_list( $events ) {
        if ( empty( $events ) ) {
            return '<p class="ce-empty">' . esc_html__( 'No upcoming events.', 'wp-club-events-simple' ) . '</p>';
        }
        ob_start();
        echo '<ul class="ce-hub-list">';
        foreach ( $events as $ev ) {
            $ts       = $ev['start'] ? strtotime( $ev['start'] ) : null;
            $day      = $ts ? date_i18n( 'd', $ts ) : '';
            $mon      = $ts ? date_i18n( 'M', $ts ) : '';
            $time     = ( $ts && ! $ev['allDay'] ) ? date_i18n( get_option( 'time_format' ), $ts ) : '';
            $search   = strtolower( $ev['title'] . ' ' . $ev['location'] . ' ' . implode( ' ', array_column( $ev['types'], 'name' ) ) . ' ' . implode( ' ', array_column( $ev['categories'], 'name' ) ) );
            $cats     = trim( implode( ' ', array_column( $ev['categories'], 'slug' ) ) . ' ' . implode( ' ', array_column( $ev['types'], 'slug' ) ) );
            ?>
            <li class="ce-hub-list-item" data-search="<?php echo esc_attr( $search ); ?>" data-category="<?php echo esc_attr( $cats ); ?>" style="--ce-color:<?php echo esc_attr( $ev['color'] ); ?>">
                <span class="ce-hub-list-date">
                    <span class="ce-hub-list-day"><?php echo esc_html( $day ); ?></span>
                    <span class="ce-hub-list-mon"><?php echo esc_html( $mon ); ?></span>
                </span>
                <span class="ce-hub-list-body">
                    <a href="<?php echo esc_url( $ev['url'] ); ?>" class="ce-hub-list-title"><?php echo esc_html( $ev['title'] ); ?></a>
                    <span class="ce-hub-list-meta">
                        <?php if ( $time ) : ?><span><?php echo esc_html( $time ); ?></span><?php endif; ?>
                        <?php if ( $ev['location'] ) : ?><span><?php echo esc_html( $ev['location'] ); ?></span><?php endif; ?>
                        <?php foreach ( $ev['types'] as $type ) : ?>
                        <span class="ce-type-badge" style="--ce-color:<?php echo esc_attr( $type['color'] ); ?>"><?php echo esc_html( $type['name'] ); ?></span>
                        <?php endforeach; ?>
                    </span>
                </span>
                <span class="ce-hub-list-actions">
                    <?php echo self::event_actions( $ev['url'], $ev['title'], $ev['ics'], [ 'labels' => false, 'class' => 'ce-actions--compact' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by an escaping renderer. ?>
                </span>
            </li>
            <?php
        }
        echo '</ul>';
        return ob_get_clean();
    }

    /**
     * Render timeline items from an events array. Supports layout="center" for
     * a central line with cards alternating left/right. Used by the hub and by
     * [club_events_timeline].
     */
    /**
     * A heading tag for a level, clamped to h2–h6. Lets a page place the
     * timeline under its own heading structure (e.g. heading_level="2"
     * directly below the page title) without skipping levels.
     */
    /**
     * Filter chips for a listing.
     *
     * The primary row follows `filter_by` (categories by default). A second row
     * for the event groups (event_type, e.g. sections or teams) appears on its
     * own when the listing is not already limited to one group and the shown
     * events belong to more than one group. Only terms that occur in the shown
     * events become chips, so there are never empty results to click into.
     *
     * @param array $atts   Shortcode attributes (show_filter, filter_by, event_type).
     * @param array $events Formatted events (CE_CPT::format_event()).
     */
    private static function filter_bars( array $atts, array $events ): string {
        $show_filter = self::truthy( $atts['show_filter'] ?? false );
        $show_search = self::truthy( $atts['show_search'] ?? false );
        if ( ! $show_filter && ! $show_search ) {
            return '';
        }
        $search_html = $show_search ? self::search_box( 'ce-filter-search' ) : '';
        if ( ! $show_filter ) {
            return $search_html . '<p class="ce-empty ce-filter-empty" hidden>' . esc_html__( 'No events match this selection.', 'wp-club-events-simple' ) . '</p>';
        }
        $rows = 'event_type' === ( $atts['filter_by'] ?? '' ) ? [ 'type' ] : [ 'category' ];
        if ( 'category' === $rows[0] && empty( $atts['event_type'] ) ) {
            $rows[] = 'type';
        }

        $bars = [];
        foreach ( $rows as $key ) {
            $field    = 'type' === $key ? 'types' : 'categories';
            $taxonomy = 'type' === $key ? 'event_type' : 'event_category';
            $terms    = [];
            foreach ( $events as $event ) {
                foreach ( $event[ $field ] ?? [] as $term ) {
                    $terms[ $term['slug'] ] = $term['name'];
                }
            }
            if ( count( $terms ) < 2 ) {
                continue;
            }
            natcasesort( $terms );
            $bars[ $key ] = [ $taxonomy, $terms ];
        }
        if ( ! $bars && ! $search_html ) {
            return '';
        }

        $labelled = count( $bars ) > 1;
        $panel_id = wp_unique_id( 'ce-filter-panel-' );
        // On phones the script folds the chips behind this button (see
        // .ce-filter-collapsible); without the script they simply stay open.
        $toggle = $bars ? '<button type="button" class="ce-filter-toggle" aria-expanded="false" aria-controls="' . esc_attr( $panel_id ) . '">'
            . '<svg viewBox="0 0 20 20" width="16" height="16" fill="none" aria-hidden="true"><path d="M3 5h14M6 10h8M8.5 15h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>'
            . '<span>' . esc_html__( 'Filter', 'wp-club-events-simple' ) . '</span>'
            . '<span class="ce-filter-count" hidden></span>'
            . '</button>' : '';
        // .ce-filter-side holds search and chips together, so a wide
        // timeline can place them in a sticky column beside the list.
        $html = '<div class="ce-filter-side"><div class="ce-filter-head">' . $search_html . $toggle . '</div>'
            . ( $bars ? '<div class="ce-filter-panel" id="' . esc_attr( $panel_id ) . '">' : '' )
            . ( $labelled ? '<div class="ce-filters">' : '' );
        foreach ( $bars as $key => list( $taxonomy, $terms ) ) {
            $tax   = get_taxonomy( $taxonomy );
            $label = $tax ? $tax->labels->singular_name : '';
            $html .= '<div class="ce-filter-bar" data-filter-key="' . esc_attr( $key ) . '" role="group" aria-label="' . esc_attr( $label ) . '">';
            if ( $labelled && $label ) {
                $html .= '<span class="ce-filter-label">' . esc_html( $label ) . '</span>';
            }
            $html .= '<button type="button" class="ce-filter-btn active" data-category="" aria-pressed="true">' . esc_html__( 'All', 'wp-club-events-simple' ) . '</button>';
            foreach ( $terms as $slug => $name ) {
                $html .= '<button type="button" class="ce-filter-btn" data-category="' . esc_attr( $slug ) . '" aria-pressed="false">' . esc_html( $name ) . '</button>';
            }
            $html .= '</div>';
        }
        $html .= ( $labelled ? '</div>' : '' ) . ( $bars ? '</div>' : '' ) . '</div>';
        $html .= '<p class="ce-empty ce-filter-empty" hidden>' . esc_html__( 'No events match this selection.', 'wp-club-events-simple' ) . '</p>';
        return $html;
    }

    /**
     * Data attributes the filter chips match against: category and group slugs.
     */
    private static function filter_data( array $event ): string {
        return ' data-category="' . esc_attr( implode( ' ', array_column( $event['categories'] ?? [], 'slug' ) ) ) . '"'
            . ' data-type="' . esc_attr( implode( ' ', array_column( $event['types'] ?? [], 'slug' ) ) ) . '"'
            . ' data-search="' . esc_attr( self::search_text( $event ) ) . '"';
    }

    /**
     * Lower-case text the search box matches: title, location, groups and
     * categories.
     */
    private static function search_text( array $event ): string {
        $text = ( $event['title'] ?? '' ) . ' ' . ( $event['location'] ?? '' ) . ' '
            . implode( ' ', array_column( $event['types'] ?? [], 'name' ) ) . ' '
            . implode( ' ', array_column( $event['categories'] ?? [], 'name' ) );
        return function_exists( 'mb_strtolower' ) ? mb_strtolower( $text ) : strtolower( $text );
    }

    /** The search box shared by the hub and the filterable views. */
    private static function search_box( string $class ): string {
        return '<div class="ce-hub-search ' . esc_attr( $class ) . '">'
            . '<svg viewBox="0 0 20 20" width="16" height="16" fill="none" aria-hidden="true"><circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.6"/><path d="M14 14l4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>'
            . '<input type="search" class="ce-hub-search-input" placeholder="' . esc_attr__( 'Search events…', 'wp-club-events-simple' ) . '" aria-label="' . esc_attr__( 'Search events', 'wp-club-events-simple' ) . '">'
            . '</div>';
    }

    /** Shortcode booleans arrive as strings; "false", "0", "no" and "" are off. */
    private static function truthy( $value ): bool {
        if ( is_bool( $value ) ) {
            return $value;
        }
        return ! in_array( strtolower( trim( (string) $value ) ), [ '', 'false', '0', 'no', 'off' ], true );
    }

    /** Year from ?ce_year=, kept within 100 years of today. */
    private static function view_year(): int {
        $now = (int) current_time( 'Y' );
        if ( ! isset( $_GET['ce_year'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only view parameter, nothing is changed.
            return $now;
        }
        return max( $now - 100, min( $now + 100, (int) $_GET['ce_year'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only view parameter, nothing is changed.
    }

    /** Number of events a view may load: 1 to 200. */
    private static function limit( $value, int $default ): int {
        $n = (int) $value;
        return $n < 1 ? $default : min( 200, $n );
    }

    public static function heading_tag( $level ) {
        return 'h' . max( 2, min( 6, (int) $level ) );
    }

    public static function render_timeline( $events, $o = [] ) {
        $o = wp_parse_args( $o, [ 'layout' => 'default', 'filter_by' => 'category', 'heading_level' => 3 ] );
        $h_month = self::heading_tag( $o['heading_level'] );
        $h_title = self::heading_tag( (int) $o['heading_level'] + 1 );
        if ( empty( $events ) ) {
            return '<p class="ce-empty">' . esc_html__( 'No upcoming events.', 'wp-club-events-simple' ) . '</p>';
        }
        $center = 'center' === $o['layout'];

        ob_start();
        echo '<div class="ce-timeline' . ( $center ? ' ce-timeline--center' : '' ) . '">';
        $current_month = '';
        foreach ( $events as $event ) {
            $month = $event['start'] ? date_i18n( 'F Y', strtotime( $event['start'] ) ) : '';
            if ( $month !== $current_month ) {
                if ( $current_month ) {
                    echo '</div>';
                }
                $current_month = $month;
                echo '<div class="ce-month-group" data-month="' . esc_attr( $month ) . '">';
                echo '<' . $h_month . ' class="ce-month-label">' . esc_html( $month ) . '</' . $h_month . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag from heading_tag() whitelist.
            }

            $filter_slugs = ( 'event_type' === $o['filter_by'] )
                ? implode( ' ', array_column( $event['types'], 'slug' ) )
                : implode( ' ', array_column( $event['categories'], 'slug' ) );
            $all_slugs = trim( implode( ' ', array_column( $event['categories'], 'slug' ) ) . ' ' . implode( ' ', array_column( $event['types'], 'slug' ) ) );
            $search    = strtolower( $event['title'] . ' ' . $event['location'] . ' ' . implode( ' ', array_column( $event['types'], 'name' ) ) . ' ' . implode( ' ', array_column( $event['categories'], 'name' ) ) );
            $ts        = $event['start'] ? strtotime( $event['start'] ) : null;
            $time      = ( $ts && ! $event['allDay'] ) ? date_i18n( get_option( 'time_format' ), $ts ) : '';
            ?>
            <div class="ce-timeline-item" data-category="<?php echo esc_attr( $center ? $all_slugs : $filter_slugs ); ?>" data-search="<?php echo esc_attr( $search ); ?>" style="--ce-color: <?php echo esc_attr( $event['color'] ); ?>">
                <div class="ce-timeline-dot"></div>
                <div class="ce-timeline-content">
                    <div class="ce-timeline-date">
                        <?php if ( $ts ) : ?>
                        <span class="ce-day"><?php echo esc_html( date_i18n( 'd', $ts ) ); ?></span>
                        <span class="ce-weekday"><?php echo esc_html( date_i18n( 'D', $ts ) ); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="ce-timeline-body">
                        <<?php echo $h_title; ?> class="ce-event-title"><a href="<?php echo esc_url( $event['url'] ); ?>"><?php echo esc_html( $event['title'] ); ?></a></<?php echo $h_title; ?>><?php // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag from heading_tag() whitelist. ?>
                        <div class="ce-event-meta">
                            <?php if ( $time ) : ?>
                            <span class="ce-meta-item ce-meta-time">
                                <svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="7" stroke="currentColor" fill="none"/><path d="M8 4v4l3 2" stroke="currentColor" stroke-linecap="round"/></svg>
                                <?php echo esc_html( $time ); ?>
                            </span>
                            <?php endif; ?>
                            <?php if ( $event['location'] ) : ?>
                            <span class="ce-meta-item ce-meta-location">
                                <svg viewBox="0 0 16 16"><path d="M8 1a5 5 0 0 1 5 5c0 4-5 9-5 9S3 10 3 6a5 5 0 0 1 5-5z" stroke="currentColor" fill="none"/><circle cx="8" cy="6" r="1.5" fill="currentColor"/></svg>
                                <?php echo esc_html( $event['location'] ); ?>
                            </span>
                            <?php endif; ?>
                            <?php foreach ( $event['types'] as $type ) : ?>
                            <span class="ce-meta-item ce-type-badge" style="--ce-color:<?php echo esc_attr( $type['color'] ); ?>"><?php echo esc_html( $type['name'] ); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php if ( $event['excerpt'] ) : ?>
                        <p class="ce-event-excerpt"><?php echo esc_html( $event['excerpt'] ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php
        }
        if ( $current_month ) {
            echo '</div>';
        }
        echo '</div>';
        return ob_get_clean();
    }

    /**
     * [club_events_subscribe] — e-mail subscription form.
     *
     * Attributes: show_heading (default true) hides the form's own title and
     * text when the page already has a heading; title / description replace
     * the default texts. show_categories / show_groups (default true) offer
     * the event categories and the groups (event types) to choose from; the
     * choice is folded away so the form stays short for most visitors.
     * Fields and the button use the theme's form and button styles.
     */
    public function subscribe_form( $atts = [] ) {
        if ( get_option( 'ce_subscription_enabled', '1' ) !== '1' ) {
            return '';
        }

        $atts = shortcode_atts( [
            'show_heading'    => true,
            'title'           => '',
            'description'     => '',
            'show_categories' => true,
            'show_groups'     => true,
        ], (array) $atts, 'club_events_subscribe' );
        $show_heading = filter_var( $atts['show_heading'], FILTER_VALIDATE_BOOLEAN );
        $title        = '' !== trim( (string) $atts['title'] ) ? $atts['title'] : __( 'Stay Updated', 'wp-club-events-simple' );
        $description  = '' !== trim( (string) $atts['description'] ) ? $atts['description'] : __( 'Subscribe to receive email notifications when new events are posted.', 'wp-club-events-simple' );

        if ( isset( $_GET['ce_subscribed'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only view parameter, nothing is changed.
            return '<div class="ce-subscribe-success" role="status"><p>' . esc_html__( 'You are now subscribed to event updates!', 'wp-club-events-simple' ) . '</p></div>';
        }
        if ( isset( $_GET['ce_unsubscribed'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only view parameter, nothing is changed.
            return '<div class="ce-subscribe-success" role="status"><p>' . esc_html__( 'You have been unsubscribed.', 'wp-club-events-simple' ) . '</p></div>';
        }

        $filters = [];
        if ( filter_var( $atts['show_groups'], FILTER_VALIDATE_BOOLEAN ) ) {
            $filters['types'] = [ 'event_type', __( 'Groups', 'wp-club-events-simple' ) ];
        }
        if ( filter_var( $atts['show_categories'], FILTER_VALIDATE_BOOLEAN ) ) {
            $filters['categories'] = [ 'event_category', __( 'Categories', 'wp-club-events-simple' ) ];
        }
        foreach ( $filters as $field => $filter ) {
            $terms = get_terms( [ 'taxonomy' => $filter[0], 'hide_empty' => false ] );
            if ( is_wp_error( $terms ) || count( $terms ) < 2 ) {
                unset( $filters[ $field ] );
            } else {
                $filters[ $field ][] = $terms;
            }
        }

        ob_start();
        ?>
        <div class="ce-subscribe-wrap">
            <form class="ce-subscribe-form<?php echo get_option( 'ce_subscribe_plain_choices', '0' ) === '1' ? ' ce-subscribe-form--plain' : ''; ?>" id="ce-subscribe-form">
                <?php wp_nonce_field( 'ce_subscribe_nonce', 'ce_subscribe_nonce_field' ); ?>
                <div class="ce-hp" aria-hidden="true">
                    <label for="ce-sub-website">Website</label>
                    <input type="text" id="ce-sub-website" name="ce_website" tabindex="-1" autocomplete="off">
                </div>
                <?php if ( $show_heading ) : ?>
                <h3 class="ce-subscribe-title"><?php echo esc_html( $title ); ?></h3>
                <p class="ce-subscribe-desc"><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>

                <div class="ce-form-grid">
                    <div class="ce-form-row">
                        <label for="ce-sub-name"><?php esc_html_e( 'Your Name', 'wp-club-events-simple' ); ?></label>
                        <input type="text" id="ce-sub-name" name="name" maxlength="100" placeholder="<?php esc_attr_e( 'Optional', 'wp-club-events-simple' ); ?>" autocomplete="name">
                    </div>

                    <div class="ce-form-row">
                        <label for="ce-sub-email"><?php esc_html_e( 'Email Address', 'wp-club-events-simple' ); ?> <span class="required" aria-hidden="true">*</span></label>
                        <input type="email" id="ce-sub-email" name="email" required aria-required="true" maxlength="190" autocomplete="email" inputmode="email" placeholder="<?php esc_attr_e( 'you@example.com', 'wp-club-events-simple' ); ?>">
                    </div>
                </div>

                <?php if ( $filters ) : ?>
                <details class="ce-subscribe-choice">
                <summary><?php esc_html_e( 'Only certain groups or categories (optional)', 'wp-club-events-simple' ); ?></summary>
                <?php endif; ?>
                <?php foreach ( $filters as $field => $filter ) : ?>
                <fieldset class="ce-form-row ce-cat-fieldset ce-filter-<?php echo esc_attr( $field ); ?>">
                    <legend><?php echo esc_html( $filter[1] ); ?></legend>
                    <div class="ce-cat-checkboxes">
                        <?php foreach ( $filter[2] as $term ) : ?>
                        <label class="ce-checkbox-label">
                            <input type="checkbox" name="<?php echo esc_attr( $field ); ?>[]" value="<?php echo esc_attr( $term->slug ); ?>">
                            <span><?php echo esc_html( $term->name ); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <?php endforeach; ?>
                <?php if ( $filters ) : ?>
                <p class="ce-form-hint"><?php esc_html_e( 'Without a selection you receive all events.', 'wp-club-events-simple' ); ?></p>
                </details>
                <?php endif; ?>

                <div class="ce-form-row ce-form-actions">
                    <button type="submit" class="ce-btn ce-btn-primary ce-btn-full" id="ce-subscribe-btn">
                        <?php esc_html_e( 'Subscribe', 'wp-club-events-simple' ); ?>
                    </button>
                    <p class="ce-form-hint"><?php esc_html_e( 'You can unsubscribe at any time with the link in every e-mail.', 'wp-club-events-simple' ); ?></p>
                </div>

                <div id="ce-subscribe-msg" class="ce-form-msg" role="status" aria-live="polite" hidden></div>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }
}
