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
define( 'DB_NAME', 'wp-server' );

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
define( 'AUTH_KEY',         'Q 6F.yfh)P^@}G#c]TMiPq0e#KifSZ:^zDcp4^o*nnVh1Q2Q6EPuMg+|8._]su99' );
define( 'SECURE_AUTH_KEY',  'r*~g_+6`u4twr7hd~1C:BVBgaeQ^1c(}mvs3~uqM-O[d#Uz]q,[=;&ePRplTH@Rk' );
define( 'LOGGED_IN_KEY',    'AZ:T}F)mkoH5%t%`vBv,**8,^y!zML%yeP<J/bFbo!:WbQm,MD59got@l?Naziou' );
define( 'NONCE_KEY',        '8)uUU05<}Y[PHX%T;]]<=x65Bn}+g Aa$l~;Oxk]]rb2_ .}l 7j]C/3s7eep0Dg' );
define( 'AUTH_SALT',        'twjY6},T{~e<$)*y|+rFWIZ^)2a/?_f$=4`>`_}wJMm+pj>:f*33fqqjxtZV|$1q' );
define( 'SECURE_AUTH_SALT', '2|0qfJS{$M<i~<4.?=M!sCTu;W/}+tA7(tfsNbzUhnDYqoP}T`},>pI?,c~(FB/)' );
define( 'LOGGED_IN_SALT',   '|iSBpXayIqG*{Kk7`VwRuow:}d{ada=}7rx75x(cT5JH;9tQ>9VOc2?MK=C!0O5)' );
define( 'NONCE_SALT',       'GpAjsB~gOb$5DKZ8{AW-O.D$OL)^j3]p?eBnpZmX4fk%nj%K%NLIH~x@+X:{!|B|' );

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
