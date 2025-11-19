<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'donboscopalabek' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'vbhs;?-G:;vOaT/6xyR }326dU#q~h{dLe{:uvU%?I*;8{J&wb<=]_)*YVtOx+)U' );
define( 'SECURE_AUTH_KEY',  '-HAJ*K,e7z?-uX T_a]L[~tvex(Whxu2H!(:@W[p>zM)ZiP}SJ]&e`;ro[d.U|j[' );
define( 'LOGGED_IN_KEY',    'VUmP.$^k9NU@:k]bd_wvj@`hn.GCI*k5:ppk~lV+k?RozA#YIhVSdyvVLJfo|ehp' );
define( 'NONCE_KEY',        '0k(thcut5}Yercg@$<k{w>&m0jc^.[zjQ^/tR7;$uA$zmGqu%J:gRsFa#!-gS4H}' );
define( 'AUTH_SALT',        '@d3BSd7#ogI^D+RX& 7)/~W68aA:ZAw@l73IXVp=teTF=n:0k9R| 9B>Yr/-Z{8l' );
define( 'SECURE_AUTH_SALT', 'Kge~G5GDi tJEyp=DHUAzN@e9pvZpK<+9$S[4KOd8Ev3Zp267wWS=9i0^SmAJDeC' );
define( 'LOGGED_IN_SALT',   'AHLQCR|!?eS,Ou8Hi<6tbpKoK=etxhcK,B4^>exX!x2sRH*}GKn. NiR{Lej0rs}' );
define( 'NONCE_SALT',       't4?Un-natEFH*fkHgn{?gW<L1P<0,y3xJedV6`)x9U]&H#@y&vzqXhTEQY5)cdw3' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
