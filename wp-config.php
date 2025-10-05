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
define( 'DB_NAME', "u421196162_principal" );

/** Database username */
define( 'DB_USER', "u421196162_principal" );

/** Database password */
define( 'DB_PASSWORD', "Sucesso2025#@!" );

/** Database hostname */
define( 'DB_HOST', "localhost" );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define( 'DISABLE_WP_CRON', true );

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
define( 'AUTH_KEY',         'zji(iRrk2Fa.:qor-^YBq?Pt<{rM4zQ/>$ygWE|Os7$J.>,,EqH`(1.dAB7r/xd)' );
define( 'SECURE_AUTH_KEY',  'RM6HdlE4aVY+}KGS!Y{EnE%SRI xY8Zovxo`L5S9I2|knmu>^f;@!D$,`|,#*6:s' );
define( 'LOGGED_IN_KEY',    'x:58NKt2)EWl4ae(m`9y+<@0yS1k#hXxiV~ !>RfW2+64(`$i8~;PYiFdW3al)}r' );
define( 'NONCE_KEY',        'W?5KEs1ma*|+ =0XlCYl-w=etP0sTA87o?6)3AmGA64hAh>rclF&`OPs}h(OZK@B' );
define( 'AUTH_SALT',        '?zrr&*#;r=xx{TJjx34W%Lr&(U 97Cby?SM!cDird{L?A,YUM]9!sLuBkPuKG?Sf' );
define( 'SECURE_AUTH_SALT', 'rCsl9eu2X_aJmcF=Gq`nY,hn+ruE)QZAY#FyaL#9#E-Rt_NOgUQ)S>jz1ZlMXLWU' );
define( 'LOGGED_IN_SALT',   'x+f#iCb7KG9<CmZXjMVQqv#M@>K+Osn@VgoVeu^WQgW!`fs=p3`%EAWt$kJ&.p8[' );
define( 'NONCE_SALT',       'Z*t_Ncdhh1;EP%ZH+pz$/Cs2Ui7>S+_M}&73usYTo(i@iIImZqP,sZOZ.cl{V~8G' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
	define( 'ABSPATH', dirname(__FILE__) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';