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
define( 'AUTH_KEY',          'n{gZH}A&sf4y=6C1jMM v+C9vMhBiABa.Kx!:+?C[G3v4#&^v rgA1%%gqw%.n?.' );
define( 'SECURE_AUTH_KEY',   '{y2u96E+jQ,cD<y19}dj,}EtpI/lokQ?XDX}v1.aTw52g~9>XtJSS(;a<jk#O%m*' );
define( 'LOGGED_IN_KEY',     'fs-u6{^GP!E!1I%/w/R6ZtzJ6&v5.d1Yex}u_}Y0}+M#|wh.%Wq5yFEN`xqlTNHI' );
define( 'NONCE_KEY',         '}1D ucUI$_Sxs;m|a@!})pG>xci}_@TPzF=Q,M.ZD/*uKS=ByJdupw!Mm+Y_$f8Y' );
define( 'AUTH_SALT',         'FsrJvHh>/[K5|S3/A(<G00u{;:J3rNX3qKp^Z4>`ok8m:63]`CKd`.x6[-Cr*ZJ~' );
define( 'SECURE_AUTH_SALT',  '7He06jJoV9(I,jWP8[3|Q^[HvOx]|*g1Ami>YaA=Pw_o:5/]o$y;3QzO_R2:m$2Z' );
define( 'LOGGED_IN_SALT',    'Ul{T&,GyXzM9[,(loAxSl.-Q<Ca1%euu[m{?<|^u3P/yYqXyD`fwffndcHe2/= P' );
define( 'NONCE_SALT',        'J>k8>5 M^na$[dLAQmKVF=DoE,eyVs2?_RgQbKgc+,|hvl2E2RhtTe_VjAkhE&&)' );
define( 'WP_CACHE_KEY_SALT', '6u#`aF51VGm8~FXV~f,-,GoyUB@<!No6IgW#weZz2#TgseZ>zhUH<Bj5ol6~RMv0' );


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
