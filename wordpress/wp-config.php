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
define( 'DB_NAME', 'xampptestdb' );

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
define( 'AUTH_KEY',         'hR18xiId9Gx[S $;K^3U=]1Dqz2@24B879aNmE:vdz,}N#U)Ub9eoPdObJ:EoO6X' );
define( 'SECURE_AUTH_KEY',  'ExQ3X yibQzYm3IQfE+ggboD.&R)}R}u&5Q=c1:.l8-8,m=!+u$yM+`q`s~#6rp;' );
define( 'LOGGED_IN_KEY',    'V0X+hKT3>*ULJJh*L9tC^9e|y?qb`6o^5a4?Ds-@Fb!9b9iESYBvxIwd+<i_.XWp' );
define( 'NONCE_KEY',        'X??g$91mG%cA+91KHHNhyUGw,]14DYbU]9wV?Ht@CmVE(.`sdU[j 0Sv)9([+Cv=' );
define( 'AUTH_SALT',        'i/$xt /v22>N~:S}kEb|s*PBY>wlLp>Q~L4=~L[ uaFv=_$-p;Mdnkah+3[Cjz!G' );
define( 'SECURE_AUTH_SALT', 'uy|yq9qS[p%0yeP~|silL(Kb`1V1r/:Yw[U)uk6NNE}!*S^PhW`UTC[:3LH9-K-I' );
define( 'LOGGED_IN_SALT',   '}zv;J]QctkBQ^1?0~WxS*6<mvzD/!JK!sN8u$1jH=v^ECkp+od#/=<RUg}<.rou5' );
define( 'NONCE_SALT',       'aW8B?.n.iZEBus)=3bz!e~QNUU/%us;^0hsr||o-p-CV?9Do?_&Ev&hKIPCd2~Ur' );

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
