<?php
/**
 * Plugin Name:       Radiant Page Shortcodes
 * Description:       Radiant Healthcare page designs as shortcodes. Paste a shortcode (e.g. [radiant_home]) into an Elementor "Shortcode" widget. CSS and JS load as cached files, only on pages that use them.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Radiant Healthcare Consultancy Group
 * License:           GPL-2.0-or-later
 * Text Domain:       radiant-shortcodes
 */

defined( 'ABSPATH' ) || exit;

define( 'RHX_SC_DIR', plugin_dir_path( __FILE__ ) );
define( 'RHX_SC_URL', plugin_dir_url( __FILE__ ) );

/**
 * Page registry. To add a page: drop its markup in templates/<template>.php,
 * its CSS/JS in assets/, and add one line here.
 *   shortcode => [ template, asset (css + js file name) ]
 */
function rhx_sc_pages() {
	$pages = array(
		'radiant_home'        => array( 'template' => 'home', 'asset' => 'home' ),
		'radiant_service_jci' => array( 'template' => 'service-jci', 'asset' => 'service' ),
		'radiant_service_cqi' => array( 'template' => 'service-cqi', 'asset' => 'service' ),
	);
	return apply_filters( 'rhx_sc_pages', $pages );
}

/** Register styles/scripts (not printed until enqueued). */
function rhx_sc_register_assets() {
	$min = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

	wp_register_style(
		'rhx-manrope',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	$done = array();
	foreach ( rhx_sc_pages() as $page ) {
		$a = $page['asset'];
		if ( isset( $done[ $a ] ) ) {
			continue;
		}
		$done[ $a ] = true;

		$css = 'assets/css/' . $a . $min . '.css';
		$js  = 'assets/js/' . $a . $min . '.js';
		wp_register_style( 'rhx-' . $a, RHX_SC_URL . $css, array( 'rhx-manrope' ), rhx_sc_ver( $css ) );
		wp_register_script( 'rhx-' . $a, RHX_SC_URL . $js, array(), rhx_sc_ver( $js ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'rhx_sc_register_assets', 5 );

/** Cache-busting version: changes whenever the file changes. */
function rhx_sc_ver( $rel ) {
	$file = RHX_SC_DIR . $rel;
	return file_exists( $file ) ? (string) filemtime( $file ) : '1.0.0';
}

function rhx_sc_enqueue( $asset ) {
	wp_enqueue_style( 'rhx-' . $asset );
	wp_enqueue_script( 'rhx-' . $asset );
}

/**
 * Load CSS in <head> only on pages that contain one of the shortcodes,
 * whether it sits in the post content or inside Elementor data.
 */
function rhx_sc_enqueue_for_current_page() {
	if ( ! is_singular() ) {
		return;
	}
	$post_id = get_queried_object_id();
	if ( ! $post_id ) {
		return;
	}
	$haystack = (string) get_post_field( 'post_content', $post_id );
	$el       = get_post_meta( $post_id, '_elementor_data', true );
	if ( is_string( $el ) ) {
		$haystack .= $el;
	}
	if ( false === strpos( $haystack, '[radiant_' ) ) {
		return;
	}
	foreach ( rhx_sc_pages() as $tag => $page ) {
		if ( preg_match( '/\[' . preg_quote( $tag, '/' ) . '[\s\]\/]/', $haystack ) ) {
			rhx_sc_enqueue( $page['asset'] );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'rhx_sc_enqueue_for_current_page', 20 );

/** Shortcode callback, shared by every page. */
function rhx_sc_render( $atts, $content, $tag ) {
	$pages = rhx_sc_pages();
	if ( ! isset( $pages[ $tag ] ) ) {
		return '';
	}
	$page = $pages[ $tag ];

	// Fallback for shortcodes placed in templates/popups the head check can't see
	// (WordPress then prints the CSS in the footer).
	rhx_sc_enqueue( $page['asset'] );

	$file = RHX_SC_DIR . 'templates/' . basename( $page['template'] ) . '.php';
	if ( ! file_exists( $file ) ) {
		return '';
	}

	$up     = wp_upload_dir();
	$rhx_up = esc_url( trailingslashit( apply_filters( 'rhx_sc_upload_base', $up['baseurl'] ) ) );

	ob_start();
	include $file;
	// Hide scroll-reveal items straight away (as the inline version did); if the JS
	// file never runs, show everything again after 4 seconds.
	echo '<script>(function(){var R=document.getElementById("rhx");if(!R)return;R.classList.add("js");setTimeout(function(){if(!R.dataset.ready)R.classList.remove("js")},4000)})();</script>';
	return ob_get_clean();
}

add_action(
	'init',
	function () {
		foreach ( array_keys( rhx_sc_pages() ) as $tag ) {
			add_shortcode( $tag, 'rhx_sc_render' );
		}
	}
);
