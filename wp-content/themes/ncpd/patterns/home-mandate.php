<?php
/**
 * Title: Home — Mandate cards
 * Slug: ncpd/home-mandate
 * Categories: ncpd
 */
// Card text is verbatim from the live ncpd.gov.eg home page.
$cards = array(
	array( '⚖', __( 'منظومة الشكاوى والاستعلامات', 'ncpd' ), __( 'نعمل كحلقة وصل موثوقة لحماية حقوقكم؛ حيث نستقبل شكاوى واستفسارات الأشخاص ذوي الإعاقة وأسرهم على مستوى الجمهورية. نتولى دراستها قانونياً، ومتابعة تذليل العقبات مع كافة الجهات الحكومية والخاصة لضمان حصولكم على خدماتكم المستحقة بعدالة وكرامة وسرعة استجابة.', 'ncpd' ), 'e-services/complaints' ),
	array( '◎', __( 'الاستراتيجية الوطنية لتمكين الأشخاص ذوي الإعاقة', 'ncpd' ), __( 'نقود التخطيط الاستراتيجي عبر صياغة ومتابعة خارطة الطريق القومية لتمكين الأشخاص ذوي الإعاقة. ننسق مع كافة مؤسسات الدولة لترجمة السياسات إلى برامج عمل تنفيذية، تضمن تكافؤ الفرص، وتدعم حق العيش المستقل، وتؤسس لمجتمع دامج يحقق أهداف التنمية المستدامة.', 'ncpd' ), 'programmes/national-strategy' ),
	array( '♿', __( 'أدلة الإتاحة وتيسير الاستخدام', 'ncpd' ), __( 'نوفر المعايير الفنية والهندسية لتطبيق كود الإتاحة في المنشآت والفراغات العامة. نصدر أدلة استرشادية وقوائم تقييم مرجعية متكاملة لضمان تهيئة بيئة ميسرة وخالية من العوائق، تدعم استقلالية الأشخاص ذوي الإعاقة وتضمن دمجهم الآمن والفعال في المجتمع بجميع قطاعاته.', 'ncpd' ), 'publications/guides' ),
	array( '🌍', __( 'التعاون الدولي والمراجعات الأممية', 'ncpd' ), __( 'نمثل صوت مصر في المحافل العالمية؛ حيث نتابع الالتزام بالاتفاقيات الدولية لحقوق الأشخاص ذوي الإعاقة. نعزز الشراكات الاستراتيجية مع الوكالات الأممية، ونشرف على إعداد التقارير الدورية لتبادل الخبرات، وإبراز الجهود الوطنية المخلصة وفق أفضل الممارسات والمؤشرات التنموية.', 'ncpd' ), 'legislation/international-conventions' ),
);
?>
<!-- wp:group {"tagName":"section","className":"ncpd-section is-tint"} -->
<section class="wp-block-group ncpd-section is-tint"><!-- wp:group {"className":"ncpd-wrap"} -->
<div class="wp-block-group ncpd-wrap"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'اختصاص المجلس مبسّطًا', 'ncpd' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"ncpd-grid ncpd-grid--2","style":{"spacing":{"margin":{"top":"20px"}}}} -->
<div class="wp-block-group ncpd-grid ncpd-grid--2" style="margin-top:20px"><?php foreach ( $cards as list( $icon, $title, $desc, $path ) ) : ?><!-- wp:group {"className":"ncpd-card"} -->
<div class="wp-block-group ncpd-card"><!-- wp:group {"className":"ncpd-mandate__head"} -->
<div class="wp-block-group ncpd-mandate__head"><!-- wp:paragraph {"className":"ncpd-icon"} -->
<p class="ncpd-icon"><span aria-hidden="true"><?php echo esc_html( $icon ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $title ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $desc ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ncpd-more"} -->
<p class="ncpd-more"><a href="<?php echo esc_url( ncpd_page_url( $path ) ); ?>"><?php esc_html_e( 'للمزيد', 'ncpd' ); ?><span class="ncpd-sr"> — <?php echo esc_html( $title ); ?></span> ←</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
