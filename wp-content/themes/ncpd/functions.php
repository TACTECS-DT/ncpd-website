<?php
/**
 * NCPD theme bootstrap.
 *
 * @package ncpd
 */

defined( 'ABSPATH' ) || exit;

const NCPD_THEME_VERSION = '0.2.0';

require_once __DIR__ . '/inc/blocks.php';

add_action(
	'after_setup_theme',
	static function () {
		load_theme_textdomain( 'ncpd', get_template_directory() . '/languages' );
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'style.css', 'assets/css/site.css' ) );
		remove_theme_support( 'core-block-patterns' );
		add_post_type_support( 'page', 'excerpt' );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		$ver = wp_get_development_mode() ? (string) time() : NCPD_THEME_VERSION;
		wp_enqueue_style( 'ncpd', get_stylesheet_uri(), array(), $ver );
		wp_enqueue_style( 'ncpd-site', get_theme_file_uri( 'assets/css/site.css' ), array( 'ncpd' ), $ver );
		wp_enqueue_script( 'ncpd-site', get_theme_file_uri( 'assets/js/site.js' ), array(), $ver, array( 'strategy' => 'defer' ) );
	}
);

add_action(
	'wp_head',
	static function () {
		// Preload the Arabic body font: it is the LCP text on every page.
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/ibm-plex-sans-arabic-arabic-400-normal.woff2' ) )
		);
		// Apply saved accessibility settings before first paint (no flash).
		echo "<script>try{var s=JSON.parse(localStorage.getItem('ncpd_a11y'))||{},c=document.documentElement.classList;if(s.fs)c.add('a11y-fs-'+s.fs);['contrast','links','motion','spacing','ruler'].forEach(function(k){if(s[k])c.add('a11y-'+k)})}catch(e){}</script>\n";
	},
	1
);

add_action(
	'wp_body_open',
	static function () {
		printf( '<a class="ncpd-skip-link" href="#main">%s</a>', esc_html__( 'تخطَّ إلى المحتوى الرئيسي', 'ncpd' ) );
	}
);

add_action(
	'wp_footer',
	static function () {
		echo ncpd_render_a11y_panel(); // phpcs:ignore WordPress.Security.EscapeOutput
	}
);

add_action(
	'init',
	static function () {
		register_block_pattern_category( 'ncpd', array( 'label' => __( 'NCPD', 'ncpd' ) ) );
		foreach ( array(
			'ncpd-crimson' => __( 'Primary action (crimson)', 'ncpd' ),
			'ncpd-blue'    => __( 'Secondary (blue)', 'ncpd' ),
			'ncpd-outline' => __( 'Outline', 'ncpd' ),
		) as $name => $label ) {
			register_block_style( 'core/button', array( 'name' => $name, 'label' => $label ) );
		}
	}
);
