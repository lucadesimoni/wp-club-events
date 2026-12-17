<?php
/**
 * Astra live search grouping test — no WordPress required.
 *
 * Covers the order of the result groups (pages, events, posts), the cap per
 * type, the shared overall limit, upcoming-before-past events, the context
 * added to titles, and that other REST requests stay untouched.
 *
 * Run: php wp-club-events-simple/tests/live-search.php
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

function section( string $title ): void {
    echo "\n=== $title ===\n";
}

/* ── Minimal WordPress stubs ─────────────────────────────────────────────── */
$GLOBALS['options'] = [];
$GLOBALS['queries'] = [];

function get_option( $key, $default = false ) { return $GLOBALS['options'][ $key ] ?? $default; }
function apply_filters( $hook, $value ) { return $value; }
function add_action() {}
function add_filter() {}
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function date_i18n( $format, $ts ) { return gmdate( 'j.n.Y', $ts ); }
function get_the_date( $format, $post ) { return $post->date; }
function get_post_meta( $id, $key, $single ) { return $GLOBALS['posts'][ $id ]['start'] ?? ''; }
function get_the_terms( $post, $tax ) {
    $g = $GLOBALS['posts'][ $post->ID ]['group'] ?? '';
    return $g ? [ (object) [ 'name' => $g ] ] : false;
}

class WP_Post {
    public $ID; public $post_type; public $date = '';
    public function __construct( $id, $type, $date = '' ) { $this->ID = $id; $this->post_type = $type; $this->date = $date; }
}
class WP_REST_Request {
    private $params;
    public function __construct( array $params ) { $this->params = $params; }
    public function get_param( $k ) { return $this->params[ $k ] ?? null; }
}
class WP_REST_Response {
    private $data;
    public function __construct( $data ) { $this->data = $data; }
    public function get_data() { return $this->data; }
    public function set_data( $d ) { $this->data = $d; }
}
class CE_CPT {
    public static function today() { return '2026-12-07'; }
    // Flat stand-in the fake WP_Query understands: not over yet.
    public static function upcoming_meta_query() { return [ 'key' => '_ce_start_date', 'value' => '2026-12-07 00:00:00', 'compare' => '>=' ]; }
    public static function hide_past_in_search() { return '1' === get_option( 'ce_hide_past_in_search', '1' ); }
    public static function past_event_ids() {
        return array_keys( array_filter( $GLOBALS['posts'], fn( $p ) => 'club_event' === $p['type'] && $p['start'] < '2026-12-07 00:00:00' ) );
    }
}

/**
 * Fake WP_Query over $GLOBALS['posts']: filters by type, search term in the
 * title, the start-date meta query and post__not_in; orders by start date
 * for events, else keeps fixture order (stands in for relevance).
 */
class WP_Query {
    public $posts = [];
    public function __construct( array $q ) {
        $GLOBALS['queries'][] = $q;
        $rows = [];
        foreach ( $GLOBALS['posts'] as $id => $p ) {
            if ( $p['type'] !== $q['post_type'] || false === stripos( $p['title'], $q['s'] ) ) {
                continue;
            }
            if ( in_array( $id, $q['post__not_in'] ?? [], true ) ) {
                continue;
            }
            foreach ( $q['meta_query'] ?? [] as $m ) {
                $ok = '>=' === $m['compare'] ? $p['start'] >= $m['value'] : $p['start'] < $m['value'];
                if ( ! $ok ) {
                    continue 2;
                }
            }
            $rows[ $id ] = $p;
        }
        if ( 'meta_value' === ( $q['orderby'] ?? '' ) ) {
            uasort( $rows, fn( $a, $b ) => 'ASC' === $q['order'] ? strcmp( $a['start'], $b['start'] ) : strcmp( $b['start'], $a['start'] ) );
        }
        $this->posts = array_slice( array_keys( $rows ), 0, $q['posts_per_page'] );
    }
}

require $root . '/includes/class-safe.php';
require $root . '/includes/class-astra-compat.php';

$ls = ( new ReflectionClass( 'CE_Astra_Compat' ) )->newInstanceWithoutConstructor();

/* Fixture: one page, seven Christmas events (two upcoming), six posts. */
$GLOBALS['posts'] = [
    1  => [ 'type' => 'page', 'title' => 'Weihnachten im Verein' ],
    10 => [ 'type' => 'club_event', 'title' => 'Weihnachtsfeier', 'start' => '2022-12-16 19:00:00', 'group' => 'Frauenriege' ],
    11 => [ 'type' => 'club_event', 'title' => 'Weihnachtsfeier', 'start' => '2026-12-18 19:00:00', 'group' => 'Männerriege' ],
    12 => [ 'type' => 'club_event', 'title' => 'Weihnachtsfeier', 'start' => '2025-12-12 19:00:00', 'group' => 'Männerriege' ],
    13 => [ 'type' => 'club_event', 'title' => 'Weihnachtshöck', 'start' => '2026-12-11 18:00:00', 'group' => '' ],
    14 => [ 'type' => 'club_event', 'title' => 'Weihnachtsfeier', 'start' => '2024-12-13 19:00:00', 'group' => 'Jugend' ],
    15 => [ 'type' => 'club_event', 'title' => 'Weihnachtshöck', 'start' => '2023-12-15 18:00:00', 'group' => '' ],
    16 => [ 'type' => 'club_event', 'title' => 'Weihnachtsfeier', 'start' => '2021-12-17 19:00:00', 'group' => '' ],
    20 => [ 'type' => 'post', 'title' => 'Weihnachtsmarkt 2026' ],
    21 => [ 'type' => 'post', 'title' => 'Weihnachtsturnen' ],
    22 => [ 'type' => 'post', 'title' => 'Weihnachtsessen' ],
    23 => [ 'type' => 'post', 'title' => 'Weihnachtslauf' ],
    24 => [ 'type' => 'post', 'title' => 'Weihnachtsgruss' ],
    25 => [ 'type' => 'post', 'title' => 'Weihnachtsbaum' ],
];
$astra = [ 'post_type' => [ 'post', 'page', 'club_event' ], 's' => 'Weih', 'posts_per_page' => 10, 'paged' => 1 ];
$req   = new WP_REST_Request( [ 'post_type' => 'ast_queried:post:page:club_event' ] );

/* ── 1. Grouping ─────────────────────────────────────────────────────────── */
section( '1. Groups and limits' );
$GLOBALS['options'] = [ 'ce_hide_past_in_search' => '0' ];

$args = $ls->live_search_query_args( $astra, $req );
$ids  = $args['post__in'] ?? [];
$type = fn( $id ) => $GLOBALS['posts'][ $id ]['type'];
$seq  = array_values( array_unique( array_map( $type, $ids ) ) );
check( 'group order: pages, events, posts', [ 'page', 'club_event', 'post' ] === $seq, implode( ',', $seq ) );
check( 'ids carry the order', 'post__in' === ( $args['orderby'] ?? '' ) && ! isset( $args['s'] ) );
check( 'overall limit of 10 kept', 10 === count( $ids ), (string) count( $ids ) );
$count = array_count_values( array_map( $type, $ids ) );
check( 'no type above 5', max( $count ) <= 5, json_encode( $count ) );
check( 'every type keeps rows', 3 === count( $count ) && min( $count ) >= 1 );
check( 'the single page is not trimmed', 1 === ( $count['page'] ?? 0 ) );
$events = array_values( array_filter( $ids, fn( $id ) => 'club_event' === $type( $id ) ) );
check( 'upcoming events first, soonest on top', [ 13, 11 ] === array_slice( $events, 0, 2 ), implode( ',', $events ) );
check( 'then past events, most recent first', 12 === ( $events[2] ?? 0 ) );

$args = $ls->live_search_query_args( array_merge( $astra, [ 'posts_per_page' => 20 ] ), $req );
$count = array_count_values( array_map( $type, $args['post__in'] ) );
check( 'higher limit → 5 per type cap', 5 === $count['club_event'] && 5 === $count['post'], json_encode( $count ) );

$GLOBALS['options']['ce_live_search_grouped'] = '0';
check( 'setting off → Astra args untouched', $astra === $ls->live_search_query_args( $astra, $req ) );
$GLOBALS['options'] = [ 'ce_hide_past_in_search' => '0' ];
check( 'empty search → untouched', array_merge( $astra, [ 's' => '' ] ) === $ls->live_search_query_args( array_merge( $astra, [ 's' => '' ] ), $req ) );
check( 'no match → untouched', array_merge( $astra, [ 's' => 'zzz' ] ) === $ls->live_search_query_args( array_merge( $astra, [ 's' => 'zzz' ] ), $req ) );

/* ── 1b. Past events hidden (default) ───────────────────────────────────── */
section( '1b. Past events left out of the search' );
$GLOBALS['options'] = [];
check( 'on by default', CE_CPT::hide_past_in_search() );
$args   = $ls->live_search_query_args( $astra, $req );
$events = array_values( array_filter( $args['post__in'] ?? [], fn( $id ) => 'club_event' === $type( $id ) ) );
check( 'only upcoming events, soonest first', [ 13, 11 ] === $events, implode( ',', $events ) );
check( 'pages and posts still found', in_array( 1, $args['post__in'], true ) && in_array( 20, $args['post__in'], true ) );
check( 'past ids excluded from the query', ! array_diff( [ 10, 12, 14, 15, 16 ], $args['post__not_in'] ?? [] ) );
$GLOBALS['options']['ce_live_search_grouped'] = '0';
$args = $ls->live_search_query_args( $astra, $req );
check( 'ungrouped dropdown also drops past events', ! array_diff( [ 10, 12, 14, 15, 16 ], $args['post__not_in'] ?? [] ) && 'Weih' === $args['s'] );
$args = $ls->live_search_query_args( array_merge( $astra, [ 'post_type' => [ 'post', 'page' ] ] ), $req );
check( 'searches without events untouched', ! isset( $args['post__not_in'] ) );
$GLOBALS['options'] = [ 'ce_hide_past_in_search' => '0' ];

$cpt = file_get_contents( $root . '/includes/class-cpt.php' );
check( 'search results page drops past events too', false !== strpos( $cpt, "'exclude_past_from_search'" ) && false !== strpos( $cpt, '! $query->is_search()' ) );
check( 'admin search keeps every event', false !== strpos( $cpt, 'if ( is_admin() || ! $query->is_main_query()' ) );

/* ── 2. Context in titles ────────────────────────────────────────────────── */
section( '2. Title context' );

$resp = new WP_REST_Response( [ 'title' => [ 'rendered' => 'Weihnachtsfeier' ] ] );
$out  = $ls->live_search_result_context( $resp, new WP_Post( 11, 'club_event' ), $req )->get_data();
check( 'event: date and group', 'Weihnachtsfeier · 18.12.2026 · Männerriege' === $out['title']['rendered'], $out['title']['rendered'] );

$resp = new WP_REST_Response( [ 'title' => [ 'rendered' => 'Weihnachtshöck' ] ] );
$out  = $ls->live_search_result_context( $resp, new WP_Post( 13, 'club_event' ), $req )->get_data();
check( 'event without group: date only', 'Weihnachtshöck · 11.12.2026' === $out['title']['rendered'], $out['title']['rendered'] );

$resp = new WP_REST_Response( [ 'title' => [ 'rendered' => 'Weihnachtsmarkt' ] ] );
$out  = $ls->live_search_result_context( $resp, new WP_Post( 20, 'post', '13. November 2026' ), $req )->get_data();
check( 'post: publication date', 'Weihnachtsmarkt · 13. November 2026' === $out['title']['rendered'], $out['title']['rendered'] );

$resp = new WP_REST_Response( [ 'title' => [ 'rendered' => 'Weihnachten im Verein' ] ] );
$out  = $ls->live_search_result_context( $resp, new WP_Post( 1, 'page' ), $req )->get_data();
check( 'page: title unchanged', 'Weihnachten im Verein' === $out['title']['rendered'] );

$resp = new WP_REST_Response( [ 'title' => [ 'rendered' => 'Weihnachtsfeier' ] ] );
$out  = $ls->live_search_result_context( $resp, new WP_Post( 11, 'club_event' ), new WP_REST_Request( [ 'post_type' => 'club_event' ] ) )->get_data();
check( 'other REST requests keep the plain title', 'Weihnachtsfeier' === $out['title']['rendered'] );

$resp = new WP_REST_Response( [ 'title' => [ 'rendered' => 'A' ] ] );
$GLOBALS['posts'][99] = [ 'type' => 'club_event', 'title' => 'A', 'start' => '', 'group' => 'X<script>' ];
$out  = $ls->live_search_result_context( $resp, new WP_Post( 99, 'club_event' ), $req )->get_data();
check( 'context is escaped', 'A · X&lt;script&gt;' === $out['title']['rendered'], $out['title']['rendered'] );

echo "\n=== Summary ===\n  $passed / " . ( $passed + $failed ) . " passed\n";
exit( $failed ? 1 : 0 );
