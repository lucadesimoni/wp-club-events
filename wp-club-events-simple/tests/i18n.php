<?php
/**
 * German translations are complete and consistent.
 *
 * - every translatable string in PHP and JS has a German translation (de_DE),
 * - the block editor gets its own JSON translation file per locale,
 * - formal locales (de_DE_formal, de_CH) never address the reader with "du",
 * - Swiss locales never use "ß",
 * - placeholders (%s, %d) survive translation.
 *
 * Run: php wp-club-events-simple/tests/i18n.php
 */

$root    = dirname( __DIR__ );
$domain  = 'wp-club-events-simple';
$pass    = 0;
$fail    = 0;
function check( $label, $ok, $detail = '' ) {
	global $pass, $fail;
	$ok ? $pass++ : $fail++;
	echo ( $ok ? '  PASS  ' : '  FAIL  ' ) . $label . ( $ok || '' === $detail ? '' : "\n        " . $detail ) . "\n";
}

function read_po( $file ) {
	$out = [];
	if ( ! is_file( $file ) ) {
		return $out;
	}
	$id = null;
	foreach ( file( $file ) as $line ) {
		if ( preg_match( '/^msgid "(.*)"$/', $line, $m ) ) {
			$id = stripcslashes( $m[1] );
		} elseif ( null !== $id && preg_match( '/^msgstr "(.*)"$/', $line, $m ) ) {
			if ( '' !== $id ) {
				$out[ $id ] = stripcslashes( $m[1] );
			}
			$id = null;
		}
	}
	return $out;
}

// Collect source strings.
$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ) );
$src   = [];
$js    = [];
$re    = '/\b(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(\s*([\'"])((?:\\\\.|(?!\1).)*)\1\s*,\s*[\'"]' . $domain . '[\'"]/s';
foreach ( $files as $file ) {
	$path = $file->getPathname();
	if ( false !== strpos( $path, '/tests/' ) || ! preg_match( '/\.(php|js)$/', $path ) ) {
		continue;
	}
	preg_match_all( $re, file_get_contents( $path ), $m );
	foreach ( $m[2] as $i => $s ) {
		$s = '"' === $m[1][ $i ] ? stripcslashes( $s ) : str_replace( "\\'", "'", $s );
		$src[ $s ] = true;
		if ( substr( $path, -strlen( 'blocks/index.js' ) ) === 'blocks/index.js' ) {
			$js[ $s ] = true;
		}
	}
}

echo "=== Coverage ===\n";
$de      = read_po( "$root/languages/$domain-de_DE.po" );
$missing = array_diff_key( $src, $de );
check( count( $src ) . ' source strings, all translated in de_DE', ! $missing, implode( ' | ', array_slice( array_keys( $missing ), 0, 10 ) ) );

echo "\n=== Locales ===\n";
$hash = md5( 'blocks/index.js' );
foreach ( [ 'de_DE', 'de_DE_formal', 'de_CH', 'de_CH_informal', 'de_AT' ] as $locale ) {
	$po = read_po( "$root/languages/$domain-$locale.po" );
	check( "$locale: .po and .mo present", $po && is_file( "$root/languages/$domain-$locale.mo" ) );
	$json = json_decode( (string) @file_get_contents( "$root/languages/$domain-$locale-$hash.json" ), true );
	$msgs = $json['locale_data']['messages'] ?? [];
	check( "$locale: block editor JSON has all " . count( $js ) . ' editor strings', ! array_diff_key( $js, $msgs ) );

	$bad = [];
	foreach ( $po as $id => $text ) {
		preg_match_all( '/%[sd]/', $id, $a );
		preg_match_all( '/%[sd]/', $text, $b );
		if ( $a[0] !== $b[0] ) {
			$bad[] = $id;
		}
	}
	check( "$locale: placeholders kept", ! $bad, implode( ' | ', $bad ) );

	if ( in_array( $locale, [ 'de_DE_formal', 'de_CH' ], true ) ) {
		$du = array_keys( array_filter( $po, fn( $t ) => preg_match( '/\b(du|dich|dir|dein|deine|deinen|deinem|deiner|deines|Du|Dein|Deine)\b/u', $t ) ) );
		check( "$locale: formal (no \"du\")", ! $du, implode( ' | ', array_slice( $du, 0, 5 ) ) );
	}
	if ( 0 === strpos( $locale, 'de_CH' ) ) {
		$sz = array_keys( array_filter( $po, fn( $t ) => false !== strpos( $t, 'ß' ) ) );
		check( "$locale: Swiss spelling (no ß)", ! $sz, implode( ' | ', array_slice( $sz, 0, 5 ) ) );
	}
}

echo "\n=== Summary ===\n  $pass / " . ( $pass + $fail ) . " passed\n";
exit( $fail ? 1 : 0 );
