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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'user' );

/** Database password */
define( 'DB_PASSWORD', 'senhaFuerte2026*' );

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
define( 'AUTH_KEY',         'z/(Sa;|4,400|v0$5|XWc#+ERihjsbQenGQxElNykc-9qo6KWyEFVNcPhvagD=ON' );
define( 'SECURE_AUTH_KEY',  'N5;~>i6*;R~IW7Y}|vXS#R:(I:UW|UeY*6T|j[1L7(=-W!bw-8o Y7N2MbzXvaRY' );
define( 'LOGGED_IN_KEY',    'tEi)_HU9d0?lV6%51 qUkG`R>tRs@27V.&T!)hqU~BO:3Acr2[oH]z(?+nm4la!q' );
define( 'NONCE_KEY',        '{=]SHXG_`tCJ}P<o3W)OX:Fm#f!-4 Kird^ji#7EgrW6HGhl7:W1t?k:R.dxJkRu' );
define( 'AUTH_SALT',        'MqXOt-{Z}+c-F8LX^H}j5phZDVHgY5+ROOOt#9c&t&B9Wym:z_I>c,XXiRLPDU;2' );
define( 'SECURE_AUTH_SALT', 'g&V36Z4aocZ(U$2#Z.X%tN*en~GRHVk8pNz%#TkV>7Ml~H/T!,EW{OTi{k[ [bUF' );
define( 'LOGGED_IN_SALT',   '}D1Db~mFTLQCWo|qHcU_yLp,.z AhNW<+3jsu[ZK^6$FpE]tr|C5]J,}M{dbV`5<' );
define( 'NONCE_SALT',       '0>*j v}0jZA.g*;(qdiR :Y,ZeEmZ<;&H8W*v7#PzUJW%k!_y/dy^kxnao%tYl$f' );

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
