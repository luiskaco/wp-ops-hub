<?php
/**
 * Prueba de la verificación de la clave secreta de Modern WP Migrator.
 *
 * Comprueba que `ai1wm_verify_secret_key()` acepta solo la clave guardada y rechaza
 * claves distintas, vacías, nulas o que no son texto. No modifica la clave real.
 *
 * Uso:
 *   php tests/modern-wp-migrator/secret-key-smoke.php
 *
 * Se niega a correr si el sitio no parece local.
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( "Solo CLI.\n" );
}

$host = getenv( 'EH_TEST_HOST' ) ?: 'pluginwordpress.test';
if ( ! preg_match( '/(\.test|\.local|localhost)$/', $host ) && '1' !== getenv( 'EH_TESTS_ALLOW' ) ) {
	exit( "Rechazado: el host '$host' no parece local.\n" );
}

$_SERVER['HTTP_HOST']      = $host;
$_SERVER['SERVER_NAME']    = $host;
$_SERVER['REMOTE_ADDR']    = '127.0.0.1';
$_SERVER['REQUEST_METHOD'] = 'GET';

require dirname( __DIR__, 2 ) . '/wp-load.php';

if ( ! function_exists( 'ai1wm_verify_secret_key' ) ) {
	exit( "Modern WP Migrator no está cargado: actívalo en el WordPress local.\n" );
}

$original = get_option( AI1WM_SECRET_KEY );
$fails    = 0;

$check = static function ( string $label, bool $expected_ok, $input ) use ( &$fails ): void {
	try {
		$ok = true === ai1wm_verify_secret_key( $input );
	} catch ( Ai1wm_Not_Valid_Secret_Key_Exception $e ) {
		$ok = false;
	}
	$pass = ( $ok === $expected_ok );
	echo ( $pass ? 'ok   ' : 'FALLA' ) . ' ' . $label . PHP_EOL;
	if ( ! $pass ) {
		++$fails;
	}
};

try {
	update_option( AI1WM_SECRET_KEY, 'clave-de-prueba-123', false );

	$check( 'clave correcta se acepta', true, 'clave-de-prueba-123' );
	$check( 'clave distinta se rechaza', false, 'clave-de-prueba-124' );
	$check( 'clave con prefijo correcto se rechaza', false, 'clave-de-prueba-12' );
	$check( 'cadena vacía se rechaza', false, '' );
	$check( 'null se rechaza', false, null );
	$check( 'arreglo se rechaza', false, array( 'clave-de-prueba-123' ) );

	update_option( AI1WM_SECRET_KEY, '', false );
	$check( 'clave guardada vacía: vacío se rechaza', false, '' );
	$check( 'clave guardada vacía: null se rechaza', false, null );
} finally {
	update_option( AI1WM_SECRET_KEY, $original, false );
}

echo $fails ? "\n$fails prueba(s) fallaron.\n" : "\nTodo en orden.\n";
exit( $fails ? 1 : 0 );
