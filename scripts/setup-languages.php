<?php
/**
 * Polylang: Arabic (default, at /) and English (at /en/). Idempotent.
 * Run: docker compose run --rm -T cli wp eval-file /scripts/setup-languages.php
 */
$m        = PLL()->model;
$existing = array_map( static fn( $l ) => $l->slug, $m->get_languages_list() );
$langs    = array(
	array( 'name' => 'العربية', 'slug' => 'ar', 'locale' => 'ar', 'rtl' => 1, 'term_group' => 0, 'flag' => 'eg' ),
	array( 'name' => 'English', 'slug' => 'en', 'locale' => 'en_US', 'rtl' => 0, 'term_group' => 1, 'flag' => 'us' ),
);
foreach ( $langs as $lang ) {
	if ( in_array( $lang['slug'], $existing, true ) ) {
		continue;
	}
	$r = $m->languages->add( $lang );
	if ( is_wp_error( $r ) ) {
		WP_CLI::error( $r );
	}
}
$opt                  = get_option( 'polylang' );
$opt['default_lang']  = 'ar';
$opt['force_lang']    = 1; // language from the directory
$opt['hide_default']  = 1; // Arabic without a prefix
$opt['rewrite']       = 1; // /en/ rather than /language/en/
$opt['browser']       = 0; // never redirect by browser language
$opt['redirect_lang'] = 0;
update_option( 'polylang', $opt );
$m->clean_languages_cache();
WP_CLI::success( 'Languages: ar (default, /), en (/en/).' );
