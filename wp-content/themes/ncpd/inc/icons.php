<?php
/**
 * Line icons for the slots the wireframe draws as "أيقونة" boxes. 24×24, stroke = currentColor.
 *
 * @package ncpd
 */

defined( 'ABSPATH' ) || exit;

function ncpd_icon( $name ) {
	static $paths = array(
		'person'   => '<circle cx="12" cy="6" r="2.5"/><path d="M12 9v5l-3 6M12 14l3 6M7 11.5h10"/>',
		'family'   => '<circle cx="8" cy="6" r="2.2"/><circle cx="16.5" cy="8.5" r="1.8"/><path d="M8 9v11M8 13l-3 2M8 13l3 2M16.5 11v9M14 14.5h5"/>',
		'building' => '<path d="M4 21V5l8-3v19M12 8h8v13M2 21h20M7 8h2M7 12h2M7 16h2M15 12h2M15 16h2"/>',
		'chart'    => '<path d="M4 20V4M4 20h16M8 16v-4M12 16V8M16 16v-6"/>',
		'card'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="11" r="2"/><path d="M5.5 16c.6-1.4 1.7-2 3-2s2.4.6 3 2M14 10h4M14 13h3"/>',
		'complaint'=> '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v8a2.5 2.5 0 0 1-2.5 2.5H10l-4.5 4v-4A1.5 1.5 0 0 1 4 14.5zM12 6.5v4M12 13v.01"/>',
		'car'      => '<path d="M5 16V11l2-5h10l2 5v5M3 16h18M7 16v2M17 16v2M5 11h14"/><circle cx="8" cy="13.5" r=".6"/><circle cx="16" cy="13.5" r=".6"/>',
		'work'     => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12h18"/>',
		'scale'    => '<path d="M12 3v18M7 21h10M5 7h14M5 7l-3 6a3 3 0 0 0 6 0zM19 7l-3 6a3 3 0 0 0 6 0z"/>',
		'pin'      => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'phone'    => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
		'hotline'  => '<path d="M4 13a8 8 0 0 1 16 0M4 13v4a2 2 0 0 0 2 2h1v-6H4M20 13v4a2 2 0 0 1-2 2h-1v-6h3"/>',
		'sign'     => '<path d="M8 12V6.5a1.2 1.2 0 0 1 2.4 0V11M10.4 10.5V4.8a1.2 1.2 0 0 1 2.4 0v5.7M12.8 10.5V6a1.2 1.2 0 0 1 2.4 0v4.5M15.2 10.5V8.2a1.2 1.2 0 0 1 2.4 0V14c0 3.6-2.4 6.5-5.8 6.5-2.4 0-3.8-1.4-4.8-3.3L5.4 14a1.2 1.2 0 0 1 2-1.3L8 13.6"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
		'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'news'     => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h10M7 16h6"/>',
	);
	return '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ( $paths[ $name ] ?? '' ) . '</svg>';
}
