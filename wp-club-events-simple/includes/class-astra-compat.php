<?php
defined( 'ABSPATH' ) || exit;

/**
 * Astra (Free + Premium) theme compatibility layer.
 *
 * Bridges every Astra design token into --ce-* custom properties so the
 * plugin automatically inherits the active palette, typography, button
 * styles, input styles, spacing and border-radius — zero manual config.
 */
class CE_Astra_Compat {

    private static ?bool $is_astra = null;

    public static function is_active(): bool {
        if ( null === self::$is_astra ) {
            $theme          = wp_get_theme();
            $text_domain    = strtolower( (string) $theme->get( 'TextDomain' ) );
            $parent_domain  = strtolower( (string) $theme->get( 'Template' ) );
            self::$is_astra = in_array( 'astra', [ $text_domain, $parent_domain ], true );
        }
        return self::$is_astra;
    }

    public function __construct() {
        if ( ! self::is_active() ) {
            return;
        }

        // The bridge rides on the plugin stylesheet as inline CSS, so it prints
        // after it (and wins the cascade) and follows it into the block-editor
        // iframe and the Elementor preview.
        add_action( 'wp_enqueue_scripts',   CE_Safe::action( 'wp_enqueue_scripts', [ $this, 'attach_bridge' ] ), 5 );
        add_action( 'enqueue_block_assets', CE_Safe::action( 'enqueue_block_assets', [ $this, 'attach_bridge' ] ), 5 );

        add_filter( 'body_class',         CE_Safe::filter( 'body_class', [ $this, 'body_classes' ] )                );
        add_filter( 'astra_page_layout',  CE_Safe::filter( 'astra_page_layout', [ $this, 'single_event_layout' ] )         );
        add_filter( 'astra_content_width',CE_Safe::filter( 'astra_content_width', [ $this, 'archive_content_width' ] )       );

        add_filter( 'astra_banner_visibility',      CE_Safe::filter( 'astra_banner_visibility', [ $this, 'hide_title_bar_on_single' ] ) );
        add_filter( 'astra_the_title_enabled',      CE_Safe::filter( 'astra_the_title_enabled', [ $this, 'hide_title_bar_on_single' ] ) );
        add_filter( 'astra_title_bar_enabled',      CE_Safe::filter( 'astra_title_bar_enabled', [ $this, 'hide_title_bar_on_single' ] ) );
        add_filter( 'astra_addon_banner_visibility',CE_Safe::filter( 'astra_addon_banner_visibility', [ $this, 'hide_title_bar_on_single' ] ) );

        add_filter( 'astra_breadcrumb_trail_items', CE_Safe::filter( 'astra_breadcrumb_trail_items', [ $this, 'event_breadcrumbs' ] ), 10, 2 );

        add_filter( 'astra_metabox_page_types', CE_Safe::filter( 'astra_metabox_page_types', [ $this, 'register_for_metabox' ] ) );

        add_action( 'astra_single_post_before_content', CE_Safe::action( 'astra_single_post_before_content', [ $this, 'maybe_suppress_entry_header' ] ) );

        // Astra live search (header search dropdown).
        add_filter( 'astra_live_search_query_args', CE_Safe::filter( 'astra_live_search_query_args', [ $this, 'live_search_query_args' ] ), 20, 2 );
        add_filter( 'rest_prepare_club_event', CE_Safe::filter( 'rest_prepare_club_event', [ $this, 'live_search_result_context' ] ), 10, 3 );
        add_filter( 'rest_prepare_post', CE_Safe::filter( 'rest_prepare_post', [ $this, 'live_search_result_context' ] ), 10, 3 );
    }

    // ─── CSS Variable Bridge ──────────────────────────────────────────────

    public function attach_bridge(): void {
        static $attached = false;
        if ( $attached || ! wp_style_is( 'club-events', 'registered' ) ) {
            return;
        }
        $attached = true;
        wp_add_inline_style( 'club-events', self::bridge_css() );
    }

    /** Read an Astra customizer setting, or $default outside Astra. */
    private static function opt( string $key, $default = '' ) {
        if ( ! function_exists( 'astra_get_option' ) ) {
            return $default;
        }
        $value = astra_get_option( $key, $default );
        return null === $value ? $default : $value;
    }

    /** A CSS length from a number and unit, or '' when the number is unset. */
    private static function length( $size, $unit = 'px' ): string {
        if ( ! is_numeric( $size ) ) {
            return '';
        }
        $unit = in_array( $unit, [ 'px', 'em', 'rem', '%', 'vw' ], true ) ? $unit : 'px';
        return ( 0 + $size ) . $unit;
    }

    /**
     * One device's value of an Astra responsive setting (a size or a slider).
     * Plain (non-responsive) values only count for the desktop.
     */
    private static function responsive_length( $value, string $device = 'desktop' ): string {
        if ( is_array( $value ) ) {
            return self::length( $value[ $device ] ?? '', $value[ $device . '-unit' ] ?? 'px' );
        }
        return 'desktop' === $device ? self::length( $value ) : '';
    }

    /** A font-family stack from Astra, or '' when it inherits the body font. */
    private static function font_family( $value ): string {
        if ( ! is_string( $value ) || '' === trim( $value ) || 'inherit' === $value ) {
            return '';
        }
        return preg_replace( '/[^\w\s,\'"\-]/', '', $value );
    }

    private static function font_weight( $value ): string {
        return preg_match( '/^(?:[1-9]00|normal|bold)$/', (string) $value ) ? (string) $value : '';
    }

    /**
     * Button corner radius. Astra 4 stores four corners per device
     * (`button-radius-fields`); older versions a single `button-radius`.
     */
    private static function button_radius(): string {
        $fields = self::opt( 'button-radius-fields' );
        if ( is_array( $fields ) && isset( $fields['desktop'] ) && is_array( $fields['desktop'] ) ) {
            $unit    = $fields['desktop-unit'] ?? 'px';
            $corners = [];
            foreach ( [ 'top', 'right', 'bottom', 'left' ] as $side ) {
                $corners[] = self::length( $fields['desktop'][ $side ] ?? '', $unit );
            }
            if ( ! in_array( '', $corners, true ) ) {
                return implode( ' ', $corners );
            }
        }
        return self::length( self::opt( 'button-radius' ) );
    }

    /**
     * Card corner radius derived from the button radius, so cards, calendar
     * days and the subscribe box look like they belong with the buttons.
     * Pill buttons (20px and more) get softly rounded cards; smaller button
     * radii are left to the plugin's defaults.
     *
     * @param string $button_radius The button radius token, e.g. "999px 999px 999px 999px".
     */
    private static function card_radius( string $button_radius ): array {
        $first = strtok( $button_radius, ' ' );
        if ( false === $first || ! preg_match( '/^(\d+(?:\.\d+)?)px$/', $first, $m ) || (float) $m[1] < 20 ) {
            return [];
        }
        return [
            '--ce-radius'    => '24px',
            '--ce-radius-sm' => '14px',
        ];
    }

    /**
     * Tokens Astra sets per device: heading sizes, button font size and
     * button padding. Tablet and mobile values are only present when Astra
     * sets them, so they fall back to the larger device like Astra does.
     */
    private static function responsive_tokens( string $device ): array {
        $t = [];
        foreach ( [ 1, 2, 3, 4 ] as $level ) {
            $t[ '--ce-h' . $level . '-size' ] = self::responsive_length( self::opt( 'font-size-h' . $level ), $device );
        }
        $t['--ce-btn-font-size'] = self::responsive_length( self::opt( 'font-size-button' ), $device );

        $padding = self::opt( 'theme-button-padding' );
        if ( is_array( $padding ) && isset( $padding[ $device ] ) && is_array( $padding[ $device ] ) ) {
            $unit = $padding[ $device . '-unit' ] ?? 'px';
            $t['--ce-btn-padding-v'] = self::length( $padding[ $device ]['top'] ?? '', $unit );
            $t['--ce-btn-padding-h'] = self::length( $padding[ $device ]['right'] ?? '', $unit );
        }
        return $t;
    }

    /**
     * Tablet and mobile overrides as media queries, at Astra's breakpoints.
     */
    private static function responsive_css(): string {
        $css = '';
        $breakpoints = [
            'tablet' => function_exists( 'astra_get_tablet_breakpoint' ) ? (int) astra_get_tablet_breakpoint() : 921,
            'mobile' => function_exists( 'astra_get_mobile_breakpoint' ) ? (int) astra_get_mobile_breakpoint() : 544,
        ];
        foreach ( $breakpoints as $device => $max ) {
            /** This filter is documented in tokens(). */
            $tokens = array_filter( (array) apply_filters( 'ce_astra_tokens', self::responsive_tokens( $device ), $device ), 'strlen' );
            $decl   = '';
            foreach ( $tokens as $prop => $value ) {
                $decl .= $prop . ':' . $value . ';';
            }
            if ( $decl && $max > 0 ) {
                $css .= '@media (max-width:' . $max . 'px){:root{' . $decl . '}}';
            }
        }
        return $css;
    }

    /**
     * Design tokens read from the Astra customizer. Anything Astra leaves
     * unset is omitted so the palette-based defaults in bridge_css() apply.
     */
    public static function tokens(): array {
        $t = [];

        $t['--ce-heading-font-family'] = self::font_family( self::opt( 'headings-font-family' ) );
        $t['--ce-heading-font-weight'] = self::font_weight( self::opt( 'headings-font-weight' ) );
        $t += self::responsive_tokens( 'desktop' );

        $t['--ce-btn-bg']          = CE_Style::sanitize_color( self::opt( 'button-bg-color' ) );
        $t['--ce-btn-bg-hover']    = CE_Style::sanitize_color( self::opt( 'button-bg-h-color' ) );
        $t['--ce-btn-color']       = CE_Style::sanitize_color( self::opt( 'button-color' ) );
        $t['--ce-btn-color-hover'] = CE_Style::sanitize_color( self::opt( 'button-h-color' ) );
        $t['--ce-btn-radius']      = self::button_radius();
        $t += self::card_radius( $t['--ce-btn-radius'] );
        $t['--ce-btn-font-family'] = self::font_family( self::opt( 'font-family-button' ) );
        $t['--ce-btn-font-weight'] = self::font_weight( self::opt( 'font-weight-button' ) );

        $extras    = self::opt( 'font-extras-button' );
        $transform = is_array( $extras ) ? ( $extras['text-transform'] ?? '' ) : self::opt( 'text-transform-button' );
        $t['--ce-btn-text-transform'] = in_array( $transform, [ 'none', 'uppercase', 'lowercase', 'capitalize' ], true ) ? $transform : '';
        if ( is_array( $extras ) ) {
            $t['--ce-btn-letter-spacing'] = self::length( $extras['letter-spacing'] ?? '', $extras['letter-spacing-unit'] ?? 'px' );
        }

        /**
         * Filter the design tokens the Astra bridge derives from the customizer.
         *
         * @param array  $tokens Custom property => CSS value ('' = use the default).
         * @param string $device 'desktop', or 'tablet'/'mobile' for the per-device overrides.
         */
        return array_filter( (array) apply_filters( 'ce_astra_tokens', $t, 'desktop' ), 'strlen' );
    }

    public static function bridge_css(): string {
        $overrides = '';
        foreach ( self::tokens() as $prop => $value ) {
            $overrides .= $prop . ':' . $value . ';';
        }

        // Astra's global palette slots: 0 brand, 1 alternate brand, 2 headings,
        // 3 body text, 4 primary background, 5 secondary background (surfaces),
        // 6–8 supporting colours. Muted text and borders are mixed from text
        // and surface so they stay legible on dark palettes too.
        $css = <<<'CSS'
:root {
    --ce-primary:        var(--ast-global-color-0, #3b82f6);
    --ce-primary-dk:     var(--ast-global-color-1, #1d4ed8);
    --ce-heading-color:  var(--ast-global-color-2, #1e293b);
    --ce-text:           var(--ast-global-color-3, #334155);
    --ce-bg:             var(--ast-global-color-4, #f8fafc);
    --ce-white:          var(--ast-global-color-5, #ffffff);
    --ce-primary-lt:     color-mix(in srgb, var(--ast-global-color-0, #3b82f6) 10%, var(--ast-global-color-5, #ffffff));
    --ce-text-muted:     color-mix(in srgb, var(--ast-global-color-3, #334155) 72%, var(--ast-global-color-5, #ffffff));
    --ce-border:         var(--ast-border-color, color-mix(in srgb, var(--ast-global-color-3, #334155) 16%, var(--ast-global-color-5, #ffffff)));
    --ce-accent:         var(--ce-primary);
    --ce-link:           var(--ce-primary);
    --ce-link-hover:     var(--ce-primary-dk);
    --ce-input-focus:    var(--ce-primary);

    --ce-heading-font-family: inherit;
    --ce-heading-font-weight: 700;
    --ce-h1-size: 2rem;
    --ce-h2-size: 1.6rem;
    --ce-h3-size: 1.2rem;
    --ce-h4-size: 1rem;

    --ce-btn-bg:             var(--ce-primary);
    --ce-btn-bg-hover:       var(--ce-primary-dk);
    --ce-btn-color:          #ffffff;
    --ce-btn-color-hover:    var(--ce-btn-color);
    --ce-btn-radius:         6px;
    --ce-btn-font-family:    inherit;
    --ce-btn-font-size:      14px;
    --ce-btn-font-weight:    600;
    --ce-btn-text-transform: none;
    --ce-btn-letter-spacing: normal;
    --ce-btn-padding-v:      8px;
    --ce-btn-padding-h:      18px;

    --ce-section-spacing: 2rem;
}
:root { %OVERRIDES% }

/* ── Headings follow Astra's heading font ─────────────────────────── */
.ce-event-title, .ce-archive-title, .ce-subscribe-title, .ce-cal-title,
.ce-overview-list-title, .ce-yearly-month-title, .ce-card-title,
.ce-tile-card-title, .ce-list-title, .ce-upcoming-title, .ce-yearly-event-title {
    font-family: var(--ce-heading-font-family);
}
.ce-archive-title, .ce-subscribe-title, .ce-cal-title, .ce-overview-list-title {
    font-weight: var(--ce-heading-font-weight);
    color: var(--ce-heading-color);
}
/* Small section headings ("Event details", month names) use Astra's heading
   colour too; field labels such as Date or Location stay muted. */
.ce-sidebar-card .ce-sidebar-title, .ce-sidebar-card h3, .ce-month-label {
    color: var(--ce-heading-color);
}
.ce-event-hero .ce-event-title { font-size: var(--ce-h1-size); font-weight: var(--ce-heading-font-weight); color: #fff !important; }
.ce-archive-title              { font-size: var(--ce-h1-size); }
.ce-subscribe-title            { font-size: var(--ce-h3-size); }
.ce-overview-list-title        { font-size: var(--ce-h4-size); }

.ce-event-title a, .ce-card-title, .ce-tile-card-title, .ce-list-title,
.ce-upcoming-title, .ce-yearly-event-title { color: var(--ce-heading-color); }
.ce-event-title a:hover, .ce-card-item:hover .ce-card-title,
.ce-tile-card:hover .ce-tile-card-title, .ce-list-title:hover,
.ce-upcoming-title:hover { color: var(--ce-link); }

/* ── Buttons match Astra's buttons ────────────────────────────────── */
.ce-btn {
    font-family: var(--ce-btn-font-family);
    font-weight: var(--ce-btn-font-weight);
    text-transform: var(--ce-btn-text-transform);
    letter-spacing: var(--ce-btn-letter-spacing);
    border-radius: var(--ce-btn-radius);
}
.ce-btn:not(.ce-btn-sm) {
    font-size: var(--ce-btn-font-size);
    line-height: 1;
    /* Same outer height as Astra's borderless buttons despite the 1.5px border. */
    padding: calc(var(--ce-btn-padding-v) - 1.5px) calc(var(--ce-btn-padding-h) - 1.5px);
}
.ce-btn-primary {
    background: var(--ce-btn-bg);
    border-color: var(--ce-btn-bg);
    color: var(--ce-btn-color) !important;
}
.ce-btn-primary:hover, .ce-btn-primary:focus-visible {
    background: var(--ce-btn-bg-hover);
    border-color: var(--ce-btn-bg-hover);
    color: var(--ce-btn-color-hover) !important;
}
/* Subscribe fields match the buttons (pill buttons → pill fields). */
.ce-subscribe-form input[type="text"], .ce-subscribe-form input[type="email"] {
    border-radius: var(--ce-btn-radius);
    padding-left: 18px;
    padding-right: 18px;
}
/* Every button-like control follows Astra's button radius (pill, square, …). */
.ce-filter-btn, .ce-view-btn, .ce-ics-link, .ce-cal-nav-btn,
.ce-view-switcher, .ce-view-switch, .ce-view-switch-btn,
.ce-card-ics, .ce-action-btn, .ce-btn-outline {
    border-radius: var(--ce-btn-radius);
}
.ce-filter-btn:hover, .ce-filter-btn.active {
    background: var(--ce-btn-bg);
    border-color: var(--ce-btn-bg);
    color: var(--ce-btn-color);
}

/* ── Form inputs ──────────────────────────────────────────────────── */
.ce-subscribe-form input[type="text"], .ce-subscribe-form input[type="email"],
.ce-submit-form input[type="text"], .ce-submit-form input[type="datetime-local"],
.ce-submit-form input[type="date"], .ce-submit-form textarea, .ce-submit-form select,
.ce-hub-search-input {
    font-family: inherit;
    color: var(--ce-text);
    background: var(--ce-white);
    border-color: var(--ce-border);
}
.ce-subscribe-form input:focus, .ce-submit-form input:focus,
.ce-submit-form textarea:focus, .ce-submit-form select:focus, .ce-hub-search-input:focus {
    border-color: var(--ce-input-focus);
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--ce-input-focus) 15%, transparent);
    outline: none;
}

/* ── Surfaces ─────────────────────────────────────────────────────── */
.ce-cal-today .ce-cal-day-num { background: var(--ce-primary); color: var(--ce-btn-color); }
.ce-category-badge:hover { background: var(--ce-primary); color: var(--ce-btn-color); }

/* ── Full-bleed hero inside Astra's content column ────────────────── */
body.ce-full-width-event .ce-single-event .ce-event-hero {
    width:        100vw;
    margin-left:  calc(50% - 50vw);
    margin-right: calc(50% - 50vw);
    border-radius: 0;
}
@supports (scrollbar-gutter: stable) {
    body.ce-full-width-event .ce-single-event .ce-event-hero {
        width:        calc(100vw - var(--ast-scrollbar-width, 0px));
        margin-left:  calc(50% - 50vw + var(--ast-scrollbar-width, 0px) / 2);
        margin-right: calc(50% - 50vw + var(--ast-scrollbar-width, 0px) / 2);
    }
}
/* Hero text lines up with the content column below it (container query
   on the article), and the hero sits directly under the header. */
body.ce-full-width-event .ce-single-event { container-type: inline-size; }
@supports (width: 1cqw) {
    body.ce-full-width-event .ce-single-event .ce-event-hero-content {
        padding-left:  max(20px, calc((100% - 100cqw) / 2));
        padding-right: max(20px, calc((100% - 100cqw) / 2));
    }
}
body.ce-full-width-event .site-main > .ce-single-event,
body.ce-full-width-event.ast-separate-container .ast-article-single.ce-single-event { padding-top: 0; }
body.ce-full-width-event #primary.content-area { margin-top: 0; }
body.single-club_event.ast-transparent-header .ce-event-hero {
    padding-top: calc(var(--ast-transparent-header-logo-width, 80px) + 40px);
}

/* ── Astra layout ─────────────────────────────────────────────────── */
body.ce-full-width-event #primary.content-area { width: 100%; max-width: 100%; float: none; }
body.ce-full-width-event #secondary { display: none; }
body.post-type-archive-club_event .ast-container > #primary,
body.tax-event_category .ast-container > #primary,
body.tax-event_type .ast-container > #primary,
body.tax-event_tag .ast-container > #primary { flex: 1; min-width: 0; }

body.single-club_event .ast-separate-container .ast-article-single .entry-header,
body.single-club_event .ast-plain-container .ast-article-single .entry-header,
body.single-club_event .entry-header .entry-title { display: none; }

.ast-separate-container .ce-event-body-wrap,
.ast-separate-container .ce-archive-wrap { padding-left: 0; padding-right: 0; }

.ce-archive-wrap, .ce-timeline-wrap, .ce-cards-wrap, .ce-overview-wrap,
.ce-yearly-wrap, .ce-submit-wrap, .ce-my-events, .ce-event-list {
    padding-top: var(--ce-section-spacing);
}
.ce-block > .ce-timeline-wrap, .ce-block > .ce-cards-wrap, .ce-block > .ce-overview-wrap,
.ce-block > .ce-yearly-wrap, .ce-block > .ce-submit-wrap, .ce-block > .ce-my-events,
.ce-block > .ce-event-list, .elementor-widget-container > [class^="ce-"] { padding-top: 0; }
/* Views inside the archive sit right under the toolbar: no second section gap. */
.ce-archive-wrap :is(.ce-timeline-wrap, .ce-cards-wrap, .ce-overview-wrap) { padding-top: 0; }
.ce-archive-wrap, .site-main > .ce-single-event { padding-bottom: var(--ce-section-spacing); }

/* ── Header stacking (event pages only: keeps Astra's header above the
 *    full-bleed hero without touching headers anywhere else) ──────── */
body.single-club_event #masthead, body.single-club_event .main-header-bar,
body.single-club_event .ast-primary-sticky-header { z-index: 1000; }
.ce-filter-bar, .ce-cal-nav { z-index: 10; }
body.single-club_event.ast-header-above-grid-enabled #content,
body.single-club_event.ast-header-below-grid-enabled #content { position: relative; z-index: 1; }

/* ── Breadcrumb ───────────────────────────────────────────────────── */
.ce-breadcrumb-wrap { margin: 0 0 14px; font-size: 13px; line-height: 1.4; }
.ce-breadcrumb-wrap .ast-breadcrumbs, .ce-breadcrumb-wrap .astra-breadcrumbs { display: flex; flex-wrap: wrap; align-items: center; gap: 2px; padding: 0; margin: 0; background: none; color: inherit; opacity: .8; }
.ce-breadcrumb-wrap a { color: inherit; text-decoration: none; padding: 4px 10px; border-radius: 999px; transition: background-color .2s ease; }
.ce-breadcrumb-wrap a:hover, .ce-breadcrumb-wrap a:focus-visible { background: rgba(127,127,127,.14); }
.ce-breadcrumb-wrap .separator { font-size: 0; display: inline-flex; }
.ce-breadcrumb-wrap .separator::before { content: "\203A"; font-size: 15px; opacity: .6; }
.ce-breadcrumb-wrap .ast-breadcrumbs > span:last-child:not(.ast-breadcrumbs-link-wrap) { padding: 4px 10px; font-weight: 600; }
.ce-breadcrumb-wrap .ast-breadcrumbs > span:first-child a { padding-left: 0; }
CSS;

        return str_replace( '%OVERRIDES%', $overrides, $css ) . self::responsive_css();
    }

    // ─── Live Search ──────────────────────────────────────────────────────

    /** Whether grouped live search results are switched on (Settings). */
    private static function live_search_grouped(): bool {
        return '1' === get_option( 'ce_live_search_grouped', '1' );
    }

    /** Whether a REST request comes from Astra's live search dropdown. */
    private static function is_live_search_request( $request ): bool {
        return $request instanceof WP_REST_Request
            && false !== strpos( (string) $request->get_param( 'post_type' ), 'ast_queried' );
    }

    /**
     * Group Astra's live search results by type.
     *
     * Astra shows one heading per post type, in the order the types first
     * appear in the results. Ranked together, one type with many matches
     * (e.g. a yearly event) filled the whole dropdown. Each type now gets
     * its own search, capped per type, and the results come back in a fixed
     * order: pages, then events, then posts. Astra's overall number of
     * results still applies; it is shared fairly so every type with matches
     * keeps at least some rows. Events list upcoming dates first (soonest
     * on top), then past ones (most recent first).
     *
     * @param array           $args    Query args built by Astra.
     * @param WP_REST_Request $request Live search request.
     */
    public function live_search_query_args( array $args, $request ): array {
        $search = isset( $args['s'] ) ? trim( (string) $args['s'] ) : '';
        $types  = array_values( array_filter( (array) ( $args['post_type'] ?? [] ), 'is_string' ) );
        // Past events stay out of the dropdown (Settings), grouped or not.
        if ( '' !== $search && in_array( 'club_event', $types, true ) && CE_CPT::hide_past_in_search() ) {
            $past = CE_CPT::past_event_ids();
            if ( $past ) {
                $args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? [] ), $past );
            }
        }
        if ( '' === $search || ! $types || ! self::live_search_grouped() ) {
            return $args;
        }

        /**
         * Order of the result groups in Astra's live search. Types not listed
         * follow in Astra's own order.
         *
         * @param string[] $order Post type slugs.
         */
        $order = (array) apply_filters( 'ce_live_search_type_order', [ 'page', 'club_event', 'post' ] );
        usort(
            $types,
            static function ( $a, $b ) use ( $order, $types ) {
                $ia = array_search( $a, $order, true );
                $ib = array_search( $b, $order, true );
                $ia = false === $ia ? count( $order ) + array_search( $a, $types, true ) : $ia;
                $ib = false === $ib ? count( $order ) + array_search( $b, $types, true ) : $ib;
                return $ia <=> $ib;
            }
        );

        /**
         * Most results per type in Astra's live search.
         *
         * @param int $per_type Default 5.
         */
        $per_type = max( 1, (int) apply_filters( 'ce_live_search_per_type', 5 ) );
        $total    = max( 1, (int) ( $args['posts_per_page'] ?? 10 ) );

        $groups = [];
        foreach ( $types as $type ) {
            $groups[ $type ] = 'club_event' === $type
                ? self::live_search_event_ids( $args, $search, $per_type )
                : self::live_search_ids( $args, [ 'post_type' => $type, 's' => $search ], $per_type );
        }

        // Share the overall limit: trim the largest group (the later one on a
        // tie) one row at a time until the total fits.
        while ( array_sum( array_map( 'count', $groups ) ) > $total ) {
            $largest = null;
            foreach ( $groups as $type => $ids ) {
                if ( null === $largest || count( $ids ) >= count( $groups[ $largest ] ) ) {
                    $largest = $type;
                }
            }
            array_pop( $groups[ $largest ] );
        }

        $ids = array_merge( ...array_values( $groups ) );
        if ( ! $ids ) {
            return $args;
        }

        // The ids carry the order; search ranking already happened per type.
        unset( $args['s'], $args['order'] );
        $args['post_type']      = $types;
        $args['post__in']       = $ids;
        $args['orderby']        = 'post__in';
        $args['posts_per_page'] = count( $ids );
        $args['paged']          = 1;
        return $args;
    }

    /** Ids for one live search group, keeping the request's other query vars. */
    private static function live_search_ids( array $base, array $vars, int $limit ): array {
        if ( $limit < 1 ) {
            return [];
        }
        unset( $base['post__in'], $base['orderby'], $base['order'], $base['offset'] );
        if ( isset( $vars['post__not_in'] ) ) {
            $vars['post__not_in'] = array_merge( (array) ( $base['post__not_in'] ?? [] ), $vars['post__not_in'] );
        }
        $query = new WP_Query(
            array_merge(
                $base,
                [
                    'posts_per_page'      => $limit,
                    'paged'               => 1,
                    'fields'              => 'ids',
                    'post_status'         => 'publish',
                    'no_found_rows'       => true,
                    'ignore_sticky_posts' => true,
                ],
                $vars
            )
        );
        return array_map( 'intval', $query->posts );
    }

    /**
     * Matching events: upcoming first (soonest on top), then past ones (most
     * recent first) unless past events are hidden from the search.
     * "Upcoming" includes events in progress, as in every list.
     */
    private static function live_search_event_ids( array $base, string $search, int $limit ): array {
        $upcoming = self::live_search_ids(
            $base,
            [
                'post_type'  => 'club_event',
                's'          => $search,
                'meta_key'   => '_ce_start_date',
                'orderby'    => 'meta_value',
                'order'      => 'ASC',
                'meta_query' => [ CE_CPT::upcoming_meta_query() ],
            ],
            $limit
        );
        if ( CE_CPT::hide_past_in_search() ) {
            return $upcoming;
        }
        $past = self::live_search_ids(
            $base,
            [
                'post_type'    => 'club_event',
                's'            => $search,
                'meta_key'     => '_ce_start_date',
                'orderby'      => 'meta_value',
                'order'        => 'DESC',
                'post__not_in' => $upcoming ?: [ 0 ],
            ],
            $limit - count( $upcoming )
        );
        return array_merge( $upcoming, $past );
    }

    /**
     * Give live search rows enough context to tell them apart: events show
     * their date and group ("Christmas party · 18 December 2026 · Seniors"),
     * posts their publication date. Only for Astra's live search; every
     * other REST response keeps the plain title.
     *
     * @param WP_REST_Response $response Prepared post.
     * @param WP_Post          $post     Post.
     * @param WP_REST_Request  $request  Request.
     */
    public function live_search_result_context( $response, $post, $request ) {
        if ( ! self::live_search_grouped() || ! self::is_live_search_request( $request )
            || ! $response instanceof WP_REST_Response || ! $post instanceof WP_Post ) {
            return $response;
        }
        $data = $response->get_data();
        if ( ! isset( $data['title']['rendered'] ) ) {
            return $response;
        }

        $parts = [];
        if ( 'club_event' === $post->post_type ) {
            $start = (string) get_post_meta( $post->ID, '_ce_start_date', true );
            if ( '' !== $start && false !== strtotime( $start ) ) {
                $parts[] = date_i18n( get_option( 'date_format' ), strtotime( $start ) );
            }
            $groups = get_the_terms( $post, 'event_type' );
            if ( is_array( $groups ) && $groups ) {
                $parts[] = $groups[0]->name;
            }
        } elseif ( 'post' === $post->post_type ) {
            $parts[] = get_the_date( '', $post );
        }

        $parts = array_filter( $parts );
        if ( $parts ) {
            $data['title']['rendered'] .= ' · ' . esc_html( implode( ' · ', $parts ) );
            $response->set_data( $data );
        }
        return $response;
    }

    // ─── Body Classes ─────────────────────────────────────────────────────

    public function body_classes( array $classes ): array {
        if ( is_singular( 'club_event' ) ) {
            $classes[] = 'ce-single-event-page';
            if ( ! self::has_chosen_sidebar() ) {
                $classes[] = 'ast-no-sidebar';
                $classes[] = 'ce-full-width-event';
            }
        }
        if ( is_post_type_archive( 'club_event' ) || is_tax( [ 'event_category', 'event_type', 'event_tag' ] ) ) {
            $classes[] = 'ce-archive-page';
        }
        return $classes;
    }

    // ─── Layout ───────────────────────────────────────────────────────────

    /**
     * Single events default to full width (the hero is full-bleed), unless
     * the site owner picked a sidebar for events in Astra — either on the
     * event itself (Astra Settings meta box) or for all events in the
     * Customizer — in which case their choice wins.
     */
    public function single_event_layout( $layout ) {
        if ( is_singular( 'club_event' ) && ! self::has_chosen_sidebar() ) {
            return 'no-sidebar';
        }
        return $layout;
    }

    private static function has_chosen_sidebar(): bool {
        $choices = [
            get_post_meta( get_queried_object_id(), 'site-sidebar-layout', true ),
            self::opt( 'single-club_event-sidebar-layout' ),
        ];
        foreach ( $choices as $choice ) {
            if ( is_string( $choice ) && '' !== $choice && 'default' !== $choice ) {
                return 'no-sidebar' !== $choice;
            }
        }
        return false;
    }

    public function archive_content_width( $width ) {
        if ( is_post_type_archive( 'club_event' ) || is_tax( [ 'event_category', 'event_type', 'event_tag' ] ) ) {
            return '100';
        }
        return $width;
    }

    // ─── Title Bar ────────────────────────────────────────────────────────

    public function hide_title_bar_on_single( $value ) {
        if ( is_singular( 'club_event' ) ) {
            return false;
        }
        return $value;
    }

    public function maybe_suppress_entry_header(): void {
        if ( ! is_singular( 'club_event' ) ) {
            return;
        }
        remove_action( 'astra_single_post_before_content', 'astra_entry_header_template' );
    }

    // ─── Breadcrumbs ─────────────────────────────────────────────────────

    public function event_breadcrumbs( array $items, array $args ): array {
        if ( ! is_singular( 'club_event' ) && ! is_post_type_archive( 'club_event' )
            && ! is_tax( [ 'event_category', 'event_type', 'event_tag' ] ) ) {
            return $items;
        }

        $archive_url   = CE_CPT::archive_url();
        $archive_label = __( 'Events', 'wp-club-events-simple' );

        $trail = [
            '<a href="' . esc_url( home_url() ) . '">' . __( 'Home', 'wp-club-events-simple' ) . '</a>',
            '<a href="' . esc_url( $archive_url ) . '">' . esc_html( $archive_label ) . '</a>',
        ];

        if ( is_singular( 'club_event' ) ) {
            $cats = wp_get_post_terms( get_the_ID(), 'event_category' );
            if ( ! is_wp_error( $cats ) && $cats ) {
                $trail[] = '<a href="' . esc_url( get_term_link( $cats[0] ) ) . '">' . esc_html( $cats[0]->name ) . '</a>';
            }
            $trail[] = get_the_title();
        } elseif ( is_tax() ) {
            $trail[] = single_term_title( '', false );
        }

        return $trail;
    }

    // ─── Admin ────────────────────────────────────────────────────────────

    public function register_for_metabox( array $types ): array {
        $types[] = 'club_event';
        return $types;
    }
}
