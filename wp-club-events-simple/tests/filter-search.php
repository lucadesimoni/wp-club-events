<?php
/**
 * Search box of the filterable views — no WordPress required.
 *
 * Covers the show_search option of the timeline, cards and calendar: the box
 * is rendered only when asked for, works with or without the filter chips,
 * and every event carries the lower-case text the box matches against.
 *
 * Run: php wp-club-events-simple/tests/filter-search.php
 */

define( 'ABSPATH', __DIR__ . '/' );

$root   = dirname( __DIR__ );
$passed = 0;
$failed = 0;

function check( string $label, bool $ok, string $detail = '' ): void {
    global $passed, $failed;
    if ( $ok ) {
        $passed++;
        echo "  PASS  $label\n";
    } else {
        $failed++;
        echo "  FAIL  $label" . ( $detail ? " — $detail" : '' ) . "\n";
    }
}

function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_html__( $s, $d = null ) { return $s; }
function esc_attr__( $s, $d = null ) { return $s; }
function __( $s, $d = null ) { return $s; }
function add_action( ...$a ) {}
function add_filter( ...$a ) {}
function add_shortcode( ...$a ) {}
function wp_unique_id( $p = '' ) { static $n = 0; return $p . ++$n; }
function get_taxonomy( $t ) { return (object) [ 'labels' => (object) [ 'singular_name' => 'event_type' === $t ? 'Gruppe' : 'Kategorie' ] ]; }

require $root . '/includes/class-shortcodes.php';

$rc   = new ReflectionClass( 'CE_Shortcodes' );
$call = function ( string $method, ...$args ) use ( $rc ) {
    $m = $rc->getMethod( $method );
    $m->setAccessible( true );
    return $m->invoke( null, ...$args );
};

$events = [
    [ 'title' => 'Turnshow', 'location' => 'Turnhalle Oberei',
      'types' => [ [ 'slug' => 'aktive', 'name' => 'Aktivriege' ] ],
      'categories' => [ [ 'slug' => 'wettkampf', 'name' => 'Wettkampf' ] ] ],
    [ 'title' => 'Männerriege Höck', 'location' => '',
      'types' => [ [ 'slug' => 'maenner', 'name' => 'Männerriege' ] ],
      'categories' => [ [ 'slug' => 'verein', 'name' => 'Vereinsanlass' ] ] ],
];

echo "\n=== Search box ===\n";
$bars = $call( 'filter_bars', [ 'show_filter' => true, 'filter_by' => 'category' ], $events );
check( 'off by default', false === strpos( $bars, 'ce-filter-search' ) );
check( 'chips still render', false !== strpos( $bars, 'ce-filter-btn' ) );

$bars = $call( 'filter_bars', [ 'show_filter' => true, 'show_search' => 'true', 'filter_by' => 'category' ], $events );
check( 'show_search="true" adds the box', false !== strpos( $bars, 'class="ce-hub-search ce-filter-search"' ) );
check( 'box reuses the hub input', false !== strpos( $bars, 'class="ce-hub-search-input"' ) );
check( 'box comes before the chips', strpos( $bars, 'ce-filter-search' ) < strpos( $bars, 'ce-filter-btn' ) );

$bars = $call( 'filter_bars', [ 'show_filter' => 'false', 'show_search' => '1', 'filter_by' => 'category' ], $events );
check( 'box without chips', false !== strpos( $bars, 'ce-filter-search' ) && false === strpos( $bars, 'ce-filter-btn' ) );
check( 'empty message kept for the box alone', false !== strpos( $bars, 'ce-filter-empty' ) );

foreach ( [ '0', 'false', 'no', '' ] as $off ) {
    $bars = $call( 'filter_bars', [ 'show_filter' => false, 'show_search' => $off ], $events );
    check( "show_search=\"$off\" with no chips renders nothing", '' === $bars );
}

$bars = $call( 'filter_bars', [ 'show_filter' => true, 'show_search' => true, 'filter_by' => 'category' ], [ $events[0] ] );
check( 'box shown even when one category leaves no chips', false !== strpos( $bars, 'ce-filter-search' ) );

echo "\n=== Collapsible on phones ===\n";
$bars = $call( 'filter_bars', [ 'show_filter' => true, 'show_search' => true, 'filter_by' => 'category' ], $events );
check( 'Filter button rendered', false !== strpos( $bars, 'class="ce-filter-toggle"' ) );
check( 'button starts collapsed', false !== strpos( $bars, 'aria-expanded="false"' ) );
preg_match( '/aria-controls="([^"]+)"/', $bars, $m );
check( 'button controls the chip panel', ! empty( $m[1] ) && false !== strpos( $bars, 'class="ce-filter-panel" id="' . $m[1] . '"' ) );
check( 'chips sit inside the panel', strpos( $bars, 'ce-filter-panel' ) < strpos( $bars, 'ce-filter-btn' ) );
check( 'search and button share the head row', strpos( $bars, 'ce-filter-head' ) < strpos( $bars, 'ce-filter-search' ) && strpos( $bars, 'ce-filter-search' ) < strpos( $bars, 'ce-filter-toggle' ) );
check( 'active-filter count starts hidden', false !== strpos( $bars, 'class="ce-filter-count" hidden' ) );
check( 'tags balanced', substr_count( $bars, '<div' ) === substr_count( $bars, '</div>' ) );
$bars = $call( 'filter_bars', [ 'show_filter' => true, 'show_search' => true, 'filter_by' => 'category' ], [ $events[0] ] );
check( 'no button or panel without chips', false === strpos( $bars, 'ce-filter-toggle' ) && false === strpos( $bars, 'ce-filter-panel' ) );
check( 'tags balanced without chips', substr_count( $bars, '<div' ) === substr_count( $bars, '</div>' ) );
$css = file_get_contents( $root . '/public/css/club-events-public.css' );
check( 'panel folds only when the script marked the view', false !== strpos( $css, '.ce-filter-collapsible .ce-filter-panel:not(.is-open) { display: none; }' ) );
$js = file_get_contents( $root . '/public/js/club-events-public.js' );
check( 'script marks views collapsible and counts filters', false !== strpos( $js, "classList.add('ce-filter-collapsible')" ) && false !== strpos( $js, '.ce-filter-count' ) );

echo "\n=== Wide layout ===\n";
check( 'search and chips share one side column', 0 === strpos( $bars, '<div class="ce-filter-side"><div class="ce-filter-head">' ) && '</div></div></div>' === substr( rtrim( preg_replace( '/<p class="ce-empty.*$/s', '', $bars ) ), -18 ) );
$tl = file_get_contents( $root . '/includes/class-shortcodes.php' );
check( 'timeline marks the wide layout only with filters', false !== strpos( $tl, "' ce-timeline-wrap--side'" ) && false !== strpos( $tl, "strpos( \$filters, 'ce-filter-side' )" ) );
check( 'side column is sticky on desktop', 1 === preg_match( '/@media \(min-width: 1024px\)[^@]*\.ce-timeline-wrap--side > \.ce-filter-side \{[^}]*position: sticky/s', $css ) );
check( 'icon-only actions on desktop', false !== strpos( $css, '.ce-timeline-wrap--side .ce-btn-icon .ce-btn-label' ) );
check( 'script keeps the column below a pinned header', false !== strpos( $js, "'--ce-sticky-top'" ) );

echo "\n=== Searchable text ===\n";
$data = $call( 'filter_data', $events[1] );
check( 'events carry data-search', 1 === preg_match( '/data-search="([^"]*)"/', $data, $m ) );
check( 'text is lower case, umlauts included', false !== strpos( $m[1] ?? '', 'männerriege höck' ), $m[1] ?? '' );
check( 'groups and categories are searchable', false !== strpos( $m[1] ?? '', 'vereinsanlass' ) );
$data = $call( 'filter_data', $events[0] );
check( 'location is searchable', false !== strpos( $data, 'turnhalle oberei' ) );
check( 'chip attributes unchanged', false !== strpos( $data, 'data-category="wettkampf"' ) && false !== strpos( $data, 'data-type="aktive"' ) );

echo "\n=== Summary ===\n  $passed / " . ( $passed + $failed ) . " passed\n";
exit( $failed ? 1 : 0 );
