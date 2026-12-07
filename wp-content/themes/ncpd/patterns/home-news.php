<?php
/**
 * Title: Home — Latest news
 * Slug: ncpd/home-news
 * Categories: ncpd
 */
?>
<!-- wp:group {"tagName":"section","className":"ncpd-section is-tint"} -->
<section class="wp-block-group ncpd-section is-tint"><!-- wp:group {"className":"ncpd-wrap"} -->
<div class="wp-block-group ncpd-wrap"><!-- wp:group {"className":"ncpd-section__head"} -->
<div class="wp-block-group ncpd-section__head"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'آخر الأخبار', 'ncpd' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ncpd-more"} -->
<p class="ncpd-more"><a href="<?php echo esc_url( ncpd_page_url( 'media/news' ) ); ?>"><?php esc_html_e( 'كل الأخبار ←', 'ncpd' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"ncpd-lead"} -->
<p class="ncpd-lead"><?php esc_html_e( 'تابع أحدث التطورات، والقرارات التشريعية، والجهود الوطنية الحثيثة الرامية إلى تعزيز حقوق الأشخاص ذوي الإعاقة، وتوفير تكافؤ الفرص في مجتمع داعم يحترم التنوع ويصون الكرامة، تماشيًا مع أهداف رؤية مصر 2030.', 'ncpd' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"ncpd-posts"} -->
<div class="wp-block-query ncpd-posts"><!-- wp:post-template -->
<!-- wp:group {"className":"ncpd-postcard"} -->
<div class="wp-block-group ncpd-postcard"><!-- wp:post-featured-image {"aspectRatio":"16/9"} /-->

<!-- wp:group {"className":"ncpd-postcard__body"} -->
<div class="wp-block-group ncpd-postcard__body"><!-- wp:post-date /-->

<!-- wp:post-title {"level":3,"isLink":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:group {"className":"ncpd-empty"} -->
<div class="wp-block-group ncpd-empty"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'لا توجد أخبار منشورة بعد', 'ncpd' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'تظهر هنا أحدث أخبار المجلس فور نشرها.', 'ncpd' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
