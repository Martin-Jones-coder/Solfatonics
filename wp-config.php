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

/**Suppress php warnings */
define( 'DB_DEBUG', false );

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
define( 'AUTH_KEY',          '?SCD{Kza]o,EmF~wdx5/JdVv7V@P<fE=BD5,/-<:dXO9qZ6,61dez!*&rwxM#<D%' );
define( 'SECURE_AUTH_KEY',   'M)N42PMt~R C.Pu|BB``XpF{6A(`:^_4/_9S85:VV&C&?`)85,)51NENRzR>YZ8W' );
define( 'LOGGED_IN_KEY',     'yjc Y3Q(olT`]2G aLtW95uk0cj^P#~.iZ3pAvImd6G5^Pc1$X:5LYOFY)=+c3{]' );
define( 'NONCE_KEY',         '5Ge-S~2u6S%rvkc4I3pZ|R->ojma=n:*#5RQ`Qf`W=QfaEz<J$F<(B#f}yJ}0j-N' );
define( 'AUTH_SALT',         'JmswBozJO=s!9{O%8-$&]RDBc^;Ia8 R&{X1W[W~ON]o:`G@(@EG7|qSXy<@H(TU' );
define( 'SECURE_AUTH_SALT',  '_(3={S|1s!k]ukGrnowt^exYZ`46iq%L1qQ{A>kq%I,9G>zl;fK[zRUj^2CshVBC' );
define( 'LOGGED_IN_SALT',    'KJn/Nmp*[?d^>Icx s1u67#tQJ2lq!YK$qv<l9Pv1xWR(id<o}RAs*NQ&qw{F1mr' );
define( 'NONCE_SALT',        '1X(F<J&1t.3AX6D]!/8w`1H@i5-B4v#ZyJ~C<Fuk5qVZjRwq-db]4?[4,<[7rhgT' );
define( 'WP_CACHE_KEY_SALT', '7]v6~2#NBw&%e@HF&$=m05VtbQMw/C]5@x;Gl9&^F]Gu#O_tsHldI=nb/}.${[A{' );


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
define( 'JETPACK_DEV_DEBUG', true );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
