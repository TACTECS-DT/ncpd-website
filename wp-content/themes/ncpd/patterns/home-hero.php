<?php
/**
 * Title: Home — Hero
 * Slug: ncpd/home-hero
 * Categories: ncpd
 * Inserter: true
 */
$c = ncpd_contact();
?>
<!-- wp:group {"tagName":"section","className":"ncpd-hero"} -->
<section class="wp-block-group ncpd-hero"><!-- wp:group {"className":"ncpd-wrap ncpd-hero__cols"} -->
<div class="wp-block-group ncpd-wrap ncpd-hero__cols"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"ncpd-eyebrow"} -->
<p class="ncpd-eyebrow"><?php esc_html_e( 'إرادة تبني ... وقدرات تبدع', 'ncpd' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'معًا نحو وطن دامج يحترم التنوع ويصون الكرامة', 'ncpd' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ncpd-hero__lead"} -->
<p class="ncpd-hero__lead"><?php esc_html_e( 'نستقبل شكاوى واستفسارات الأشخاص ذوي الإعاقة وأسرهم على مستوى الجمهورية، ونقود خارطة الطريق القومية للتمكين، ونصدر معايير الإتاحة، ونمثل مصر في المحافل الدولية.', 'ncpd' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-ncpd-crimson"} -->
<div class="wp-block-button is-style-ncpd-crimson"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( ncpd_page_url( 'e-services/complaints' ) ); ?>"><?php esc_html_e( 'تسجيل شكوى', 'ncpd' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-ncpd-blue"} -->
<div class="wp-block-button is-style-ncpd-blue"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( ncpd_page_url( 'contact/contact-form' ) ); ?>"><?php esc_html_e( 'إرسال استفسار', 'ncpd' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-ncpd-outline"} -->
<div class="wp-block-button is-style-ncpd-outline"><a class="wp-block-button__link wp-element-button" href="https://ncpd.gov.eg/track-complaint"><?php esc_html_e( 'متابعة طلب', 'ncpd' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"ncpd-more"} -->
<p class="ncpd-more"><a href="<?php echo esc_url( ncpd_page_url( 'programmes/projects' ) ); ?>"><?php esc_html_e( 'تعرف على مشروعاتنا ←', 'ncpd' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ncpd-hero__contact"} -->
<p class="ncpd-hero__contact"><?php esc_html_e( 'الخط الساخن', 'ncpd' ); ?> <a href="tel:<?php echo esc_attr( $c['hotline'] ); ?>"><?php echo esc_html( $c['hotline'] ); ?></a> · <a href="tel:<?php echo esc_attr( $c['phone'] ); ?>"><?php echo esc_html( $c['phone'] ); ?></a> · <a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php echo esc_html( $c['email'] ); ?></a> · <?php esc_html_e( 'مواعيد العمل الرسمية', 'ncpd' ); ?> <?php echo esc_html( $c['hours'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"className":"ncpd-hero__media"} -->
<figure class="wp-block-image ncpd-hero__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo.webp' ) ); ?>" alt="<?php esc_attr_e( 'شعار المجلس القومي للأشخاص ذوي الإعاقة', 'ncpd' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
