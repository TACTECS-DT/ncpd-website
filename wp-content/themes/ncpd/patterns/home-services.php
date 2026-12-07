<?php
/**
 * Title: Home — E-services and portals
 * Slug: ncpd/home-services
 * Categories: ncpd
 */
$services = array(
	array( __( 'تقديم شكوى', 'ncpd' ), __( 'واقعة أو انتهاك حقوق يحتاج تدخلًا ومتابعة قانونية', 'ncpd' ), ncpd_page_url( 'e-services/complaints' ), true ),
	array( __( 'إرسال استفسار', 'ncpd' ), __( 'سؤال عن خدمة أو إجراء أو مستند دون واقعة', 'ncpd' ), ncpd_page_url( 'contact/contact-form' ), true ),
	array( __( 'متابعة طلب', 'ncpd' ), __( 'بالرقم المرجعي والرقم القومي', 'ncpd' ), 'https://ncpd.gov.eg/track-complaint', false ),
	array( __( 'قواعد البيانات', 'ncpd' ), __( 'قواعد بيانات وإحصاءات الأشخاص ذوي الإعاقة', 'ncpd' ), ncpd_page_url( 'e-services/databases' ), false ),
);
// Portals live on ncpd.gov.eg today (verified 2026-09-02).
$portals = array(
	array( __( 'بوابة الشكاوى والمناصرة القانونية', 'ncpd' ), 'complaints' ),
	array( __( 'متابعة حالة الشكوى', 'ncpd' ), 'track-complaint' ),
	array( __( 'المنصة الوطنية لبيانات الأشخاص ذوي الإعاقة', 'ncpd' ), 'national-registry' ),
	array( __( 'بوابة شركاء التنمية: سجل منظمات المجتمع المدني وOPDs', 'ncpd' ), 'civil-society-registry' ),
	array( __( 'بوابة شركاء التمكين: احتياجات سوق العمل', 'ncpd' ), 'corporate-partners' ),
	array( __( 'بوابة الرصد الحكومي: رصد أوضاع وتدخلات الدولة', 'ncpd' ), 'gov-interventions-monitor' ),
	array( __( 'بوابة الرصد الأهلي: تدخلات مؤسسات المجتمع المدني', 'ncpd' ), 'ngo-interventions-monitor' ),
	array( __( 'التقييم الميداني للإتاحة الشاملة — المرصد الوطني', 'ncpd' ), 'accessibility-assessment' ),
	array( __( 'مبادرة «اكتشفني» لتنمية المواهب', 'ncpd' ), 'ektshefny-registration' ),
);
?>
<!-- wp:group {"tagName":"section","className":"ncpd-section"} -->
<section class="wp-block-group ncpd-section"><!-- wp:group {"className":"ncpd-wrap"} -->
<div class="wp-block-group ncpd-wrap"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'الخدمات الإلكترونية المتاحة', 'ncpd' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"ncpd-grid ncpd-grid--4","style":{"spacing":{"margin":{"top":"20px"}}}} -->
<div class="wp-block-group ncpd-grid ncpd-grid--4" style="margin-top:20px"><?php foreach ( $services as list( $title, $desc, $url, $primary ) ) : ?><!-- wp:group {"className":"ncpd-service<?php echo $primary ? ' is-primary' : ''; ?>"} -->
<div class="wp-block-group ncpd-service<?php echo $primary ? ' is-primary' : ''; ?>"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $title ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $desc ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ncpd-more"} -->
<p class="ncpd-more"><a href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'ابدأ الآن', 'ncpd' ); ?><span class="ncpd-sr"> — <?php echo esc_html( $title ); ?></span> ←</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ncpd-card ncpd-portals"} -->
<div class="wp-block-group ncpd-card ncpd-portals"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'بوابات المجلس الإلكترونية', 'ncpd' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:html -->
<ul class="ncpd-grid ncpd-grid--3" style="list-style:none;padding:0;margin:14px 0 0">
<?php foreach ( $portals as list( $title, $slug ) ) : ?>
<li><a class="ncpd-portal" href="<?php echo esc_url( 'https://ncpd.gov.eg/' . $slug ); ?>"><strong><?php echo esc_html( $title ); ?></strong><span>ncpd.gov.eg/<?php echo esc_html( $slug ); ?></span></a></li>
<?php endforeach; ?>
</ul>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
