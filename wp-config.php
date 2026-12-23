
<?php
/**
 */

/* Database Settings */
define( 'DB_NAME', getenv('DB_NAME') ?: 'bank' );
define( 'DB_USER', getenv('DB_USER') ?: 'avnadmin' );
define( 'DB_PASSWORD', getenv('DB_PASSWORD') ?: '' );
define( 'DB_HOST', getenv('DB_HOST') ?: 'localhost' );

define( 'MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/* Authentication Keys */
define( 'AUTH_KEY', getenv('AUTH_KEY') ?: 'replace-this-key' );
define( 'SECURE_AUTH_KEY', getenv('SECURE_AUTH_KEY') ?: 'replace-this-key' );
define( 'LOGGED_IN_KEY', getenv('LOGGED_IN_KEY') ?: 'replace-this-key' );
define( 'NONCE_KEY', getenv('NONCE_KEY') ?: 'replace-this-key' );

define( 'AUTH_SALT', getenv('AUTH_SALT') ?: 'replace-this-salt' );
define( 'SECURE_AUTH_SALT', getenv('SECURE_AUTH_SALT') ?: 'replace-this-salt' );
define( 'LOGGED_IN_SALT', getenv('LOGGED_IN_SALT') ?: 'replace-this-salt' );
define( 'NONCE_SALT', getenv('NONCE_SALT') ?: 'replace-this-salt' );

/* Database Table Prefix */
$table_prefix = 'wp_';

/* Debug Mode */
define( 'WP_DEBUG', false );

/* Website URL */
define( 'WP_HOME', 'https://webdesign-qjvn.onrender.com' );
define( 'WP_SITEURL', 'https://webdesign-qjvn.onrender.com' );

/* Render Reverse Proxy Configuration */
if ( isset($_SERVER['HTTP_X_FORWARDED_HOST']) ) {
    $_SERVER['HTTP_HOST'] = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_HOST'])[0]);
}

if ( isset($_SERVER['HTTP_X_FORWARDED_PROTO']) ) {
    $forwarded_proto = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_PROTO'])[0]);

    if ( $forwarded_proto === 'https' ) {
        $_SERVER['HTTPS'] = 'on';
        $_SERVER['SERVER_PORT'] = 443;
    }
}

/* WordPress Absolute Path */
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

/* Load WordPress */
require_once ABSPATH . 'wp-settings.php';
