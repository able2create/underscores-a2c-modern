<?php

/**
 * _s functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package _s
 */

if ( ! defined( '_S_VERSION' ) ) {
	define( '_S_VERSION', '3.3.0' );
}

/**
 * Whether one of the theme's opinionated defaults is active.
 *
 * Available features (all enabled by default):
 * - disable_random:    /random/ redirect of WordPress 7.2+ off (functions.php)
 * - disable_comments:  comments/trackbacks off site-wide; XML-RPC pingbacks stay off (inc/security.php)
 * - remove_widgets:    unused core widgets unregistered (functions.php)
 * - disable_heartbeat: Heartbeat API off on the frontend (inc/performance.php)
 * - remove_dashicons:  Dashicons not loaded for logged-out visitors (inc/performance.php)
 *
 * Turn one off, e.g. from a plugin or child theme:
 *   add_filter( '_s_features', fn( array $features ): array => [ ...$features, 'disable_comments' => false ] );
 *
 * @param string $feature Feature key.
 */
function _s_feature_enabled( string $feature ): bool {
	$features = apply_filters(
		'_s_features',
		array(
			'disable_comments'  => true,
			'remove_widgets'    => true,
			'disable_heartbeat' => true,
			'remove_dashicons'  => true,
			'disable_random'    => true,
		)
	);

	return ! empty( $features[ $feature ] );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function _s_setup(): void {
	load_theme_textdomain( '_s', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', '_s' ),
			'menu-2' => esc_html__( 'Footer', '_s' ),
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-background',
		apply_filters(
			'_s_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'editor-style.css' );

	// Add support for wide alignments.
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'appearance-tools' );
	add_theme_support( 'block-template-parts' );
}
add_action( 'after_setup_theme', '_s_setup' );

/**
 * Use languages/de_DE.mo for the other German locales (de_AT, de_CH, de_DE_formal ...).
 * WordPress has no locale fallback. A translation that exists for the exact locale wins.
 *
 * @param string $mofile Path to the .mo file.
 * @param string $domain Text domain.
 */
function _s_german_locale_fallback( string $mofile, string $domain ): string {
	if ( '_s' !== $domain || ! preg_match( '/^de_\w+\.mo$/', basename( $mofile ) ) ) {
		return $mofile;
	}

	if ( is_readable( $mofile ) || is_readable( substr( $mofile, 0, -3 ) . '.l10n.php' ) ) {
		return $mofile;
	}

	return get_template_directory() . '/languages/de_DE.mo';
}
add_filter( 'load_textdomain_mofile', '_s_german_locale_fallback', 10, 2 );

/**
 * Set the content width in pixels.
 *
 * @global int $content_width
 */
function _s_content_width(): void {
	$GLOBALS['content_width'] = apply_filters( '_s_content_width', 800 );
}
add_action( 'after_setup_theme', '_s_content_width', 0 );

/**
 * Enqueue scripts and styles.
 */
function _s_scripts(): void {
	wp_enqueue_style( '_s-style', get_stylesheet_uri(), array(), _S_VERSION );
}
add_action( 'wp_enqueue_scripts', '_s_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Performance optimizations.
 */
require get_template_directory() . '/inc/performance.php';

/**
 * Security hardening.
 */
require get_template_directory() . '/inc/security.php';

/**
 * Remove unnecessary default widgets.
 */
add_action(
	'widgets_init',
	function (): void {
		if ( ! _s_feature_enabled( 'remove_widgets' ) ) {
			return;
		}

		unregister_widget( 'WP_Widget_Archives' );
		unregister_widget( 'WP_Widget_Calendar' );
		unregister_widget( 'WP_Widget_Categories' );
		unregister_widget( 'WP_Widget_Meta' );
		unregister_widget( 'WP_Widget_Recent_Comments' );
		unregister_widget( 'WP_Widget_Recent_Posts' );
		unregister_widget( 'WP_Widget_RSS' );
		unregister_widget( 'WP_Widget_Tag_Cloud' );
	},
	11
);

/**
 * Disable the /random/ redirect to a random post (WordPress 7.2+).
 * On existing sites, save the permalinks once so the stored rewrite rules are rebuilt.
 */
add_filter(
	'wp_enable_random_content_redirect',
	fn( $enabled ): bool => _s_feature_enabled( 'disable_random' ) ? false : (bool) $enabled
);

/**
 * Excerpt settings.
 */
add_filter( 'excerpt_length', fn(): int => 40 );
add_filter( 'excerpt_more', fn(): string => '...' );
