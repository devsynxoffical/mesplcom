<?php
define( 'WP_CACHE', true );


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
define( 'DB_NAME', 'mesplcom_wp592' );

/** Database username */
define( 'DB_USER', 'mesplcom_wp592' );

/** Database password */
define( 'DB_PASSWORD', 'L@P!3E75S]Lp[B.R' );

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
define( 'AUTH_KEY',         'uf8vq7cejxumkt79ubud69kecka8fy6vtc4ufb2pgr6apwadapzni1dgikwmpbyt' );
define( 'SECURE_AUTH_KEY',  'qjpktzp8ozeungtiy2jhzqvvtixtvz8kmdo1tivvvbfe5blfnfupvzwrm40jmpjv' );
define( 'LOGGED_IN_KEY',    'ntcub0hazrzavvo1zksrgchmkncgg1ja7km5tnlckspscky3w0dchqkl6wsmv1dn' );
define( 'NONCE_KEY',        'zzczgnnjtgp6pypfba0bprjofbbopxllvib43ljgse2mihc7ixhe9qnl9vdpkgq7' );
define( 'AUTH_SALT',        'wzqczvcumdldbd7d8umeqovrhdcgy5qzfrnxoc7odnmph2gjgqsoeppggdfggw5l' );
define( 'SECURE_AUTH_SALT', 'aou6a7mlnb1vcxatzp2huo0rh9lc9suwwj4wzoo3v3wqhlgsws58aylwg4b8g0za' );
define( 'LOGGED_IN_SALT',   'konvdmvl64awhryhalpb82aos3htzj0afi2avtrtzdfp95dimufhgv01u9jt07dj' );
define( 'NONCE_SALT',       'w0yixaqnlozcexbmyneuwem18daveuwg7riefgoksmqoplbg3wyinbdqkdhwiw95' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpwl_';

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
