<?php
/**
 * Title: Home — Media library
 * Slug: ncpd/home-media
 * Categories: ncpd
 */
?>
<!-- wp:group {"tagName":"section","className":"ncpd-section"} -->
<section class="wp-block-group ncpd-section"><!-- wp:group {"className":"ncpd-wrap"} -->
<div class="wp-block-group ncpd-wrap"><!-- wp:group {"className":"ncpd-section__head"} -->
<div class="wp-block-group ncpd-section__head"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'المكتبة المرئية', 'ncpd' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ncpd-more"} -->
<p class="ncpd-more"><a href="<?php echo esc_url( ncpd_page_url( 'media/gallery' ) ); ?>"><?php esc_html_e( 'المكتبة الكاملة ←', 'ncpd' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ncpd-empty","style":{"spacing":{"margin":{"top":"20px"}}}} -->
<div class="wp-block-group ncpd-empty" style="margin-top:20px"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'لا توجد وسائط منشورة بعد', 'ncpd' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'تُنشر الصور بنص بديل وصفي، والفيديوهات بترجمة نصية ووصف صوتي.', 'ncpd' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
