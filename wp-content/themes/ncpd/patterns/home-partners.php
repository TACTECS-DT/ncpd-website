<?php
/**
 * Title: Home — Development partners
 * Slug: ncpd/home-partners
 * Categories: ncpd
 */
// Partners as listed on the live site. Logos replace names once approved files arrive.
$partners = array(
	__( 'وزارة التضامن الاجتماعي', 'ncpd' ), __( 'وزارة التخطيط والتنمية الاقتصادية', 'ncpd' ), __( 'وزارة الصحة والسكان', 'ncpd' ),
	__( 'وزارة الخارجية', 'ncpd' ), __( 'وزارة التربية والتعليم والتعليم الفني', 'ncpd' ), __( 'وزارة التعليم العالي والبحث العلمي', 'ncpd' ),
	__( 'مركز المعلومات ودعم اتخاذ القرار', 'ncpd' ), __( 'يونيسيف', 'ncpd' ), __( 'منظمة العمل الدولية', 'ncpd' ),
	__( 'برنامج الأمم المتحدة الإنمائي UNDP', 'ncpd' ), __( 'البنك الدولي', 'ncpd' ), __( 'الاتحاد الأوروبي', 'ncpd' ),
	__( 'الوكالة الإيطالية للتعاون الإنمائي', 'ncpd' ),
);
?>
<!-- wp:group {"tagName":"section","className":"ncpd-section is-tint"} -->
<section class="wp-block-group ncpd-section is-tint"><!-- wp:group {"className":"ncpd-wrap"} -->
<div class="wp-block-group ncpd-wrap"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'شركاء التنمية', 'ncpd' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ncpd-lead"} -->
<p class="ncpd-lead"><?php esc_html_e( 'نعتز بشراكاتنا الاستراتيجية والممتدة مع مختلف قطاعات الدولة، والمنظمات الدولية، ومؤسسات المجتمع المدني.', 'ncpd' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<ul class="ncpd-grid ncpd-grid--4" style="list-style:none;padding:0;margin:0">
<?php foreach ( $partners as $name ) : ?>
<li class="ncpd-partner"><?php echo esc_html( $name ); ?></li>
<?php endforeach; ?>
</ul>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
