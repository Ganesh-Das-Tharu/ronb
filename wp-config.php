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
define( 'DB_NAME', 'ronb' );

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
define( 'AUTH_KEY',         'mS!{wM41?O/V8!:&GYf8r,Ri}o^L^0~zRl6`i]_n-q&>&H]++J(,,PBhLF?M,/43' );
define( 'SECURE_AUTH_KEY',  '!~70KADGgM),l12P7A? ?gmrMWZ_p$*3+29>`HeO|p)I%]XbnXDo~APBfll+Y/TO' );
define( 'LOGGED_IN_KEY',    '?bllNqyV@RDZ}*gtE(>Ps1&e&5Us/X.e]|hDW1G-V3 {/u3rbO[,gJjEK1}7?A&Z' );
define( 'NONCE_KEY',        '+S),#u^|z;-iOhXAKf<Q3[Z^I_t?fBn#tgO6W*~m`?KH1<+NZ0b J{&!_#ms[!u9' );
define( 'AUTH_SALT',        'iJEtUbyh&o?N}BlZ=FgvkzeFkYoGvvo>R7MmPG-}zln= Hh6:)4GP|)R|Q$yJ4(f' );
define( 'SECURE_AUTH_SALT', 'SOKG<o9JSM-/ib8}Y1VKaQ=6z_n4iaW~/MJc%2G-aO)cD#W*}NQ$LQ4EyCtwnnK,' );
define( 'LOGGED_IN_SALT',   'C!JUpa@82dx}^,kC*frp_k{}Ge$h@J*yBC.%eLK*(n,DYA=#jTiT<^ h]hmdW/[<' );
define( 'NONCE_SALT',       'c,@k QH0?Eg@ vGAVi. ttBM}Gl3C/:}j}eVB(_ZHw|0]SDfO:bCJ_uJDd<F>L*z' );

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
