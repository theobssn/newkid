<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '|@9wJD0sKJ~l#k91gbEqvBEANNke)E&%~:xwK~>mGpXb<Xzh<(ZD&#lih;??xcg>' );
define( 'SECURE_AUTH_KEY',   'eB,s9U%5OlO(]90};j;YPl<=a,xhb$$8^qk%,9SWnPm`%QC}x(|]A#!?-v&/@LET' );
define( 'LOGGED_IN_KEY',     '-?o6o)cy9aRB?i.7{47WRC{Ap=YB//od+hkKu1DqCbM9;9Cv!lKY+K`*(Ck1Do|H' );
define( 'NONCE_KEY',         '53:eFt0+;R}7(Mp2@)<pFD.]9CulR/e59v9*{E]95U7uF4Q;4m`6$Z%Y$?F2;fyT' );
define( 'AUTH_SALT',         '6&B-A)XOm-t6A!JTU4f0`(obQu?$tW.ngU^yPl);M nlu,u<:$aFpkUwo%~}pekp' );
define( 'SECURE_AUTH_SALT',  '@>.}. 7{0SR&#({<iVHG5Nxg/P4LA9#cdOXQXxlEEeIT+xm_M41]~=-L`AF~40a0' );
define( 'LOGGED_IN_SALT',    '@#W^QjnimM!m|K_?od}HQy[N1=SSJnQV@WBgSIN/[zS1iW]FI~)Z_=m_WEoms$/r' );
define( 'NONCE_SALT',        ';_e1=3a1NtZaIMiSIVx:&Q3H#}k{suH}/}4t|HH%_XvLqGrvCN:^A+${<.2}tI|1' );
define( 'WP_CACHE_KEY_SALT', ')ADlgm%(6:^$~97)Z= 0&Dtm1i*Bbl8t+ {^uzD2(4$B=Syb;Sdj)xtv7}Mk<8A2' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
