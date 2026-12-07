<?php
/**
 * Title: Home — Programmes and projects
 * Slug: ncpd/home-projects
 * Categories: ncpd
 */
$items = array( 'programmes/national-strategy', 'programmes/initiatives', 'publications/monitoring' );
?>
<!-- wp:group {"tagName":"section","className":"ncpd-section is-tint"} -->
<section class="wp-block-group ncpd-section is-tint"><!-- wp:group {"className":"ncpd-wrap"} -->
<div class="wp-block-group ncpd-wrap"><!-- wp:group {"className":"ncpd-section__head"} -->
<div class="wp-block-group ncpd-section__head"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'البرامج والمشروعات', 'ncpd' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ncpd-more"} -->
<p class="ncpd-more"><a href="<?php echo esc_url( ncpd_page_url( 'programmes' ) ); ?>"><?php esc_html_e( 'كل المشروعات ←', 'ncpd' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<ul class="ncpd-grid ncpd-grid--3" style="list-style:none;padding:0;margin:20px 0 0">
<?php
foreach ( $items as $path ) :
	$p = ncpd_page( $path );
	if ( ! $p ) {
		continue;
	}
	?>
<li><a class="ncpd-card ncpd-cardlink" href="<?php echo esc_url( get_permalink( $p ) ); ?>"><h3><?php echo esc_html( get_the_title( $p ) ); ?></h3><p><?php echo esc_html( $p->post_excerpt ); ?></p></a></li>
<?php endforeach; ?>
</ul>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
