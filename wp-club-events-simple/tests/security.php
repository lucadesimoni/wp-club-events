<?php
/**
 * Security hardening tests — no WordPress required.
 *
 * Covers the subscribe form (spam trap, rate limit, no e-mail flood, no
 * disclosure of who is subscribed, clean-up of unconfirmed sign-ups),
 * member submissions (no new terms, valid dates), password-protected events
 * in listings, colour values and line breaks in calendar files.
 *
 * Run: php wp-club-events-simple/tests/security.php
 */

define( 'ABSPATH', __DIR__ . '/' );
define( 'HOUR_IN_SECONDS', 3600 );
define( 'DAY_IN_SECONDS', 86400 );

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
function section( string $t ): void { echo "\n=== $t ===\n"; }

/* ── WordPress stubs ──────────────────────────────────────────────────── */
class JsonExit extends Exception { public $ok; public $data; public function __construct( $ok, $data ) { $this->ok = $ok; $this->data = $data; } }
$GLOBALS['opts'] = [];
$GLOBALS['transients'] = [];
$GLOBALS['mails'] = [];
$GLOBALS['terms'] = [ 'event_category' => [ 'wettkampf' ], 'event_type' => [ 'aktive' ] ];
$GLOBALS['caps'] = [];

function __( $s, $d = null ) { return $s; }
function esc_html__( $s, $d = null ) { return $s; }
function add_action( ...$a ) {}
function add_filter( ...$a ) {}
function add_shortcode( ...$a ) {}
function apply_filters( $h, $v ) { return $v; }
function get_option( $k, $d = false ) { return $GLOBALS['opts'][ $k ] ?? $d; }
function check_ajax_referer( ...$a ) { return true; }
function wp_unslash( $v ) { return $v; }
function sanitize_text_field( $s ) { return trim( preg_replace( '/[\r\n\t ]+/', ' ', strip_tags( (string) $s ) ) ); }
function sanitize_textarea_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_email( $s ) { return trim( (string) $s ); }
function sanitize_title( $s ) { return strtolower( preg_replace( '/[^a-z0-9-]/i', '', (string) $s ) ); }
function sanitize_hex_color( $c ) { return preg_match( '/^#([A-Fa-f0-9]{3}){1,2}$/', (string) $c ) ? $c : null; }
function is_email( $e ) { return (bool) filter_var( $e, FILTER_VALIDATE_EMAIL ); }
function term_exists( $slug, $tax ) { return in_array( $slug, $GLOBALS['terms'][ $tax ] ?? [], true ) ? [ 'term_id' => 1 ] : null; }
function wp_send_json_success( $d = null ) { throw new JsonExit( true, $d ); }
function wp_send_json_error( $d = null ) { throw new JsonExit( false, $d ); }
function get_transient( $k ) { return $GLOBALS['transients'][ $k ] ?? false; }
function set_transient( $k, $v, $t ) { $GLOBALS['transients'][ $k ] = $v; return true; }
function wp_salt( $s ) { return 'salt'; }
function current_time( $t ) { return 'timestamp' === $t ? 1796660000 : gmdate( 'Y-m-d H:i:s', 1796660000 ); }
function home_url( $p = '' ) { return 'https://example.test' . $p; }
function add_query_arg( $a, $u ) { return $u . '?' . http_build_query( $a ); }
function get_bloginfo( $k ) { return 'Club'; }
function strip_shortcodes( $s ) { return preg_replace( '/\[[^\]]+\]/', '', $s ); }
function wp_strip_all_tags( $s ) { return trim( strip_tags( $s ) ); }
function wp_trim_words( $s, $n ) { return implode( ' ', array_slice( preg_split( '/\s+/', trim( $s ) ), 0, $n ) ); }
function get_term_meta( $id, $k, $s ) { return $GLOBALS['term_color'] ?? ''; }
function is_user_logged_in() { return true; }
function current_user_can( $cap, ...$a ) { return in_array( $cap, $GLOBALS['caps'], true ); }
function get_current_user_id() { return 7; }
function wp_insert_post( $a, $e ) { $GLOBALS['inserted'] = $a; return 99; }
function update_post_meta( $id, $k, $v ) { $GLOBALS['meta'][ $k ] = $v; }
function wp_set_object_terms( $id, $t, $tax ) { $GLOBALS['set_terms'][ $tax ] = $t; }
function esc_html( $s ) { return htmlspecialchars( (string) $s ); }
function wp_get_current_user() { return (object) [ 'display_name' => 'M' ]; }
function admin_url( $p ) { return $p; }
function is_wp_error( $x ) { return false; }
function get_post_meta( ...$a ) { return ''; }

class CE_Mailer { public static function send( $to, $subject, $args, $att = [] ) { $GLOBALS['mails'][] = $to; return true; } }
class CE_Safe { public static function action( $n, $cb ) { return $cb; } public static function renderer( $n, $cb ) { return $cb; } }

class FakeDB {
    public $prefix = 'wp_';
    public $rows = [];
    public $queries = [];
    public function prepare( $q, ...$a ) { return [ $q, $a ]; }
    public function get_row( $p ) {
        foreach ( $this->rows as $r ) { if ( $r->email === $p[1][1] ) { return $r; } }
        return null;
    }
    public function query( $p ) { $this->queries[] = $p; return 0; }
    public function insert( $t, $d ) { $this->rows[] = (object) $d; }
    public function update( $t, $d, $w ) { foreach ( $this->rows as $r ) { if ( $r->email === $w['email'] ) { foreach ( $d as $k => $v ) { $r->$k = $v; } } } }
}
$GLOBALS['wpdb'] = new FakeDB();

require $root . '/includes/class-subscription.php';
require $root . '/includes/class-frontend-submit.php';

function subscribe( array $post, string $ip = '1.2.3.4' ) {
    $_POST = $post;
    $_SERVER['REMOTE_ADDR'] = $ip;
    $sub = ( new ReflectionClass( 'CE_Subscription' ) )->newInstanceWithoutConstructor();
    try { $sub->handle_subscribe(); } catch ( JsonExit $e ) { return $e; }
    return null;
}

/* ── 1. Subscribe form ───────────────────────────────────────────────── */
section( '1. Subscribe form' );
$ok = subscribe( [ 'email' => 'anna@example.ch', 'name' => 'Anna' ] );
check( 'valid sign-up succeeds', $ok && $ok->ok );
check( 'one confirmation e-mail sent', [ 'anna@example.ch' ] === $GLOBALS['mails'] );
check( 'unconfirmed sign-ups older than 7 days are purged', false !== strpos( $GLOBALS['wpdb']->queries[0][0] ?? '', 'confirmed = 0 AND created_at <' ) );

$again = subscribe( [ 'email' => 'anna@example.ch', 'name' => 'Anna' ], '5.6.7.8' );
check( 'repeat within 10 minutes: same answer', $again->ok && $again->data === $ok->data );
check( 'repeat within 10 minutes: no second e-mail', 1 === count( $GLOBALS['mails'] ) );

$GLOBALS['wpdb']->rows[0]->confirmed = 1;
$GLOBALS['transients'] = [];
$conf = subscribe( [ 'email' => 'anna@example.ch' ], '9.9.9.9' );
check( 'already subscribed: same answer as a new sign-up', $conf->ok && $conf->data === $ok->data, (string) $conf->data );
check( 'already subscribed: no e-mail', 1 === count( $GLOBALS['mails'] ) );

$bot = subscribe( [ 'email' => 'bot@example.ch', 'ce_website' => 'http://spam' ], '8.8.8.8' );
check( 'spam trap: bot gets the normal answer', $bot->ok );
check( 'spam trap: nothing stored, nothing sent', 1 === count( $GLOBALS['wpdb']->rows ) && 1 === count( $GLOBALS['mails'] ) );

$GLOBALS['transients'] = [];
$last = null;
for ( $i = 0; $i < 11; $i++ ) {
    $last = subscribe( [ 'email' => "u$i@example.ch" ], '7.7.7.7' );
}
check( '11th request from one address within an hour is refused', ! $last->ok );
check( 'other visitors are not affected', subscribe( [ 'email' => 'x@example.ch' ], '6.6.6.6' )->ok );

$bad = subscribe( [ 'email' => 'not-an-email' ], '4.4.4.4' );
check( 'invalid address refused', ! $bad->ok );
$long = subscribe( [ 'email' => str_repeat( 'a', 190 ) . '@example.ch' ], '4.4.4.5' );
check( 'over-long address refused', ! $long->ok );
$GLOBALS['transients'] = [];
subscribe( [ 'email' => 'longname@example.ch', 'name' => str_repeat( 'N', 500 ) ], '4.4.4.6' );
$row = end( $GLOBALS['wpdb']->rows );
check( 'name stored with at most 100 characters', 100 === mb_strlen( $row->name ) );

/* ── 2. Member submissions ───────────────────────────────────────────── */
section( '2. Member submissions' );
$GLOBALS['opts']['ce_self_service_enabled'] = '1';
function submit( array $post ) {
    $_POST = $post + [ 'ce_submit_nonce' => 'x' ];
    $GLOBALS['set_terms'] = [];
    $f = ( new ReflectionClass( 'CE_Frontend_Submit' ) )->newInstanceWithoutConstructor();
    try { $f->handle_submit(); } catch ( JsonExit $e ) { return $e; }
    return null;
}
$r = submit( [ 'title' => 'Turnfest', 'start_date' => '2027-06-25T09:00', 'category' => 'neue-kategorie', 'event_type' => 'aktive' ] );
check( 'submission accepted', $r->ok, (string) $r->data );
check( 'unknown category is not created', ! isset( $GLOBALS['set_terms']['event_category'] ) );
check( 'existing group is kept', [ 'aktive' ] === ( $GLOBALS['set_terms']['event_type'] ?? null ) );
check( 'members cannot publish directly', 'pending' === $GLOBALS['inserted']['post_status'] );
$r = submit( [ 'title' => 'X', 'start_date' => 'kein datum' ] );
check( 'unreadable start date refused', ! $r->ok );
$r = submit( [ 'title' => 'X', 'start_date' => '2027-06-25T09:00', 'end_date' => '2027-06-24T09:00' ] );
check( 'end before start refused', ! $r->ok );

/* ── 3. Listings, colours, calendar files ────────────────────────────── */
section( '3. Listings, colours, calendar files' );
require $root . '/includes/class-cpt.php';
$p = (object) [ 'post_password' => 'geheim', 'post_excerpt' => '', 'post_content' => 'Nur für Mitglieder: Treffpunkt beim Hintereingang' ];
check( 'password-protected event: no excerpt', '' === CE_CPT::public_excerpt( $p ) );
$p = (object) [ 'post_password' => '', 'post_excerpt' => '', 'post_content' => 'Hallo [gallery ids="1"] <b>Welt</b>' ];
check( 'excerpt without shortcodes and tags', 'Hallo Welt' === CE_CPT::public_excerpt( $p ), CE_CPT::public_excerpt( $p ) );
$GLOBALS['term_color'] = 'red;background:url(//evil.test/x)';
check( 'invalid stored colour falls back to the theme colour', 'var(--ce-primary)' === CE_CPT::type_color( 1 ) );
$GLOBALS['term_color'] = '#3b82f6';
check( 'valid colour kept', '#3b82f6' === CE_CPT::type_color( 1 ) );

$src = file_get_contents( $root . '/includes/class-ics-export.php' );
preg_match( '/private function ics_escape\( \$str \) \{(.*?)\n    \}/s', $src, $m );
$ics_escape = eval( 'return function ( $str ) {' . $m[1] . '};' ); // phpcs:ignore -- test helper: runs the plugin's own escaping function.
$out = $ics_escape( "Treffpunkt\rATTACH:http://evil.test\r\nURL:x" );
check( 'calendar text: no raw line break survives', false === strpbrk( $out, "\r\n" ), json_encode( $out ) );
check( 'calendar text: line breaks become \\n', 2 === substr_count( $out, '\\n' ) );

echo "\n=== Summary ===\n  $passed / " . ( $passed + $failed ) . " passed\n";
exit( $failed ? 1 : 0 );
