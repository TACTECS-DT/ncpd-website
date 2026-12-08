<?php
/**
 * Server-rendered theme blocks. Markup follows the approved home wireframe
 * (ncpd-home-wireframe (3).html) one-to-one; the saved block is just <!-- wp:ncpd/name /-->.
 * The editor previews them via ServerSideRender (assets/js/editor.js).
 *
 * @package ncpd
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/icons.php';

/**
 * Council contact facts, as published on ncpd.gov.eg (verified 2026-09-02).
 */
function ncpd_contact() {
	return array(
		'hotline' => '16736',
		'phone'   => '0224530081',
		'email'   => 'info@ncpd.gov.eg',
		'address' => __( 'ميدان سراي القبة أمام محطة مترو سراي القبة — القاهرة', 'ncpd' ),
	);
}

/* ───────────────────────── Language helpers (Polylang, optional) ───────────────────────── */

function ncpd_lang() {
	return function_exists( 'pll_current_language' ) && pll_current_language() ? pll_current_language() : 'ar';
}

/** Western digits → Arabic-Indic on Arabic pages (the wireframe writes dates and years that way). */
function ncpd_digits( $s ) {
	return 'ar' === ncpd_lang() ? strtr( (string) $s, array( '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩' ) ) : (string) $s;
}

/**
 * A sitemap page by its Arabic-tree path (e.g. "e-services/complaints"),
 * returned in the current language when a translation exists.
 */
function ncpd_page( $path ) {
	$page = get_page_by_path( $path );
	if ( $page && function_exists( 'pll_get_post' ) ) {
		$tr = pll_get_post( $page->ID, ncpd_lang() );
		if ( $tr ) {
			$page = get_post( $tr );
		}
	}
	return $page;
}

function ncpd_home_url() {
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}

/** URL of a sitemap page, falling back to the language home if it does not exist yet. */
function ncpd_page_url( $path ) {
	$page = ncpd_page( $path );
	return $page ? get_permalink( $page ) : ncpd_home_url();
}

/** The other language's version of the current URL: [ url, label, lang ] or null. */
function ncpd_other_lang() {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return null;
	}
	$langs = (array) pll_the_languages( array( 'raw' => 1, 'hide_if_no_translation' => 0, 'hide_if_empty' => 0 ) );
	foreach ( $langs as $l ) {
		if ( empty( $l['current_lang'] ) ) {
			return array( $l['url'], 'ar' === $l['slug'] ? 'العربية' : 'English', $l['slug'] );
		}
	}
	return null;
}

/**
 * Main navigation exactly as the wireframe: seven tabs (data-route keys from the wireframe) and their pages.
 * Labels are the pages' own titles, so the menu and each page's H1 always agree.
 */
function ncpd_nav() {
	return array(
		'about'    => array( 'about', array( 'overview', 'supervisor-message', 'vision-mission', 'mandate', 'structure', 'branches' ) ),
		'rights'   => array( 'legislation', array( 'disability-rights-law', 'council-law', 'decrees', 'international-conventions', 'legislative-contributions' ) ),
		'programs' => array( 'programmes', array( 'national-strategy', 'projects', 'initiatives', 'training', 'success-stories', 'tenders' ) ),
		'pubs'     => array( 'publications', array( 'annual-reports', 'monitoring', 'guides', 'awareness-studies', 'benchmarking' ) ),
		'services' => array( 'e-services', array( 'complaints', 'databases', 'jobs-volunteering', 'sign-language', 'faq' ) ),
		'media'    => array( 'media', array( 'news', 'gallery', 'articles' ) ),
		'contact'  => array( 'contact', array( 'contact-details', 'contact-form', 'branches-map' ) ),
	);
}

/** ID of the top-level ancestor of the queried page, in any language. */
function ncpd_current_top() {
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post ) {
		return 0;
	}
	$anc = get_post_ancestors( $post );
	return $anc ? (int) end( $anc ) : (int) $post->ID;
}

/* ───────────────────────── Header (+ floating a11y and chat, which follow it in the wireframe) ───────────────────────── */

function ncpd_render_header() {
	$current = get_queried_object_id();
	$top     = ncpd_current_top();
	$other   = ncpd_other_lang();
	ob_start();
	?>
<header class="header">
  <div class="wrap header-top">
    <a class="brand" href="<?php echo esc_url( ncpd_home_url() ); ?>" aria-label="<?php esc_attr_e( 'المجلس القومي للأشخاص ذوي الإعاقة — الرئيسية', 'ncpd' ); ?>">
      <span class="logo-mark" aria-hidden="true"></span>
      <span class="brand-name"><span class="l1"><?php esc_html_e( 'المجلس القومي', 'ncpd' ); ?></span><span class="l2"><?php esc_html_e( 'للأشخاص ذوي الإعاقة', 'ncpd' ); ?></span></span>
    </a>
    <div class="header-actions">
      <div class="tools">
        <div class="tool-group" role="group" aria-labelledby="tg-size">
          <span class="tool-label" id="tg-size"><?php esc_html_e( 'حجم الخط', 'ncpd' ); ?></span>
          <button class="tool tool-sq" type="button" data-size-step="1" aria-label="<?php esc_attr_e( 'تكبير الخط', 'ncpd' ); ?>">+</button>
          <button class="tool tool-sq" type="button" data-size-step="-1" aria-label="<?php esc_attr_e( 'تصغير الخط', 'ncpd' ); ?>">−</button>
        </div>
        <div class="tool-group" role="group" aria-label="<?php esc_attr_e( 'طريقة العرض', 'ncpd' ); ?>">
          <button class="tool" type="button" id="contrastBtn" aria-pressed="false"><?php esc_html_e( 'تباين عالٍ', 'ncpd' ); ?></button>
        </div>
        <div class="tool-group" role="group" aria-label="<?php esc_attr_e( 'اللغة', 'ncpd' ); ?>">
          <button class="tool" type="button" id="signBtn" aria-pressed="false"><?php esc_html_e( 'لغة الإشارة', 'ncpd' ); ?></button>
          <?php if ( $other ) : ?>
          <a class="tool" href="<?php echo esc_url( $other[0] ); ?>" lang="<?php echo esc_attr( $other[2] ); ?>" hreflang="<?php echo esc_attr( $other[2] ); ?>"><?php echo esc_html( $other[1] ); ?></a>
          <?php endif; ?>
        </div>
      </div>
      <div class="actions-row">
        <form class="header-search" role="search" method="get" action="<?php echo esc_url( ncpd_home_url() ); ?>">
          <label for="hq" class="sr-only"><?php esc_html_e( 'ابحث في الموقع', 'ncpd' ); ?></label>
          <input id="hq" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'ادخل كلمة البحث', 'ncpd' ); ?>">
          <button type="submit" aria-label="<?php esc_attr_e( 'بحث', 'ncpd' ); ?>"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg></button>
        </form>
        <a class="btn btn-primary" href="<?php echo esc_url( ncpd_page_url( 'e-services/complaints' ) ); ?>"><?php esc_html_e( 'تسجيل شكوى', 'ncpd' ); ?></a>
      </div>
    </div>
  </div>
  <div class="nav-row">
    <div class="wrap">
      <button class="btn btn-ghost menu-btn" type="button" aria-expanded="false" aria-controls="mainnav" id="menuBtn"><?php esc_html_e( 'القائمة', 'ncpd' ); ?></button>
      <nav class="nav" id="mainnav" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'ncpd' ); ?>">
      <ul>
		<?php
		foreach ( ncpd_nav() as $route => list( $parent_path, $children ) ) :
			$parent = ncpd_page( $parent_path );
			if ( ! $parent ) {
				continue;
			}
			$is_current = $top === $parent->ID;
			?>
        <li>
          <button class="top" type="button" aria-expanded="false" aria-controls="sm-<?php echo esc_attr( $route ); ?>" data-route="<?php echo esc_attr( $route ); ?>"<?php echo $is_current ? ' aria-current="true"' : ''; ?>><?php echo esc_html( get_the_title( $parent ) ); ?><span class="chev" aria-hidden="true"></span></button>
          <ul class="sub" id="sm-<?php echo esc_attr( $route ); ?>">
			<?php
			foreach ( $children as $slug ) :
				$p = ncpd_page( $parent_path . '/' . $slug );
				if ( ! $p ) {
					continue;
				}
				?>
            <li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"<?php echo $p->ID === $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( get_the_title( $p ) ); ?></a></li>
			<?php endforeach; ?>
          </ul>
        </li>
		<?php endforeach; ?>
      </ul>
      </nav>
    </div>
  </div>
</header>
	<?php
	echo ncpd_render_a11y_panel(); // phpcs:ignore WordPress.Security.EscapeOutput
	echo ncpd_render_chat(); // phpcs:ignore WordPress.Security.EscapeOutput
	return ob_get_clean();
}

/* ───────────────────── Accessibility drawer (floating button, right) ───────────────────── */

function ncpd_render_a11y_panel() {
	$tools = require __DIR__ . '/a11y-tools.php';
	ob_start();
	?>
<button class="a11y-fab" id="a11yBtn" type="button" aria-expanded="false" aria-controls="a11yPanel" aria-label="<?php esc_attr_e( 'أدوات الإتاحة', 'ncpd' ); ?>"><svg viewBox="0 0 24 24" width="100%" height="100%" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="12" fill="#000"/><circle cx="12" cy="5.9" r="1.75" fill="#fff"/><path d="M6.3 9.1c1.9.55 3.8.85 5.7.85s3.8-.3 5.7-.85" stroke="#fff" stroke-width="1.7" stroke-linecap="round" fill="none"/><path d="M12 10.1v3.7M12 13.8l-2.5 4.7M12 13.8l2.5 4.7" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg></button>
<div class="a11y-panel" id="a11yPanel" role="dialog" aria-labelledby="a11yTitle" hidden>
  <div class="a11y-head">
    <h2 id="a11yTitle"><?php esc_html_e( 'أدوات الإتاحة', 'ncpd' ); ?></h2>
    <div class="a11y-head-btns">
      <span class="a11y-hbtn"><button type="button" id="a11yReset" aria-label="<?php esc_attr_e( 'إعادة ضبط كل الأدوات', 'ncpd' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M4 12a8 8 0 1 0 2.4-5.7M4 4v4.5h4.5"/></svg></button><small aria-hidden="true">Alt+R</small></span>
      <span class="a11y-hbtn"><button type="button" id="a11yClose" aria-label="<?php esc_attr_e( 'إغلاق أدوات الإتاحة', 'ncpd' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg></button><small aria-hidden="true">Alt+O</small></span>
    </div>
  </div>
  <details class="a11y-presets">
    <summary><?php esc_html_e( 'إعدادات مسبقة للاختيار', 'ncpd' ); ?></summary>
    <div class="a11y-preset-list"><button class="chip" type="button" data-preset="lowvision"><?php esc_html_e( 'ضعف البصر', 'ncpd' ); ?></button><button class="chip" type="button" data-preset="dyslexia"><?php esc_html_e( 'عسر القراءة', 'ncpd' ); ?></button><button class="chip" type="button" data-preset="motion"><?php esc_html_e( 'حساسية الحركة', 'ncpd' ); ?></button><button class="chip" type="button" data-preset="focus"><?php esc_html_e( 'تشتت الانتباه', 'ncpd' ); ?></button></div>
  </details>
  <div class="a11y-body">
    <ul class="a11y-grid"><?php foreach ( $tools as list( $key, $shortcut, $svg, $label ) ) : ?><li><button class="a11y-card" type="button" aria-pressed="false" data-a11y="<?php echo esc_attr( $key ); ?>"><span class="a11y-key" aria-hidden="true"><?php echo esc_html( $shortcut ); ?></span><?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput -- static icon from inc/a11y-tools.php ?><span class="a11y-name"><?php echo esc_html( $label ); ?></span></button></li><?php endforeach; ?></ul>
  </div>
</div>
<div class="a11y-mask" aria-hidden="true"></div>
	<?php
	return ob_get_clean();
}

/* ───────────────────────── Chat assistant (floating button, left) ───────────────────────── */

/** Canned replies (the assistant is not connected to a knowledge base yet — see CLAUDE.md open questions). */
function ncpd_chat_replies() {
	$c   = ncpd_contact();
	$tel = '<a href="tel:' . $c['hotline'] . '">' . $c['hotline'] . '</a>';
	$a   = static fn( $path, $text ) => '<a href="' . esc_url( ncpd_page_url( $path ) ) . '">' . esc_html( $text ) . '</a>';
	return array(
		/* translators: 1: link to the complaints system, 2: hotline link */
		'complaint' => sprintf( __( 'يمكنك تقديم شكواك إلكترونيًا من خلال %1$s، أو الاتصال بالخط الساخن %2$s. ستحصل على رقم لمتابعة الشكوى.', 'ncpd' ), $a( 'e-services/complaints', __( 'منظومة الشكاوى والحماية', 'ncpd' ) ), $tel ),
		/* translators: 1: hotline link, 2: email link, 3: link to the contact page */
		'contact'   => sprintf( __( 'للتواصل مع أحد ممثلي المجلس: الخط الساخن %1$s، أو البريد %2$s، من ٩:٣٠ صباحًا حتى ٣:٣٠ مساءً. كل الوسائل في صفحة %3$s.', 'ncpd' ), $tel, '<a href="mailto:' . $c['email'] . '">' . $c['email'] . '</a>', $a( 'contact/contact-details', __( 'بيانات التواصل', 'ncpd' ) ) ),
		/* translators: 1: link to the FAQ page, 2: hotline link */
		'card'      => sprintf( __( 'تفاصيل الشروط والمستندات وخطوات استخراج بطاقة الخدمات المتكاملة ستكون متاحة في قسم %1$s. للاستفسار الآن: الخط الساخن %2$s.', 'ncpd' ), $a( 'e-services/faq', __( 'الأسئلة الشائعة والاستعلامات', 'ncpd' ) ), $tel ),
		/* translators: %s: hotline link */
		'other'     => sprintf( __( 'شكرًا لسؤالك. سيتم ربط المساعد بقاعدة معرفة المجلس لاحقًا. للمساعدة العاجلة اتصل بالخط الساخن %s.', 'ncpd' ), $tel ),
	);
}

function ncpd_render_chat() {
	ob_start();
	?>
<button class="chat-fab" id="chatBtn" type="button" aria-expanded="false" aria-controls="chatWin" aria-label="<?php esc_attr_e( 'المساعد الذكي — اسألنا', 'ncpd' ); ?>">
  <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v8a2.5 2.5 0 0 1-2.5 2.5H10l-4.5 4v-4h0A1.5 1.5 0 0 1 4 14.5z" fill="currentColor"/><circle cx="8.5" cy="9.5" r="1.2" fill="var(--primary)"/><circle cx="12" cy="9.5" r="1.2" fill="var(--primary)"/><circle cx="15.5" cy="9.5" r="1.2" fill="var(--primary)"/></svg>
</button>
<section class="chat-win" id="chatWin" role="dialog" aria-labelledby="chatTitle" hidden>
  <div class="chat-head">
    <div class="chat-avatar" aria-hidden="true"><svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 3v3M7 8h10a3 3 0 0 1 3 3v5a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3v-5a3 3 0 0 1 3-3zM9 13h.01M15 13h.01M10 16.5h4"/></svg></div>
    <div><h2 id="chatTitle"><?php esc_html_e( 'المساعد الذكي', 'ncpd' ); ?></h2><p><?php esc_html_e( 'متاح للإجابة عن استفساراتك', 'ncpd' ); ?></p></div>
    <button type="button" class="chat-close" id="chatClose" aria-label="<?php esc_attr_e( 'إغلاق المحادثة', 'ncpd' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg></button>
  </div>
  <div class="chat-log" id="chatLog" aria-live="polite">
    <div class="msg bot"><?php esc_html_e( 'أهلًا بك في المجلس القومي للأشخاص ذوي الإعاقة. كيف يمكنني مساعدتك؟ اختر سؤالًا من القائمة أو اكتب سؤالك.', 'ncpd' ); ?></div>
  </div>
  <details class="chat-suggest" id="chatSuggest" open>
    <summary class="chat-suggest-title"><?php esc_html_e( 'أسئلة شائعة', 'ncpd' ); ?></summary>
    <ul><li><button type="button" class="chat-q" data-q="complaint"><?php esc_html_e( 'كيفية تقديم شكوى', 'ncpd' ); ?></button></li><li><button type="button" class="chat-q" data-q="contact"><?php esc_html_e( 'كيفية التواصل مع أحد ممثلي المجلس', 'ncpd' ); ?></button></li><li><button type="button" class="chat-q" data-q="card"><?php esc_html_e( 'كيفية استخراج بطاقة الخدمات', 'ncpd' ); ?></button></li></ul>
  </details>
  <form class="chat-form" id="chatForm">
    <label for="chatInput" class="sr-only"><?php esc_html_e( 'اكتب سؤالك', 'ncpd' ); ?></label>
    <textarea id="chatInput" rows="2" placeholder="<?php esc_attr_e( 'اكتب سؤالك هنا…', 'ncpd' ); ?>"></textarea>
    <button type="submit" class="chat-send" aria-label="<?php esc_attr_e( 'إرسال', 'ncpd' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12L4 4l3 8-3 8z" fill="currentColor" transform="rotate(180 12 12)"/></svg></button>
  </form>
  <p class="chat-hint"><?php esc_html_e( 'Enter للإرسال · Shift+Enter لسطر جديد', 'ncpd' ); ?></p>
  <script type="application/json" id="chatReplies"><?php echo wp_json_encode( ncpd_chat_replies(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?></script>
</section>
	<?php
	return ob_get_clean();
}

/* ───────────────────────── Footer ───────────────────────── */

function ncpd_render_footer() {
	$c    = ncpd_contact();
	$cols = array(
		'f1' => array(
			__( 'عن المجلس', 'ncpd' ),
			array(
				array( 'about/vision-mission', __( 'الرؤية والرسالة', 'ncpd' ) ),
				array( 'about/structure', __( 'تشكيل المجلس', 'ncpd' ) ),
				array( 'programmes/projects', __( 'البرامج والمشروعات', 'ncpd' ) ),
				array( 'publications/annual-reports', __( 'التقارير السنوية', 'ncpd' ) ),
			),
		),
		'f2' => array(
			__( 'روابط سريعة', 'ncpd' ),
			array(
				array( 'e-services/complaints', __( 'الخدمات الإلكترونية', 'ncpd' ) ),
				array( 'e-services/complaints', __( 'تسجيل شكوى', 'ncpd' ) ),
				array( 'legislation/disability-rights-law', __( 'التشريعات والإطار القانوني', 'ncpd' ) ),
				array( 'publications/guides', __( 'إصدارات وأدلة', 'ncpd' ) ),
				array( 'media/news', __( 'المركز الإعلامي', 'ncpd' ) ),
			),
		),
		'f3' => array(
			__( 'الإتاحة', 'ncpd' ),
			array(
				array( 'accessibility-statement', __( 'بيان إتاحة الموقع', 'ncpd' ) ),
				array( 'contact/contact-form', __( 'أبلغ عن مشكلة في الإتاحة', 'ncpd' ) ),
				array( 'sitemap', __( 'خريطة الموقع', 'ncpd' ) ),
			),
		),
	);
	ob_start();
	?>
<footer class="footer">
  <div class="wrap footer-grid">
    <div>
      <span class="logo-mark" role="img" aria-label="<?php esc_attr_e( 'شعار المجلس القومي للأشخاص ذوي الإعاقة', 'ncpd' ); ?>" style="width:72px;height:74px;margin-bottom:12px"></span>
      <p><?php esc_html_e( 'المجلس القومي للأشخاص ذوي الإعاقة', 'ncpd' ); ?><br><span class="meta"><?php echo esc_html( $c['address'] ); ?> · <?php esc_html_e( 'الخط الساخن', 'ncpd' ); ?> <?php echo esc_html( $c['hotline'] ); ?> · <?php echo esc_html( $c['email'] ); ?></span></p>
    </div>
	<?php foreach ( $cols as $id => list( $head, $links ) ) : ?>
    <nav aria-labelledby="<?php echo esc_attr( $id ); ?>"><h2 id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $head ); ?></h2><ul><?php foreach ( $links as list( $path, $label ) ) : ?><li><a href="<?php echo esc_url( ncpd_page_url( $path ) ); ?>"><?php echo esc_html( $label ); ?></a></li><?php endforeach; ?></ul></nav>
	<?php endforeach; ?>
  </div>
  <div class="wrap footer-bottom">
    <span>© <?php echo esc_html( ncpd_digits( wp_date( 'Y' ) ) ); ?> <?php esc_html_e( 'المجلس القومي للأشخاص ذوي الإعاقة', 'ncpd' ); ?></span>
    <span><a href="<?php echo esc_url( ncpd_page_url( 'privacy-policy' ) ); ?>"><?php esc_html_e( 'سياسة الخصوصية', 'ncpd' ); ?></a> · <a href="<?php echo esc_url( ncpd_page_url( 'terms' ) ); ?>"><?php esc_html_e( 'شروط الاستخدام', 'ncpd' ); ?></a></span>
  </div>
</footer>
	<?php
	return ob_get_clean();
}

/* ───────────────────────── Home sections (wireframe order) ───────────────────────── */

function ncpd_render_home_hero() {
	ob_start();
	?>
  <section class="hero" aria-labelledby="home-h1">
    <div class="wrap">
      <div>
        <h1 id="home-h1" tabindex="-1"><?php esc_html_e( 'حقوقك وخدماتك في مكان واحد', 'ncpd' ); ?></h1>
        <p class="hero-lead"><?php esc_html_e( 'اعرف حقوقك وفق القانون، وقدّم طلبك أو شكواك، وتابع ما يقدمه المجلس للأشخاص ذوي الإعاقة وأسرهم في كل المحافظات.', 'ncpd' ); ?></p>
        <form class="search" role="search" method="get" action="<?php echo esc_url( ncpd_home_url() ); ?>">
          <label for="q" class="sr-only"><?php esc_html_e( 'ابحث في الموقع', 'ncpd' ); ?></label>
          <input id="q" type="search" name="s" placeholder="<?php esc_attr_e( 'ابحث عن خدمة أو قانون أو خبر', 'ncpd' ); ?>">
          <button class="btn btn-primary" type="submit"><?php esc_html_e( 'بحث', 'ncpd' ); ?></button>
        </form>
        <ul class="chips" aria-label="<?php esc_attr_e( 'عمليات بحث شائعة', 'ncpd' ); ?>">
          <li><a href="<?php echo esc_url( ncpd_page_url( 'e-services/complaints' ) ); ?>"><?php esc_html_e( 'بطاقة الخدمات المتكاملة', 'ncpd' ); ?></a></li>
          <li><a href="<?php echo esc_url( ncpd_page_url( 'e-services/complaints' ) ); ?>"><?php esc_html_e( 'الإعفاء الجمركي', 'ncpd' ); ?></a></li>
          <li><a href="<?php echo esc_url( ncpd_page_url( 'e-services/complaints' ) ); ?>"><?php esc_html_e( 'نسبة الـ٥٪ في التوظيف', 'ncpd' ); ?></a></li>
          <li><a href="<?php echo esc_url( ncpd_page_url( 'legislation/disability-rights-law' ) ); ?>"><?php esc_html_e( 'القانون ١٠ لسنة ٢٠١٨', 'ncpd' ); ?></a></li>
        </ul>
      </div>
      <div class="signer">
        <div class="signer-empty">
          <span class="ico"><?php echo ncpd_icon( 'sign' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
          <h2><?php esc_html_e( 'ترجمة الصفحة بلغة الإشارة', 'ncpd' ); ?></h2>
          <p><?php esc_html_e( 'فيديو ترجمة هذه الصفحة بلغة الإشارة المصرية قيد الإعداد، وسيُنشر هنا مع ترجمة نصية.', 'ncpd' ); ?></p>
          <a href="<?php echo esc_url( ncpd_page_url( 'e-services/sign-language' ) ); ?>"><?php esc_html_e( 'اطلب ترجمة بلغة الإشارة', 'ncpd' ); ?></a>
        </div>
      </div>
    </div>
  </section>
	<?php
	return ob_get_clean();
}

function ncpd_render_home_paths() {
	$paths = array(
		array( 'e-services/complaints', __( 'شخص ذو إعاقة', 'ncpd' ), __( 'حقوقك، خدماتك، وفرص العمل', 'ncpd' ), 'person' ),
		array( 'e-services/complaints', __( 'أسرة أو مقدم رعاية', 'ncpd' ), __( 'الدعم والإرشاد والتعليم الدامج', 'ncpd' ), 'family' ),
		array( 'e-services/complaints', __( 'جهة عمل أو مؤسسة', 'ncpd' ), __( 'التوظيف وإتاحة بيئة العمل', 'ncpd' ), 'building' ),
		array( 'publications/guides', __( 'باحث أو إعلامي', 'ncpd' ), __( 'التقارير والإحصاءات والأخبار', 'ncpd' ), 'chart' ),
	);
	$out = '<section class="section" aria-labelledby="paths-title"><div class="wrap"><h2 id="paths-title">' . esc_html__( 'ابدأ من حيث أنت', 'ncpd' ) . '</h2>'
		. '<nav class="paths" aria-label="' . esc_attr__( 'مسارات حسب المستخدم', 'ncpd' ) . '">';
	foreach ( $paths as list( $path, $title, $sub, $icon ) ) {
		$out .= '<a href="' . esc_url( ncpd_page_url( $path ) ) . '"><span class="ico">' . ncpd_icon( $icon ) . '</span><strong>' . esc_html( $title ) . '</strong><small>' . esc_html( $sub ) . '</small></a>';
	}
	return $out . '</nav></div></section>';
}

function ncpd_render_home_services() {
	$items = array(
		array( __( 'بطاقة الخدمات المتكاملة', 'ncpd' ), __( 'الشروط والمستندات وأماكن التقديم', 'ncpd' ), __( 'التفاصيل', 'ncpd' ) , 'card' ),
		array( __( 'تقديم شكوى أو بلاغ', 'ncpd' ), __( 'عند التعرض لتمييز أو تعذر الحصول على حق', 'ncpd' ), __( 'قدّم الآن', 'ncpd' ) , 'complaint' ),
		array( __( 'الإعفاء الجمركي للسيارات المجهزة', 'ncpd' ), __( 'خطوات الطلب والجهات المختصة', 'ncpd' ), __( 'التفاصيل', 'ncpd' ) , 'car' ),
		array( __( 'التوظيف ونسبة الـ٥٪', 'ncpd' ), __( 'فرص العمل المتاحة وحقوقك عند التعيين', 'ncpd' ), __( 'التفاصيل', 'ncpd' ) , 'work' ),
		array( __( 'الاستشارات القانونية', 'ncpd' ), __( 'اسأل عن حقك واحصل على رد مكتوب', 'ncpd' ), __( 'اطلب استشارة', 'ncpd' ) , 'scale' ),
		array( __( 'دليل الخدمات بالمحافظات', 'ncpd' ), __( 'مكاتب وجهات الخدمة الأقرب إليك', 'ncpd' ), __( 'ابحث في الدليل', 'ncpd' ) , 'pin' ),
	);
	$url = esc_url( ncpd_page_url( 'e-services/complaints' ) );
	$out = '<section class="section tight" aria-labelledby="svc-title"><div class="wrap"><div class="sec-head"><h2 id="svc-title">' . esc_html__( 'الخدمات الأكثر طلبًا', 'ncpd' ) . '</h2><a href="' . $url . '">' . esc_html__( 'كل الخدمات', 'ncpd' ) . '</a></div><ul class="services">';
	foreach ( $items as list( $title, $desc, $go, $icon ) ) {
		$out .= '<li><a href="' . $url . '"><span class="ico">' . ncpd_icon( $icon ) . '</span><div><h3>' . esc_html( $title ) . '</h3><p>' . esc_html( $desc ) . '</p></div><span class="go">' . esc_html( $go ) . '</span></a></li>';
	}
	return $out . '</ul></div></section>';
}

/** Latest news: real posts when published; until then the wireframe's slots. */
function ncpd_render_home_news() {
	$news_url = esc_url( ncpd_page_url( 'media/news' ) );
	$posts    = get_posts( array( 'numberposts' => 4, 'post_status' => 'publish', 'suppress_filters' => false ) );
	$img      = static function ( $post, $size, $fallback_html ) {
		return has_post_thumbnail( $post ) ? get_the_post_thumbnail( $post, $size, array( 'loading' => 'lazy' ) ) : $fallback_html;
	};
	ob_start();
	?>
  <section class="section" aria-labelledby="news-title">
    <div class="wrap">
      <div class="sec-head"><h2 id="news-title"><?php esc_html_e( 'أخبار المجلس', 'ncpd' ); ?></h2><a href="<?php echo $news_url; // phpcs:ignore ?>"><?php esc_html_e( 'كل الأخبار', 'ncpd' ); ?></a></div>
      <div class="news-grid">
        <div>
	<?php if ( $posts ) : ?>
		<?php $f = array_shift( $posts ); ?>
          <article class="feature">
            <?php echo $img( $f, 'large', '' ); // phpcs:ignore ?>
            <p class="meta"><?php echo esc_html( ncpd_digits( get_the_date( 'j F Y', $f ) ) ); ?></p>
            <h3><a href="<?php echo esc_url( get_permalink( $f ) ); ?>"><?php echo esc_html( get_the_title( $f ) ); ?></a></h3>
            <?php if ( has_excerpt( $f ) ) : ?><p><?php echo esc_html( get_the_excerpt( $f ) ); ?></p><?php endif; ?>
          </article>
		<?php if ( $posts ) : ?>
          <ul class="news-list">
			<?php foreach ( $posts as $p ) : ?>
            <li><?php echo $img( $p, 'medium', '' ); // phpcs:ignore ?><p class="meta"><?php echo esc_html( ncpd_digits( get_the_date( 'j F Y', $p ) ) ); ?></p><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></li>
			<?php endforeach; ?>
          </ul>
		<?php endif; ?>
	<?php else : ?>
          <div class="empty">
            <span class="ico"><?php echo ncpd_icon( 'news' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
            <h3><?php esc_html_e( 'لا توجد أخبار منشورة بعد', 'ncpd' ); ?></h3>
            <p><?php esc_html_e( 'تظهر هنا أحدث أخبار المجلس فور نشرها.', 'ncpd' ); ?></p>
          </div>
	<?php endif; ?>
        </div>
        <aside class="events" aria-labelledby="ev-title">
          <h2 id="ev-title" style="font-size:1.2rem"><?php esc_html_e( 'الفعاليات القادمة', 'ncpd' ); ?></h2>
          <div class="empty empty-sm">
            <span class="ico"><?php echo ncpd_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
            <p><?php esc_html_e( 'لا توجد فعاليات معلنة حاليًا. تُنشر الفعاليات القادمة هنا فور الإعلان عنها.', 'ncpd' ); ?></p>
          </div>
        </aside>
      </div>
    </div>
  </section>
	<?php
	return ob_get_clean();
}

function ncpd_render_home_help() {
	$c = ncpd_contact();
	return '<section class="help" aria-labelledby="help-title"><div class="wrap">'
		. '<div><h2 id="help-title">' . esc_html__( 'تعرضت لتمييز أو تعذّر عليك الحصول على خدمة؟', 'ncpd' ) . '</h2><p>' . esc_html__( 'المجلس يستقبل الشكاوى ويتابعها مع الجهات المعنية.', 'ncpd' ) . '</p></div>'
		. '<div class="help-actions">'
		. '<a class="btn btn-accent" href="' . esc_url( ncpd_page_url( 'e-services/complaints' ) ) . '">' . esc_html__( 'قدّم شكوى', 'ncpd' ) . '</a>'
		. '<a class="btn btn-ghost" href="tel:' . esc_attr( $c['hotline'] ) . '">' . esc_html__( 'الخط الساخن:', 'ncpd' ) . ' ' . esc_html( $c['hotline'] ) . '</a>'
		. '<a class="btn btn-ghost" href="' . esc_url( ncpd_page_url( 'contact/contact-details' ) ) . '">' . esc_html__( 'وسائل التواصل الأخرى', 'ncpd' ) . '</a>'
		. '</div></div></section>';
}

function ncpd_render_home_partners() {
	$partners = array(); // [ name, logo URL, site URL ] — filled once the list of related bodies is approved.
	if ( ! $partners ) {
		return '';
	}
	return '<section class="section" aria-labelledby="partners-title"><div class="wrap"><h2 id="partners-title">' . esc_html__( 'جهات ذات صلة', 'ncpd' ) . '</h2><div class="partners">'
		. implode( '', array_map( static fn( $x ) => '<a href="' . esc_url( $x[2] ) . '" rel="noopener external"><img src="' . esc_url( $x[1] ) . '" alt="' . esc_attr( $x[0] ) . '" loading="lazy"></a>', $partners ) )
		. '</div></div></section>';
}

/* ───────────────────────── Inner pages ───────────────────────── */

/** Page head: breadcrumbs, the page's single H1, and — once the page has content — its summary and sign-language link. */
function ncpd_render_page_head() {
	$obj   = get_queried_object();
	$title = '';
	$lead  = '';
	$trail = array();

	if ( is_404() ) {
		$title = __( 'الصفحة غير موجودة', 'ncpd' );
	} elseif ( is_search() ) {
		/* translators: %s: search terms */
		$title = sprintf( __( 'نتائج البحث عن: %s', 'ncpd' ), get_search_query() );
	} elseif ( $obj instanceof WP_Post ) {
		$title = get_the_title( $obj );
		foreach ( array_reverse( get_post_ancestors( $obj ) ) as $id ) {
			$trail[] = get_the_title( $id );
		}
		if ( 'post' === $obj->post_type ) {
			$news    = ncpd_page( 'media' );
			$trail[] = $news ? get_the_title( $news ) : '';
			$lead    = ncpd_digits( get_the_date( 'j F Y', $obj ) );
		} elseif ( '' !== trim( $obj->post_content ) ) {
			$lead = $obj->post_excerpt;
		}
	} elseif ( is_archive() ) {
		$title = wp_strip_all_tags( get_the_archive_title() );
	} else {
		$title = __( 'آخر المنشورات', 'ncpd' );
	}
	$trail = array_filter( $trail );

	ob_start();
	?>
  <section class="page-head">
    <div class="wrap">
      <div>
        <nav class="crumbs" aria-label="<?php esc_attr_e( 'مسار التنقل', 'ncpd' ); ?>"><ol><li><a href="<?php echo esc_url( ncpd_home_url() ); ?>"><?php esc_html_e( 'الرئيسية', 'ncpd' ); ?></a></li><?php foreach ( $trail as $t ) : ?><li><?php echo esc_html( $t ); ?></li><?php endforeach; ?><li aria-current="page"><?php echo esc_html( $title ); ?></li></ol></nav>
        <h1 tabindex="-1"><?php echo esc_html( $title ); ?></h1>
        <?php if ( $lead ) : ?><p><?php echo esc_html( $lead ); ?></p><?php endif; ?>
      </div>
    </div>
  </section>
	<?php
	return ob_get_clean();
}

/** "Coming soon" state, shown on a page with nothing published yet (and on 404 with its own copy). */
function ncpd_render_soon() {
	$obj = get_queried_object();
	if ( ! is_404() && ( ! $obj instanceof WP_Post || '' !== trim( $obj->post_content ) ) ) {
		return '';
	}
	$c = ncpd_contact();
	ob_start();
	?>
        <div class="soon" role="status">
          <div class="soon-mark" aria-hidden="true"></div>
	<?php if ( is_404() ) : ?>
          <h2><?php esc_html_e( 'لم نعثر على هذه الصفحة', 'ncpd' ); ?></h2>
          <p><?php esc_html_e( 'ربما تغيّر عنوانها أو حُذفت. جرّب البحث أو ارجع إلى الصفحة الرئيسية.', 'ncpd' ); ?></p>
	<?php else : ?>
          <h2><?php esc_html_e( 'قريبًا', 'ncpd' ); ?></h2>
          <p class="soon-en" lang="en">Coming soon</p>
          <p><?php esc_html_e( 'نعمل على تجهيز محتوى هذه الصفحة، وسيكون متاحًا قريبًا.', 'ncpd' ); ?></p>
	<?php endif; ?>
          <div class="soon-actions">
            <a class="btn btn-primary" href="<?php echo esc_url( ncpd_home_url() ); ?>"><?php esc_html_e( 'العودة إلى الصفحة الرئيسية', 'ncpd' ); ?></a>
            <a class="btn btn-ghost" href="<?php echo esc_url( ncpd_page_url( 'contact/contact-details' ) ); ?>"><?php esc_html_e( 'اتصل بنا', 'ncpd' ); ?></a>
          </div>
          <p class="meta" style="margin:20px auto 0"><?php esc_html_e( 'للاستفسار العاجل: الخط الساخن', 'ncpd' ); ?> <a href="tel:<?php echo esc_attr( $c['hotline'] ); ?>"><?php echo esc_html( $c['hotline'] ); ?></a></p>
        </div>
	<?php
	return ob_get_clean();
}

/* ───────────────────────── Contact pages (content blocks placed by scripts/seed-pages.php) ───────────────────────── */

function ncpd_render_contact_info() {
	$c = ncpd_contact();
	ob_start();
	?>
        <div class="grid-4" style="margin-bottom:32px">
          <div class="panel channel"><span class="ico"><?php echo ncpd_icon( 'hotline' ); // phpcs:ignore ?></span><div><span class="meta"><?php esc_html_e( 'الخط الساخن', 'ncpd' ); ?></span><br><a href="tel:<?php echo esc_attr( $c['hotline'] ); ?>"><?php echo esc_html( $c['hotline'] ); ?></a></div></div>
          <div class="panel channel"><span class="ico"><?php echo ncpd_icon( 'phone' ); // phpcs:ignore ?></span><div><span class="meta"><?php esc_html_e( 'الهاتف', 'ncpd' ); ?></span><br><a href="tel:<?php echo esc_attr( $c['phone'] ); ?>" dir="ltr"><?php echo esc_html( $c['phone'] ); ?></a></div></div>
          <div class="panel channel"><span class="ico"><?php echo ncpd_icon( 'sign' ); // phpcs:ignore ?></span><div><span class="meta"><?php esc_html_e( 'مترجم لغة الإشارة', 'ncpd' ); ?></span><br><a href="<?php echo esc_url( ncpd_page_url( 'e-services/sign-language' ) ); ?>"><?php esc_html_e( 'اطلب ترجمة', 'ncpd' ); ?></a></div></div>
          <div class="panel channel"><span class="ico"><?php echo ncpd_icon( 'mail' ); // phpcs:ignore ?></span><div><span class="meta"><?php esc_html_e( 'البريد الإلكتروني', 'ncpd' ); ?></span><br><a href="mailto:<?php echo esc_attr( $c['email'] ); ?>" dir="ltr"><?php echo esc_html( $c['email'] ); ?></a></div></div>
        </div>
        <div class="grid-2">
          <div class="panel">
            <h2 style="font-size:1.3rem"><?php esc_html_e( 'مواعيد العمل الرسمية', 'ncpd' ); ?></h2>
            <p style="margin-bottom:6px"><?php esc_html_e( 'من ٩:٣٠ صباحًا حتى ٣:٣٠ مساءً', 'ncpd' ); ?></p>
            <p class="meta" style="margin:0"><?php esc_html_e( 'أيام العمل الرسمية · الخط الساخن متاح خلال مواعيد العمل', 'ncpd' ); ?></p>
          </div>
          <div class="panel">
            <h2 style="font-size:1.3rem"><?php esc_html_e( 'المقر الرئيسي', 'ncpd' ); ?></h2>
            <p style="margin-bottom:6px"><?php echo esc_html( $c['address'] ); ?></p>
            <p style="margin:0"><a href="<?php echo esc_url( ncpd_map_url( $c['address'] ) ); ?>" rel="noopener external"><?php esc_html_e( 'عرض على الخريطة', 'ncpd' ); ?></a></p>
          </div>
        </div>
        <h2 style="font-size:1.3rem;margin-top:40px"><?php esc_html_e( 'تابعنا على التواصل الاجتماعي', 'ncpd' ); ?></h2>
        <div class="empty empty-sm">
          <p><?php esc_html_e( 'تُنشر هنا روابط حسابات المجلس الرسمية بعد التحقق منها. إلى ذلك الحين، أي حساب يحمل اسم المجلس غير معتمد ما لم يُعلن عنه في هذه الصفحة.', 'ncpd' ); ?></p>
        </div>
	<?php
	return ob_get_clean();
}

/** Google Maps search link for an address (opens in the visitor's maps app). */
function ncpd_map_url( $address ) {
	return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address );
}

function ncpd_render_contact_form() {
	$c = ncpd_contact();
	ob_start();
	?>
        <div class="empty" style="max-width:720px">
          <span class="ico"><?php echo ncpd_icon( 'mail' ); // phpcs:ignore ?></span>
          <h2><?php esc_html_e( 'النموذج الإلكتروني قيد الإعداد', 'ncpd' ); ?></h2>
          <p><?php esc_html_e( 'إلى أن يُفعَّل النموذج، راسلنا على البريد', 'ncpd' ); ?> <a href="mailto:<?php echo esc_attr( $c['email'] ); ?>" dir="ltr"><?php echo esc_html( $c['email'] ); ?></a> <?php esc_html_e( 'أو اتصل بالخط الساخن', 'ncpd' ); ?> <a href="tel:<?php echo esc_attr( $c['hotline'] ); ?>"><?php echo esc_html( $c['hotline'] ); ?></a>.</p>
          <p class="meta" style="margin:0"><?php esc_html_e( 'للشكاوى استخدم', 'ncpd' ); ?> <a href="<?php echo esc_url( ncpd_page_url( 'e-services/complaints' ) ); ?>"><?php esc_html_e( 'منظومة الشكاوى والحماية', 'ncpd' ); ?></a> <?php esc_html_e( 'لتحصل على رقم متابعة.', 'ncpd' ); ?></p>
        </div>
	<?php
	return ob_get_clean();
}

function ncpd_render_branches_map() {
	$c = ncpd_contact();
	ob_start();
	?>
        <div class="grid-2">
          <div class="panel">
            <h2 style="font-size:1.3rem"><?php esc_html_e( 'المقر الرئيسي — القاهرة', 'ncpd' ); ?></h2>
            <p class="meta"><?php echo esc_html( $c['address'] ); ?><br><?php esc_html_e( 'الخط الساخن', 'ncpd' ); ?> <a href="tel:<?php echo esc_attr( $c['hotline'] ); ?>"><?php echo esc_html( $c['hotline'] ); ?></a> · <a href="tel:<?php echo esc_attr( $c['phone'] ); ?>" dir="ltr"><?php echo esc_html( $c['phone'] ); ?></a></p>
            <p style="margin:10px 0 0"><a href="<?php echo esc_url( ncpd_map_url( $c['address'] ) ); ?>" rel="noopener external"><?php esc_html_e( 'عرض على الخريطة', 'ncpd' ); ?></a></p>
          </div>
          <div class="empty">
            <span class="ico"><?php echo ncpd_icon( 'pin' ); // phpcs:ignore ?></span>
            <h2><?php esc_html_e( 'فروع المحافظات', 'ncpd' ); ?></h2>
            <p><?php esc_html_e( 'تُنشر هنا عناوين فروع المجلس في المحافظات ومواعيد عملها وخريطتها بعد التحقق من بياناتها.', 'ncpd' ); ?></p>
          </div>
        </div>
	<?php
	return ob_get_clean();
}

/* ───────────────────────── Registration ───────────────────────── */

function ncpd_blocks() {
	return array(
		'header'         => array( 'Header', 'ncpd_render_header' ),
		'footer'         => array( 'Footer', 'ncpd_render_footer' ),
		'home-hero'      => array( 'Home: hero', 'ncpd_render_home_hero' ),
		'home-paths'     => array( 'Home: start where you are', 'ncpd_render_home_paths' ),
		'home-services'  => array( 'Home: most requested services', 'ncpd_render_home_services' ),
		'home-news'      => array( 'Home: news and events', 'ncpd_render_home_news' ),
		'home-help'      => array( 'Home: complaint band', 'ncpd_render_home_help' ),
		'home-partners'  => array( 'Home: related bodies', 'ncpd_render_home_partners' ),
		'page-head'      => array( 'Page head', 'ncpd_render_page_head' ),
		'soon'           => array( 'Coming soon', 'ncpd_render_soon' ),
		'contact-info'   => array( 'Contact details', 'ncpd_render_contact_info' ),
		'contact-form'   => array( 'Contact form', 'ncpd_render_contact_form' ),
		'branches-map'   => array( 'Branches map', 'ncpd_render_branches_map' ),
	);
}

add_action(
	'init',
	static function () {
		wp_register_script(
			'ncpd-blocks-editor',
			get_theme_file_uri( 'assets/js/editor.js' ),
			array( 'wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor' ),
			NCPD_THEME_VERSION,
			true
		);
		foreach ( ncpd_blocks() as $name => list( $title, $cb ) ) {
			register_block_type(
				'ncpd/' . $name,
				array(
					'api_version'     => 3,
					'title'           => $title,
					'category'        => 'theme',
					'editor_script'   => 'ncpd-blocks-editor',
					'render_callback' => static fn() => $cb(),
					'supports'        => array( 'html' => false ),
				)
			);
		}
	}
);

add_action(
	'enqueue_block_editor_assets',
	static function () {
		wp_add_inline_script(
			'ncpd-blocks-editor',
			'window.ncpdBlocks = ' . wp_json_encode( array_map( static fn( $b ) => $b[0], ncpd_blocks() ) ) . ';',
			'before'
		);
	}
);
