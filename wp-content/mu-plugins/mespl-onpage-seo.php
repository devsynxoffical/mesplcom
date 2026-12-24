<?php
/**
 * Plugin Name: MESPL On-Page SEO
 * Description: On-page SEO, AEO and GEO fixes for mespl.com.pk, applied to the page HTML. Nothing in the database is edited; delete this file to undo everything.
 * Version: 1.2.0
 */

defined( 'ABSPATH' ) || exit;

define( 'MESPL_SEO_VERSION', '1.2.0' );

// Do nothing while an upload is only half finished.
if ( ! is_readable( __DIR__ . '/mespl-onpage-seo/content.php' ) || ! is_readable( __DIR__ . '/mespl-onpage-seo/transform.php' ) || ! is_readable( __DIR__ . '/mespl-onpage-seo/cities.php' ) ) {
	return;
}

require_once __DIR__ . '/mespl-onpage-seo/content.php';
require_once __DIR__ . '/mespl-onpage-seo/cities.php';
require_once __DIR__ . '/mespl-onpage-seo/transform.php';

// Clear the LiteSpeed page cache once after each new version, so the changes show straight away.
add_action(
	'wp_loaded',
	function () {
		if ( get_option( 'mespl_seo_version' ) !== MESPL_SEO_VERSION ) {
			update_option( 'mespl_seo_version', MESPL_SEO_VERSION );
			do_action( 'litespeed_purge_all' );
		}
	}
);

add_action(
	'template_redirect',
	function () {
		if ( is_feed() || is_robots() || is_embed() || is_customize_preview() || isset( $_GET['elementor-preview'] ) ) {
			return;
		}

		// Temporary (302), so the pages can come back once they have real content.
		$redirects = function_exists( 'mespl_seo_redirects' ) ? mespl_seo_redirects() : array(); // Missing only mid-upload.
		$slug      = is_page() ? get_post_field( 'post_name', get_queried_object_id() ) : '';
		if ( isset( $redirects[ $slug ] ) && ! is_preview() ) {
			wp_safe_redirect( home_url( $redirects[ $slug ] ), 302 );
			exit;
		}

		$context = array(
			'is_page'   => is_page(),
			'category'  => is_category() && ! is_paged() ? get_queried_object()->slug : '',
			'slug'      => is_singular() ? get_post_field( 'post_name', get_queried_object_id() ) : '',
			'home_url'  => home_url( '/' ),
			'share_img' => content_url( 'mu-plugins/mespl-onpage-seo/share.jpg' ),
		);

		ob_start(
			function ( $html ) use ( $context ) {
				return mespl_seo_transform( $html, $context );
			}
		);
	},
	0
);
