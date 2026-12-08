<?php
/**
 * Creates the sitemap's page tree (7 main tabs + sub-pages, footer legal pages).
 * Pages are created empty: the theme shows a designed empty state until
 * real content is migrated. Idempotent: existing slugs are left alone.
 *
 * Run: docker compose run --rm -T cli wp eval-file /scripts/seed-pages.php
 *
 * Structure from myscripts/Website/NCPD_Sitemap_Proposal.xlsx (via the approved prototype).
 */

$tree = array(
	array( 'about', 'عن المجلس', array(
		array( 'overview', 'لمحة عن المجلس', 'نبذة تعريفية شاملة تدمج نشأة المجلس وتطوره' ),
		array( 'supervisor-message', 'كلمة المشرف العام', 'كلمة ترحيبية من القيادة العليا للمجلس' ),
		array( 'vision-mission', 'الرؤية والرسالة', 'الرؤية والرسالة والقيم المؤسسية' ),
		array( 'mandate', 'اختصاصات المجلس', 'عرض مبسّط وواضح لاختصاصات المجلس' ),
		array( 'structure', 'الهيكل التنظيمي', 'الهيكل الإداري ومجلس الأمناء/الإدارة' ),
		array( 'branches', 'فروع المجلس', 'قائمة الفروع بالمحافظات وبياناتها' ),
	) ),
	array( 'legislation', 'التشريعات والإطار القانوني', array(
		array( 'disability-rights-law', 'قانون حقوق الأشخاص ذوي الإعاقة', 'النص الكامل للقانون المعمول به' ),
		array( 'council-law', 'قانون إنشاء المجلس', 'التشريع المنشئ للمجلس واختصاصاته القانونية' ),
		array( 'decrees', 'القرارات والقواعد التنفيذية', 'القرارات الوزارية واللوائح التنفيذية ذات الصلة' ),
		array( 'international-conventions', 'الاتفاقيات الدولية', 'الاتفاقيات والمعاهدات المرتبطة بحقوق ذوي الإعاقة' ),
		array( 'legislative-contributions', 'مشاركات المجلس التشريعية', 'مساهمات المجلس في صياغة ومراجعة التشريعات' ),
		array( 'policy-feedback', 'شارك برأيك في السياسات المقترحة', 'نموذج لتلقي ملاحظات الجمهور على مسودات السياسات' ),
	) ),
	array( 'programmes', 'البرامج والمشروعات', array(
		array( 'national-strategy', 'الاستراتيجية الوطنية للإعاقة', 'محاور وأهداف الاستراتيجية الوطنية' ),
		array( 'projects', 'المشروعات', 'المشروعات الجارية والمنجزة للمجلس' ),
		array( 'initiatives', 'المبادرات القومية', 'المبادرات التي يقودها أو يشارك بها المجلس' ),
		array( 'training', 'فرص التدريب', 'برامج وفرص التدريب المتاحة لذوي الإعاقة' ),
		array( 'success-stories', 'قصص نجاح لذوي الإعاقة', 'شهادات وقصص ملهمة موثّقة لمستفيدين من خدمات المجلس' ),
		array( 'tenders', 'العطاءات والمشتريات', 'الإعلانات الخاصة بالعطاءات والمناقصات' ),
	) ),
	array( 'publications', 'إصدارات وأدلة', array(
		array( 'annual-reports', 'التقارير السنوية', 'التقارير السنوية لأداء المجلس' ),
		array( 'monitoring', 'الرصد والمتابعة', 'تقارير رصد التنفيذ' ),
		array( 'guides', 'الأدلة الإرشادية', 'أدلة إرشادية لذوي الإعاقة وأسرهم' ),
		array( 'awareness-studies', 'توعوية ودراسات', 'مواد توعوية ودراسات متخصصة' ),
		array( 'benchmarking', 'دراسات ومقارنات معيارية', 'نتائج دراسات مقارنة مع تجارب دولية وإقليمية' ),
	) ),
	array( 'e-services', 'الخدمات الإلكترونية', array(
		array( 'complaints', 'منظومة الشكاوى والحماية', 'تسجيل ومتابعة الشكاوى — مرصد الشكاوى' ),
		array( 'databases', 'قواعد البيانات', 'قواعد بيانات وإحصاءات الأشخاص ذوي الإعاقة' ),
		array( 'jobs-volunteering', 'التوظيف والتطوع', 'فرص التوظيف والتطوع لدى المجلس' ),
		array( 'sign-language', 'طلبات الترجمة بلغة الإشارة', 'طلب خدمة الترجمة بلغة الإشارة للفعاليات والمحتوى' ),
		array( 'faq', 'الأسئلة الشائعة والاستعلامات', 'الاستعلام عن تكافل وكرامة والكشف الطبي' ),
	) ),
	array( 'media', 'المركز الإعلامي', array(
		array( 'news', 'أخبار المجلس وفعالياته', 'آخر الأخبار والمستجدات الصحفية للمجلس' ),
		array( 'gallery', 'المكتبة المرئية', 'صور وفيديوهات من فعاليات وأنشطة المجلس' ),
		array( 'events', 'المؤتمرات والفعاليات', 'الفعاليات معروضة ومرتبطة بتواريخها' ),
		array( 'articles', 'مقالات', 'مقالات دورية ونشر الدراسات والبحوث' ),
		array( 'appearances', 'مشاركات المجلس', 'مشاركات إعلامية عامة للمجلس في المحافل المختلفة' ),
	) ),
	array( 'contact', 'اتصل بنا', array(
		array( 'contact-details', 'بيانات التواصل ومواعيد العمل', 'الهاتف والخط الساخن والبريد ومواعيد العمل الرسمية وحسابات المجلس على التواصل الاجتماعي' ),
		array( 'contact-form', 'نموذج المراسلة الإلكتروني', 'نموذج تواصل مباشر لإرسال الاستفسارات' ),
		array( 'branches-map', 'فروع المجلس على الخريطة', 'خريطة تفاعلية توضّح مواقع فروع المجلس' ),
		array( 'social', 'تابعنا على التواصل الاجتماعي', 'روابط موحّدة ومعتمدة لقنوات المجلس الرسمية' ),
	) ),
);

$legal = array(
	array( 'privacy-policy', 'سياسة الخصوصية' ),
	array( 'terms', 'الشروط والأحكام' ),
	array( 'cookie-policy', 'سياسة الكوكيز' ),
	array( 'accessibility-statement', 'بيان الإتاحة' ),
	array( 'copyright', 'حقوق النشر' ),
	array( 'sitemap', 'خريطة الموقع' ),
);

$ensure = static function ( $slug, $title, $parent = 0, $excerpt = '', $order = 0 ) {
	$existing = get_page_by_path( $parent ? get_page_uri( $parent ) . '/' . $slug : $slug );
	if ( $existing ) {
		return $existing->ID;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_excerpt' => $excerpt,
			'post_parent'  => $parent,
			'menu_order'   => $order,
			'post_content' => '',
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id );
	}
	WP_CLI::log( "created /$slug ($title)" );
	return $id;
};

add_post_type_support( 'page', 'excerpt' );

foreach ( $tree as $i => list( $slug, $title, $children ) ) {
	$parent = $ensure( $slug, $title, 0, '', $i + 1 );
	update_post_meta( $parent, '_ncpd_main_tab', 1 );
	foreach ( $children as $j => list( $cslug, $ctitle, $cdesc ) ) {
		$ensure( $cslug, $ctitle, $parent, $cdesc, $j + 1 );
	}
}
foreach ( $legal as $i => list( $slug, $title ) ) {
	$id = $ensure( $slug, $title, 0, '', 100 + $i );
	update_post_meta( $id, '_ncpd_legal', 1 );
}

// Pages whose body is a theme block (the wireframe's contact pages). Only fills empty pages.
$blocks = array(
	'contact/contact-details' => '<!-- wp:ncpd/contact-info /-->',
	'contact/contact-form'    => '<!-- wp:ncpd/contact-form /-->',
	'contact/branches-map'    => '<!-- wp:ncpd/branches-map /-->',
);
$fill = static function ( $id, $content ) {
	if ( $id && '' === trim( get_post_field( 'post_content', $id ) ) ) {
		wp_update_post( array( 'ID' => $id, 'post_content' => $content ) );
		WP_CLI::log( 'filled ' . get_page_uri( $id ) );
	}
};
foreach ( $blocks as $path => $content ) {
	$p = get_page_by_path( $path );
	$fill( $p ? $p->ID : 0, $content );
}

/* ───────── English translations (Polylang) ───────── */

if ( ! function_exists( 'pll_set_post_language' ) ) {
	WP_CLI::success( 'Sitemap pages in place (Arabic only: Polylang not active).' );
	return;
}

// English titles/descriptions from the approved prototype.
$en = array(
	'about' => array( 'About the Council', '' ),
	'overview' => array( 'Council Overview', "A full introduction covering the Council's founding and growth" ),
	'supervisor-message' => array( 'Message from the General Supervisor', "A welcome message from the Council's leadership" ),
	'vision-mission' => array( 'Vision & Mission', 'Vision, mission and institutional values' ),
	'mandate' => array( 'Mandate & Competencies', "A clear, simplified view of the Council's mandate" ),
	'structure' => array( 'Organisational Structure', 'Administrative structure and board of trustees' ),
	'branches' => array( 'Council Branches', 'Branch directory across the governorates' ),
	'legislation' => array( 'Legislation & Legal Framework', '' ),
	'disability-rights-law' => array( 'Rights of Persons with Disabilities Act', 'Full text of the law in force' ),
	'council-law' => array( 'Council Establishment Law', 'The founding legislation and legal competencies' ),
	'decrees' => array( 'Decrees & Executive Regulations', 'Ministerial decrees and related regulations' ),
	'international-conventions' => array( 'International Conventions', 'Treaties and conventions on disability rights' ),
	'legislative-contributions' => array( 'Legislative Contributions', "The Council's role in drafting and reviewing laws" ),
	'policy-feedback' => array( 'Comment on Draft Policies', 'A public consultation form on policy drafts' ),
	'programmes' => array( 'Programmes & Projects', '' ),
	'national-strategy' => array( 'National Disability Strategy', 'Pillars and objectives of the national strategy' ),
	'projects' => array( 'Projects', 'Ongoing and completed Council projects' ),
	'initiatives' => array( 'National Initiatives', 'Initiatives led or supported by the Council' ),
	'training' => array( 'Training Opportunities', 'Training programmes for persons with disabilities' ),
	'success-stories' => array( 'Success Stories', 'Documented testimonials from beneficiaries' ),
	'tenders' => array( 'Tenders & Procurement', 'Tender and procurement announcements' ),
	'publications' => array( 'Publications & Guides', '' ),
	'annual-reports' => array( 'Annual Reports', 'Annual performance reports of the Council' ),
	'monitoring' => array( 'Monitoring & Follow-up', 'Implementation monitoring reports' ),
	'guides' => array( 'Guidance Handbooks', 'Practical guides for persons with disabilities and families' ),
	'awareness-studies' => array( 'Awareness & Studies', 'Awareness materials and specialised studies' ),
	'benchmarking' => array( 'Benchmarking Studies', 'Comparative studies with international experiences' ),
	'e-services' => array( 'E-Services', '' ),
	'complaints' => array( 'Complaints & Protection System', 'File and track complaints' ),
	'databases' => array( 'Databases & Statistics', 'Disability databases and official statistics' ),
	'jobs-volunteering' => array( 'Jobs & Volunteering', 'Employment and volunteering opportunities' ),
	'sign-language' => array( 'Sign-Language Interpretation Requests', 'Request interpretation for events and content' ),
	'faq' => array( 'FAQ & Enquiries', 'Takaful & Karama and medical assessment enquiries' ),
	'media' => array( 'Media Centre', '' ),
	'news' => array( 'Council News & Events', 'Latest news and press updates' ),
	'gallery' => array( 'Media Library', 'Photos and videos from Council activities' ),
	'events' => array( 'Conferences & Events', 'Events listed and linked to their dates' ),
	'articles' => array( 'Articles', 'Periodic articles, studies and research' ),
	'appearances' => array( 'Council Appearances', 'Public media participation of the Council' ),
	'contact' => array( 'Contact Us', '' ),
	'contact-details' => array( 'Contact Details & Hours', "Phone, hotline, email, official working hours and the Council's social media accounts" ),
	'contact-form' => array( 'Online Contact Form', 'Send an enquiry directly to the Council' ),
	'branches-map' => array( 'Branches on the Map', 'An interactive map of Council branch locations' ),
	'social' => array( 'Follow Us', 'Unified, verified official channels' ),
	'privacy-policy' => array( 'Privacy Policy', '' ),
	'terms' => array( 'Terms & Conditions', '' ),
	'cookie-policy' => array( 'Cookie Policy', '' ),
	'accessibility-statement' => array( 'Accessibility Statement', '' ),
	'copyright' => array( 'Copyright', '' ),
	'sitemap' => array( 'Sitemap', '' ),
);

$translate = static function ( $ar_id, $en_parent ) use ( $en ) {
	if ( ! pll_get_post_language( $ar_id ) ) {
		pll_set_post_language( $ar_id, 'ar' );
	}
	$existing = pll_get_post( $ar_id, 'en' );
	if ( $existing ) {
		return $existing;
	}
	$ar   = get_post( $ar_id );
	$slug = $ar->post_name;
	if ( ! isset( $en[ $slug ] ) ) {
		WP_CLI::warning( "no English title for $slug" );
		return 0;
	}
	// Top-level slugs collide with the Arabic pages (Polylang free does not share slugs).
	$en_slug = $en_parent ? $slug : $slug . '-en';
	$id      = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $en_slug,
			'post_title'   => $en[ $slug ][0],
			'post_excerpt' => $en[ $slug ][1],
			'post_parent'  => $en_parent,
			'menu_order'   => $ar->menu_order,
			'post_content' => '',
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id );
	}
	pll_set_post_language( $id, 'en' );
	pll_save_post_translations( array( 'ar' => $ar_id, 'en' => $id ) );
	foreach ( array( '_ncpd_main_tab', '_ncpd_legal' ) as $key ) {
		if ( get_post_meta( $ar_id, $key, true ) ) {
			update_post_meta( $id, $key, 1 );
		}
	}
	WP_CLI::log( "created EN {$en[$slug][0]}" );
	return $id;
};

foreach ( get_pages( array( 'parent' => 0, 'lang' => '' ) ) as $top ) {
	if ( pll_get_post_language( $top->ID ) === 'en' ) {
		continue;
	}
	$en_top = $translate( $top->ID, 0 );
	foreach ( get_pages( array( 'parent' => $top->ID, 'lang' => '' ) ) as $child ) {
		$translate( $child->ID, $en_top );
	}
}

foreach ( $blocks as $path => $content ) {
	$p = get_page_by_path( $path );
	$fill( $p ? (int) pll_get_post( $p->ID, 'en' ) : 0, $content );
}

WP_CLI::success( 'Sitemap pages in place (AR + EN).' );
