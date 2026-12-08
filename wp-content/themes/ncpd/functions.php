<?php
/**
 * NCPD theme bootstrap.
 *
 * @package ncpd
 */

defined( 'ABSPATH' ) || exit;

const NCPD_THEME_VERSION = '0.3.0';

require_once __DIR__ . '/inc/blocks.php';

add_action(
	'after_setup_theme',
	static function () {
		load_theme_textdomain( 'ncpd', get_template_directory() . '/languages' );
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'assets/css/site.css' ) );
		remove_theme_support( 'core-block-patterns' );
		// The wireframe's CSS owns spacing; WordPress's generated flow/flex layout rules would fight it.
		add_theme_support( 'disable-layout-styles' );
		add_post_type_support( 'page', 'excerpt' );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		$ver = wp_get_development_mode() ? (string) time() : NCPD_THEME_VERSION;
		wp_enqueue_style( 'ncpd-site', get_theme_file_uri( 'assets/css/site.css' ), array(), $ver );
		wp_enqueue_script( 'ncpd-site', get_theme_file_uri( 'assets/js/site.js' ), array(), $ver, array( 'strategy' => 'defer' ) );
		// Core block CSS we do not use on the front end.
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
);

/* The wireframe's root state: text size step 1 (106.25%) and normal contrast. WordPress omits dir on LTR pages; CSS needs it. */
add_filter( 'language_attributes', static fn( $attrs ) => $attrs . ( is_rtl() ? '' : ' dir="ltr"' ) . ' data-size="1" data-contrast="normal"' );

add_action(
	'wp_head',
	static function () {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/readex-pro-arabic-wght-normal.woff2' ) )
		);
		// Re-apply saved accessibility settings before first paint (no flash). Keys match assets/js/site.js.
		echo "<script>try{var r=document.documentElement,s=localStorage,z=s.getItem('ncpd-size'),t=JSON.parse(s.getItem('ncpd-tools')||'[]'),F={cursor:'a-cursor',lh:'a-lh',ls:'a-ls',font:'a-font',links:'a-links',heads:'a-heads',motion:'a-motion',noimg:'a-noimg',bold:'a-bold',align:'a-align',sat:'a-sat',mask:'a-mask',dyslexia:'a-font'};if(z!==null)r.dataset.size=z;if(s.getItem('ncpd-contrast')==='high')r.dataset.contrast='high';t.forEach(function(k){if(F[k])r.classList.add(F[k])})}catch(e){}</script>\n";
	},
	1
);

add_action(
	'wp_body_open',
	static function () {
		printf( '<a class="skip" href="#main">%s</a>', esc_html__( 'انتقل إلى المحتوى الرئيسي', 'ncpd' ) );
	}
);

/* The skip link lands on <main>; make it focusable as in the wireframe. */
add_filter(
	'render_block_core/group',
	static fn( $html ) => str_replace( '<main id="main" class="', '<main id="main" tabindex="-1" class="', $html )
);
