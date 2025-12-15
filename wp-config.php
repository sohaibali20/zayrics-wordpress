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
define( 'AUTH_KEY',         '5PcE(}c;:W|Qu.COZ4[zn_&IIj|.9evzgo#-S~_ebFg,Iur3v<_[XZS::o1t9{OL' );
define( 'SECURE_AUTH_KEY',  'F^;<tSCpho>r!iZ?D_~Taj9Peu|1yO|G*/fbl>X.{t%NF$1,,X:KE<z(eB$n0Q;<' );
define( 'LOGGED_IN_KEY',    '_c<:r=t:pu{8m `*IIKl(oE^R@8UyA4h=QQ*&8&c?-/Amn4z#o~6L(untxS5{+|G' );
define( 'NONCE_KEY',        '[g142e-CZQgJ,BQtg4doFiU-)Y&2%U/Z,eK}thyp,YpN*|8-1vtWi+6c$nh;LB07' );
define( 'AUTH_SALT',        'XWCu`{&-LI:E~wp>m;w23hnVDRQ[%}$F=IIex0T@SGU+ar$+H&*-6qr@9< *+DDd' );
define( 'SECURE_AUTH_SALT', 'X5ds;j?,x.RK,.Ta!9I:h6]bZlm#:9v|-bla(B@A=?tf569V}9)W_.aoC9V[Ej)J' );
define( 'LOGGED_IN_SALT',   '~}@*&`Yb$Z!9)8k-p9hn?~B3x@9)S55qxm#yo2b=*-0@KBooVrjQ~v.FAJz/<jOl' );
define( 'NONCE_SALT',       '>|HNv[lFKz)XU>XJX^*B*yj9fC%|YbLM,4Mn4!rWhp[LX3<cs 3M]$[h~u6-1Ti<' );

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
