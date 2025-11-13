<?php
define( 'WP_CACHE', true );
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
define( 'DB_NAME', 'u521485282_JpTI0' );

/** Database username */
define( 'DB_USER', 'u521485282_NUW4W' );

/** Database password */
define( 'DB_PASSWORD', 'L4mbiYdd6f' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          '4A{Jx/lfSi|B%F]0Y&5_v3?2Nf_AB3uiA37t@tH+IY7dC0{#H!j$tH^yOJ>5>T*y' );
define( 'SECURE_AUTH_KEY',   'b;r{6b!=|)`Wnkj_Xn!E9KiyJzozNf&6#TCJA} 9!bEz]rT30T%!?sa]ZA,LnYz@' );
define( 'LOGGED_IN_KEY',     '(Fa<d;F5`=Vl/P;te%wy%Md52f 9slYMm|*=fCDxwADlDn`c1*292JD1+?$#!vG1' );
define( 'NONCE_KEY',         'gx8,9p9y/EoaA?|w} ?sJ!x-{ZDK}9L ~O+t_e#~=d51KlP7ca@G1F$%k.~wXC_I' );
define( 'AUTH_SALT',         '|pJ662 e+P~_s~}un=tTlfaKuP1m2W)<j[W/z5a L$o7vk&r|;+:>F-aD:I:*=U;' );
define( 'SECURE_AUTH_SALT',  'm@L12 VL7$B[^.>=oEwdNFKl8DWNvdk{nUep7VQAi|ndw#|pHZ{v(><$5*Xd1&C|' );
define( 'LOGGED_IN_SALT',    'xC=R3#-wVD3pC{=4Dw$|)lbuiWHwgX6r#{|*bWrMHNxW{g`fJ>{TuerJG>d4m1!,' );
define( 'NONCE_SALT',        'xoCZJaKGKK>4OrONI-@e[UtP6?_5T~`bU*}D6TV_~Hyk9xeXQ-$!_%mz|?(lz[>!' );
define( 'WP_CACHE_KEY_SALT', 'dINioF2Gxm!AC^5i3F]2<?z(,5hRO]sbW3yfWv[uAVc,*{9P42k~-K:=5~jO:w!8' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'aso_';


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

define( 'FS_METHOD', 'direct' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
