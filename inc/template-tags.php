<?php
/**
 * Şablon yardımcıları: logo, ikonlar, URL'ler, menü.
 *
 * @package CherrySports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * İki parlak kiraz, kıvrık sap ve yapraktan oluşan inline SVG logo.
 *
 * @param int $size Piksel boyutu.
 */
function cherry_sports_logo_svg( int $size = 40 ): string {
	static $instance = 0;
	$instance++;
	$id = 'cs-logo-' . $instance;

	return sprintf(
		'<svg class="brand__mark" width="%1$d" height="%1$d" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">'
		. '<defs>'
		. '<radialGradient id="%2$s-cherry" cx="0.35" cy="0.3" r="0.75"><stop offset="0" stop-color="#FF7A6E"/><stop offset="0.5" stop-color="#EA3323"/><stop offset="1" stop-color="#9E1A12"/></radialGradient>'
		. '<linearGradient id="%2$s-leaf" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFD3DC"/><stop offset="1" stop-color="#F08AA0"/></linearGradient>'
		. '</defs>'
		. '<path d="M20 33C21 23 27 14 36 9" stroke="#5C242E" stroke-width="2.6" stroke-linecap="round"/>'
		. '<path d="M43 37C43 27 40 17 36 9" stroke="#5C242E" stroke-width="2.6" stroke-linecap="round"/>'
		. '<path d="M36 9C41 2 52 1 58 6C53 13 43 15 36 9Z" fill="url(#%2$s-leaf)"/>'
		. '<path d="M38.5 8.6C44 7.2 50 6.2 56 6.3" stroke="#D42A1C" stroke-opacity="0.45" stroke-width="1.1" stroke-linecap="round"/>'
		. '<circle cx="43" cy="47" r="12" fill="url(#%2$s-cherry)"/>'
		. '<circle cx="20" cy="44" r="13" fill="url(#%2$s-cherry)" stroke="#FFF5F7" stroke-width="1.5"/>'
		. '<ellipse cx="15" cy="38.5" rx="4.2" ry="2.6" transform="rotate(-35 15 38.5)" fill="#FFFFFF" fill-opacity="0.8"/>'
		. '<circle cx="22.5" cy="36.5" r="1.2" fill="#FFFFFF" fill-opacity="0.6"/>'
		. '<ellipse cx="38.5" cy="42" rx="3.6" ry="2.2" transform="rotate(-35 38.5 42)" fill="#FFFFFF" fill-opacity="0.75"/>'
		. '</svg>',
		$size,
		esc_attr( $id )
	);
}

/**
 * Logo + "CHERRY SPORTS" yazısı (ana sayfa bağlantısı).
 *
 * @param string $context header | footer | auth | card.
 */
function cherry_sports_logo( string $context = 'header' ): void {
	$sizes = array(
		'header' => 40,
		'footer' => 48,
		'auth'   => 60,
		'card'   => 36,
	);
	$size  = $sizes[ $context ] ?? 40;

	$subtitle_html = in_array( $context, array( 'header', 'footer' ), true )
		? '<span class="brand__sub">MİMARİ SPOR KOMPLEKSİ</span>'
		: '';

	printf(
		'<a class="brand brand--%1$s" href="%2$s" rel="home" aria-label="%3$s"><span class="brand__badge" aria-hidden="true">%4$s</span><span class="brand__stack" aria-hidden="true"><span class="brand__word"><span class="brand__name">CHERRY</span><span class="brand__accent">SPORTS</span></span>%5$s</span></a>',
		esc_attr( $context ),
		esc_url( home_url( '/' ) ),
		esc_attr( 'Cherry Sports — Mimari Spor Kompleksi Ana Sayfa' ),
		cherry_sports_logo_svg( $size ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Statik SVG.
		$subtitle_html // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Statik metin.
	);
}

/**
 * Dekoratif kiraz çiçeği SVG'si.
 *
 * @param string $class Ek CSS sınıfı.
 */
function cherry_sports_blossom_svg( string $class = '' ): string {
	$petals = '';
	for ( $i = 0; $i < 5; $i++ ) {
		$petals .= sprintf( '<path d="M50 50C38 38 38 18 50 8C62 18 62 38 50 50Z" transform="rotate(%d 50 50)"/>', $i * 72 );
	}

	return sprintf(
		'<svg class="blossom %1$s" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><g fill="currentColor">%2$s</g><circle cx="50" cy="50" r="7" fill="#E8DCC4"/><g fill="#EA3323"><circle cx="50" cy="40" r="1.8"/><circle cx="59" cy="47" r="1.8"/><circle cx="56" cy="58" r="1.8"/><circle cx="44" cy="58" r="1.8"/><circle cx="41" cy="47" r="1.8"/></g></svg>',
		esc_attr( $class ),
		$petals
	);
}

/**
 * Çizgi tabanlı ikon seti.
 *
 * @param string $name İkon adı.
 * @param int    $size Piksel boyutu.
 */
function cherry_sports_icon( string $name, int $size = 20 ): string {
	$icons = array(
		'check'       => '<path d="M20 6 9 17l-5-5"/>',
		'alert'       => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>',
		'info'        => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>',
		'user'        => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'calendar'    => '<rect x="3" y="4" width="18" height="18" rx="3"/><path d="M16 2v4M8 2v4M3 10h18"/>',
		'clock'       => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'logout'      => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
		'phone'       => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'mail'        => '<rect x="2" y="4" width="20" height="16" rx="3"/><path d="m22 7-10 6L2 7"/>',
		'map'         => '<path d="M12 22s8-6.4 8-13a8 8 0 0 0-16 0c0 6.6 8 13 8 13z"/><circle cx="12" cy="9" r="3"/>',
		'instagram'   => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
		'youtube'     => '<path d="M22.5 6.4a2.8 2.8 0 0 0-2-2C18.8 4 12 4 12 4s-6.8 0-8.5.4a2.8 2.8 0 0 0-2 2A29 29 0 0 0 1 12a29 29 0 0 0 .5 5.6 2.8 2.8 0 0 0 2 2c1.7.4 8.5.4 8.5.4s6.8 0 8.5-.4a2.8 2.8 0 0 0 2-2A29 29 0 0 0 23 12a29 29 0 0 0-.5-5.6z"/><path d="m10 15 5-3-5-3z"/>',
		'eye'         => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
		'card'        => '<rect x="2" y="5" width="20" height="14" rx="3"/><path d="M2 10h20M6 15h4"/>',
		'dumbbell'    => '<path d="M6.5 6.5v11M17.5 6.5v11M3 9v6M21 9v6M6.5 12h11"/>',
		'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'access'      => '<circle cx="12" cy="4.5" r="1.8"/><path d="M5 8.5l7 1.5 7-1.5M12 10v5M12 15l-3 6M12 15l3 6"/>',
		'close'       => '<path d="M18 6 6 18M6 6l12 12"/>',
		'contrast'    => '<circle cx="12" cy="12" r="9"/><path d="M12 3a9 9 0 0 1 0 18z" fill="currentColor"/>',
		'type'        => '<path d="M4 7V5h16v2M9 19h6M12 5v14"/>',
		'link'        => '<path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/>',
		'pause'       => '<rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/>',
		'reset'       => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/>',
		'sparkle'     => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/>',
		'shield'      => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
		'building'    => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M8 10h.01M16 10h.01M12 10h.01M8 14h.01M16 14h.01M12 14h.01"/>',
		'star'        => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
		'locker'      => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M12 3v18M7.5 7h1.5M15 7h1.5M9 12v2M15 12v2"/>',
		'shower'      => '<path d="M4 4l5 5M7 9a5 5 0 0 1 7 0l-7 7a5 5 0 0 1 0-7zM14 14v.01M17 17v.01M11 17v.01M14 20v.01M20 20v.01M8 20v.01"/>',
		'car'         => '<path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/><path d="M5 12h14"/>',
		'coffee'      => '<path d="M17 8h1a4 4 0 0 1 0 8h-1M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8zM6 2v3M10 2v3M14 2v3"/>',
		'award'       => '<circle cx="12" cy="8" r="6"/><path d="M15.5 12.9 17 22l-5-3-5 3 1.5-9.1"/>',
		'users'       => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
		'layers'      => '<path d="m12 2 10 5-10 5L2 7l10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>',
		'flame'       => '<path d="M12 22a7 7 0 0 0 7-7c0-2.5-1.4-4.5-2.8-6.2-.7-.8-1.4-1.7-1.9-2.8-.6 1.5-1.7 2.5-2.5 3.1C11 6.7 10.5 4.3 11 2 7.5 4.2 5 8.5 5 15a7 7 0 0 0 7 7z"/>',
		'maximize'    => '<path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/>',
		'cube'        => '<path d="m12 2 9 5v10l-9 5-9-5V7l9-5zM12 22V12M21 7l-9 5-9-5"/>',
		'refresh'     => '<path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/>',
		'volume'      => '<polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07M19.07 4.93a10 10 0 0 1 0 14.14"/>',
		'bell'        => '<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
		'droplet'     => '<path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>',
		'activity'    => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
		'mic'         => '<rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10a7 7 0 0 0 14 0M12 17v5M8 22h8"/>',
		'play'        => '<polygon points="6 4 20 12 6 20 6 4"/>',
		'trophy'      => '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18M4 22h16M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22M18 2H6v7a6 6 0 0 0 12 0V2z"/>',
		'zap'         => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
		'qr'           => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM18 18h3v3h-3zM14 20h2M20 14h1"/>',
		'plus'         => '<path d="M12 5v14M5 12h14"/>',
		'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
		'lock'         => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
		'printer'      => '<path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="icon icon--%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		$size,
		$icons[ $name ]
	);
}

/**
 * Slug ile sayfa URL'si (yoksa güvenli yedek).
 *
 * @param string $slug Sayfa slug'ı.
 */
function cherry_sports_page_url( string $slug ): string {
	static $cache = array();

	if ( isset( $cache[ $slug ] ) ) {
		return $cache[ $slug ];
	}

	if ( 'ana-sayfa' === $slug ) {
		$cache[ $slug ] = home_url( '/' );
		return $cache[ $slug ];
	}

	$page           = get_page_by_path( $slug );
	$cache[ $slug ] = $page instanceof WP_Post ? (string) get_permalink( $page ) : home_url( '/' . $slug . '/' );

	return $cache[ $slug ];
}

/**
 * Güvenli çıkış URL'si.
 */
function cherry_sports_logout_url(): string {
	return wp_logout_url( add_query_arg( 'cikis', '1', cherry_sports_page_url( 'giris-yap' ) ) );
}

/**
 * Ana menü bağlantıları (yedek menü ve footer için).
 *
 * @return array<string,string>
 */
function cherry_sports_primary_links(): array {
	return array(
		'ana-sayfa'         => 'Ana Sayfa',
		'pt-egitmenler'     => 'PT & Paketler',
		'antrenorler'       => 'Antrenörler',
		'salon-ve-kiralama' => 'Salonlar',
		'rakip-bul'         => 'Rakip Bul',
		'uyelik-planlari'   => 'Üyelik',
	);
}

/**
 * 3-Bölgeli Üst Menü için saf orta navigasyon bağlantıları (kimlik doğrulama butonu içermez).
 */
function cherry_sports_render_center_nav(): void {
	$app        = function_exists( 'cherry_sports_get_appearance' ) ? cherry_sports_get_appearance() : array();
	$show_calc  = array_key_exists( 'feature_calorie_calc', $app ) ? (bool) $app['feature_calorie_calc'] : true;
	$kalori_url = is_front_page() ? '#kalori-vki-hesaplayici' : home_url( '/#kalori-vki-hesaplayici' );

	$items = array(
		array(
			'label'   => 'Ana Sayfa',
			'url'     => home_url( '/' ),
			'current' => is_front_page(),
		),
		array(
			'label'   => 'PT & Paketler',
			'url'     => cherry_sports_page_url( 'pt-egitmenler' ),
			'current' => is_page( 'pt-egitmenler' ),
		),
		array(
			'label'   => 'Antrenörler',
			'url'     => cherry_sports_page_url( 'antrenorler' ),
			'current' => is_page( 'antrenorler' ) || is_singular( 'egitmen' ),
		),
		array(
			'label'   => 'Salonlar',
			'url'     => cherry_sports_page_url( 'salon-ve-kiralama' ),
			'current' => is_page( 'salon-ve-kiralama' ) || is_singular( 'salon' ),
		),
		array(
			'label'   => 'Rakip Bul',
			'url'     => cherry_sports_page_url( 'rakip-bul' ),
			'current' => is_page( 'rakip-bul' ),
		),
		array(
			'label'   => 'Üyelik',
			'url'     => cherry_sports_page_url( 'uyelik-planlari' ),
			'current' => is_page( 'uyelik-planlari' ),
		),
	);

	if ( $show_calc ) {
		$items[] = array(
			'label'   => 'Kalori Lab',
			'url'     => $kalori_url,
			'current' => false,
		);
	}

	echo '<ul id="primary-menu" class="nav-menu" role="list">';
	foreach ( $items as $item ) {
		printf(
			'<li class="menu-item%1$s"><a href="%2$s"%3$s>%4$s</a></li>',
			$item['current'] ? ' current-menu-item' : '',
			esc_url( $item['url'] ),
			$item['current'] ? ' aria-current="page"' : '',
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Menü atanmadığında kullanılan yedek menü.
 *
 * @param array $args wp_nav_menu argümanları.
 */
function cherry_sports_fallback_menu( $args = array() ): void {
	echo '<ul class="nav-menu" role="list">';

	foreach ( cherry_sports_primary_links() as $slug => $label ) {
		$current = ( 'ana-sayfa' === $slug ) ? is_front_page() : is_page( $slug );
		printf(
			'<li class="menu-item%1$s"><a href="%2$s"%3$s>%4$s</a></li>',
			$current ? ' current-menu-item' : '',
			esc_url( cherry_sports_page_url( $slug ) ),
			$current ? ' aria-current="page"' : '',
			esc_html( $label )
		);
	}

	$logged = is_user_logged_in();
	$slug   = $logged ? 'uye-paneli' : 'giris-yap';
	printf(
		'<li class="menu-item menu-auth-cta%1$s"><a href="%2$s">%3$s</a></li>',
		is_page( $slug ) ? ' current-menu-item' : '',
		esc_url( cherry_sports_page_url( $slug ) ),
		esc_html( $logged ? 'Üye Paneli' : 'Giriş Yap' )
	);

	echo '</ul>';
}

/**
 * Dinamik Auth CTA: Giriş Yap / Üye Paneli.
 *
 * @param array    $items Menü öğeleri.
 * @param stdClass $args  Menü argümanları.
 */
function cherry_sports_nav_auth_cta( array $items, $args ): array {
	foreach ( $items as $item ) {
		$classes = is_array( $item->classes ) ? $item->classes : array();

		if ( ! in_array( 'menu-auth-cta', $classes, true ) ) {
			continue;
		}

		$slug        = is_user_logged_in() ? 'uye-paneli' : 'giris-yap';
		$item->title = is_user_logged_in() ? 'Üye Paneli' : 'Giriş Yap';
		$item->url   = cherry_sports_page_url( $slug );

		if ( is_page( $slug ) ) {
			$item->current   = true;
			$item->classes[] = 'current-menu-item';
		}
	}

	return $items;
}
add_filter( 'wp_nav_menu_objects', 'cherry_sports_nav_auth_cta', 10, 2 );

/**
 * Ön yüzde html lang değerini Türkçe yap.
 *
 * @param string $output Dil öznitelikleri.
 */
function cherry_sports_language_attributes( string $output ): string {
	if ( is_admin() ) {
		return $output;
	}
	if ( false === strpos( $output, 'lang=' ) ) {
		return trim( 'lang="tr-TR" ' . $output );
	}
	return (string) preg_replace( '/lang="[^"]*"/', 'lang="tr-TR"', $output );
}
add_filter( 'language_attributes', 'cherry_sports_language_attributes' );

/**
 * Arşiv başlığındaki İngilizce önekleri kaldır.
 */
function cherry_sports_archive_title_prefix(): string {
	return '';
}
add_filter( 'get_the_archive_title_prefix', 'cherry_sports_archive_title_prefix' );

/**
 * Body sınıfları.
 *
 * @param array $classes Sınıflar.
 */
function cherry_sports_body_classes( array $classes ): array {
	$classes[] = 'cherry-sports';

	if ( function_exists( 'cherry_sports_is_auth_page' ) && ( cherry_sports_is_auth_page( 'login' ) || cherry_sports_is_auth_page( 'register' ) ) ) {
		$classes[] = 'is-auth-page';
	}

	return $classes;
}
add_filter( 'body_class', 'cherry_sports_body_classes' );

/**
 * Türkçe tarih (gg.aa.yyyy).
 *
 * @param string $date Y-m-d formatında tarih.
 */
function cherry_sports_format_date( string $date ): string {
	$date = trim( $date );
	if ( '' === $date ) {
		return '—';
	}
	if ( preg_match( '/^(\d{4})-(\d{2})-(\d{2})/', $date, $m ) ) {
		return sprintf( '%s.%s.%s', $m[3], $m[2], $m[1] );
	}
	$timestamp = strtotime( $date );
	return $timestamp ? wp_date( 'd.m.Y', $timestamp ) : '—';
}

/**
 * Türkçe para birimi biçimi (₺1.250,00).
 *
 * @param float $amount Tutar.
 */
function cherry_sports_format_price( float $amount ): string {
	return '₺' . number_format( $amount, 2, ',', '.' );
}

/**
 * Kurşunsuz tam TL biçimi (₺1.250).
 *
 * @param float $amount Tutar.
 */
function cherry_sports_format_tl( float $amount ): string {
	return '₺' . number_format( $amount, 0, ',', '.' );
}

/**
 * Satır satır ayrılmış meta metnini temiz diziye dönüştür.
 *
 * @param string $raw Ham metin.
 * @return string[]
 */
function cherry_sports_lines( string $raw ): array {
	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	if ( ! is_array( $lines ) ) {
		return array();
	}

	$clean = array();
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' !== $line ) {
			$clean[] = $line;
		}
	}
	return $clean;
}

/**
 * Ad soyad baş harfleri (avatar yedeği).
 *
 * @param string $name Ad Soyad.
 */
function cherry_sports_initials( string $name ): string {
	$parts = preg_split( '/\s+/u', trim( $name ) );
	if ( ! is_array( $parts ) || empty( $parts ) ) {
		return 'CS';
	}
	$first = mb_substr( $parts[0], 0, 1, 'UTF-8' );
	$last  = count( $parts ) > 1 ? mb_substr( $parts[ count( $parts ) - 1 ], 0, 1, 'UTF-8' ) : '';
	return mb_strtoupper( $first . $last, 'UTF-8' );
}

/**
 * Eğitmen eğitim tipi etiketi.
 *
 * @param string $tip bireysel | grupsal | her_ikisi.
 */
function cherry_sports_trainer_type_label( string $tip ): string {
	$map = array(
		'bireysel'  => 'Bireysel PT',
		'grupsal'   => 'Grup Dersleri',
		'her_ikisi' => 'Bireysel & Grup',
	);
	return $map[ $tip ] ?? 'Bireysel & Grup';
}

/**
 * Türkçe haftanın günü için en yakın tarih bilgisini üret.
 *
 * @param string $day_tr Pazartesi..Pazar.
 * @return array{date:string,display:string}
 */
function cherry_sports_next_weekday( string $day_tr ): array {
	$map = array(
		'Pazartesi' => 1,
		'Salı'      => 2,
		'Çarşamba'  => 3,
		'Perşembe'  => 4,
		'Cuma'      => 5,
		'Cumartesi' => 6,
		'Pazar'     => 7,
	);

	$target = $map[ $day_tr ] ?? 1;
	$now    = current_datetime();
	$today  = (int) $now->format( 'N' );
	$diff   = ( $target - $today + 7 ) % 7;
	if ( 0 === $diff ) {
		$diff = 7;
	}
	$next   = $now->modify( '+' . $diff . ' days' );
	$months = array( 'Oca', 'Şub', 'Mar', 'Nis', 'May', 'Haz', 'Tem', 'Ağu', 'Eyl', 'Eki', 'Kas', 'Ara' );

	return array(
		'date'    => $next->format( 'Y-m-d' ),
		'display' => $next->format( 'd' ) . ' ' . $months[ (int) $next->format( 'n' ) - 1 ],
	);
}

