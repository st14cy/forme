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
define( 'AUTH_KEY',          '?nO+f=1RLc.RL>9bCZrMJ~`p^/.5.A81|SYV]{/WmRBN:4biqdsS; gzen~8QcM2' );
define( 'SECURE_AUTH_KEY',   'M;ScDr[N0[[o2KGjOY9p#[{:R`r$a26Mq{bX#,IQE}DK$GR@>9<#N:@{G4A`BiOf' );
define( 'LOGGED_IN_KEY',     'gxrkp!e5Hfh 6B94$@f,p)neeDy`df6~usoPN?;Kq(M{$Z5;i$^WCK9JpHvPycf`' );
define( 'NONCE_KEY',         '60ramLruKKe90ATKFxHMosCw6{.I=:6Q$$il5=Q(=+DT;.AXy}xb<eA}SLRl.A0Q' );
define( 'AUTH_SALT',         '8{4]B3^a+=ZO., Tlvo$*zI}p)0H_O#5!MPa.U!1+1,,vy&w<A ],Zf8*{z5}NG+' );
define( 'SECURE_AUTH_SALT',  'TdXi0/gvFh2f&no@@X(g(RMDYiLXN+YmBckFae?4Jz(wYq~iVbB^LX5LX4)Ks(I_' );
define( 'LOGGED_IN_SALT',    '?ts8!TP^F64`Bpe9#?&DLcWt5?~IKI$QIYP(q#.T)I}L #=hCp<F+XO*;4qtr)<c' );
define( 'NONCE_SALT',        'T Poyl^3P5lK.{-=u-r*=`Av/x](=>bv>Pf>^!(EAAfVK#X8!{GIY4@TP>Cn>Brq' );
define( 'WP_CACHE_KEY_SALT', '+fAXtwT~,~0;]Wt{BFB?QSQioOw!K_<MDlO#^GeofW`;>B%X$xSPAadgeqWbe}QB' );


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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'DISALLOW_FILE_EDIT', true );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
