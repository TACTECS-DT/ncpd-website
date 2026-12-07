<?php
/**
 * Server-rendered theme blocks. Markup lives once, here; the saved block is just
 * <!-- wp:ncpd/name /-->. The editor previews them via ServerSideRender (assets/js/editor.js).
 *
 * @package ncpd
 */

defined( 'ABSPATH' ) || exit;

/**
 * Council contact facts, as published on ncpd.gov.eg (verified 2026-09-02, per the prototype).
 */
function ncpd_contact() {
	return array(
		'hotline' => '16736',
		'phone'   => '0224530081',
		'email'   => 'info@ncpd.gov.eg',
		'hours'   => __( '٩:٣٠ ص – ٣:٣٠ م', 'ncpd' ),
		'address' => __( 'ميدان سراي القبة أمام محطة مترو سراي القبة — القاهرة', 'ncpd' ),
	);
}

/* ───────────────────────── Language helpers (Polylang, optional) ───────────────────────── */

function ncpd_lang() {
	return function_exists( 'pll_current_language' ) && pll_current_language() ? pll_current_language() : 'ar';
}

/** Keep only pages in the current language (no-op without Polylang). */
function ncpd_in_lang( array $pages ) {
	if ( ! function_exists( 'pll_get_post_language' ) ) {
		return $pages;
	}
	$lang = ncpd_lang();
	return array_values( array_filter( $pages, static fn( $p ) => pll_get_post_language( $p->ID ) === $lang ) );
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

/** URL of a sitemap page, falling back to the language home if it does not exist yet. */
function ncpd_page_url( $path ) {
	$page = ncpd_page( $path );
	if ( $page ) {
		return get_permalink( $page );
	}
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}

function ncpd_home_url() {
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}

/** The seven main tabs with their children, from the page tree (scripts/seed-pages.php). */
function ncpd_main_tabs() {
	static $tabs = null;
	if ( null !== $tabs ) {
		return $tabs;
	}
	$tabs    = array();
	$parents = ncpd_in_lang(
		get_pages(
			array(
				'parent'      => 0,
				'sort_column' => 'menu_order',
				'meta_key'    => '_ncpd_main_tab', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
				'lang'        => '',
			)
		)
	);
	foreach ( $parents as $p ) {
		$tabs[] = array(
			'page'     => $p,
			'children' => get_pages(
				array(
					'parent'      => $p->ID,
					'sort_column' => 'menu_order',
					'lang'        => '',
				)
			),
		);
	}
	return $tabs;
}

/** AR/EN switcher links: [ slug => [ url, label, aria, current ] ]. */
function ncpd_lang_links() {
	$out = array();
	if ( function_exists( 'pll_the_languages' ) ) {
		$langs = pll_the_languages( array( 'raw' => 1, 'hide_if_no_translation' => 0, 'hide_if_empty' => 0 ) );
		foreach ( (array) $langs as $l ) {
			$out[ $l['slug'] ] = array(
				'url'     => $l['url'],
				'locale'  => $l['locale'],
				'current' => ! empty( $l['current_lang'] ),
			);
		}
	}
	return $out;
}

function ncpd_render_lang_switch() {
	$links = ncpd_lang_links();
	$names = array(
		'ar' => array( 'ع', 'العربية', 'ar', 'rtl' ),
		'en' => array( 'EN', 'English', 'en', 'ltr' ),
	);
	$html = '<ul class="ncpd-lang" aria-label="' . esc_attr__( 'لغة الموقع', 'ncpd' ) . '">';
	foreach ( $names as $slug => list( $short, $full, $hreflang, $dir ) ) {
		$l = $links[ $slug ] ?? null;
		if ( ! $l ) {
			continue;
		}
		$html .= sprintf(
			'<li><a href="%1$s" hreflang="%2$s" lang="%2$s" dir="%3$s"%4$s><span aria-hidden="true">%5$s</span><span class="ncpd-sr">%6$s</span></a></li>',
			esc_url( $l['url'] ),
			esc_attr( $hreflang ),
			esc_attr( $dir ),
			$l['current'] ? ' aria-current="true"' : '',
			esc_html( $short ),
			esc_html( $full )
		);
	}
	return $html . '</ul>';
}

function ncpd_logo_img( $class = '' ) {
	return sprintf(
		'<img src="%s" alt="%s" width="120" height="160" class="%s" decoding="async">',
		esc_url( get_theme_file_uri( 'assets/images/logo.webp' ) ),
		esc_attr__( 'شعار المجلس القومي للأشخاص ذوي الإعاقة', 'ncpd' ),
		esc_attr( $class )
	);
}

/* ───────────────────────── Header ───────────────────────── */

function ncpd_render_header() {
	$c = ncpd_contact();
	ob_start();
	?>
	<div class="ncpd-header">
		<div class="ncpd-util">
			<div class="ncpd-wrap">
				<div class="ncpd-util__hot"><?php esc_html_e( 'الخط الساخن', 'ncpd' ); ?> <a href="tel:<?php echo esc_attr( $c['hotline'] ); ?>"><?php echo esc_html( $c['hotline'] ); ?></a></div>
				<div class="ncpd-util__hide-sm"><a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php echo esc_html( $c['email'] ); ?></a></div>
				<div class="ncpd-util__hide-sm"><?php echo esc_html( $c['hours'] ); ?></div>
				<div class="ncpd-util__spacer"></div>
				<?php /* Placeholders: services map and assistant are not in scope yet (see CLAUDE.md open questions). */ ?>
				<button type="button" class="ncpd-pill-btn ncpd-pill-btn--lime" aria-disabled="true" title="<?php esc_attr_e( 'قريبًا', 'ncpd' ); ?>"><span class="ncpd-pill-btn__dot" aria-hidden="true">◈</span> <?php esc_html_e( 'خريطة الخدمات', 'ncpd' ); ?><span class="ncpd-sr"> — <?php esc_html_e( 'قريبًا', 'ncpd' ); ?></span></button>
				<button type="button" class="ncpd-pill-btn" data-a11y-open aria-controls="ncpd-a11y" aria-expanded="false"><span aria-hidden="true">⚙</span> <?php esc_html_e( 'أدوات الإتاحة', 'ncpd' ); ?></button>
				<button type="button" class="ncpd-pill-btn" aria-disabled="true" title="<?php esc_attr_e( 'قريبًا', 'ncpd' ); ?>"><span aria-hidden="true">💬</span> <?php esc_html_e( 'اسأل المجلس', 'ncpd' ); ?><span class="ncpd-sr"> — <?php esc_html_e( 'قريبًا', 'ncpd' ); ?></span></button>
				<?php echo ncpd_render_lang_switch(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>

		<div class="ncpd-brandbar">
			<div class="ncpd-wrap">
				<a class="ncpd-brand" href="<?php echo esc_url( ncpd_home_url() ); ?>" rel="home">
					<?php echo ncpd_logo_img(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span>
						<?php if ( 'en' === ncpd_lang() ) : ?>
							<span class="ncpd-brand__name">National Council for Persons with Disabilities</span><br>
							<span class="ncpd-brand__sub" lang="ar" dir="rtl">المجلس القومي للأشخاص ذوي الإعاقة</span>
						<?php else : ?>
							<span class="ncpd-brand__name">المجلس القومي للأشخاص ذوي الإعاقة</span><br>
							<span class="ncpd-brand__sub" lang="en" dir="ltr">National Council for Persons with Disabilities</span>
						<?php endif; ?>
					</span>
				</a>
				<div class="ncpd-brandbar__spacer"></div>
				<form class="ncpd-search" role="search" method="get" action="<?php echo esc_url( ncpd_home_url() ); ?>">
					<label for="ncpd-search-q" class="ncpd-sr"><?php esc_html_e( 'ابحث في الموقع', 'ncpd' ); ?></label>
					<input id="ncpd-search-q" type="search" name="s" placeholder="<?php esc_attr_e( 'ابحث في الموقع…', 'ncpd' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
					<button type="submit"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.8-4.8"/></svg><span class="ncpd-sr"><?php esc_html_e( 'بحث', 'ncpd' ); ?></span></button>
				</form>
				<button type="button" class="ncpd-btn ncpd-btn--green" data-a11y-open aria-controls="ncpd-a11y" aria-expanded="false"><span aria-hidden="true">⚙</span> <?php esc_html_e( 'أدوات الإتاحة', 'ncpd' ); ?></button>
				<a class="ncpd-btn ncpd-btn--crimson" href="<?php echo esc_url( ncpd_page_url( 'e-services/complaints' ) ); ?>"><?php esc_html_e( 'تسجيل شكوى', 'ncpd' ); ?></a>
			</div>
		</div>

		<nav class="ncpd-nav" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'ncpd' ); ?>">
			<button type="button" class="ncpd-nav__toggle" aria-expanded="false" aria-controls="ncpd-nav-list">☰ <?php esc_html_e( 'قائمة الموقع', 'ncpd' ); ?></button>
			<div class="ncpd-wrap">
				<ul class="ncpd-nav__list" id="ncpd-nav-list">
					<?php foreach ( ncpd_main_tabs() as $i => $tab ) : ?>
						<?php $panel = 'ncpd-mega-' . ( $i + 1 ); ?>
						<li>
							<button type="button" class="ncpd-nav__tab" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel ); ?>">
								<?php echo esc_html( get_the_title( $tab['page'] ) ); ?><span class="ncpd-nav__caret" aria-hidden="true">▾</span>
							</button>
							<div class="ncpd-mega" id="<?php echo esc_attr( $panel ); ?>" hidden>
								<div class="ncpd-wrap">
									<div class="ncpd-mega__head">
										<a class="ncpd-mega__title" href="<?php echo esc_url( get_permalink( $tab['page'] ) ); ?>"><?php echo esc_html( get_the_title( $tab['page'] ) ); ?></a>
										<button type="button" class="ncpd-mega__close" data-mega-close><?php esc_html_e( 'إغلاق', 'ncpd' ); ?> <span aria-hidden="true">✕</span></button>
									</div>
									<ul class="ncpd-mega__grid">
										<?php foreach ( $tab['children'] as $child ) : ?>
											<li><a href="<?php echo esc_url( get_permalink( $child ) ); ?>">
												<strong><?php echo esc_html( get_the_title( $child ) ); ?></strong>
												<?php if ( $child->post_excerpt ) : ?>
													<span><?php echo esc_html( $child->post_excerpt ); ?></span>
												<?php endif; ?>
											</a></li>
										<?php endforeach; ?>
									</ul>
								</div>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</nav>
	</div>
	<?php
	return ob_get_clean();
}

/* ───────────────────── Accessibility panel ───────────────────── */

function ncpd_render_a11y_panel() {
	$c       = ncpd_contact();
	$toggles = array(
		'contrast' => __( 'تباين عالٍ', 'ncpd' ),
		'links'    => __( 'خط تحت الروابط', 'ncpd' ),
		'motion'   => __( 'إيقاف الحركة', 'ncpd' ),
		'spacing'  => __( 'تباعد أسطر أوسع', 'ncpd' ),
		'ruler'    => __( 'مسطرة قراءة', 'ncpd' ),
	);
	ob_start();
	?>
	<div class="ncpd-a11y" id="ncpd-a11y" role="dialog" aria-modal="false" aria-labelledby="ncpd-a11y-title" hidden>
		<div class="ncpd-a11y__head">
			<h2 id="ncpd-a11y-title"><?php esc_html_e( 'أدوات الإتاحة', 'ncpd' ); ?></h2>
			<button type="button" class="ncpd-btn ncpd-btn--ghost" data-a11y-close><?php esc_html_e( 'إغلاق', 'ncpd' ); ?> <span aria-hidden="true">✕</span></button>
		</div>
		<p><?php esc_html_e( 'اختر ما يناسب راحتك في القراءة — الإعدادات تُطبَّق فورًا وتُحفظ في متصفحك.', 'ncpd' ); ?></p>

		<h3 id="ncpd-a11y-fs"><?php esc_html_e( 'حجم الخط', 'ncpd' ); ?></h3>
		<div class="ncpd-a11y__sizes" role="group" aria-labelledby="ncpd-a11y-fs">
			<button type="button" class="ncpd-btn ncpd-btn--ghost" data-a11y-fs="0" aria-pressed="true" dir="ltr">A</button>
			<button type="button" class="ncpd-btn ncpd-btn--ghost" data-a11y-fs="1" aria-pressed="false" dir="ltr" style="font-size:17px">A+</button>
			<button type="button" class="ncpd-btn ncpd-btn--ghost" data-a11y-fs="2" aria-pressed="false" dir="ltr" style="font-size:19px">A++</button>
		</div>

		<h3><?php esc_html_e( 'العرض والتباين', 'ncpd' ); ?></h3>
		<?php foreach ( $toggles as $key => $label ) : ?>
			<button type="button" class="ncpd-a11y__toggle" data-a11y-toggle="<?php echo esc_attr( $key ); ?>" aria-pressed="false">
				<span><?php echo esc_html( $label ); ?></span>
				<span class="ncpd-a11y__state" data-on="<?php esc_attr_e( 'مُفعّل', 'ncpd' ); ?>" data-off="<?php esc_attr_e( 'معطّل', 'ncpd' ); ?>"><?php esc_html_e( 'معطّل', 'ncpd' ); ?></span>
			</button>
		<?php endforeach; ?>

		<button type="button" class="ncpd-btn ncpd-btn--outline" data-a11y-reset style="width:100%;margin-top:8px"><?php esc_html_e( 'إعادة الضبط إلى الافتراضي', 'ncpd' ); ?></button>

		<div class="ncpd-a11y__foot">
			<a href="<?php echo esc_url( ncpd_page_url( 'e-services/sign-language' ) ); ?>"><?php esc_html_e( 'طلب ترجمة بلغة الإشارة', 'ncpd' ); ?></a><br>
			<a href="<?php echo esc_url( ncpd_page_url( 'accessibility-statement' ) ); ?>"><?php esc_html_e( 'بيان الإتاحة', 'ncpd' ); ?></a><br>
			<?php esc_html_e( 'دعم هاتفي مباشر:', 'ncpd' ); ?> <a href="tel:<?php echo esc_attr( $c['hotline'] ); ?>"><?php echo esc_html( $c['hotline'] ); ?></a>
		</div>
	</div>
	<div class="ncpd-ruler" aria-hidden="true"></div>
	<?php
	return ob_get_clean();
}

/* ───────────────────────── Footer ───────────────────────── */

function ncpd_render_footer() {
	$c = ncpd_contact();

	// External services linked from the live site's footer.
	$external = array(
		array( __( 'الكشف الطبي للحصول على بطاقة إثبات الإعاقة والخدمات المتكاملة', 'ncpd' ), 'https://pod.mohp.gov.eg', 'pod.mohp.gov.eg' ),
		array( __( 'الكشف الطبي لطالبي الحصول على سيارة معفاة من الجمارك', 'ncpd' ), 'https://car.smcegy.com', 'car.smcegy.com' ),
		array( __( 'حجز موعد لإجراء التقييم الطبي للحصول على معاش كرامة', 'ncpd' ), 'https://smcegy.com', 'smcegy.com' ),
	);
	$cols = array(
		__( 'عن المجلس والتشريعات', 'ncpd' )     => array( 'about/overview', 'about/vision-mission', 'about/structure', 'about/mandate', 'about/branches', 'legislation/disability-rights-law', 'legislation/international-conventions' ),
		__( 'الخدمات والمركز الإعلامي', 'ncpd' ) => array( 'e-services/complaints', 'e-services/databases', 'e-services/jobs-volunteering', 'e-services/sign-language', 'media/news', 'media/gallery', 'media/events' ),
	);
	$legal = array( 'privacy-policy', 'terms', 'cookie-policy', 'accessibility-statement', 'copyright', 'sitemap' );

	ob_start();
	?>
	<div class="ncpd-footer">
		<div class="ncpd-wrap ncpd-footer__cols">
			<div>
				<a class="ncpd-footer__logo" href="<?php echo esc_url( ncpd_home_url() ); ?>"><?php echo ncpd_logo_img(); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
				<address style="font-style:normal">
					<?php echo esc_html( $c['address'] ); ?><br>
					<a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php echo esc_html( $c['email'] ); ?></a><br>
					<a href="tel:<?php echo esc_attr( $c['phone'] ); ?>"><?php echo esc_html( $c['phone'] ); ?></a> ·
					<?php esc_html_e( 'الخط الساخن', 'ncpd' ); ?> <a href="tel:<?php echo esc_attr( $c['hotline'] ); ?>"><?php echo esc_html( $c['hotline'] ); ?></a>
				</address>
			</div>
			<div>
				<h2><?php esc_html_e( 'أهم الروابط', 'ncpd' ); ?></h2>
				<ul class="ncpd-footer__ext">
					<?php foreach ( $external as list( $label, $url, $host ) ) : ?>
						<li><a href="<?php echo esc_url( $url ); ?>" rel="noopener external"><?php echo esc_html( $label ); ?><span><?php echo esc_html( $host ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php foreach ( $cols as $head => $paths ) : ?>
				<div>
					<h2><?php echo esc_html( $head ); ?></h2>
					<ul>
						<?php
						foreach ( $paths as $path ) :
							$p = ncpd_page( $path );
							if ( ! $p ) {
								continue;
							}
							?>
							<li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="ncpd-footer__bottom">
			<div class="ncpd-wrap">
				<nav class="ncpd-footer__legal" aria-label="<?php esc_attr_e( 'روابط قانونية', 'ncpd' ); ?>">
					<?php
					foreach ( $legal as $path ) :
						$p = ncpd_page( $path );
						if ( $p ) :
							?>
							<a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a>
							<?php
						endif;
					endforeach;
					?>
				</nav>
				<div class="ncpd-footer__copy" lang="en" dir="ltr">© <?php echo esc_html( wp_date( 'Y' ) ); ?> National Council for Persons with Disabilities</div>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/* ───────────────────────── Stats ───────────────────────── */

/**
 * Figures come from the `ncpd_stats` option (options page lands in ncpd-core).
 * A figure is shown only with its source and date; otherwise a designed empty state.
 */
function ncpd_render_stats() {
	$labels = array(
		__( 'حالة تدخل سريع ودعم قانوني مباشر', 'ncpd' ),
		__( 'التمكين الاقتصادي والتدريب', 'ncpd' ),
		__( 'تقييم الإتاحة المكانية', 'ncpd' ),
		__( 'التوعية المجتمعية المباشرة', 'ncpd' ),
	);
	$stored = (array) get_option( 'ncpd_stats', array() );
	ob_start();
	echo '<div class="ncpd-grid ncpd-grid--4">';
	foreach ( $labels as $i => $label ) {
		$s        = isset( $stored[ $i ] ) ? (array) $stored[ $i ] : array();
		$complete = isset( $s['value'], $s['source'], $s['date'] ) && '' !== $s['value'] && '' !== $s['source'] && '' !== $s['date'];
		echo '<div class="ncpd-stat">';
		if ( $complete ) {
			printf( '<div class="ncpd-stat__val">%s</div>', esc_html( number_format_i18n( (float) $s['value'] ) ) );
		} else {
			printf( '<div class="ncpd-stat__val is-empty">%s</div>', esc_html__( 'غير منشور', 'ncpd' ) );
		}
		printf( '<div class="ncpd-stat__label">%s</div>', esc_html( $s['label'] ?? $label ) );
		if ( $complete ) {
			/* translators: 1: source, 2: date */
			printf( '<div class="ncpd-stat__src">%s</div>', esc_html( sprintf( __( 'المصدر: %1$s · %2$s', 'ncpd' ), $s['source'], $s['date'] ) ) );
		} else {
			printf( '<div class="ncpd-stat__src">%s</div>', esc_html__( 'بانتظار الرقم الموثّق ومصدره', 'ncpd' ) );
		}
		echo '</div>';
	}
	echo '</div>';
	return ob_get_clean();
}

/* ─────────────────── Inner page: crumbs, sidebar, empty state ─────────────────── */

function ncpd_render_breadcrumbs() {
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post ) {
		return '';
	}
	$items = array( array( ncpd_home_url(), __( 'الرئيسية', 'ncpd' ) ) );
	foreach ( array_reverse( get_post_ancestors( $post ) ) as $id ) {
		$items[] = array( get_permalink( $id ), get_the_title( $id ) );
	}
	$out = '<nav class="ncpd-crumbs" aria-label="' . esc_attr__( 'مسار التنقل', 'ncpd' ) . '"><ol>';
	foreach ( $items as list( $url, $title ) ) {
		$out .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a></li>';
	}
	$out .= '<li aria-current="page">' . esc_html( get_the_title( $post ) ) . '</li></ol></nav>';
	return $out;
}

function ncpd_render_sidebar() {
	$post = get_queried_object();
	$c    = ncpd_contact();
	$out  = '';
	if ( $post instanceof WP_Post && 'page' === $post->post_type ) {
		$ancestors = get_post_ancestors( $post );
		$top       = $ancestors ? end( $ancestors ) : $post->ID;
		$children  = get_pages(
			array(
				'parent'      => $top,
				'sort_column' => 'menu_order',
			)
		);
		if ( $children ) {
			$out .= '<nav class="ncpd-side" aria-labelledby="ncpd-side-h"><h2 id="ncpd-side-h">' . esc_html__( 'في هذا القسم', 'ncpd' ) . '</h2><ul>';
			foreach ( $children as $child ) {
				$current = $child->ID === $post->ID ? ' aria-current="page"' : '';
				$out    .= '<li><a href="' . esc_url( get_permalink( $child ) ) . '"' . $current . '>' . esc_html( get_the_title( $child ) ) . '</a></li>';
			}
			$out .= '</ul></nav>';
		}
	}
	$out .= '<div class="ncpd-side"><div class="ncpd-help"><strong>' . esc_html__( 'تحتاج مساعدة؟', 'ncpd' ) . '</strong>'
		. esc_html__( 'الخط الساخن', 'ncpd' ) . ' <a href="tel:' . esc_attr( $c['hotline'] ) . '">' . esc_html( $c['hotline'] ) . '</a><br>'
		. '<a href="tel:' . esc_attr( $c['phone'] ) . '">' . esc_html( $c['phone'] ) . '</a><br>'
		. '<a href="mailto:' . esc_attr( $c['email'] ) . '">' . esc_html( $c['email'] ) . '</a><br>'
		. esc_html( $c['hours'] ) . '</div></div>';
	return $out;
}

/**
 * Shown on a page with no content: its sub-pages as cards if it has any,
 * otherwise a designed empty state. Renders nothing once the page has content.
 */
function ncpd_render_empty_state() {
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post || '' !== trim( $post->post_content ) ) {
		return '';
	}
	$children = 'page' === $post->post_type ? get_pages(
		array(
			'parent'      => $post->ID,
			'sort_column' => 'menu_order',
		)
	) : array();
	if ( $children ) {
		$out = '<ul class="ncpd-grid ncpd-grid--2" style="list-style:none;padding:0">';
		foreach ( $children as $child ) {
			$out .= '<li><a class="ncpd-card ncpd-cardlink" href="' . esc_url( get_permalink( $child ) ) . '"><h2 style="font-size:18px;margin:0 0 6px">' . esc_html( get_the_title( $child ) ) . '</h2>'
				. ( $child->post_excerpt ? '<p>' . esc_html( $child->post_excerpt ) . '</p>' : '' ) . '</a></li>';
		}
		return $out . '</ul>';
	}
	$c = ncpd_contact();
	return '<div class="ncpd-empty"><h2 style="font-size:18px;margin:0 0 6px">' . esc_html__( 'لم يُنشر محتوى هذا القسم بعد', 'ncpd' ) . '</h2><p>'
		. esc_html__( 'نعمل على إعداد هذه الصفحة. للاستفسار تواصل معنا على الخط الساخن', 'ncpd' )
		. ' <a href="tel:' . esc_attr( $c['hotline'] ) . '">' . esc_html( $c['hotline'] ) . '</a> '
		. esc_html__( 'أو عبر البريد', 'ncpd' ) . ' <a href="mailto:' . esc_attr( $c['email'] ) . '">' . esc_html( $c['email'] ) . '</a>.</p></div>';
}

/* ───────────────────────── Registration ───────────────────────── */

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

		$blocks = array(
			'header'      => array( 'Header', 'ncpd_render_header' ),
			'footer'      => array( 'Footer', 'ncpd_render_footer' ),
			'stats'       => array( 'Statistics', 'ncpd_render_stats' ),
			'breadcrumbs' => array( 'Breadcrumbs', 'ncpd_render_breadcrumbs' ),
			'sidebar'     => array( 'In this section', 'ncpd_render_sidebar' ),
			'empty-state' => array( 'Empty state / sub-pages', 'ncpd_render_empty_state' ),
		);
		foreach ( $blocks as $name => list( $title, $cb ) ) {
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
			'window.ncpdBlocks = ' . wp_json_encode(
				array(
					'header'      => 'Header',
					'footer'      => 'Footer',
					'stats'       => 'Statistics',
					'breadcrumbs' => 'Breadcrumbs',
					'sidebar'     => 'In this section',
					'empty-state' => 'Empty state / sub-pages',
				)
			) . ';',
			'before'
		);
	}
);
