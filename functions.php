<?php
/**
 * Albaloo – theme functions and definitions.
 *
 * @package Albaloo
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! defined( 'ALBALOO_VERSION' ) ) {
	define( 'ALBALOO_VERSION', '2.0.0' );
}

/**
 * Shared IRANSansX webfont style handle, registered centrally by the Albaloo Core
 * plugin (module: fonts). The theme depends on it so the font loads exactly once
 * across front-end, editor and admin. Falls back gracefully when the plugin is
 * inactive (Vazirmatn / system fonts declared in theme.json take over).
 */
if ( ! defined( 'ALBALOO_FONT_HANDLE' ) ) {
	define( 'ALBALOO_FONT_HANDLE', 'albaloo-font' );
}

// Admin menu infrastructure: single top-level theme menu + hook for companion plugins.
require_once get_template_directory() . '/inc/admin-menu.php';

if ( ! function_exists( 'albaloo_setup' ) ) {
	/**
	 * Register theme support features.
	 *
	 * @return void
	 */
	function albaloo_setup() {
		// Make the theme available for translation.
		load_theme_textdomain( 'albaloo', get_template_directory() . '/languages' );

		// Core block theme supports.
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		) );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo', array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		) );

		// WooCommerce support.
		add_theme_support( 'woocommerce', array(
			'thumbnail_image_width' => 400,
			'single_image_width'    => 800,
			'product_grid'          => array(
				'default_columns' => 3,
				'default_rows'    => 3,
			),
		) );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}
}
add_action( 'after_setup_theme', 'albaloo_setup' );

if ( ! function_exists( 'albaloo_enqueue_styles' ) ) {
	/**
	 * Enqueue the front-end stylesheet (theme.json handles most styling).
	 *
	 * @return void
	 */
	function albaloo_enqueue_styles() {
		// Depend on the shared IRANSansX handle when Albaloo Core registered it,
		// so the font loads once and before the theme stylesheet.
		$deps = wp_style_is( ALBALOO_FONT_HANDLE, 'registered' ) ? array( ALBALOO_FONT_HANDLE ) : array();

		wp_enqueue_style(
			'albaloo-style',
			get_stylesheet_uri(),
			$deps,
			ALBALOO_VERSION
		);

		// Load the RTL stylesheet when the site is right-to-left.
		wp_style_add_data( 'albaloo-style', 'rtl', 'replace' );
	}
}
add_action( 'wp_enqueue_scripts', 'albaloo_enqueue_styles' );

if ( ! function_exists( 'albaloo_editor_assets' ) ) {
	/**
	 * Load front-end styles inside the block editor for visual parity.
	 *
	 * @return void
	 */
	function albaloo_editor_assets() {
		add_editor_style( 'style.css' );
	}
}
add_action( 'after_setup_theme', 'albaloo_editor_assets' );

if ( ! function_exists( 'albaloo_register_pattern_categories' ) ) {
	/**
	 * Register custom block pattern categories used by the theme patterns.
	 *
	 * @return void
	 */
	function albaloo_register_pattern_categories() {
		if ( ! function_exists( 'register_block_pattern_category' ) ) {
			return;
		}

		register_block_pattern_category( 'albaloo', array(
			'label'       => __( 'آلبالو', 'albaloo' ),
			'description' => __( 'الگوهای اختصاصی قالب آلبالو.', 'albaloo' ),
		) );

		register_block_pattern_category( 'albaloo-shop', array(
			'label'       => __( 'آلبالو – فروشگاه', 'albaloo' ),
			'description' => __( 'الگوهای فروشگاهی سازگار با ووکامرس.', 'albaloo' ),
		) );
	}
}
add_action( 'init', 'albaloo_register_pattern_categories' );

if ( ! function_exists( 'albaloo_disable_wc_default_styles' ) ) {
	/**
	 * Keep WooCommerce core layout styles but let theme.json drive typography/colors.
	 *
	 * @param array $enabled Default WooCommerce style handles.
	 * @return array
	 */
	function albaloo_disable_wc_default_styles( $enabled ) {
		// Keep general and layout styles; the theme handles the rest.
		return $enabled;
	}
}
add_filter( 'woocommerce_enqueue_styles', 'albaloo_disable_wc_default_styles' );

if ( ! function_exists( 'albaloo_body_classes' ) ) {
	/**
	 * Add helpful body classes.
	 *
	 * @param array $classes Existing body classes.
	 * @return array
	 */
	function albaloo_body_classes( $classes ) {
		if ( is_rtl() ) {
			$classes[] = 'albaloo-rtl';
		}
		return $classes;
	}
}
add_filter( 'body_class', 'albaloo_body_classes' );
