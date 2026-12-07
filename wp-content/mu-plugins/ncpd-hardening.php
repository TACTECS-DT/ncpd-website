<?php
/**
 * Plugin Name: NCPD Hardening
 * Description: Disables XML-RPC, blocks user enumeration, hides the WP version.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', static fn( $h ) => array_diff_key( $h, array( 'X-Pingback' => 1 ) ) );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );

// Block ?author=N enumeration for logged-out visitors.
add_action(
	'template_redirect',
	static function () {
		if ( ! is_user_logged_in() && ( isset( $_GET['author'] ) || is_author() ) ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
);

// Hide the users REST endpoints from logged-out visitors.
add_filter(
	'rest_endpoints',
	static function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);
