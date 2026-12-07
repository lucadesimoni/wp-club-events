<?php
defined( 'ABSPATH' ) || exit;

class CE_Elementor {

    public function __construct() {
        add_action( 'elementor/widgets/register', CE_Safe::action( 'elementor/widgets/register', [ $this, 'register_widgets' ] ) );
        add_action( 'elementor/elements/categories_registered', CE_Safe::action( 'elementor/elements/categories_registered', [ $this, 'register_categories' ] ) );
        add_action( 'elementor/frontend/after_enqueue_styles', CE_Safe::action( 'elementor/frontend/after_enqueue_styles', [ $this, 'frontend_styles' ] ) );
    }

    public function register_categories( $elements_manager ) {
        $elements_manager->add_category( 'club-events', [
            'title' => __( 'Club Events', 'wp-club-events-simple' ),
            'icon'  => 'eicon-calendar',
        ] );
    }

    public function register_widgets( $widgets_manager ) {
        $widgets_manager->register( new CE_Elementor_Hub() );
        $widgets_manager->register( new CE_Elementor_Tiles() );
        $widgets_manager->register( new CE_Elementor_Timeline() );
        $widgets_manager->register( new CE_Elementor_Overview() );
        $widgets_manager->register( new CE_Elementor_Cards() );
        $widgets_manager->register( new CE_Elementor_List() );
        $widgets_manager->register( new CE_Elementor_Yearly() );
        $widgets_manager->register( new CE_Elementor_Share() );
        $widgets_manager->register( new CE_Elementor_Subscribe() );
        $widgets_manager->register( new CE_Elementor_Submit() );
        $widgets_manager->register( new CE_Elementor_MyEvents() );
    }

    public function frontend_styles() {
        wp_enqueue_style( 'club-events' );
        wp_enqueue_script( 'club-events' );
    }
}

/* ─── Shared helpers for widget controls ──────────────────────────────── */
trait CE_Elementor_Controls {

    protected function add_content_controls( array $opts = [] ) {
        $this->start_controls_section( 'section_content', [
            'label' => __( 'Content', 'wp-club-events-simple' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_taxonomy_controls();

        if ( ! empty( $opts['filter_by'] ) ) {
            $this->add_control( 'filter_by', [
                'label'   => __( 'Filter Bar Shows', 'wp-club-events-simple' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'category',
                'options' => [
                    'category'   => __( 'Categories', 'wp-club-events-simple' ),
                    'event_type' => __( 'Event Types', 'wp-club-events-simple' ),
                ],
            ] );
        }

        if ( ! empty( $opts['limit'] ) ) {
            $this->add_control( 'limit', [
                'label'   => __( 'Max Events', 'wp-club-events-simple' ),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => $opts['limit'],
                'min'     => 1,
                'max'     => 200,
            ] );
        }

        if ( ! empty( $opts['columns'] ) ) {
            $this->add_control( 'columns', [
                'label'   => __( 'Columns', 'wp-club-events-simple' ),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 3,
                'min'     => 1,
                'max'     => 4,
            ] );
        }

        if ( ! empty( $opts['show_past'] ) ) {
            $this->add_control( 'show_past', [
                'label'        => __( 'Show Past Events', 'wp-club-events-simple' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => '',
                'return_value' => 'yes',
            ] );
        }

        if ( ! empty( $opts['show_filter'] ) ) {
            $this->add_control( 'show_filter', [
                'label'        => __( 'Show Filter Bar', 'wp-club-events-simple' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'return_value' => 'yes',
            ] );
        }

        if ( ! empty( $opts['show_search'] ) ) {
            $this->add_switcher( 'show_search', __( 'Show Search Box', 'wp-club-events-simple' ) );
        }

        if ( ! empty( $opts['show_image'] ) ) {
            $this->add_control( 'show_image', [
                'label'        => __( 'Show Image', 'wp-club-events-simple' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'return_value' => 'yes',
            ] );
        }

        if ( ! empty( $opts['layout'] ) ) {
            $this->add_control( 'layout', [
                'label'   => __( 'Layout', 'wp-club-events-simple' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'default',
                'options' => [
                    'default' => __( 'Default (left rail)', 'wp-club-events-simple' ),
                    'center'  => __( 'Centred (alternating)', 'wp-club-events-simple' ),
                ],
            ] );
        }

        $this->end_controls_section();
    }

    /** Category and event type dropdowns, listing the site's terms. */
    protected function add_taxonomy_controls() {
        $this->add_control( 'category', [
            'label'       => __( 'Category', 'wp-club-events-simple' ),
            'type'        => \Elementor\Controls_Manager::SELECT,
            'default'     => '',
            'options'     => self::term_options( 'event_category' ),
            'description' => __( 'Show only events in this category.', 'wp-club-events-simple' ),
        ] );

        $this->add_control( 'event_type', [
            'label'       => __( 'Event Type', 'wp-club-events-simple' ),
            'type'        => \Elementor\Controls_Manager::SELECT,
            'default'     => '',
            'options'     => self::term_options( 'event_type' ),
            'description' => __( 'Show only events of this type.', 'wp-club-events-simple' ),
        ] );
    }

    protected static function term_options( string $taxonomy ): array {
        $options = [ '' => __( 'All', 'wp-club-events-simple' ) ];
        $terms   = get_terms( [ 'taxonomy' => $taxonomy, 'hide_empty' => false ] );
        if ( ! is_wp_error( $terms ) ) {
            foreach ( $terms as $term ) {
                $options[ $term->slug ] = $term->name;
            }
        }
        return $options;
    }

    /**
     * Style tab shared by every widget. Colours override the --ce-* tokens on
     * the widget wrapper, so one choice re-tints the whole component; left
     * empty, the widget follows the theme (Astra palette) like the blocks do.
     * Elementor's global colours and fonts can be picked in every control.
     */
    protected function add_style_controls() {
        $this->start_controls_section( 'section_style_colors', [
            'label' => __( 'Colours', 'wp-club-events-simple' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'accent_color', [
            'label'     => __( 'Accent', 'wp-club-events-simple' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}}' => CE_Style::accent_template( '{{VALUE}}' ) ],
        ] );

        $tokens = [
            'heading_color' => [ __( 'Titles', 'wp-club-events-simple' ), '--ce-heading-color' ],
            'text_color'    => [ __( 'Text', 'wp-club-events-simple' ), '--ce-text' ],
            'muted_color'   => [ __( 'Secondary text', 'wp-club-events-simple' ), '--ce-text-muted' ],
            'surface_color' => [ __( 'Card background', 'wp-club-events-simple' ), '--ce-white' ],
            'subtle_color'  => [ __( 'Subtle background', 'wp-club-events-simple' ), '--ce-bg' ],
            'border_color'  => [ __( 'Borders', 'wp-club-events-simple' ), '--ce-border' ],
        ];
        foreach ( $tokens as $id => $token ) {
            $this->add_control( $id, [
                'label'     => $token[0],
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}}' => $token[1] . ': {{VALUE}};' ],
            ] );
        }

        $this->end_controls_section();

        $this->start_controls_section( 'section_style_shape', [
            'label' => __( 'Shape', 'wp-club-events-simple' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'card_radius', [
            'label'      => __( 'Card corner radius', 'wp-club-events-simple' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'selectors'  => [ '{{WRAPPER}}' => '--ce-radius: {{SIZE}}{{UNIT}}; --ce-radius-sm: calc({{SIZE}}{{UNIT}} * .6);' ],
        ] );

        $this->add_responsive_control( 'button_radius', [
            'label'      => __( 'Button corner radius', 'wp-club-events-simple' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
            'selectors'  => [
                '{{WRAPPER}}' => '--ce-btn-radius: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .ce-btn, {{WRAPPER}} .ce-filter-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
            ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_style_typography', [
            'label' => __( 'Typography', 'wp-club-events-simple' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'title_typography',
            'label'    => __( 'Titles', 'wp-club-events-simple' ),
            'selector' => '{{WRAPPER}} .ce-event-title, {{WRAPPER}} .ce-card-title, {{WRAPPER}} .ce-tile-card-title, '
                . '{{WRAPPER}} .ce-list-title, {{WRAPPER}} .ce-upcoming-title, {{WRAPPER}} .ce-yearly-event-title, '
                . '{{WRAPPER}} .ce-subscribe-title, {{WRAPPER}} .ce-cal-title',
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'text_typography',
            'label'    => __( 'Text', 'wp-club-events-simple' ),
            'selector' => '{{WRAPPER}}',
        ] );

        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
            'name'     => 'button_typography',
            'label'    => __( 'Buttons', 'wp-club-events-simple' ),
            'selector' => '{{WRAPPER}} .ce-btn, {{WRAPPER}} .ce-filter-btn',
        ] );

        $this->end_controls_section();
    }

    public function get_style_depends(): array  { return [ 'club-events' ]; }
    public function get_script_depends(): array { return [ 'club-events' ]; }

    /** A SWITCHER that maps to a shortcode boolean, defaulting to off. */
    protected function add_switcher( string $id, string $label, string $default = '' ) {
        $this->add_control( $id, [
            'label'        => $label,
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'default'      => $default,
            'return_value' => 'yes',
        ] );
    }

    /**
     * Build and run the shortcode behind a widget.
     *
     * Every `show_*` control is a SWITCHER, so its value is either 'yes' or ''
     * — both are forwarded explicitly as 1/0 so an unchecked switch actually
     * overrides a shortcode default of true. Remaining empty values are
     * dropped so the shortcode's own default applies.
     *
     * `$keys` entries are control IDs; use `'shortcode_att' => 'control_id'`
     * when the two names differ.
     */
    protected function build_shortcode( string $tag, array $keys ): string {
        $s    = $this->get_settings_for_display();
        $atts = '';
        foreach ( $keys as $att => $key ) {
            if ( is_int( $att ) ) {
                $att = $key;
            }
            $val = $s[ $key ] ?? '';
            if ( 0 === strpos( $att, 'show_' ) ) {
                $val = ( 'yes' === $val ) ? '1' : '0';
            }
            if ( '' === $val || null === $val ) {
                continue;
            }
            // Shortcode attributes are parsed from a raw string, so a quote in
            // a user-supplied value would terminate the attribute early.
            $atts .= ' ' . $att . '="' . str_replace( [ '"', ']', '[' ], '', (string) $val ) . '"';
        }
        return do_shortcode( '[' . $tag . $atts . ']' );
    }
}

/* ═══════════════════════════════════════════════════════════════════════ */
/*  Widget: Events Timeline                                              */
/* ═══════════════════════════════════════════════════════════════════════ */
class CE_Elementor_Timeline extends \Elementor\Widget_Base {
    use CE_Elementor_Controls;

    public function get_name()       { return 'club-events-timeline'; }
    public function get_title()      { return __( 'Events Timeline', 'wp-club-events-simple' ); }
    public function get_icon()       { return 'eicon-time-line'; }
    public function get_categories() { return [ 'club-events' ]; }
    public function get_keywords()   { return [ 'events', 'timeline', 'calendar', 'club' ]; }

    protected function register_controls() {
        $this->add_content_controls( [
            'filter_by'   => true,
            'limit'       => 20,
            'show_past'   => true,
            'show_filter' => true,
            'show_search' => true,
            'layout'      => true,
        ] );

        $this->add_style_controls();
    }

    protected function render() {
        echo $this->build_shortcode( 'club_events_timeline', [ // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped by its renderer.
            'category', 'event_type', 'filter_by', 'limit', 'show_past', 'show_filter', 'show_search', 'layout',
        ] );
    }
}

/* ═══════════════════════════════════════════════════════════════════════ */
/*  Widget: Events Hub                                                   */
/* ═══════════════════════════════════════════════════════════════════════ */
class CE_Elementor_Hub extends \Elementor\Widget_Base {
    use CE_Elementor_Controls;

    public function get_name()       { return 'club-events-hub'; }
    public function get_title()      { return __( 'Events Hub', 'wp-club-events-simple' ); }
    public function get_icon()       { return 'eicon-gallery-grid'; }
    public function get_categories() { return [ 'club-events' ]; }
    public function get_keywords()   { return [ 'events', 'hub', 'calendar', 'search', 'club' ]; }

    protected function register_controls() {
        $this->add_content_controls( [
            'filter_by'   => true,
            'limit'       => 60,
            'columns'     => true,
            'show_past'   => true,
            'show_filter' => true,
        ] );

        $this->start_controls_section( 'section_views', [
            'label' => __( 'Views', 'wp-club-events-simple' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'views', [
            'label'       => __( 'Enabled Views', 'wp-club-events-simple' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'tiles,list,timeline,calendar',
            'description' => __( 'Comma-separated, in order: tiles, list, timeline, calendar.', 'wp-club-events-simple' ),
        ] );

        $this->add_control( 'default_view', [
            'label'       => __( 'Default View', 'wp-club-events-simple' ),
            'type'        => \Elementor\Controls_Manager::SELECT,
            'default'     => '',
            'options'     => [
                ''         => __( 'First enabled view', 'wp-club-events-simple' ),
                'tiles'    => __( 'Tiles', 'wp-club-events-simple' ),
                'list'     => __( 'List', 'wp-club-events-simple' ),
                'timeline' => __( 'Timeline', 'wp-club-events-simple' ),
                'calendar' => __( 'Calendar', 'wp-club-events-simple' ),
            ],
        ] );

        $this->add_switcher( 'show_search', __( 'Show Search Box', 'wp-club-events-simple' ), 'yes' );
        $this->add_switcher( 'show_subscribe', __( 'Show Subscribe (ICS) Button', 'wp-club-events-simple' ), 'yes' );

        $this->end_controls_section();

        $this->add_style_controls();
    }

    protected function render() {
        echo $this->build_shortcode( 'club_events', [ // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped by its renderer.
            'category', 'event_type', 'filter_by', 'limit', 'columns',
            'show_past', 'show_filter', 'show_search', 'show_subscribe',
            'views',
            'default' => 'default_view',
        ] );
    }
}

/* ═══════════════════════════════════════════════════════════════════════ */
/*  Widget: Event Tiles                                                  */
/* ═══════════════════════════════════════════════════════════════════════ */
class CE_Elementor_Tiles extends \Elementor\Widget_Base {
    use CE_Elementor_Controls;

    public function get_name()       { return 'club-events-tiles'; }
    public function get_title()      { return __( 'Event Tiles', 'wp-club-events-simple' ); }
    public function get_icon()       { return 'eicon-gallery-masonry'; }
    public function get_categories() { return [ 'club-events' ]; }
    public function get_keywords()   { return [ 'events', 'tiles', 'cards', 'preview', 'club' ]; }

    protected function register_controls() {
        $this->add_content_controls( [
            'limit'      => 6,
            'columns'    => true,
            'show_image' => true,
        ] );

        $this->start_controls_section( 'section_tile_display', [
            'label' => __( 'Tile Display', 'wp-club-events-simple' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_switcher( 'show_excerpt',  __( 'Show Excerpt', 'wp-club-events-simple' ), 'yes' );
        $this->add_switcher( 'show_location', __( 'Show Location', 'wp-club-events-simple' ) );
        $this->add_switcher( 'show_time',     __( 'Show Time', 'wp-club-events-simple' ) );
        $this->add_switcher( 'show_types',    __( 'Show Event Type Badges', 'wp-club-events-simple' ) );
        $this->add_switcher( 'show_share',    __( 'Show Share Button', 'wp-club-events-simple' ) );
        $this->add_switcher( 'show_ics',      __( 'Show "Add to Calendar" Button', 'wp-club-events-simple' ) );
        $this->add_switcher( 'mobile_carousel', __( 'Swipe Carousel on Phones', 'wp-club-events-simple' ) );

        $this->add_control( 'cta', [
            'label'   => __( 'Call to Action Label', 'wp-club-events-simple' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '',
            'placeholder' => __( 'Read more', 'wp-club-events-simple' ),
        ] );

        $this->end_controls_section();

        $this->add_style_controls();
    }

    protected function render() {
        echo $this->build_shortcode( 'club_events_tiles', [ // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped by its renderer.
            'category', 'event_type', 'limit', 'columns', 'show_image',
            'show_excerpt', 'show_location', 'show_time', 'show_types',
            'show_share', 'show_ics', 'cta', 'mobile_carousel',
        ] );
    }
}

/* ═══════════════════════════════════════════════════════════════════════ */
/*  Widget: Events Calendar / Overview                                   */
/* ═══════════════════════════════════════════════════════════════════════ */
class CE_Elementor_Overview extends \Elementor\Widget_Base {
    use CE_Elementor_Controls;

    public function get_name()       { return 'club-events-overview'; }
    public function get_title()      { return __( 'Events Calendar', 'wp-club-events-simple' ); }
    public function get_icon()       { return 'eicon-calendar'; }
    public function get_categories() { return [ 'club-events' ]; }
    public function get_keywords()   { return [ 'events', 'calendar', 'overview', 'monthly' ]; }

    protected function register_controls() {
        $this->add_content_controls( [
            'filter_by'   => true,
            'show_filter' => true,
            'show_search' => true,
        ] );

        $this->add_style_controls();
    }

    protected function render() {
        echo $this->build_shortcode( 'club_events_overview', [ // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped by its renderer.
            'category', 'event_type', 'filter_by', 'show_filter', 'show_search',
        ] );
    }
}

/* ═══════════════════════════════════════════════════════════════════════ */
/*  Widget: Events Cards                                                 */
/* ═══════════════════════════════════════════════════════════════════════ */
class CE_Elementor_Cards extends \Elementor\Widget_Base {
    use CE_Elementor_Controls;

    public function get_name()       { return 'club-events-cards'; }
    public function get_title()      { return __( 'Events Cards', 'wp-club-events-simple' ); }
    public function get_icon()       { return 'eicon-posts-grid'; }
    public function get_categories() { return [ 'club-events' ]; }
    public function get_keywords()   { return [ 'events', 'cards', 'grid', 'club' ]; }

    protected function register_controls() {
        $this->add_content_controls( [
            'filter_by'   => true,
            'limit'       => 6,
            'columns'     => true,
            'show_past'   => true,
            'show_filter' => true,
            'show_search' => true,
            'show_image'  => true,
        ] );

        $this->add_style_controls();
    }

    protected function render() {
        echo $this->build_shortcode( 'club_events_cards', [ // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped by its renderer.
            'category', 'event_type', 'filter_by', 'limit', 'columns',
            'show_past', 'show_filter', 'show_search', 'show_image',
        ] );
    }
}

/* ═══════════════════════════════════════════════════════════════════════ */
/*  Widget: Events List                                                  */
/* ═══════════════════════════════════════════════════════════════════════ */
class CE_Elementor_List extends \Elementor\Widget_Base {
    use CE_Elementor_Controls;

    public function get_name()       { return 'club-events-list'; }
    public function get_title()      { return __( 'Events List', 'wp-club-events-simple' ); }
    public function get_icon()       { return 'eicon-editor-list-ul'; }
    public function get_categories() { return [ 'club-events' ]; }
    public function get_keywords()   { return [ 'events', 'list', 'upcoming', 'club' ]; }

    protected function register_controls() {
        $this->add_content_controls( [
            'limit'     => 5,
            'show_past' => true,
        ] );

        $this->add_style_controls();
    }

    protected function render() {
        echo $this->build_shortcode( 'club_events_list', [ // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped by its renderer.
            'category', 'event_type', 'limit', 'show_past',
        ] );
    }
}

/* ═══════════════════════════════════════════════════════════════════════ */
/*  Widget: Yearly Agenda                                                */
/* ═══════════════════════════════════════════════════════════════════════ */
class CE_Elementor_Yearly extends \Elementor\Widget_Base {
    use CE_Elementor_Controls;

    public function get_name()       { return 'club-events-yearly'; }
    public function get_title()      { return __( 'Yearly Agenda', 'wp-club-events-simple' ); }
    public function get_icon()       { return 'eicon-date'; }
    public function get_categories() { return [ 'club-events' ]; }
    public function get_keywords()   { return [ 'events', 'yearly', 'agenda', 'annual' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'section_content', [
            'label' => __( 'Content', 'wp-club-events-simple' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_taxonomy_controls();

        $this->add_control( 'year', [
            'label'   => __( 'Year (0 = current)', 'wp-club-events-simple' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'default' => 0,
            'min'     => 0,
            'max'     => 2099,
        ] );

        $this->end_controls_section();

        $this->add_style_controls();
    }

    protected function render() {
        echo $this->build_shortcode( 'club_events_yearly', [ // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped by its renderer.
            'category', 'event_type', 'year',
        ] );
    }
}

/* ═══════════════════════════════════════════════════════════════════════ */
/*  Widget: Event Share Actions                                          */
/* ═══════════════════════════════════════════════════════════════════════ */
class CE_Elementor_Share extends \Elementor\Widget_Base {
    use CE_Elementor_Controls;

    public function get_name()       { return 'club-events-share'; }
    public function get_title()      { return __( 'Event Share Actions', 'wp-club-events-simple' ); }
    public function get_icon()       { return 'eicon-share'; }
    public function get_categories() { return [ 'club-events' ]; }
    public function get_keywords()   { return [ 'events', 'share', 'ics', 'calendar', 'club' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'section_content', [
            'label' => __( 'Share Target', 'wp-club-events-simple' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'url', [
            'label'       => __( 'URL', 'wp-club-events-simple' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => '',
            'description' => __( 'Leave empty to share the current event or page.', 'wp-club-events-simple' ),
        ] );

        $this->add_control( 'title', [
            'label'       => __( 'Title', 'wp-club-events-simple' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => '',
            'description' => __( 'Leave empty to use the current event or site title.', 'wp-club-events-simple' ),
        ] );

        $this->add_control( 'ics', [
            'label'       => __( 'ICS URL', 'wp-club-events-simple' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => '',
            'description' => __( 'Leave empty to use the current event\'s .ics file.', 'wp-club-events-simple' ),
        ] );

        $this->add_control( 'labels', [
            'label'   => __( 'Button Labels', 'wp-club-events-simple' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'true',
            'options' => [
                'true'  => __( 'Show labels', 'wp-club-events-simple' ),
                'false' => __( 'Icons only', 'wp-club-events-simple' ),
            ],
        ] );

        $this->end_controls_section();

        $this->add_style_controls();
    }

    protected function render() {
        echo $this->build_shortcode( 'club_events_share', [ // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped by its renderer.
            'url', 'title', 'ics', 'labels',
        ] );
    }
}

/* ═══════════════════════════════════════════════════════════════════════ */
/*  Widget: Events Subscribe Form                                        */
/* ═══════════════════════════════════════════════════════════════════════ */
class CE_Elementor_Subscribe extends \Elementor\Widget_Base {
    use CE_Elementor_Controls;

    public function get_name()       { return 'club-events-subscribe'; }
    public function get_title()      { return __( 'Events Subscribe Form', 'wp-club-events-simple' ); }
    public function get_icon()       { return 'eicon-email-field'; }
    public function get_categories() { return [ 'club-events' ]; }
    public function get_keywords()   { return [ 'events', 'subscribe', 'email', 'newsletter' ]; }

    protected function register_controls() {
        $this->add_style_controls();
    }

    protected function render() {
        echo do_shortcode( '[club_events_subscribe]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped by its renderer.
    }
}

/* ═══════════════════════════════════════════════════════════════════════ */
/*  Widget: Event Submit Form                                            */
/* ═══════════════════════════════════════════════════════════════════════ */
class CE_Elementor_Submit extends \Elementor\Widget_Base {
    use CE_Elementor_Controls;

    public function get_name()       { return 'club-events-submit'; }
    public function get_title()      { return __( 'Event Submit Form', 'wp-club-events-simple' ); }
    public function get_icon()       { return 'eicon-form-horizontal'; }
    public function get_categories() { return [ 'club-events' ]; }
    public function get_keywords()   { return [ 'events', 'submit', 'form', 'self-service' ]; }

    protected function register_controls() {
        $this->add_style_controls();
    }

    protected function render() {
        echo do_shortcode( '[club_events_submit]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped by its renderer.
    }
}

/* ═══════════════════════════════════════════════════════════════════════ */
/*  Widget: My Events                                                    */
/* ═══════════════════════════════════════════════════════════════════════ */
class CE_Elementor_MyEvents extends \Elementor\Widget_Base {
    use CE_Elementor_Controls;

    public function get_name()       { return 'club-events-my-events'; }
    public function get_title()      { return __( 'My Events', 'wp-club-events-simple' ); }
    public function get_icon()       { return 'eicon-table'; }
    public function get_categories() { return [ 'club-events' ]; }
    public function get_keywords()   { return [ 'events', 'my', 'submitted', 'user', 'self-service' ]; }

    protected function register_controls() {
        $this->add_style_controls();
    }

    protected function render() {
        echo do_shortcode( '[club_events_my_events]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped by its renderer.
    }
}
