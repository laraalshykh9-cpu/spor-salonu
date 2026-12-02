<?php
/**
 * Cherry Sports — Yerel WordPress Yönetim Paneli (wp-admin sol kenar çubuğu).
 *
 * @package CherrySports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ==========================================================================
   1. AYARLAR, GÖRÜNÜM & FİYAT YARDIMCILARI (OPSIYON KATMANI)
   ========================================================================== */

/**
 * Varsayılan tesis ve site ayarları.
 *
 * @return array{phone:string,email:string,address:string,working_hours:string,marquee_text:string,member_counter_start:int}
 */
function cherry_sports_default_settings(): array {
	return array(
		'phone'                => '+90 (216) 555 24 26',
		'email'                => 'merhaba@cherrysports.com.tr',
		'address'              => 'Bağdat Caddesi No: 214, Caddebostan, Kadıköy / İstanbul',
		'working_hours'        => 'Hafta İçi: 06:30 - 23:00 | Cumartesi: 08:00 - 21:00 | Pazar: 09:00 - 19:00',
		'marquee_text'         => '3 KATLI MODERN SPOR KOMPLEKSİ | REFORMER PILATES | KAPALI & AÇIK YÜZME HAVUZU | 7/24 DİJİTAL QR GİRİŞ | UZMAN PT KADROSU | KİRAZ KAFE & SMOOTHIE BAR | ÜCRETSİZ OTOPARK',
		'member_counter_start' => 2480,
	);
}

/**
 * Kayıtlı tesis ayarlarını güvenli varsayılanlarla döndür.
 *
 * @return array{phone:string,email:string,address:string,working_hours:string,marquee_text:string,member_counter_start:int}
 */
function cherry_sports_get_settings(): array {
	$defaults = cherry_sports_default_settings();
	$saved    = get_option( 'cherry_sports_settings', array() );

	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	$phone   = isset( $saved['phone'] ) && is_string( $saved['phone'] ) && '' !== trim( $saved['phone'] ) ? trim( $saved['phone'] ) : $defaults['phone'];
	$email   = isset( $saved['email'] ) && is_string( $saved['email'] ) && is_email( trim( $saved['email'] ) ) ? trim( $saved['email'] ) : $defaults['email'];
	$address = isset( $saved['address'] ) && is_string( $saved['address'] ) && '' !== trim( $saved['address'] ) ? trim( $saved['address'] ) : $defaults['address'];
	$hours   = isset( $saved['working_hours'] ) && is_string( $saved['working_hours'] ) && '' !== trim( $saved['working_hours'] ) ? trim( $saved['working_hours'] ) : $defaults['working_hours'];
	$marquee = isset( $saved['marquee_text'] ) && is_string( $saved['marquee_text'] ) && '' !== trim( $saved['marquee_text'] ) ? trim( $saved['marquee_text'] ) : $defaults['marquee_text'];
	$counter = isset( $saved['member_counter_start'] ) ? absint( $saved['member_counter_start'] ) : $defaults['member_counter_start'];

	if ( $counter <= 0 ) {
		$counter = $defaults['member_counter_start'];
	}

	return array(
		'phone'                => $phone,
		'email'                => $email,
		'address'              => $address,
		'working_hours'        => $hours,
		'marquee_text'         => $marquee,
		'member_counter_start' => $counter,
	);
}

/**
 * Varsayılan görünüm, yoğunluk ve interaktif özellik ayarları.
 *
 * @return array<string,mixed>
 */
function cherry_sports_default_appearance(): array {
	return array(
		'announcement_enabled' => false,
		'announcement_text'    => 'Yeni üyelere ilk PT seansı ücretsiz!',
		'announcement_url'     => '',
		'announcement_cta'     => 'Hemen Keşfet',
		'hero_title'           => 'Gücünü keşfet, kiraz enerjisiyle harekete geç.',
		'hero_subtitle'        => 'Reformer pilates, fonksiyonel antrenman, yoga ve yüksek yoğunluklu HIIT dersleriyle tasarlanmış modern tesisimizde hedeflerine uzman antrenörlerle ulaş.',
		'hero_cta_text'        => 'Hemen Randevu Al',
		'occupancy_mode'       => 'auto',
		'occupancy_fitness'    => 58,
		'occupancy_havuz'      => 34,
		'occupancy_reformer'   => 62,
		'occupancy_kafe'       => 28,
		'feature_3d_map'       => true,
		'feature_cherry_rain'  => true,
		'feature_voice_cmd'    => true,
		'feature_calorie_calc' => true,
		'feature_smoothie'     => true,
		'feature_muscle_guide' => true,
	);
}

/**
 * Kayıtlı görünüm ve özellik ayarlarını güvenli varsayılanlarla döndür.
 *
 * @return array<string,mixed>
 */
function cherry_sports_get_appearance(): array {
	$defaults = cherry_sports_default_appearance();
	$saved    = get_option( 'cherry_sports_appearance', array() );

	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	$clamp = static function ( $val, int $fallback ): int {
		if ( ! is_numeric( $val ) ) {
			return $fallback;
		}
		return max( 0, min( 100, (int) $val ) );
	};

	$mode = isset( $saved['occupancy_mode'] ) && 'manual' === $saved['occupancy_mode'] ? 'manual' : 'auto';

	$hero_title    = isset( $saved['hero_title'] ) && is_string( $saved['hero_title'] ) && '' !== trim( $saved['hero_title'] ) ? trim( $saved['hero_title'] ) : $defaults['hero_title'];
	$hero_subtitle = isset( $saved['hero_subtitle'] ) && is_string( $saved['hero_subtitle'] ) && '' !== trim( $saved['hero_subtitle'] ) ? trim( $saved['hero_subtitle'] ) : $defaults['hero_subtitle'];
	$hero_cta      = isset( $saved['hero_cta_text'] ) && is_string( $saved['hero_cta_text'] ) && '' !== trim( $saved['hero_cta_text'] ) ? trim( $saved['hero_cta_text'] ) : $defaults['hero_cta_text'];
	$ann_text      = isset( $saved['announcement_text'] ) && is_string( $saved['announcement_text'] ) ? trim( $saved['announcement_text'] ) : $defaults['announcement_text'];
	$ann_url       = isset( $saved['announcement_url'] ) && is_string( $saved['announcement_url'] ) ? trim( $saved['announcement_url'] ) : '';
	$ann_cta       = isset( $saved['announcement_cta'] ) && is_string( $saved['announcement_cta'] ) && '' !== trim( $saved['announcement_cta'] ) ? trim( $saved['announcement_cta'] ) : $defaults['announcement_cta'];

	return array(
		'announcement_enabled' => ! empty( $saved['announcement_enabled'] ),
		'announcement_text'    => $ann_text,
		'announcement_url'     => $ann_url,
		'announcement_cta'     => $ann_cta,
		'hero_title'           => $hero_title,
		'hero_subtitle'        => $hero_subtitle,
		'hero_cta_text'        => $hero_cta,
		'occupancy_mode'       => $mode,
		'occupancy_fitness'    => $clamp( $saved['occupancy_fitness'] ?? null, (int) $defaults['occupancy_fitness'] ),
		'occupancy_havuz'      => $clamp( $saved['occupancy_havuz'] ?? null, (int) $defaults['occupancy_havuz'] ),
		'occupancy_reformer'   => $clamp( $saved['occupancy_reformer'] ?? null, (int) $defaults['occupancy_reformer'] ),
		'occupancy_kafe'       => $clamp( $saved['occupancy_kafe'] ?? null, (int) $defaults['occupancy_kafe'] ),
		'feature_3d_map'       => array_key_exists( 'feature_3d_map', $saved ) ? (bool) $saved['feature_3d_map'] : true,
		'feature_cherry_rain'  => array_key_exists( 'feature_cherry_rain', $saved ) ? (bool) $saved['feature_cherry_rain'] : true,
		'feature_voice_cmd'    => array_key_exists( 'feature_voice_cmd', $saved ) ? (bool) $saved['feature_voice_cmd'] : true,
		'feature_calorie_calc' => array_key_exists( 'feature_calorie_calc', $saved ) ? (bool) $saved['feature_calorie_calc'] : true,
		'feature_smoothie'     => array_key_exists( 'feature_smoothie', $saved ) ? (bool) $saved['feature_smoothie'] : true,
		'feature_muscle_guide' => array_key_exists( 'feature_muscle_guide', $saved ) ? (bool) $saved['feature_muscle_guide'] : true,
	);
}

/**
 * Çalışma saatleri metnini (| veya satır sonu ile ayrılmış) yapılandırılmış satırlara böl.
 *
 * @param string $raw Ham çalışma saatleri metni.
 * @return array<int,array{label:string,hours:string}>
 */
function cherry_sports_parse_working_hours( string $raw ): array {
	$parts = preg_split( '/\s*\|\s*|\r\n|\r|\n/', trim( $raw ) );
	$rows  = array();

	if ( is_array( $parts ) ) {
		foreach ( $parts as $part ) {
			$part = trim( $part );
			if ( '' === $part ) {
				continue;
			}
			if ( false !== strpos( $part, ':' ) ) {
				list( $label, $hours ) = explode( ':', $part, 2 );
				$rows[]                = array(
					'label' => trim( $label ),
					'hours' => trim( $hours ),
				);
			} else {
				$rows[] = array(
					'label' => $part,
					'hours' => '',
				);
			}
		}
	}

	if ( empty( $rows ) ) {
		return array(
			array(
				'label' => 'Hafta İçi',
				'hours' => '06:30 - 23:00',
			),
			array(
				'label' => 'Cumartesi',
				'hours' => '08:00 - 21:00',
			),
			array(
				'label' => 'Pazar',
				'hours' => '09:00 - 19:00',
			),
		);
	}

	return $rows;
}

/**
 * Marquee metnini şerit öğelerine dönüştür (kesintisiz kayma için en az 4 öğe garanti eder).
 *
 * @param string $raw Ham marquee metni.
 * @return string[]
 */
function cherry_sports_parse_marquee_items( string $raw ): array {
	$parts = preg_split( '/\s*(?:\||•|\r\n|\r|\n)\s*/u', trim( $raw ) );
	$items = array();

	if ( is_array( $parts ) ) {
		foreach ( $parts as $part ) {
			$part = trim( $part );
			if ( '' !== $part ) {
				$items[] = $part;
			}
		}
	}

	if ( empty( $items ) ) {
		$items = array(
			'3 KATLI MODERN SPOR KOMPLEKSİ',
			'REFORMER PILATES',
			'KAPALI & AÇIK YÜZME HAVUZU',
			'7/24 DİJİTAL QR GİRİŞ',
			'UZMAN PT KADROSU',
			'KİRAZ KAFE & SMOOTHIE BAR',
			'ÜCRETSİZ OTOPARK',
		);
	}

	$base = $items;
	while ( count( $items ) < 4 ) {
		$items = array_merge( $items, $base );
	}

	return $items;
}

/* ==========================================================================
   2. MENÜ KAYDI VE STİL YÜKLEME
   ========================================================================== */

/**
 * Kayıtlı Cherry yönetim sayfası hook adlarını tutar.
 *
 * @param string|null $add Eklenecek hook adı.
 * @return string[]
 */
function cherry_sports_admin_page_hooks( ?string $add = null ): array {
	static $hooks = array();

	if ( null !== $add && '' !== $add ) {
		$hooks[] = $add;
	}

	return $hooks;
}

/**
 * Sol kenar çubuğu için özel Cherry SVG ikonu.
 */
function cherry_sports_admin_menu_icon(): string {
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">'
		. '<path d="M8.5 11.5C9.3 7.5 11.5 4.8 14.8 3" stroke="#E8DCC4" stroke-width="1.8" stroke-linecap="round"/>'
		. '<path d="M15.8 13.2C16 9.2 15.6 5.8 14.8 3" stroke="#E8DCC4" stroke-width="1.8" stroke-linecap="round"/>'
		. '<path d="M14.8 3C16.8 1.4 20 1.4 21.5 3.2C19.6 5.3 16.9 5.3 14.8 3Z" fill="#FFB7C5"/>'
		. '<circle cx="15.8" cy="17" r="4.3" fill="#EA3323"/>'
		. '<circle cx="8.2" cy="15.8" r="4.6" fill="#EA3323" stroke="#2B0A10" stroke-width="0.8"/>'
		. '<circle cx="6.8" cy="14.2" r="1.1" fill="#FFFFFF" fill-opacity="0.78"/>'
		. '</svg>';

	return 'data:image/svg+xml;base64,' . base64_encode( $svg ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
}

/**
 * WordPress sol kenar çubuğuna Cherry Yönetim menüsünü ve 6 alt sayfasını ekle.
 */
function cherry_sports_register_admin_menu(): void {
	$top_hook = add_menu_page(
		'Cherry Yönetim — Genel Bakış',
		'Cherry Yönetim',
		'manage_options',
		'cherry-yonetim',
		'cherry_sports_render_admin_dashboard',
		cherry_sports_admin_menu_icon(),
		2
	);
	cherry_sports_admin_page_hooks( (string) $top_hook );

	$submenus = array(
		array( 'Genel Bakış — Cherry Yönetim', 'Genel Bakış', 'cherry-yonetim', 'cherry_sports_render_admin_dashboard' ),
		array( 'Randevu & Rezervasyonlar — Cherry Yönetim', 'Randevu & Rezervasyonlar', 'cherry-randevular', 'cherry_sports_render_admin_bookings' ),
		array( 'Üyelikler & Üyeler — Cherry Yönetim', 'Üyelikler & Üyeler', 'cherry-uyelikler', 'cherry_sports_render_admin_memberships' ),
		array( 'QR Giriş Kontrol — Cherry Yönetim', 'QR Giriş Kontrol', 'cherry-qr-kontrol', 'cherry_sports_render_admin_qr_kontrol' ),
		array( 'Değerlendirmeler — Cherry Yönetim', 'Değerlendirmeler', 'cherry-degerlendirmeler', 'cherry_sports_render_admin_reviews' ),
		array( 'Üyelik Fiyatları — Cherry Yönetim', 'Üyelik Fiyatları', 'cherry-fiyatlar', 'cherry_sports_render_admin_pricing' ),
		array( 'Görünüm & Özellikler — Cherry Yönetim', 'Görünüm & Özellikler', 'cherry-gorunum', 'cherry_sports_render_admin_appearance' ),
		array( 'Tesis Ayarları — Cherry Yönetim', 'Tesis Ayarları', 'cherry-ayarlar', 'cherry_sports_render_admin_settings' ),
	);

	foreach ( $submenus as $sub ) {
		$sub_hook = add_submenu_page(
			'cherry-yonetim',
			$sub[0],
			$sub[1],
			'manage_options',
			$sub[2],
			$sub[3]
		);
		cherry_sports_admin_page_hooks( (string) $sub_hook );
	}
}
add_action( 'admin_menu', 'cherry_sports_register_admin_menu' );

/**
 * Yalnızca Cherry Yönetim sayfalarında özel admin stilini yükle.
 *
 * @param string $hook Mevcut yönetim sayfası hook'u.
 */
function cherry_sports_enqueue_admin_assets( string $hook ): void {
	if ( ! in_array( $hook, cherry_sports_admin_page_hooks(), true ) ) {
		return;
	}

	wp_enqueue_style(
		'cherry-sports-admin',
		CHERRY_SPORTS_URI . '/assets/css/admin.css',
		array(),
		cherry_sports_asset_version( '/assets/css/admin.css' )
	);
}
add_action( 'admin_enqueue_scripts', 'cherry_sports_enqueue_admin_assets' );

/* ==========================================================================
   3. ORTAK YARDIMCILAR & FORMATLAYICILAR
   ========================================================================== */

/**
 * Yönetim panelinde desteklenen üyelik plan seçenekleri.
 *
 * @return array<string,array{name:string,price:float,annual_total:float,annual_discount:int}>
 */
function cherry_sports_admin_plan_choices(): array {
	if ( function_exists( 'cherry_sports_membership_plans' ) ) {
		$catalog = cherry_sports_membership_plans();
		$out     = array();
		foreach ( array( 'baslangic', 'pro', 'vip' ) as $key ) {
			if ( isset( $catalog[ $key ] ) ) {
				$out[ $key ] = array(
					'name'            => (string) $catalog[ $key ]['name'],
					'price'           => (float) $catalog[ $key ]['monthly_price'],
					'annual_total'    => (float) $catalog[ $key ]['annual_total'],
					'annual_discount' => (int) ( $catalog[ $key ]['annual_discount'] ?? 20 ),
				);
			}
		}
		if ( ! empty( $out ) ) {
			return $out;
		}
	}

	return array(
		'baslangic' => array(
			'name'            => 'Kiraz Başlangıç',
			'price'           => 1850.0,
			'annual_total'    => 17760.0,
			'annual_discount' => 20,
		),
		'pro'       => array(
			'name'            => 'Kiraz Pro',
			'price'           => 2950.0,
			'annual_total'    => 28320.0,
			'annual_discount' => 20,
		),
		'vip'       => array(
			'name'            => 'Kiraz VIP',
			'price'           => 4850.0,
			'annual_total'    => 46560.0,
			'annual_discount' => 20,
		),
	);
}

/**
 * Plan adından mevcut plan anahtarını (baslangic | pro | vip) belirle.
 *
 * @param string $plan_name Veritabanındaki plan adı.
 */
function cherry_sports_admin_detect_plan_key( string $plan_name ): string {
	$lower = mb_strtolower( $plan_name, 'UTF-8' );
	if ( false !== strpos( $lower, 'vip' ) ) {
		return 'vip';
	}
	if ( false !== strpos( $lower, 'pro' ) ) {
		return 'pro';
	}
	return 'baslangic';
}

/**
 * Rezervasyon tipi etiketi.
 *
 * @param string $type Rezervasyon tipi.
 */
function cherry_sports_admin_booking_type_label( string $type ): string {
	$map = array(
		'pt_bireysel'    => 'Bireysel PT',
		'pt_grupsal'     => 'Grupsal PT',
		'salon_kiralama' => 'Salon Kiralama',
	);

	return $map[ $type ] ?? 'Rezervasyon';
}

/**
 * Durum düz metin etiketi (CSV için).
 *
 * @param string $status Durum kodu.
 */
function cherry_sports_admin_status_text( string $status ): string {
	$map = array(
		'onaylandi'    => 'Onaylandı',
		'reddedildi'   => 'Reddedildi',
		'beklemede'    => 'Beklemede',
		'iptal'        => 'İptal',
		'tamamlandi'   => 'Tamamlandı',
		'aktif'         => 'Aktif',
		'pasif'         => 'Pasif',
		'suresi_doldu'  => 'Süresi Doldu',
		'hazirlaniyor'  => 'Hazırlanıyor',
		'hazir'         => 'Hazır',
		'teslim_edildi' => 'Teslim Edildi',
	);

	return $map[ $status ] ?? ucfirst( $status );
}

/**
 * Durum rozeti HTML'i.
 *
 * @param string $status Durum kodu.
 */
function cherry_sports_admin_status_badge( string $status ): string {
	$tones = array(
		'onaylandi'    => 'success',
		'reddedildi'   => 'danger',
		'beklemede'    => 'warning',
		'iptal'        => 'danger',
		'tamamlandi'   => 'info',
		'aktif'         => 'success',
		'pasif'         => 'muted',
		'suresi_doldu'  => 'danger',
		'hazirlaniyor'  => 'warning',
		'hazir'         => 'info',
		'teslim_edildi' => 'success',
	);

	$label = cherry_sports_admin_status_text( $status );
	$tone  = $tones[ $status ] ?? 'muted';

	return sprintf(
		'<span class="cherry-badge cherry-badge--%1$s">%2$s</span>',
		esc_attr( $tone ),
		esc_html( $label )
	);
}

/**
 * Fiyatı temiz Türkçe TL formatında biçimlendir.
 *
 * @param float $amount Tutar.
 */
function cherry_sports_admin_format_money( float $amount ): string {
	$has_fraction = abs( $amount - floor( $amount ) ) > 0.001;
	return '₺' . number_format( $amount, $has_fraction ? 2 : 0, ',', '.' );
}

/**
 * Excel CSV hücresini formül enjeksiyonuna karşı güvenli hale getir.
 *
 * @param string $cell Hücre değeri.
 */
function cherry_sports_csv_safe_cell( string $cell ): string {
	if ( '' !== $cell && in_array( $cell[0], array( '=', '@', "\t", "\r" ), true ) ) {
		return "'" . $cell;
	}
	return $cell;
}

/* ==========================================================================
   4. CSV (EXCEL) DIŞA AKTARIM İŞLEYİCİSİ (admin_init)
   ========================================================================== */

/**
 * Randevu ve Üyelik CSV dışa aktarımlarını çıktı başlamadan önce işle (UTF-8 BOM).
 */
function cherry_sports_admin_handle_csv_exports(): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Aşağıda check_admin_referer ile doğrulanır.
	if ( empty( $_GET['cherry_export'] ) ) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'CSV dışa aktarma yetkiniz bulunmamaktadır.', 'cherry-sports' ), 403 );
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$export = sanitize_key( wp_unslash( $_GET['cherry_export'] ) );
	global $wpdb;

	if ( 'bookings' === $export ) {
		check_admin_referer( 'cherry_export_bookings', '_cherry_export_nonce' );

		$table         = cherry_sports_table( 'bookings' );
		$filter_type   = isset( $_GET['booking_type'] ) ? sanitize_key( wp_unslash( $_GET['booking_type'] ) ) : '';
		$filter_status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
		$search        = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';

		$where  = array();
		$params = array();

		if ( in_array( $filter_type, array( 'pt_bireysel', 'pt_grupsal', 'salon_kiralama' ), true ) ) {
			$where[]  = 'booking_type = %s';
			$params[] = $filter_type;
		}
		if ( in_array( $filter_status, array( 'onaylandi', 'beklemede', 'iptal' ), true ) ) {
			$where[]  = 'status = %s';
			$params[] = $filter_status;
		}
		if ( '' !== $search ) {
			$like     = '%' . $wpdb->esc_like( $search ) . '%';
			$where[]  = '(customer_name LIKE %s OR customer_email LIKE %s OR customer_phone LIKE %s)';
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
		}

		$sql = "SELECT * FROM {$table}";
		if ( ! empty( $where ) ) {
			$sql .= ' WHERE ' . implode( ' AND ', $where );
		}
		$sql .= ' ORDER BY created_at DESC, id DESC';

		// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		$rows = ! empty( $params )
			? $wpdb->get_results( $wpdb->prepare( $sql, ...$params ), ARRAY_A )
			: $wpdb->get_results( $sql, ARRAY_A );
		// phpcs:enable
		$rows = is_array( $rows ) ? $rows : array();

		$filename = 'cherry-randevular-' . wp_date( 'Y-m-d' ) . '.csv';
		nocache_headers();
		header( 'Content-Type: text/csv; charset=UTF-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

		$out = fopen( 'php://output', 'w' );
		if ( false !== $out ) {
			fwrite( $out, "\xEF\xBB\xBF" );
			fputcsv(
				$out,
				array( 'ID', 'Referans', 'Müşteri Ad Soyad', 'E-posta', 'Telefon', 'Tür', 'Salon / Paket', 'Antrenör', 'Tarih', 'Saat', 'Durum', 'Notlar', 'Oluşturulma' ),
				';'
			);

			foreach ( $rows as $row ) {
				$b_id         = (int) ( $row['id'] ?? 0 );
				$target_id    = (int) ( $row['target_id'] ?? 0 );
				$trainer_id   = (int) ( $row['trainer_id'] ?? 0 );
				$target_title = $target_id > 0 ? get_the_title( $target_id ) : '';
				$trainer_name = $trainer_id > 0 ? get_the_title( $trainer_id ) : '';

				fputcsv(
					$out,
					array(
						(string) $b_id,
						sprintf( 'CHR-RZV-%04d', $b_id ),
						cherry_sports_csv_safe_cell( (string) ( $row['customer_name'] ?? '' ) ),
						cherry_sports_csv_safe_cell( (string) ( $row['customer_email'] ?? '' ) ),
						cherry_sports_csv_safe_cell( (string) ( $row['customer_phone'] ?? '' ) ),
						cherry_sports_admin_booking_type_label( (string) ( $row['booking_type'] ?? '' ) ),
						cherry_sports_csv_safe_cell( '' !== $target_title ? $target_title : '—' ),
						cherry_sports_csv_safe_cell( '' !== $trainer_name ? $trainer_name : '—' ),
						cherry_sports_format_date( (string) ( $row['booking_date'] ?? '' ) ),
						(string) ( $row['booking_time'] ?? '' ),
						cherry_sports_admin_status_text( (string) ( $row['status'] ?? '' ) ),
						cherry_sports_csv_safe_cell( str_replace( array( "\r\n", "\r", "\n" ), ' ', (string) ( $row['notes'] ?? '' ) ) ),
						(string) ( $row['created_at'] ?? '' ),
					),
					';'
				);
			}
			fclose( $out );
		}
		exit;
	}

	if ( 'memberships' === $export ) {
		check_admin_referer( 'cherry_export_memberships', '_cherry_export_nonce' );

		$memberships_table = cherry_sports_table( 'memberships' );
		$users_table       = $wpdb->users;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows = $wpdb->get_results(
			"SELECT m.*, u.display_name, u.user_email
			 FROM {$memberships_table} AS m
			 LEFT JOIN {$users_table} AS u ON u.ID = m.user_id
			 ORDER BY m.created_at DESC, m.id DESC",
			ARRAY_A
		);
		$rows = is_array( $rows ) ? $rows : array();

		$filename = 'cherry-uyeler-' . wp_date( 'Y-m-d' ) . '.csv';
		nocache_headers();
		header( 'Content-Type: text/csv; charset=UTF-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

		$out = fopen( 'php://output', 'w' );
		if ( false !== $out ) {
			fwrite( $out, "\xEF\xBB\xBF" );
			fputcsv(
				$out,
				array( 'ID', 'Üye Kodu (QR)', 'Üye Adı', 'E-posta', 'Plan', 'Ücret (₺)', 'Başlangıç', 'Bitiş', 'Durum', 'Kayıt Tarihi' ),
				';'
			);

			foreach ( $rows as $row ) {
				$uid     = (int) ( $row['user_id'] ?? 0 );
				$display = trim( (string) ( $row['display_name'] ?? '' ) );
				if ( '' === $display ) {
					$display = $uid > 0 ? 'Kullanıcı #' . $uid : 'Silinmiş Kullanıcı';
				}

				fputcsv(
					$out,
					array(
						(string) (int) ( $row['id'] ?? 0 ),
						(string) ( $row['member_code'] ?? '' ),
						cherry_sports_csv_safe_cell( $display ),
						cherry_sports_csv_safe_cell( (string) ( $row['user_email'] ?? '' ) ),
						cherry_sports_csv_safe_cell( (string) ( $row['plan_name'] ?? '' ) ),
						number_format( (float) ( $row['plan_price'] ?? 0.0 ), 2, ',', '.' ),
						cherry_sports_format_date( (string) ( $row['start_date'] ?? '' ) ),
						cherry_sports_format_date( (string) ( $row['end_date'] ?? '' ) ),
						cherry_sports_admin_status_text( (string) ( $row['status'] ?? '' ) ),
						(string) ( $row['created_at'] ?? '' ),
					),
					';'
				);
			}
			fclose( $out );
		}
		exit;
	}
}
add_action( 'admin_init', 'cherry_sports_admin_handle_csv_exports', 5 );

/* ==========================================================================
   5. YÖNETİM PANELİ POST İŞLEYİCİSİ (admin_init + PRG)
   ========================================================================== */

/**
 * Yönetim paneli POST işlemlerini güvenli biçimde işle (PRG deseni).
 */
function cherry_sports_admin_handle_actions(): void {
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '';
	if ( 'POST' !== $method || empty( $_POST['cherry_admin_action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce her dalda check_admin_referer ile doğrulanır.
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Bu işlemi gerçekleştirme yetkiniz bulunmamaktadır.', 'cherry-sports' ), 403 );
	}

	$action = sanitize_key( wp_unslash( $_POST['cherry_admin_action'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	global $wpdb;

	// 1. Sistem Araçları: İptal Edilen Randevuları Temizle.
	if ( 'purge_cancelled_bookings' === $action ) {
		check_admin_referer( 'cherry_purge_cancelled', 'cherry_system_nonce' );

		$table   = cherry_sports_table( 'bookings' );
		$deleted = $wpdb->delete( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$table,
			array( 'status' => 'iptal' ),
			array( '%s' )
		);

		$notice = false === $deleted ? 'action_error' : ( $deleted > 0 ? 'cancelled_purged' : 'cancelled_none' );
		wp_safe_redirect(
			add_query_arg(
				array(
					'page'          => 'cherry-yonetim',
					'cherry_notice' => $notice,
					'cherry_count'  => false !== $deleted ? (int) $deleted : 0,
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	// 1B. Kiraz Kafe Smoothie Sipariş Durumu Güncelle / Sil.
	if ( in_array( $action, array( 'cafe_order_ready', 'cafe_order_delivered', 'cafe_order_delete' ), true ) ) {
		$order_id = isset( $_POST['order_id'] ) ? absint( wp_unslash( $_POST['order_id'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		check_admin_referer( 'cherry_cafe_order_' . $order_id, 'cherry_cafe_nonce' );

		$cafe_table = cherry_sports_table( 'cafe_orders' );
		$notice     = 'action_error';

		if ( $order_id > 0 ) {
			if ( 'cafe_order_ready' === $action ) {
				$res    = $wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$cafe_table,
					array( 'status' => 'hazir' ),
					array( 'id' => $order_id ),
					array( '%s' ),
					array( '%d' )
				);
				$notice = false !== $res ? 'cafe_ready' : 'action_error';
			} elseif ( 'cafe_order_delivered' === $action ) {
				$res    = $wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$cafe_table,
					array( 'status' => 'teslim_edildi' ),
					array( 'id' => $order_id ),
					array( '%s' ),
					array( '%d' )
				);
				$notice = false !== $res ? 'cafe_delivered' : 'action_error';
			} elseif ( 'cafe_order_delete' === $action ) {
				$res    = $wpdb->delete( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$cafe_table,
					array( 'id' => $order_id ),
					array( '%d' )
				);
				$notice = false !== $res ? 'cafe_deleted' : 'action_error';
			}
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'          => 'cherry-yonetim',
					'cherry_notice' => $notice,
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	// 1C. Üye Değerlendirmesi Silme (Moderasyon).
	if ( 'review_delete' === $action ) {
		$review_id = isset( $_POST['review_id'] ) ? absint( wp_unslash( $_POST['review_id'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		check_admin_referer( 'cherry_review_delete_' . $review_id, 'cherry_review_nonce' );

		$notice = 'action_error';
		if ( $review_id > 0 ) {
			$res    = $wpdb->delete( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				cherry_sports_table( 'reviews' ),
				array( 'id' => $review_id ),
				array( '%d' )
			);
			$notice = false !== $res ? 'review_deleted' : 'action_error';
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'          => 'cherry-degerlendirmeler',
					'cherry_notice' => $notice,
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	// 2. Yeni Manuel Randevu Oluştur.
	if ( 'booking_create_manual' === $action ) {
		check_admin_referer( 'cherry_booking_manual', 'cherry_booking_manual_nonce' );

		$customer_name  = isset( $_POST['customer_name'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_name'] ) ) : '';
		$customer_email = isset( $_POST['customer_email'] ) ? sanitize_email( wp_unslash( $_POST['customer_email'] ) ) : '';
		$customer_phone = isset( $_POST['customer_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_phone'] ) ) : '';
		$booking_type   = isset( $_POST['booking_type'] ) ? sanitize_key( wp_unslash( $_POST['booking_type'] ) ) : '';
		$target_id      = isset( $_POST['target_id'] ) ? absint( wp_unslash( $_POST['target_id'] ) ) : 0;
		$trainer_id     = isset( $_POST['trainer_id'] ) ? absint( wp_unslash( $_POST['trainer_id'] ) ) : 0;
		$booking_date   = isset( $_POST['booking_date'] ) ? sanitize_text_field( wp_unslash( $_POST['booking_date'] ) ) : '';
		$booking_time   = isset( $_POST['booking_time'] ) ? sanitize_text_field( wp_unslash( $_POST['booking_time'] ) ) : '';
		$status         = isset( $_POST['booking_status'] ) ? sanitize_key( wp_unslash( $_POST['booking_status'] ) ) : 'onaylandi';
		$notes          = isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '';

		$valid_type   = in_array( $booking_type, array( 'pt_bireysel', 'pt_grupsal', 'salon_kiralama' ), true );
		$valid_status = in_array( $status, array( 'onaylandi', 'beklemede' ), true ) ? $status : 'onaylandi';
		$valid_date   = (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $booking_date );
		$valid_time   = (bool) preg_match( '/^\d{2}:\d{2}$/', $booking_time );

		$notice = 'booking_invalid';
		if ( '' !== $customer_name && is_email( $customer_email ) && '' !== $customer_phone && $valid_type && $target_id > 0 && $valid_date && $valid_time ) {
			$matched_user = get_user_by( 'email', $customer_email );
			$uid          = $matched_user instanceof WP_User ? (int) $matched_user->ID : 0;

			$inserted = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				cherry_sports_table( 'bookings' ),
				array(
					'user_id'        => $uid,
					'customer_name'  => $customer_name,
					'customer_email' => $customer_email,
					'customer_phone' => $customer_phone,
					'booking_type'   => $booking_type,
					'target_id'      => $target_id,
					'trainer_id'     => $trainer_id,
					'booking_date'   => $booking_date,
					'booking_time'   => $booking_time,
					'notes'          => $notes,
					'status'         => $valid_status,
					'created_at'     => current_time( 'mysql' ),
				),
				array( '%d', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s' )
			);
			$notice   = $inserted ? 'booking_created' : 'action_error';
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'          => 'cherry-randevular',
					'cherry_notice' => $notice,
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	// 3. Randevu Satır İşlemleri (Onayla / İptal / Sil).
	if ( in_array( $action, array( 'booking_approve', 'booking_cancel', 'booking_delete' ), true ) ) {
		$booking_id = isset( $_POST['booking_id'] ) ? absint( wp_unslash( $_POST['booking_id'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		check_admin_referer( 'cherry_booking_action_' . $booking_id, 'cherry_booking_nonce' );

		$redirect_args = array( 'page' => 'cherry-randevular' );
		if ( ! empty( $_POST['filter_type'] ) ) {
			$redirect_args['booking_type'] = sanitize_key( wp_unslash( $_POST['filter_type'] ) );
		}
		if ( ! empty( $_POST['filter_status'] ) ) {
			$redirect_args['status'] = sanitize_key( wp_unslash( $_POST['filter_status'] ) );
		}
		if ( ! empty( $_POST['filter_search'] ) ) {
			$redirect_args['s'] = sanitize_text_field( wp_unslash( $_POST['filter_search'] ) );
		}

		$table  = cherry_sports_table( 'bookings' );
		$notice = 'action_error';

		if ( $booking_id > 0 ) {
			if ( 'booking_approve' === $action ) {
				$res    = $wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$table,
					array( 'status' => 'onaylandi' ),
					array( 'id' => $booking_id ),
					array( '%s' ),
					array( '%d' )
				);
				$notice = false !== $res ? 'booking_approved' : 'action_error';
			} elseif ( 'booking_cancel' === $action ) {
				$res    = $wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$table,
					array( 'status' => 'iptal' ),
					array( 'id' => $booking_id ),
					array( '%s' ),
					array( '%d' )
				);
				$notice = false !== $res ? 'booking_cancelled' : 'action_error';
			} elseif ( 'booking_delete' === $action ) {
				$res    = $wpdb->delete( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$table,
					array( 'id' => $booking_id ),
					array( '%d' )
				);
				$notice = false !== $res ? 'booking_deleted' : 'action_error';
			}
		}

		$redirect_args['cherry_notice'] = $notice;
		wp_safe_redirect( add_query_arg( $redirect_args, admin_url( 'admin.php' ) ) );
		exit;
	}

	// 4. Üyeye Yeni Plan Ata.
	if ( 'membership_assign_user' === $action ) {
		check_admin_referer( 'cherry_membership_assign', 'cherry_membership_assign_nonce' );

		$user_id  = isset( $_POST['assign_user_id'] ) ? absint( wp_unslash( $_POST['assign_user_id'] ) ) : 0;
		$plan_key = isset( $_POST['assign_plan_key'] ) ? sanitize_key( wp_unslash( $_POST['assign_plan_key'] ) ) : '';
		$months   = isset( $_POST['assign_months'] ) ? max( 1, min( 36, absint( wp_unslash( $_POST['assign_months'] ) ) ) ) : 1;
		$plans    = cherry_sports_admin_plan_choices();

		$notice = 'membership_invalid';
		$user   = $user_id > 0 ? get_userdata( $user_id ) : false;

		if ( $user instanceof WP_User && isset( $plans[ $plan_key ] ) ) {
			$plan       = $plans[ $plan_key ];
			$days       = ( 12 === $months ) ? 365 : ( $months * 30 );
			$is_annual  = ( 12 === $months );
			$plan_label = $plan['name'] . ( $is_annual ? ' (Yıllık)' : ( $months > 1 ? sprintf( ' (%d Aylık)', $months ) : ' (Aylık)' ) );
			$plan_price = $is_annual ? (float) $plan['annual_total'] : (float) $plan['price'];

			$table = cherry_sports_table( 'memberships' );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$existing = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE user_id = %d ORDER BY id DESC LIMIT 1", $user_id ), ARRAY_A );

			if ( is_array( $existing ) && ! empty( $existing['id'] ) ) {
				$updated = $wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$table,
					array(
						'plan_name'  => $plan_label,
						'plan_price' => round( $plan_price, 2 ),
						'start_date' => wp_date( 'Y-m-d' ),
						'end_date'   => wp_date( 'Y-m-d', time() + ( $days * DAY_IN_SECONDS ) ),
						'status'     => 'aktif',
					),
					array( 'id' => (int) $existing['id'] ),
					array( '%s', '%f', '%s', '%s', '%s' ),
					array( '%d' )
				);
				$notice  = false !== $updated ? 'membership_assigned' : 'action_error';
			} else {
				$created = cherry_sports_create_membership( $user_id, $plan_label, $plan_price, $days );
				$notice  = $created ? 'membership_assigned' : 'action_error';
			}
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'          => 'cherry-uyelikler',
					'cherry_notice' => $notice,
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	// 5. Üyelik Satır İşlemleri (Durum / Plan Değiştir / Sil).
	if ( in_array( $action, array( 'membership_toggle', 'membership_change_plan', 'membership_delete' ), true ) ) {
		$membership_id = isset( $_POST['membership_id'] ) ? absint( wp_unslash( $_POST['membership_id'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		check_admin_referer( 'cherry_membership_action_' . $membership_id, 'cherry_membership_nonce' );

		$table  = cherry_sports_table( 'memberships' );
		$notice = 'action_error';

		if ( $membership_id > 0 ) {
			if ( 'membership_toggle' === $action ) {
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$current_status = (string) $wpdb->get_var( $wpdb->prepare( "SELECT status FROM {$table} WHERE id = %d", $membership_id ) );
				$next_status    = ( 'aktif' === $current_status ) ? 'pasif' : 'aktif';

				$res    = $wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$table,
					array( 'status' => $next_status ),
					array( 'id' => $membership_id ),
					array( '%s' ),
					array( '%d' )
				);
				$notice = false !== $res ? ( 'aktif' === $next_status ? 'membership_activated' : 'membership_deactivated' ) : 'action_error';
			} elseif ( 'membership_change_plan' === $action ) {
				$plan_key = isset( $_POST['plan_key'] ) ? sanitize_key( wp_unslash( $_POST['plan_key'] ) ) : '';
				$plans    = cherry_sports_admin_plan_choices();

				if ( isset( $plans[ $plan_key ] ) ) {
					$res    = $wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
						$table,
						array(
							'plan_name'  => $plans[ $plan_key ]['name'],
							'plan_price' => round( (float) $plans[ $plan_key ]['price'], 2 ),
						),
						array( 'id' => $membership_id ),
						array( '%s', '%f' ),
						array( '%d' )
					);
					$notice = false !== $res ? 'membership_plan_updated' : 'action_error';
				}
			} elseif ( 'membership_delete' === $action ) {
				$res    = $wpdb->delete( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$table,
					array( 'id' => $membership_id ),
					array( '%d' )
				);
				$notice = false !== $res ? 'membership_deleted' : 'action_error';
			}
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'          => 'cherry-uyelikler',
					'cherry_notice' => $notice,
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	// 6. Üyelik Fiyatları & Plan Özellikleri Kaydı.
	if ( 'save_plans' === $action ) {
		check_admin_referer( 'cherry_save_plans', 'cherry_plans_nonce' );

		$submitted = isset( $_POST['cherry_plans'] ) && is_array( $_POST['cherry_plans'] ) ? wp_unslash( $_POST['cherry_plans'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Her alt alan aşağıda temizlenir.
		$clean     = array();

		foreach ( array( 'baslangic', 'pro', 'vip' ) as $key ) {
			if ( ! isset( $submitted[ $key ] ) || ! is_array( $submitted[ $key ] ) ) {
				continue;
			}
			$item     = $submitted[ $key ];
			$price    = isset( $item['monthly_price'] ) ? round( max( 0.0, (float) str_replace( ',', '.', (string) $item['monthly_price'] ) ), 2 ) : 0.0;
			$discount = isset( $item['annual_discount'] ) ? max( 0, min( 80, absint( $item['annual_discount'] ) ) ) : 20;
			$badge    = isset( $item['badge'] ) ? sanitize_text_field( (string) $item['badge'] ) : '';
			$raw_feat = isset( $item['features'] ) ? sanitize_textarea_field( (string) $item['features'] ) : '';

			$lines    = preg_split( '/\r\n|\r|\n/', $raw_feat );
			$features = array();
			if ( is_array( $lines ) ) {
				foreach ( $lines as $line ) {
					$line = trim( $line );
					if ( '' !== $line ) {
						$features[] = $line;
					}
				}
			}

			$clean[ $key ] = array(
				'monthly_price'   => $price,
				'annual_discount' => $discount,
				'badge'           => $badge,
				'features'        => $features,
			);
		}

		update_option( 'cherry_sports_plans', $clean, true );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'          => 'cherry-fiyatlar',
					'cherry_notice' => 'plans_saved',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	// 7. Görünüm & Özellikler Kaydı.
	if ( 'save_appearance' === $action ) {
		check_admin_referer( 'cherry_save_appearance', 'cherry_appearance_nonce' );

		$defaults = cherry_sports_default_appearance();

		$clamp_post = static function ( string $field, int $fallback ): int {
			if ( ! isset( $_POST[ $field ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
				return $fallback;
			}
			$val = (int) sanitize_text_field( wp_unslash( $_POST[ $field ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return max( 0, min( 100, $val ) );
		};

		$ann_url_raw = isset( $_POST['announcement_url'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['announcement_url'] ) ) ) : '';
		$ann_url     = '' !== $ann_url_raw ? esc_url_raw( $ann_url_raw ) : '';

		$hero_title    = isset( $_POST['hero_title'] ) ? sanitize_text_field( wp_unslash( $_POST['hero_title'] ) ) : '';
		$hero_subtitle = isset( $_POST['hero_subtitle'] ) ? sanitize_textarea_field( wp_unslash( $_POST['hero_subtitle'] ) ) : '';
		$hero_cta      = isset( $_POST['hero_cta_text'] ) ? sanitize_text_field( wp_unslash( $_POST['hero_cta_text'] ) ) : '';
		$ann_text      = isset( $_POST['announcement_text'] ) ? sanitize_text_field( wp_unslash( $_POST['announcement_text'] ) ) : '';
		$ann_cta       = isset( $_POST['announcement_cta'] ) ? sanitize_text_field( wp_unslash( $_POST['announcement_cta'] ) ) : '';
		$occ_mode      = isset( $_POST['occupancy_mode'] ) && 'manual' === sanitize_key( wp_unslash( $_POST['occupancy_mode'] ) ) ? 'manual' : 'auto';

		$clean = array(
			'announcement_enabled' => ! empty( $_POST['announcement_enabled'] ),
			'announcement_text'    => '' !== trim( $ann_text ) ? trim( $ann_text ) : $defaults['announcement_text'],
			'announcement_url'     => $ann_url,
			'announcement_cta'     => '' !== trim( $ann_cta ) ? trim( $ann_cta ) : $defaults['announcement_cta'],
			'hero_title'           => '' !== trim( $hero_title ) ? trim( $hero_title ) : $defaults['hero_title'],
			'hero_subtitle'        => '' !== trim( $hero_subtitle ) ? trim( $hero_subtitle ) : $defaults['hero_subtitle'],
			'hero_cta_text'        => '' !== trim( $hero_cta ) ? trim( $hero_cta ) : $defaults['hero_cta_text'],
			'occupancy_mode'       => $occ_mode,
			'occupancy_fitness'    => $clamp_post( 'occupancy_fitness', (int) $defaults['occupancy_fitness'] ),
			'occupancy_havuz'      => $clamp_post( 'occupancy_havuz', (int) $defaults['occupancy_havuz'] ),
			'occupancy_reformer'   => $clamp_post( 'occupancy_reformer', (int) $defaults['occupancy_reformer'] ),
			'occupancy_kafe'       => $clamp_post( 'occupancy_kafe', (int) $defaults['occupancy_kafe'] ),
			'feature_3d_map'       => ! empty( $_POST['feature_3d_map'] ),
			'feature_cherry_rain'  => ! empty( $_POST['feature_cherry_rain'] ),
			'feature_voice_cmd'    => ! empty( $_POST['feature_voice_cmd'] ),
			'feature_calorie_calc' => ! empty( $_POST['feature_calorie_calc'] ),
			'feature_smoothie'     => ! empty( $_POST['feature_smoothie'] ),
			'feature_muscle_guide' => ! empty( $_POST['feature_muscle_guide'] ),
		);

		update_option( 'cherry_sports_appearance', $clean, true );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'          => 'cherry-gorunum',
					'cherry_notice' => 'appearance_saved',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	// 8. Tesis Ayarları Kaydı.
	if ( 'save_settings' === $action ) {
		check_admin_referer( 'cherry_save_settings', 'cherry_settings_nonce' );

		$defaults = cherry_sports_default_settings();

		$phone   = isset( $_POST['cherry_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['cherry_phone'] ) ) : '';
		$email   = isset( $_POST['cherry_email'] ) ? sanitize_email( wp_unslash( $_POST['cherry_email'] ) ) : '';
		$address = isset( $_POST['cherry_address'] ) ? sanitize_textarea_field( wp_unslash( $_POST['cherry_address'] ) ) : '';
		$hours   = isset( $_POST['cherry_working_hours'] ) ? sanitize_text_field( wp_unslash( $_POST['cherry_working_hours'] ) ) : '';
		$marquee = isset( $_POST['cherry_marquee_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['cherry_marquee_text'] ) ) : '';
		$counter = isset( $_POST['cherry_member_counter_start'] ) ? absint( wp_unslash( $_POST['cherry_member_counter_start'] ) ) : $defaults['member_counter_start'];

		$clean = array(
			'phone'                => '' !== trim( $phone ) ? trim( $phone ) : $defaults['phone'],
			'email'                => is_email( $email ) ? $email : $defaults['email'],
			'address'              => '' !== trim( $address ) ? trim( $address ) : $defaults['address'],
			'working_hours'        => '' !== trim( $hours ) ? trim( $hours ) : $defaults['working_hours'],
			'marquee_text'         => '' !== trim( $marquee ) ? trim( $marquee ) : $defaults['marquee_text'],
			'member_counter_start' => $counter > 0 ? $counter : $defaults['member_counter_start'],
		);

		update_option( 'cherry_sports_settings', $clean, true );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'          => 'cherry-ayarlar',
					'cherry_notice' => 'settings_saved',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}
}
add_action( 'admin_init', 'cherry_sports_admin_handle_actions', 10 );

/* ==========================================================================
   6. ORTAK ARAYÜZ BİLEŞENLERİ (BAŞLIK, SEKMELER, BİLDİRİMLER)
   ========================================================================== */

/**
 * Yerel WordPress yönetim bildirimlerini göster.
 */
function cherry_sports_admin_render_notice(): void {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Yalnızca beyaz listeli durum mesajı kodu.
	$code  = isset( $_GET['cherry_notice'] ) ? sanitize_key( wp_unslash( $_GET['cherry_notice'] ) ) : '';
	$count = isset( $_GET['cherry_count'] ) ? absint( wp_unslash( $_GET['cherry_count'] ) ) : 0;
	// phpcs:enable

	if ( '' === $code ) {
		return;
	}

	$messages = array(
		'booking_created'         => array( 'success', 'Yeni manuel randevu başarıyla oluşturuldu.' ),
		'booking_invalid'         => array( 'error', 'Lütfen ad soyad, geçerli e-posta, telefon, salon/paket, tarih ve saat alanlarını eksiksiz doldurun.' ),
		'booking_approved'        => array( 'success', 'Randevu başarıyla onaylandı.' ),
		'booking_cancelled'       => array( 'success', 'Randevu iptal edildi.' ),
		'booking_deleted'         => array( 'success', 'Randevu kaydı kalıcı olarak silindi.' ),
		'cancelled_purged'        => array( 'success', sprintf( '%d adet iptal edilmiş randevu kaydı başarıyla temizlendi.', $count ) ),
		'cancelled_none'          => array( 'info', 'Temizlenecek iptal edilmiş randevu kaydı bulunamadı.' ),
		'cafe_ready'              => array( 'success', 'Kiraz Kafe siparişi "Hazır" olarak işaretlendi.' ),
		'cafe_delivered'          => array( 'success', 'Kiraz Kafe siparişi "Teslim Edildi" olarak işaretlendi.' ),
		'cafe_deleted'            => array( 'success', 'Kiraz Kafe siparişi silindi.' ),
		'review_deleted'          => array( 'success', 'Üye değerlendirmesi kalıcı olarak silindi.' ),
		'membership_assigned'     => array( 'success', 'Üyelik planı başarıyla tanımlandı ve QR üye kodu aktifleştirildi.' ),
		'membership_invalid'      => array( 'error', 'Lütfen geçerli bir kullanıcı ve üyelik planı seçin.' ),
		'membership_activated'    => array( 'success', 'Üyelik durumu "Aktif" olarak güncellendi.' ),
		'membership_deactivated'  => array( 'success', 'Üyelik durumu "Pasif" olarak güncellendi.' ),
		'membership_plan_updated' => array( 'success', 'Üyelik planı ve aylık ücret başarıyla güncellendi.' ),
		'membership_deleted'      => array( 'success', 'Üyelik kaydı başarıyla silindi.' ),
		'plans_saved'             => array( 'success', 'Üyelik planı fiyatları ve özellikleri güncellendi! Canlı sitede hemen geçerlidir.' ),
		'appearance_saved'        => array( 'success', 'Görünüm, duyuru bandı, canlı yoğunluk ve özellik ayarları kaydedildi.' ),
		'settings_saved'          => array( 'success', 'Tesis ayarları kaydedildi ve canlı siteye yansıtıldı.' ),
		'action_error'            => array( 'error', 'İşlem sırasında beklenmeyen bir hata oluştu. Lütfen tekrar deneyin.' ),
	);

	if ( ! isset( $messages[ $code ] ) ) {
		return;
	}

	list( $type, $text ) = $messages[ $code ];
	printf(
		'<div class="notice notice-%1$s is-dismissible"><p>%2$s</p></div>',
		esc_attr( $type ),
		esc_html( $text )
	);
}

/**
 * Cherry yönetim sayfası üst markalı başlığı ve 6 sekmesi.
 *
 * @param string $title    Başlık.
 * @param string $subtitle Alt başlık.
 * @param string $active   Aktif sekme slug'ı.
 */
function cherry_sports_admin_render_header( string $title, string $subtitle, string $active ): void {
	$tabs = array(
		'cherry-yonetim'    => 'Genel Bakış',
		'cherry-randevular' => 'Randevu & Rezervasyonlar',
		'cherry-uyelikler'       => 'Üyelikler & Üyeler',
		'cherry-qr-kontrol'      => 'QR Giriş Kontrol',
		'cherry-degerlendirmeler' => 'Değerlendirmeler',
		'cherry-fiyatlar'        => 'Üyelik Fiyatları',
		'cherry-gorunum'    => 'Görünüm & Özellikler',
		'cherry-ayarlar'    => 'Tesis Ayarları',
	);
	?>
	<div class="cherry-admin-hero">
		<div class="cherry-admin-hero__brand">
			<span class="cherry-admin-hero__logo" aria-hidden="true">
				<?php
				if ( function_exists( 'cherry_sports_logo_svg' ) ) {
					echo cherry_sports_logo_svg( 44 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</span>
			<div>
				<span class="cherry-admin-hero__eyebrow">CHERRY SPORTS · TAM KONTROL MERKEZİ</span>
				<h1 class="cherry-admin-hero__title"><?php echo esc_html( $title ); ?></h1>
				<p class="cherry-admin-hero__sub"><?php echo esc_html( $subtitle ); ?></p>
			</div>
		</div>
		<div class="cherry-admin-hero__actions">
			<a class="cherry-btn cherry-btn--cream" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer">
				<span class="dashicons dashicons-external" aria-hidden="true"></span>
				<span>Siteyi Görüntüle</span>
			</a>
		</div>
	</div>

	<nav class="cherry-admin-tabs" aria-label="Cherry Yönetim Sekmeleri">
		<?php foreach ( $tabs as $slug => $label ) : ?>
			<a class="cherry-admin-tab<?php echo $active === $slug ? ' is-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=' . $slug ) ); ?>">
				<?php echo esc_html( $label ); ?>
			</a>
		<?php endforeach; ?>
	</nav>
	<?php
}

/* ==========================================================================
   7. SUBMENU 1: GENEL BAKIŞ (DASHBOARD + GRAFİKLER + SİSTEM ARAÇLARI)
   ========================================================================== */

/**
 * SUBMENU 1: Genel Bakış (Yönetici Panosu).
 */
function cherry_sports_render_admin_dashboard(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Bu sayfayı görüntüleme yetkiniz yok.', 'cherry-sports' ), 403 );
	}

	global $wpdb;
	$bookings_table    = cherry_sports_table( 'bookings' );
	$memberships_table = cherry_sports_table( 'memberships' );

	// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$total_bookings     = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$bookings_table}" );
	$approved_bookings  = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$bookings_table} WHERE status = %s", 'onaylandi' ) );
	$pending_bookings   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$bookings_table} WHERE status = %s", 'beklemede' ) );
	$cancelled_bookings = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$bookings_table} WHERE status = %s", 'iptal' ) );

	$type_bireysel = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$bookings_table} WHERE booking_type = %s", 'pt_bireysel' ) );
	$type_grupsal  = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$bookings_table} WHERE booking_type = %s", 'pt_grupsal' ) );
	$type_salon    = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$bookings_table} WHERE booking_type = %s", 'salon_kiralama' ) );

	$active_memberships = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$memberships_table} WHERE status = %s", 'aktif' ) );
	$total_memberships  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$memberships_table}" );
	$monthly_revenue    = (float) $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(plan_price), 0) FROM {$memberships_table} WHERE status = %s", 'aktif' ) );
	$recent_bookings    = $wpdb->get_results( "SELECT * FROM {$bookings_table} ORDER BY created_at DESC, id DESC LIMIT 5", ARRAY_A );
	// phpcs:enable

	$recent_bookings = is_array( $recent_bookings ) ? $recent_bookings : array();

	$trainer_counts = wp_count_posts( 'egitmen' );
	$hall_counts    = wp_count_posts( 'salon' );
	$package_counts = wp_count_posts( 'pt_paket' );

	$trainer_total = isset( $trainer_counts->publish ) ? (int) $trainer_counts->publish : 0;
	$hall_total    = isset( $hall_counts->publish ) ? (int) $hall_counts->publish : 0;
	$package_total = isset( $package_counts->publish ) ? (int) $package_counts->publish : 0;
	$facility_sum  = $trainer_total + $hall_total;

	$pct = static function ( int $part, int $whole ): int {
		return $whole > 0 ? (int) round( ( $part / $whole ) * 100 ) : 0;
	};

	$type_bars = array(
		array(
			'label' => 'Bireysel PT',
			'count' => $type_bireysel,
			'pct'   => $pct( $type_bireysel, $total_bookings ),
			'tone'  => 'cherry',
		),
		array(
			'label' => 'Grupsal PT',
			'count' => $type_grupsal,
			'pct'   => $pct( $type_grupsal, $total_bookings ),
			'tone'  => 'blossom',
		),
		array(
			'label' => 'Salon Kiralama',
			'count' => $type_salon,
			'pct'   => $pct( $type_salon, $total_bookings ),
			'tone'  => 'espresso',
		),
	);

	$status_bars = array(
		array(
			'label' => 'Onaylandı',
			'count' => $approved_bookings,
			'pct'   => $pct( $approved_bookings, $total_bookings ),
			'tone'  => 'success',
		),
		array(
			'label' => 'Beklemede',
			'count' => $pending_bookings,
			'pct'   => $pct( $pending_bookings, $total_bookings ),
			'tone'  => 'warning',
		),
		array(
			'label' => 'İptal',
			'count' => $cancelled_bookings,
			'pct'   => $pct( $cancelled_bookings, $total_bookings ),
			'tone'  => 'danger',
		),
	);
	?>
	<div class="wrap cherry-admin-wrap">
		<?php
		cherry_sports_admin_render_header(
			'Genel Bakış',
			'Cherry Sports tesis performansı, randevu dağılımı, aktif üyelikler ve hızlı yönetim araçları.',
			'cherry-yonetim'
		);
		cherry_sports_admin_render_notice();
		?>

		<div class="cherry-kpi-grid">
			<div class="cherry-kpi-card cherry-kpi-card--cherry">
				<div class="cherry-kpi-card__head">
					<span class="cherry-kpi-card__label">Toplam Randevu</span>
					<span class="cherry-kpi-card__icon dashicons dashicons-calendar-alt" aria-hidden="true"></span>
				</div>
				<strong class="cherry-kpi-card__value"><?php echo esc_html( number_format( $total_bookings, 0, ',', '.' ) ); ?></strong>
				<span class="cherry-kpi-card__meta"><?php echo esc_html( sprintf( '%d onaylı · %d iptal', $approved_bookings, $cancelled_bookings ) ); ?></span>
			</div>

			<div class="cherry-kpi-card cherry-kpi-card--blossom">
				<div class="cherry-kpi-card__head">
					<span class="cherry-kpi-card__label">Aktif Üyelik</span>
					<span class="cherry-kpi-card__icon dashicons dashicons-id-alt" aria-hidden="true"></span>
				</div>
				<strong class="cherry-kpi-card__value"><?php echo esc_html( number_format( $active_memberships, 0, ',', '.' ) ); ?></strong>
				<span class="cherry-kpi-card__meta"><?php echo esc_html( sprintf( 'Toplam %d üyelik kaydı', $total_memberships ) ); ?></span>
			</div>

			<div class="cherry-kpi-card cherry-kpi-card--espresso">
				<div class="cherry-kpi-card__head">
					<span class="cherry-kpi-card__label">Toplam Antrenör &amp; Salon</span>
					<span class="cherry-kpi-card__icon dashicons dashicons-building" aria-hidden="true"></span>
				</div>
				<strong class="cherry-kpi-card__value"><?php echo esc_html( number_format( $facility_sum, 0, ',', '.' ) ); ?></strong>
				<span class="cherry-kpi-card__meta"><?php echo esc_html( sprintf( '%d Antrenör · %d Salon · %d PT Paketi', $trainer_total, $hall_total, $package_total ) ); ?></span>
			</div>

			<div class="cherry-kpi-card cherry-kpi-card--cream">
				<div class="cherry-kpi-card__head">
					<span class="cherry-kpi-card__label">Tahmini Aylık Gelir (₺)</span>
					<span class="cherry-kpi-card__icon dashicons dashicons-chart-area" aria-hidden="true"></span>
				</div>
				<strong class="cherry-kpi-card__value"><?php echo esc_html( cherry_sports_admin_format_money( $monthly_revenue ) ); ?></strong>
				<span class="cherry-kpi-card__meta">Aktif üyelik planları toplamı</span>
			</div>
		</div>

		<!-- Rezervasyon Dağılım Grafiği -->
		<div class="cherry-admin-section">
			<div class="cherry-card">
				<div class="cherry-card__head">
					<h2>Rezervasyon Dağılım Grafiği</h2>
					<span class="cherry-count-pill"><?php echo esc_html( sprintf( 'Toplam %d Rezervasyon', $total_bookings ) ); ?></span>
				</div>

				<div class="cherry-chart-grid">
					<div class="cherry-chart-panel">
						<h3 class="cherry-chart-panel__title">Hizmet Türüne Göre</h3>
						<div class="cherry-bar-list">
							<?php foreach ( $type_bars as $bar ) : ?>
								<div class="cherry-bar-item">
									<div class="cherry-bar-item__meta">
										<span><?php echo esc_html( $bar['label'] ); ?></span>
										<strong><?php echo esc_html( sprintf( '%d (%d%%)', $bar['count'], $bar['pct'] ) ); ?></strong>
									</div>
									<div class="cherry-bar-track" aria-hidden="true">
										<span class="cherry-bar-fill cherry-bar-fill--<?php echo esc_attr( $bar['tone'] ); ?>" style="width: <?php echo esc_attr( (string) $bar['pct'] ); ?>%"></span>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="cherry-chart-panel">
						<h3 class="cherry-chart-panel__title">Onay &amp; İptal Durumu</h3>
						<div class="cherry-bar-list">
							<?php foreach ( $status_bars as $bar ) : ?>
								<div class="cherry-bar-item">
									<div class="cherry-bar-item__meta">
										<span><?php echo esc_html( $bar['label'] ); ?></span>
										<strong><?php echo esc_html( sprintf( '%d (%d%%)', $bar['count'], $bar['pct'] ) ); ?></strong>
									</div>
									<div class="cherry-bar-track" aria-hidden="true">
										<span class="cherry-bar-fill cherry-bar-fill--<?php echo esc_attr( $bar['tone'] ); ?>" style="width: <?php echo esc_attr( (string) $bar['pct'] ); ?>%"></span>
									</div>
								</div>
							<?php endforeach; ?>
						</div>

						<?php if ( $total_bookings > 0 ) : ?>
							<div class="cherry-stacked-svg-wrap" aria-label="Onay ve iptal oranı özet çubuğu">
								<svg viewBox="0 0 100 6" preserveAspectRatio="none" class="cherry-stacked-svg" role="img" aria-hidden="true">
									<rect x="0" y="0" width="<?php echo esc_attr( (string) $status_bars[0]['pct'] ); ?>" height="6" fill="#15803d" />
									<rect x="<?php echo esc_attr( (string) $status_bars[0]['pct'] ); ?>" y="0" width="<?php echo esc_attr( (string) $status_bars[1]['pct'] ); ?>" height="6" fill="#d97706" />
									<rect x="<?php echo esc_attr( (string) ( $status_bars[0]['pct'] + $status_bars[1]['pct'] ) ); ?>" y="0" width="<?php echo esc_attr( (string) max( 0, 100 - $status_bars[0]['pct'] - $status_bars[1]['pct'] ) ); ?>" height="6" fill="#ea3323" />
								</svg>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<!-- Hızlı İşlemler & Hızlı Sistem Araçları -->
		<div class="cherry-admin-section cherry-dashboard-split">
			<div class="cherry-card">
				<div class="cherry-card__head">
					<h2>Hızlı İşlemler</h2>
				</div>
				<div class="cherry-quick-actions">
					<a class="cherry-btn cherry-btn--primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=egitmen' ) ); ?>">
						<span class="dashicons dashicons-groups" aria-hidden="true"></span>
						<span>Yeni Antrenör Ekle</span>
					</a>
					<a class="cherry-btn cherry-btn--dark" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=salon' ) ); ?>">
						<span class="dashicons dashicons-building" aria-hidden="true"></span>
						<span>Yeni Salon Ekle</span>
					</a>
					<a class="cherry-btn cherry-btn--blossom" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=pt_paket' ) ); ?>">
						<span class="dashicons dashicons-tickets-alt" aria-hidden="true"></span>
						<span>Yeni PT Paketi Ekle</span>
					</a>
					<a class="cherry-btn cherry-btn--cream" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer">
						<span class="dashicons dashicons-admin-site-alt3" aria-hidden="true"></span>
						<span>Siteyi Görüntüle</span>
					</a>
				</div>
			</div>

			<div class="cherry-card cherry-system-card">
				<div class="cherry-card__head">
					<h2>Hızlı Sistem Araçları</h2>
					<span class="cherry-badge cherry-badge--<?php echo $cancelled_bookings > 0 ? 'danger' : 'success'; ?>">
						<?php echo esc_html( sprintf( '%d İptal Kaydı', $cancelled_bookings ) ); ?>
					</span>
				</div>
				<p class="cherry-system-card__desc">Veritabanını temiz tutmak için durumu "İptal" olan eski rezervasyon kayıtlarını tek tıkla kalıcı olarak silebilirsiniz.</p>
				<form method="post" action="" onsubmit="return confirm('Durumu İPTAL olan tüm randevu kayıtları kalıcı olarak silinecek. Devam etmek istiyor musunuz?');">
					<?php wp_nonce_field( 'cherry_purge_cancelled', 'cherry_system_nonce' ); ?>
					<input type="hidden" name="cherry_admin_action" value="purge_cancelled_bookings">
					<button type="submit" class="cherry-btn cherry-btn--danger-outline" <?php disabled( 0 === $cancelled_bookings ); ?>>
						<span class="dashicons dashicons-trash" aria-hidden="true"></span>
						<span>İptal Edilen Randevuları Temizle</span>
					</button>
				</form>
			</div>
		</div>

		<!-- Son 5 Randevu -->
		<div class="cherry-admin-section">
			<div class="cherry-card">
				<div class="cherry-card__head">
					<h2>Son 5 Randevu</h2>
					<a class="cherry-link-btn" href="<?php echo esc_url( admin_url( 'admin.php?page=cherry-randevular' ) ); ?>">Tüm Randevuları Yönet →</a>
				</div>

				<?php if ( empty( $recent_bookings ) ) : ?>
					<p class="cherry-empty-state">Henüz oluşturulmuş bir randevu veya salon rezervasyonu bulunmuyor.</p>
				<?php else : ?>
					<div class="cherry-table-wrap">
						<table class="wp-list-table widefat fixed striped cherry-table">
							<thead>
								<tr>
									<th scope="col" class="cherry-col-id">ID</th>
									<th scope="col">Müşteri</th>
									<th scope="col">Tür</th>
									<th scope="col">Salon / Paket</th>
									<th scope="col">Tarih &amp; Saat</th>
									<th scope="col" class="cherry-col-status">Durum</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $recent_bookings as $row ) : ?>
									<?php
									$target_id    = (int) ( $row['target_id'] ?? 0 );
									$target_title = $target_id > 0 ? get_the_title( $target_id ) : '';
									$trainer_id   = (int) ( $row['trainer_id'] ?? 0 );
									$trainer_name = $trainer_id > 0 ? get_the_title( $trainer_id ) : '';
									$b_id         = (int) ( $row['id'] ?? 0 );
									?>
									<tr>
										<td class="cherry-col-id">
											<strong>#<?php echo esc_html( (string) $b_id ); ?></strong>
											<span class="cherry-subtext"><?php echo esc_html( sprintf( 'CHR-RZV-%04d', $b_id ) ); ?></span>
										</td>
										<td>
											<strong><?php echo esc_html( (string) ( $row['customer_name'] ?? '' ) ); ?></strong>
											<span class="cherry-subtext"><?php echo esc_html( (string) ( $row['customer_email'] ?? '' ) ); ?></span>
										</td>
										<td>
											<span class="cherry-type-pill"><?php echo esc_html( cherry_sports_admin_booking_type_label( (string) ( $row['booking_type'] ?? '' ) ) ); ?></span>
										</td>
										<td>
											<strong><?php echo esc_html( '' !== $target_title ? $target_title : '—' ); ?></strong>
											<?php if ( '' !== $trainer_name ) : ?>
												<span class="cherry-subtext">Antrenör: <?php echo esc_html( $trainer_name ); ?></span>
											<?php endif; ?>
										</td>
										<td>
											<strong><?php echo esc_html( cherry_sports_format_date( (string) ( $row['booking_date'] ?? '' ) ) ); ?></strong>
											<span class="cherry-subtext"><?php echo esc_html( (string) ( $row['booking_time'] ?? '' ) ); ?></span>
										</td>
										<td class="cherry-col-status">
											<?php echo cherry_sports_admin_status_badge( (string) ( $row['status'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<!-- Son Kiraz Kafe Smoothie Siparişleri -->
		<?php
		$cafe_orders = function_exists( 'cherry_sports_get_recent_cafe_orders' ) ? cherry_sports_get_recent_cafe_orders( 10 ) : array();
		?>
		<div class="cherry-admin-section">
			<div class="cherry-card">
				<div class="cherry-card__head">
					<h2>Son Kiraz Kafe Smoothie Siparişleri</h2>
					<span class="cherry-count-pill"><?php echo esc_html( sprintf( '%d Sipariş', count( $cafe_orders ) ) ); ?></span>
				</div>

				<?php if ( empty( $cafe_orders ) ) : ?>
					<p class="cherry-empty-state">Henüz Kiraz Kafe smoothie siparişi bulunmamaktadır.</p>
				<?php else : ?>
					<div class="cherry-table-wrap">
						<table class="wp-list-table widefat fixed striped cherry-table">
							<thead>
								<tr>
									<th scope="col" class="cherry-col-code">Sipariş Kodu</th>
									<th scope="col">Müşteri</th>
									<th scope="col">İçerik &amp; Makrolar</th>
									<th scope="col" class="cherry-col-price">Tutar</th>
									<th scope="col" class="cherry-col-status">Durum</th>
									<th scope="col" class="cherry-col-actions">İşlemler</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $cafe_orders as $co ) : ?>
									<?php
									$co_id     = (int) ( $co['id'] ?? 0 );
									$co_status = (string) ( $co['status'] ?? 'hazirlaniyor' );
									$co_raw_dt = (string) ( $co['created_at'] ?? '' );
									$co_fmt_dt = '' !== $co_raw_dt ? (string) mysql2date( 'd.m.Y H:i', $co_raw_dt ) : '';
									?>
									<tr>
										<td class="cherry-col-code">
											<code class="cherry-qr-code"><?php echo esc_html( (string) ( $co['order_code'] ?? '' ) ); ?></code>
											<?php if ( '' !== $co_fmt_dt ) : ?>
												<span class="cherry-subtext"><?php echo esc_html( $co_fmt_dt ); ?></span>
											<?php endif; ?>
										</td>
										<td>
											<strong><?php echo esc_html( (string) ( $co['customer_name'] ?? 'Misafir Üye' ) ); ?></strong>
											<span class="cherry-subtext"><?php echo (int) ( $co['user_id'] ?? 0 ) > 0 ? 'Kayıtlı Üye' : 'Misafir Siparişi'; ?></span>
										</td>
										<td>
											<strong><?php echo esc_html( (string) ( $co['ingredients'] ?? '' ) ); ?></strong>
											<span class="cherry-subtext"><?php echo esc_html( sprintf( '%d kcal · %dg Protein', (int) ( $co['calories'] ?? 0 ), (int) ( $co['protein'] ?? 0 ) ) ); ?></span>
										</td>
										<td class="cherry-col-price">
											<strong><?php echo esc_html( cherry_sports_admin_format_money( (float) ( $co['total_price'] ?? 0.0 ) ) ); ?></strong>
										</td>
										<td class="cherry-col-status">
											<?php echo cherry_sports_admin_status_badge( $co_status ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</td>
										<td class="cherry-col-actions">
											<div class="cherry-action-group">
												<?php if ( 'hazirlaniyor' === $co_status ) : ?>
													<form method="post" action="">
														<?php wp_nonce_field( 'cherry_cafe_order_' . $co_id, 'cherry_cafe_nonce' ); ?>
														<input type="hidden" name="cherry_admin_action" value="cafe_order_ready">
														<input type="hidden" name="order_id" value="<?php echo esc_attr( (string) $co_id ); ?>">
														<button type="submit" class="cherry-action-btn cherry-action-btn--plan">Hazır</button>
													</form>
												<?php endif; ?>

												<?php if ( 'teslim_edildi' !== $co_status ) : ?>
													<form method="post" action="">
														<?php wp_nonce_field( 'cherry_cafe_order_' . $co_id, 'cherry_cafe_nonce' ); ?>
														<input type="hidden" name="cherry_admin_action" value="cafe_order_delivered">
														<input type="hidden" name="order_id" value="<?php echo esc_attr( (string) $co_id ); ?>">
														<button type="submit" class="cherry-action-btn cherry-action-btn--approve">Teslim Edildi</button>
													</form>
												<?php endif; ?>

												<form method="post" action="" onsubmit="return confirm('Bu kafe siparişini silmek istediğinize emin misiniz?');">
													<?php wp_nonce_field( 'cherry_cafe_order_' . $co_id, 'cherry_cafe_nonce' ); ?>
													<input type="hidden" name="cherry_admin_action" value="cafe_order_delete">
													<input type="hidden" name="order_id" value="<?php echo esc_attr( (string) $co_id ); ?>">
													<button type="submit" class="cherry-action-btn cherry-action-btn--delete">Sil</button>
												</form>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}

/* ==========================================================================
   8. SUBMENU 2: RANDEVU & REZERVASYONLAR (MANUEL EKLEME + ARAMA + CSV)
   ========================================================================== */

/**
 * SUBMENU 2: Randevu & Rezervasyonlar Yöneticisi.
 */
function cherry_sports_render_admin_bookings(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Bu sayfayı görüntüleme yetkiniz yok.', 'cherry-sports' ), 403 );
	}

	global $wpdb;
	$table = cherry_sports_table( 'bookings' );

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Salt okunur filtreleme ve arama parametreleri.
	$filter_type   = isset( $_GET['booking_type'] ) ? sanitize_key( wp_unslash( $_GET['booking_type'] ) ) : '';
	$filter_status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
	$search        = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	// phpcs:enable

	$allowed_types    = array( 'pt_bireysel', 'pt_grupsal', 'salon_kiralama' );
	$allowed_statuses = array( 'onaylandi', 'beklemede', 'iptal' );

	if ( ! in_array( $filter_type, $allowed_types, true ) ) {
		$filter_type = '';
	}
	if ( ! in_array( $filter_status, $allowed_statuses, true ) ) {
		$filter_status = '';
	}

	$where  = array();
	$params = array();

	if ( '' !== $filter_type ) {
		$where[]  = 'booking_type = %s';
		$params[] = $filter_type;
	}
	if ( '' !== $filter_status ) {
		$where[]  = 'status = %s';
		$params[] = $filter_status;
	}
	if ( '' !== $search ) {
		$like     = '%' . $wpdb->esc_like( $search ) . '%';
		$where[]  = '(customer_name LIKE %s OR customer_email LIKE %s OR customer_phone LIKE %s)';
		$params[] = $like;
		$params[] = $like;
		$params[] = $like;
	}

	$sql = "SELECT * FROM {$table}";
	if ( ! empty( $where ) ) {
		$sql .= ' WHERE ' . implode( ' AND ', $where );
	}
	$sql .= ' ORDER BY created_at DESC, id DESC';

	// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
	$rows = ! empty( $params )
		? $wpdb->get_results( $wpdb->prepare( $sql, ...$params ), ARRAY_A )
		: $wpdb->get_results( $sql, ARRAY_A );
	// phpcs:enable

	$rows       = is_array( $rows ) ? $rows : array();
	$has_filter = ( '' !== $filter_type || '' !== $filter_status || '' !== $search );

	$halls    = get_posts( array( 'post_type' => 'salon', 'posts_per_page' => 100, 'orderby' => 'title', 'order' => 'ASC', 'post_status' => 'publish', 'no_found_rows' => true ) );
	$packages = get_posts( array( 'post_type' => 'pt_paket', 'posts_per_page' => 100, 'orderby' => 'title', 'order' => 'ASC', 'post_status' => 'publish', 'no_found_rows' => true ) );
	$trainers = get_posts( array( 'post_type' => 'egitmen', 'posts_per_page' => 100, 'orderby' => 'title', 'order' => 'ASC', 'post_status' => 'publish', 'no_found_rows' => true ) );

	$export_url = wp_nonce_url(
		add_query_arg(
			array(
				'page'          => 'cherry-randevular',
				'cherry_export' => 'bookings',
				'booking_type'  => $filter_type,
				'status'        => $filter_status,
				's'             => $search,
			),
			admin_url( 'admin.php' )
		),
		'cherry_export_bookings',
		'_cherry_export_nonce'
	);
	?>
	<div class="wrap cherry-admin-wrap">
		<?php
		cherry_sports_admin_render_header(
			'Randevu & Rezervasyonlar',
			'Randevuları filtreleyin, telefon veya tesis içi manuel rezervasyon ekleyin ve Excel uyumlu CSV olarak dışa aktarın.',
			'cherry-randevular'
		);
		cherry_sports_admin_render_notice();
		?>

		<!-- Üst Araç Çubuğu: Manuel Randevu + CSV Dışa Aktar -->
		<div class="cherry-toolbar-row">
			<details class="cherry-collapsible">
				<summary class="cherry-btn cherry-btn--primary">
					<span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
					<span>+ Yeni Manuel Randevu Ekle</span>
				</summary>
				<div class="cherry-collapsible__body">
					<form method="post" action="" class="cherry-manual-form">
						<?php wp_nonce_field( 'cherry_booking_manual', 'cherry_booking_manual_nonce' ); ?>
						<input type="hidden" name="cherry_admin_action" value="booking_create_manual">

						<div class="cherry-form-grid-3">
							<div class="cherry-form-field">
								<label for="cm-name">Müşteri Ad Soyad *</label>
								<input type="text" id="cm-name" name="customer_name" required placeholder="Örn: Suheyp">
							</div>
							<div class="cherry-form-field">
								<label for="cm-email">E-posta *</label>
								<input type="email" id="cm-email" name="customer_email" required placeholder="ornek@eposta.com">
							</div>
							<div class="cherry-form-field">
								<label for="cm-phone">Telefon *</label>
								<input type="text" id="cm-phone" name="customer_phone" required placeholder="0532 123 45 67">
							</div>

							<div class="cherry-form-field">
								<label for="cm-type">Rezervasyon Türü *</label>
								<select id="cm-type" name="booking_type" required>
									<option value="pt_bireysel">Bireysel PT</option>
									<option value="pt_grupsal">Grupsal PT</option>
									<option value="salon_kiralama">Salon Kiralama</option>
								</select>
							</div>
							<div class="cherry-form-field">
								<label for="cm-target">Salon / Paket *</label>
								<select id="cm-target" name="target_id" required>
									<option value="">— Seçiniz —</option>
									<?php if ( ! empty( $packages ) ) : ?>
										<optgroup label="PT Paketleri">
											<?php foreach ( $packages as $pkg ) : ?>
												<option value="<?php echo esc_attr( (string) $pkg->ID ); ?>"><?php echo esc_html( get_the_title( $pkg ) ); ?></option>
											<?php endforeach; ?>
										</optgroup>
									<?php endif; ?>
									<?php if ( ! empty( $halls ) ) : ?>
										<optgroup label="Salonlar ve Alanlar">
											<?php foreach ( $halls as $hall ) : ?>
												<option value="<?php echo esc_attr( (string) $hall->ID ); ?>"><?php echo esc_html( get_the_title( $hall ) ); ?></option>
											<?php endforeach; ?>
										</optgroup>
									<?php endif; ?>
								</select>
							</div>
							<div class="cherry-form-field">
								<label for="cm-trainer">Antrenör (Opsiyonel)</label>
								<select id="cm-trainer" name="trainer_id">
									<option value="0">— Seçilmedi —</option>
									<?php foreach ( $trainers as $tr ) : ?>
										<option value="<?php echo esc_attr( (string) $tr->ID ); ?>"><?php echo esc_html( get_the_title( $tr ) ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>

							<div class="cherry-form-field">
								<label for="cm-date">Tarih *</label>
								<input type="date" id="cm-date" name="booking_date" value="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" required>
							</div>
							<div class="cherry-form-field">
								<label for="cm-time">Saat *</label>
								<input type="time" id="cm-time" name="booking_time" value="10:00" required>
							</div>
							<div class="cherry-form-field">
								<label for="cm-status">Durum</label>
								<select id="cm-status" name="booking_status">
									<option value="onaylandi">Onaylandı</option>
									<option value="beklemede">Beklemede</option>
								</select>
							</div>

							<div class="cherry-form-field cherry-form-field--full">
								<label for="cm-notes">Notlar</label>
								<textarea id="cm-notes" name="notes" rows="2" placeholder="Telefonla alındı, özel istek vb."></textarea>
							</div>
						</div>

						<div class="cherry-manual-form__footer">
							<button type="submit" class="cherry-btn cherry-btn--primary">
								<span class="dashicons dashicons-saved" aria-hidden="true"></span>
								<span>Randevuyu Kaydet</span>
							</button>
						</div>
					</form>
				</div>
			</details>

			<a class="cherry-btn cherry-btn--dark cherry-export-btn" href="<?php echo esc_url( $export_url ); ?>">
				<span class="dashicons dashicons-download" aria-hidden="true"></span>
				<span>CSV (Excel) Olarak Dışa Aktar</span>
			</a>
		</div>

		<!-- Filtre & Canlı Arama Çubuğu -->
		<div class="cherry-filter-bar">
			<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="cherry-filter-form">
				<input type="hidden" name="page" value="cherry-randevular">

				<div class="cherry-filter-field cherry-filter-field--search">
					<label for="cherry-booking-search">Canlı Müşteri Ara</label>
					<input type="search" id="cherry-booking-search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="Ad, e-posta veya telefon…" data-cherry-live-search>
				</div>

				<div class="cherry-filter-field">
					<label for="cherry-filter-type">Rezervasyon Türü</label>
					<select id="cherry-filter-type" name="booking_type">
						<option value=""<?php selected( $filter_type, '' ); ?>>Tümü</option>
						<option value="pt_bireysel"<?php selected( $filter_type, 'pt_bireysel' ); ?>>Bireysel PT</option>
						<option value="pt_grupsal"<?php selected( $filter_type, 'pt_grupsal' ); ?>>Grupsal PT</option>
						<option value="salon_kiralama"<?php selected( $filter_type, 'salon_kiralama' ); ?>>Salon Kiralama</option>
					</select>
				</div>

				<div class="cherry-filter-field">
					<label for="cherry-filter-status">Durum</label>
					<select id="cherry-filter-status" name="status">
						<option value=""<?php selected( $filter_status, '' ); ?>>Tümü</option>
						<option value="onaylandi"<?php selected( $filter_status, 'onaylandi' ); ?>>Onaylandı</option>
						<option value="beklemede"<?php selected( $filter_status, 'beklemede' ); ?>>Beklemede</option>
						<option value="iptal"<?php selected( $filter_status, 'iptal' ); ?>>İptal</option>
					</select>
				</div>

				<div class="cherry-filter-actions">
					<button type="submit" class="cherry-btn cherry-btn--primary cherry-btn--sm">Filtrele</button>
					<?php if ( $has_filter ) : ?>
						<a class="cherry-btn cherry-btn--cream cherry-btn--sm" href="<?php echo esc_url( admin_url( 'admin.php?page=cherry-randevular' ) ); ?>">Temizle</a>
					<?php endif; ?>
				</div>
			</form>

			<div class="cherry-filter-summary">
				<span class="cherry-count-pill" data-cherry-live-count><?php echo esc_html( sprintf( '%d kayıt listeleniyor', count( $rows ) ) ); ?></span>
			</div>
		</div>

		<div class="cherry-card">
			<?php if ( empty( $rows ) ) : ?>
				<p class="cherry-empty-state">Seçilen kriterlere uygun randevu veya rezervasyon kaydı bulunamadı.</p>
			<?php else : ?>
				<div class="cherry-table-wrap">
					<table class="wp-list-table widefat fixed striped cherry-table" data-cherry-searchable-table>
						<thead>
							<tr>
								<th scope="col" class="cherry-col-id">ID</th>
								<th scope="col">Müşteri</th>
								<th scope="col" class="cherry-col-type">Tür</th>
								<th scope="col">Salon / Paket</th>
								<th scope="col" class="cherry-col-date">Tarih &amp; Saat</th>
								<th scope="col" class="cherry-col-status">Durum</th>
								<th scope="col" class="cherry-col-actions">İşlemler</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $rows as $row ) : ?>
								<?php
								$b_id         = (int) ( $row['id'] ?? 0 );
								$target_id    = (int) ( $row['target_id'] ?? 0 );
								$target_title = $target_id > 0 ? get_the_title( $target_id ) : '';
								$trainer_id   = (int) ( $row['trainer_id'] ?? 0 );
								$trainer_name = $trainer_id > 0 ? get_the_title( $trainer_id ) : '';
								$b_status     = (string) ( $row['status'] ?? '' );
								$b_notes      = trim( (string) ( $row['notes'] ?? '' ) );
								$b_name       = (string) ( $row['customer_name'] ?? '' );
								$b_email      = (string) ( $row['customer_email'] ?? '' );
								$b_phone      = (string) ( $row['customer_phone'] ?? '' );
								$search_blob  = mb_strtolower( trim( $b_name . ' ' . $b_email . ' ' . $b_phone . ' chr-rzv-' . sprintf( '%04d', $b_id ) ), 'UTF-8' );
								?>
								<tr data-search-row="<?php echo esc_attr( $search_blob ); ?>">
									<td class="cherry-col-id">
										<strong>#<?php echo esc_html( (string) $b_id ); ?></strong>
										<span class="cherry-subtext"><?php echo esc_html( sprintf( 'CHR-RZV-%04d', $b_id ) ); ?></span>
									</td>
									<td>
										<strong><?php echo esc_html( $b_name ); ?></strong>
										<?php if ( '' !== $b_email ) : ?>
											<span class="cherry-subtext"><a href="mailto:<?php echo esc_attr( $b_email ); ?>"><?php echo esc_html( $b_email ); ?></a></span>
										<?php endif; ?>
										<?php if ( '' !== $b_phone ) : ?>
											<span class="cherry-subtext"><?php echo esc_html( $b_phone ); ?></span>
										<?php endif; ?>
									</td>
									<td class="cherry-col-type">
										<span class="cherry-type-pill"><?php echo esc_html( cherry_sports_admin_booking_type_label( (string) ( $row['booking_type'] ?? '' ) ) ); ?></span>
									</td>
									<td>
										<strong><?php echo esc_html( '' !== $target_title ? $target_title : '—' ); ?></strong>
										<?php if ( '' !== $trainer_name ) : ?>
											<span class="cherry-subtext">Antrenör: <?php echo esc_html( $trainer_name ); ?></span>
										<?php endif; ?>
										<?php if ( '' !== $b_notes ) : ?>
											<span class="cherry-subtext cherry-note-snippet"><?php echo esc_html( wp_html_excerpt( $b_notes, 80, '…' ) ); ?></span>
										<?php endif; ?>
									</td>
									<td class="cherry-col-date">
										<strong><?php echo esc_html( cherry_sports_format_date( (string) ( $row['booking_date'] ?? '' ) ) ); ?></strong>
										<span class="cherry-subtext"><?php echo esc_html( (string) ( $row['booking_time'] ?? '' ) ); ?></span>
									</td>
									<td class="cherry-col-status">
										<?php echo cherry_sports_admin_status_badge( $b_status ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</td>
									<td class="cherry-col-actions">
										<div class="cherry-action-group">
											<?php if ( 'onaylandi' !== $b_status ) : ?>
												<form method="post" action="">
													<?php wp_nonce_field( 'cherry_booking_action_' . $b_id, 'cherry_booking_nonce' ); ?>
													<input type="hidden" name="cherry_admin_action" value="booking_approve">
													<input type="hidden" name="booking_id" value="<?php echo esc_attr( (string) $b_id ); ?>">
													<input type="hidden" name="filter_type" value="<?php echo esc_attr( $filter_type ); ?>">
													<input type="hidden" name="filter_status" value="<?php echo esc_attr( $filter_status ); ?>">
													<input type="hidden" name="filter_search" value="<?php echo esc_attr( $search ); ?>">
													<button type="submit" class="cherry-action-btn cherry-action-btn--approve">Onayla</button>
												</form>
											<?php endif; ?>

											<?php if ( 'iptal' !== $b_status ) : ?>
												<form method="post" action="">
													<?php wp_nonce_field( 'cherry_booking_action_' . $b_id, 'cherry_booking_nonce' ); ?>
													<input type="hidden" name="cherry_admin_action" value="booking_cancel">
													<input type="hidden" name="booking_id" value="<?php echo esc_attr( (string) $b_id ); ?>">
													<input type="hidden" name="filter_type" value="<?php echo esc_attr( $filter_type ); ?>">
													<input type="hidden" name="filter_status" value="<?php echo esc_attr( $filter_status ); ?>">
													<input type="hidden" name="filter_search" value="<?php echo esc_attr( $search ); ?>">
													<button type="submit" class="cherry-action-btn cherry-action-btn--cancel">İptal Et</button>
												</form>
											<?php endif; ?>

											<form method="post" action="" onsubmit="return confirm('Bu randevu kaydını kalıcı olarak silmek istediğinize emin misiniz?');">
												<?php wp_nonce_field( 'cherry_booking_action_' . $b_id, 'cherry_booking_nonce' ); ?>
												<input type="hidden" name="cherry_admin_action" value="booking_delete">
												<input type="hidden" name="booking_id" value="<?php echo esc_attr( (string) $b_id ); ?>">
												<input type="hidden" name="filter_type" value="<?php echo esc_attr( $filter_type ); ?>">
												<input type="hidden" name="filter_status" value="<?php echo esc_attr( $filter_status ); ?>">
												<input type="hidden" name="filter_search" value="<?php echo esc_attr( $search ); ?>">
												<button type="submit" class="cherry-action-btn cherry-action-btn--delete">Sil</button>
											</form>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<script>
	(function () {
		var input = document.querySelector('[data-cherry-live-search]');
		var table = document.querySelector('[data-cherry-searchable-table]');
		var badge = document.querySelector('[data-cherry-live-count]');
		if (!input || !table) { return; }
		var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr[data-search-row]'));
		input.addEventListener('input', function () {
			var q = (input.value || '').toLocaleLowerCase('tr-TR').trim();
			var visible = 0;
			rows.forEach(function (tr) {
				var hay = tr.getAttribute('data-search-row') || '';
				var match = !q || hay.indexOf(q) !== -1;
				tr.style.display = match ? '' : 'none';
				if (match) { visible++; }
			});
			if (badge) { badge.textContent = visible + ' kayıt listeleniyor'; }
		});
	})();
	</script>
	<?php
}

/* ==========================================================================
   9. SUBMENU 3: ÜYELİKLER & ÜYELER (PLAN ATA + CSV DIŞA AKTARIM)
   ========================================================================== */

/**
 * SUBMENU 3: Üyelikler & Üyeler Yöneticisi.
 */
function cherry_sports_render_admin_memberships(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Bu sayfayı görüntüleme yetkiniz yok.', 'cherry-sports' ), 403 );
	}

	global $wpdb;
	$memberships_table = cherry_sports_table( 'memberships' );
	$users_table       = $wpdb->users;

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$rows = $wpdb->get_results(
		"SELECT m.*, u.display_name, u.user_email, u.user_login
		 FROM {$memberships_table} AS m
		 LEFT JOIN {$users_table} AS u ON u.ID = m.user_id
		 ORDER BY m.created_at DESC, m.id DESC",
		ARRAY_A
	);

	$rows         = is_array( $rows ) ? $rows : array();
	$plan_choices = cherry_sports_admin_plan_choices();
	$wp_users     = get_users(
		array(
			'orderby' => 'display_name',
			'order'   => 'ASC',
			'number'  => 500,
		)
	);

	$export_url = wp_nonce_url(
		add_query_arg(
			array(
				'page'          => 'cherry-uyelikler',
				'cherry_export' => 'memberships',
			),
			admin_url( 'admin.php' )
		),
		'cherry_export_memberships',
		'_cherry_export_nonce'
	);
	?>
	<div class="wrap cherry-admin-wrap">
		<?php
		cherry_sports_admin_render_header(
			'Üyelikler & Üyeler',
			'Aktif ve pasif üyelikleri yönetin, kayıtlı kullanıcılara hızlıca QR kodlu plan atayın veya CSV dışa aktarın.',
			'cherry-uyelikler'
		);
		cherry_sports_admin_render_notice();
		?>

		<!-- Üst Araç Çubuğu: Üyeye Plan Ata + CSV -->
		<div class="cherry-toolbar-row">
			<details class="cherry-collapsible">
				<summary class="cherry-btn cherry-btn--primary">
					<span class="dashicons dashicons-id-alt" aria-hidden="true"></span>
					<span>+ Üyeye Plan Ata</span>
				</summary>
				<div class="cherry-collapsible__body">
					<form method="post" action="" class="cherry-manual-form">
						<?php wp_nonce_field( 'cherry_membership_assign', 'cherry_membership_assign_nonce' ); ?>
						<input type="hidden" name="cherry_admin_action" value="membership_assign_user">

						<div class="cherry-form-grid-3">
							<div class="cherry-form-field">
								<label for="ca-user">WordPress Kullanıcısı *</label>
								<select id="ca-user" name="assign_user_id" required>
									<option value="">— Kullanıcı Seçiniz —</option>
									<?php foreach ( $wp_users as $u ) : ?>
										<option value="<?php echo esc_attr( (string) $u->ID ); ?>">
											<?php echo esc_html( $u->display_name . ' (' . $u->user_email . ')' ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>

							<div class="cherry-form-field">
								<label for="ca-plan">Üyelik Planı *</label>
								<select id="ca-plan" name="assign_plan_key" required>
									<?php foreach ( $plan_choices as $key => $choice ) : ?>
										<option value="<?php echo esc_attr( $key ); ?>">
											<?php echo esc_html( $choice['name'] . ' — ' . cherry_sports_admin_format_money( (float) $choice['price'] ) . '/ay' ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>

							<div class="cherry-form-field">
								<label for="ca-months">Süre (Ay) *</label>
								<input type="number" id="ca-months" name="assign_months" min="1" max="36" value="1" required>
								<p class="description">12 ay seçilirse yıllık indirimli tutar ve 365 gün uygulanır.</p>
							</div>
						</div>

						<div class="cherry-manual-form__footer">
							<button type="submit" class="cherry-btn cherry-btn--primary">
								<span class="dashicons dashicons-yes-alt" aria-hidden="true"></span>
								<span>Planı Ata &amp; QR Kodu Oluştur</span>
							</button>
						</div>
					</form>
				</div>
			</details>

			<a class="cherry-btn cherry-btn--dark cherry-export-btn" href="<?php echo esc_url( $export_url ); ?>">
				<span class="dashicons dashicons-download" aria-hidden="true"></span>
				<span>Üyeleri CSV Dışa Aktar</span>
			</a>
		</div>

		<div class="cherry-card">
			<div class="cherry-card__head">
				<h2>Tüm Üyelik Kayıtları</h2>
				<span class="cherry-count-pill"><?php echo esc_html( sprintf( '%d üye kaydı', count( $rows ) ) ); ?></span>
			</div>

			<?php if ( empty( $rows ) ) : ?>
				<p class="cherry-empty-state">Henüz tanımlı üyelik kaydı bulunmamaktadır.</p>
			<?php else : ?>
				<div class="cherry-table-wrap">
					<table class="wp-list-table widefat fixed striped cherry-table">
						<thead>
							<tr>
								<th scope="col" class="cherry-col-code">Üye Kodu (QR)</th>
								<th scope="col">Üye Adı &amp; E-posta</th>
								<th scope="col">Plan</th>
								<th scope="col" class="cherry-col-price">Ücret (₺)</th>
								<th scope="col" class="cherry-col-date">Başlangıç / Bitiş</th>
								<th scope="col" class="cherry-col-status">Durum</th>
								<th scope="col" class="cherry-col-member-actions">İşlemler</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $rows as $row ) : ?>
								<?php
								$m_id        = (int) ( $row['id'] ?? 0 );
								$user_id     = (int) ( $row['user_id'] ?? 0 );
								$display     = trim( (string) ( $row['display_name'] ?? '' ) );
								$user_email  = (string) ( $row['user_email'] ?? '' );
								$member_code = (string) ( $row['member_code'] ?? '' );
								$plan_name   = (string) ( $row['plan_name'] ?? '' );
								$plan_price  = (float) ( $row['plan_price'] ?? 0.0 );
								$m_status    = (string) ( $row['status'] ?? 'pasif' );
								$is_active   = ( 'aktif' === $m_status );
								$current_key = cherry_sports_admin_detect_plan_key( $plan_name );
								?>
								<tr>
									<td class="cherry-col-code">
										<code class="cherry-qr-code"><?php echo esc_html( $member_code ); ?></code>
									</td>
									<td>
										<strong>
											<?php if ( $user_id > 0 && '' !== $display ) : ?>
												<a href="<?php echo esc_url( get_edit_user_link( $user_id ) ); ?>"><?php echo esc_html( $display ); ?></a>
											<?php else : ?>
												<?php echo esc_html( $user_id > 0 ? 'Kullanıcı #' . $user_id : 'Silinmiş Kullanıcı' ); ?>
											<?php endif; ?>
										</strong>
										<?php if ( '' !== $user_email ) : ?>
											<span class="cherry-subtext"><?php echo esc_html( $user_email ); ?></span>
										<?php endif; ?>
									</td>
									<td>
										<strong><?php echo esc_html( $plan_name ); ?></strong>
									</td>
									<td class="cherry-col-price">
										<strong><?php echo esc_html( cherry_sports_admin_format_money( $plan_price ) ); ?></strong>
									</td>
									<td class="cherry-col-date">
										<strong><?php echo esc_html( cherry_sports_format_date( (string) ( $row['start_date'] ?? '' ) ) ); ?></strong>
										<span class="cherry-subtext">Bitiş: <?php echo esc_html( cherry_sports_format_date( (string) ( $row['end_date'] ?? '' ) ) ); ?></span>
									</td>
									<td class="cherry-col-status">
										<?php echo cherry_sports_admin_status_badge( $m_status ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</td>
									<td class="cherry-col-member-actions">
										<div class="cherry-member-controls">
											<form method="post" action="" class="cherry-inline-plan-form">
												<?php wp_nonce_field( 'cherry_membership_action_' . $m_id, 'cherry_membership_nonce' ); ?>
												<input type="hidden" name="cherry_admin_action" value="membership_change_plan">
												<input type="hidden" name="membership_id" value="<?php echo esc_attr( (string) $m_id ); ?>">
												<label class="screen-reader-text" for="cherry-plan-<?php echo esc_attr( (string) $m_id ); ?>">Plan Seçin</label>
												<select id="cherry-plan-<?php echo esc_attr( (string) $m_id ); ?>" name="plan_key" class="cherry-inline-select">
													<?php foreach ( $plan_choices as $key => $choice ) : ?>
														<option value="<?php echo esc_attr( $key ); ?>"<?php selected( $current_key, $key ); ?>>
															<?php echo esc_html( $choice['name'] ); ?>
														</option>
													<?php endforeach; ?>
												</select>
												<button type="submit" class="cherry-action-btn cherry-action-btn--plan">Planı Kaydet</button>
											</form>

											<div class="cherry-action-group">
												<form method="post" action="">
													<?php wp_nonce_field( 'cherry_membership_action_' . $m_id, 'cherry_membership_nonce' ); ?>
													<input type="hidden" name="cherry_admin_action" value="membership_toggle">
													<input type="hidden" name="membership_id" value="<?php echo esc_attr( (string) $m_id ); ?>">
													<button type="submit" class="cherry-action-btn <?php echo $is_active ? 'cherry-action-btn--cancel' : 'cherry-action-btn--approve'; ?>">
														<?php echo esc_html( $is_active ? 'Pasif Yap' : 'Aktif Yap' ); ?>
													</button>
												</form>

												<form method="post" action="" onsubmit="return confirm('Bu üyelik kaydını kalıcı olarak silmek istediğinize emin misiniz?');">
													<?php wp_nonce_field( 'cherry_membership_action_' . $m_id, 'cherry_membership_nonce' ); ?>
													<input type="hidden" name="cherry_admin_action" value="membership_delete">
													<input type="hidden" name="membership_id" value="<?php echo esc_attr( (string) $m_id ); ?>">
													<button type="submit" class="cherry-action-btn cherry-action-btn--delete">Sil</button>
												</form>
											</div>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/* ==========================================================================
   10. NEW SUBMENU: ÜYELİK FİYATLARI (cherry-fiyatlar)
   ========================================================================== */

/**
 * SUBMENU 4: Üyelik Fiyatları & Plan Yönetimi.
 */
function cherry_sports_render_admin_pricing(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Bu sayfayı görüntüleme yetkiniz yok.', 'cherry-sports' ), 403 );
	}

	$plans = function_exists( 'cherry_sports_membership_plans' ) ? cherry_sports_membership_plans() : array();
	?>
	<div class="wrap cherry-admin-wrap">
		<?php
		cherry_sports_admin_render_header(
			'Üyelik Fiyatları',
			'Kiraz Başlangıç, Kiraz Pro ve Kiraz VIP planlarının aylık ücret, yıllık indirim, rozet ve özelliklerini canlı güncelleyin.',
			'cherry-fiyatlar'
		);
		cherry_sports_admin_render_notice();
		?>

		<form method="post" action="" class="cherry-pricing-form">
			<?php wp_nonce_field( 'cherry_save_plans', 'cherry_plans_nonce' ); ?>
			<input type="hidden" name="cherry_admin_action" value="save_plans">

			<div class="cherry-pricing-grid">
				<?php foreach ( array( 'baslangic', 'pro', 'vip' ) as $plan_key ) : ?>
					<?php
					if ( ! isset( $plans[ $plan_key ] ) ) {
						continue;
					}
					$plan         = $plans[ $plan_key ];
					$is_featured  = ! empty( $plan['featured'] );
					$discount_pct = (int) ( $plan['annual_discount'] ?? 20 );
					$features_txt = implode( "\n", is_array( $plan['features'] ?? null ) ? $plan['features'] : array() );
					?>
					<div class="cherry-card cherry-plan-editor<?php echo $is_featured ? ' cherry-plan-editor--featured' : ''; ?>">
						<div class="cherry-card__head">
							<div>
								<h2><?php echo esc_html( (string) $plan['name'] ); ?></h2>
								<span class="cherry-subtext">
									<?php
									echo esc_html(
										sprintf(
											'Yıllık Aylık: %s · Yıllık Toplam: %s',
											cherry_sports_admin_format_money( (float) $plan['annual_monthly'] ),
											cherry_sports_admin_format_money( (float) $plan['annual_total'] )
										)
									);
									?>
								</span>
							</div>
							<span class="cherry-badge cherry-badge--<?php echo $is_featured ? 'danger' : 'muted'; ?>">
								<?php echo esc_html( (string) $plan['badge'] ); ?>
							</span>
						</div>

						<div class="cherry-plan-editor__fields">
							<div class="cherry-form-grid-2">
								<div class="cherry-form-field">
									<label for="cp-price-<?php echo esc_attr( $plan_key ); ?>">Aylık Fiyat (₺)</label>
									<input
										type="number"
										id="cp-price-<?php echo esc_attr( $plan_key ); ?>"
										name="cherry_plans[<?php echo esc_attr( $plan_key ); ?>][monthly_price]"
										min="0"
										step="10"
										value="<?php echo esc_attr( (string) (float) $plan['monthly_price'] ); ?>"
										required
									>
								</div>
								<div class="cherry-form-field">
									<label for="cp-disc-<?php echo esc_attr( $plan_key ); ?>">Yıllık İndirim (%)</label>
									<input
										type="number"
										id="cp-disc-<?php echo esc_attr( $plan_key ); ?>"
										name="cherry_plans[<?php echo esc_attr( $plan_key ); ?>][annual_discount]"
										min="0"
										max="80"
										step="1"
										value="<?php echo esc_attr( (string) $discount_pct ); ?>"
										required
									>
								</div>
							</div>

							<div class="cherry-form-field">
								<label for="cp-badge-<?php echo esc_attr( $plan_key ); ?>">Öne Çıkan Rozet Metni</label>
								<input
									type="text"
									id="cp-badge-<?php echo esc_attr( $plan_key ); ?>"
									name="cherry_plans[<?php echo esc_attr( $plan_key ); ?>][badge]"
									value="<?php echo esc_attr( (string) $plan['badge'] ); ?>"
									placeholder="En Popüler"
								>
							</div>

							<div class="cherry-form-field">
								<label for="cp-feat-<?php echo esc_attr( $plan_key ); ?>">Plan Özellikleri (Her satıra bir özellik)</label>
								<textarea
									id="cp-feat-<?php echo esc_attr( $plan_key ); ?>"
									name="cherry_plans[<?php echo esc_attr( $plan_key ); ?>][features]"
									rows="7"
								><?php echo esc_textarea( $features_txt ); ?></textarea>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="cherry-card cherry-sticky-save">
				<div class="cherry-settings-footer cherry-settings-footer--flush">
					<button type="submit" class="cherry-btn cherry-btn--primary">
						<span class="dashicons dashicons-saved" aria-hidden="true"></span>
						<span>Fiyatları ve Planları Kaydet</span>
					</button>
					<a class="cherry-btn cherry-btn--cream" href="<?php echo esc_url( cherry_sports_page_url( 'uyelik-planlari' ) ); ?>" target="_blank" rel="noopener noreferrer">
						Üyelik Planları Sayfasını Gör
					</a>
				</div>
			</div>
		</form>
	</div>
	<?php
}

/* ==========================================================================
   11. NEW SUBMENU: GÖRÜNÜM & ÖZELLİKLER (cherry-gorunum)
   ========================================================================== */

/**
 * SUBMENU 5: Görünüm, Duyuru Bandı, Canlı Yoğunluk & Özellik Anahtarları.
 */
function cherry_sports_render_admin_appearance(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Bu sayfayı görüntüleme yetkiniz yok.', 'cherry-sports' ), 403 );
	}

	$app = cherry_sports_get_appearance();

	$zones = array(
		'occupancy_fitness'  => array( 'Fitness & Gym', (int) $app['occupancy_fitness'] ),
		'occupancy_havuz'    => array( 'Kapalı Yüzme Havuzu', (int) $app['occupancy_havuz'] ),
		'occupancy_reformer' => array( 'Kiraz Reformer Stüdyosu', (int) $app['occupancy_reformer'] ),
		'occupancy_kafe'     => array( 'Cherry Kafe', (int) $app['occupancy_kafe'] ),
	);

	$features = array(
		'feature_3d_map'       => array( '3D İnteraktif Tesis Haritası', 'Ana sayfadaki Three.js 2D→3D kampüs haritası ve rezervasyon çekmecesi.' ),
		'feature_cherry_rain'  => array( 'Tıklamada Kiraz Yağmuru Efekti', 'Sayfa tıklamalarında kiraz ve çiçek yaprağı parçacık fiziği.' ),
		'feature_voice_cmd'    => array( 'Sesli Komut Asistanı', 'Üst menüdeki Türkçe sesli komut butonu ve komut paleti.' ),
		'feature_calorie_calc' => array( 'Günlük Kalori & VKİ Hesaplayıcı', 'Ana sayfadaki Mifflin-St Jeor sağlık, VKİ ve su hesaplama aracı.' ),
		'feature_smoothie'     => array( 'Kiraz Kafe Smoothie Tasarlayıcı', 'Animasyonlu bardak ve makro hesaplayıcılı smoothie oluşturucu.' ),
		'feature_muscle_guide' => array( 'İnteraktif Kas Rehberi', 'Ön/arka anatomik kas haritası ve egzersiz öneri bölümü.' ),
	);
	?>
	<div class="wrap cherry-admin-wrap">
		<?php
		cherry_sports_admin_render_header(
			'Görünüm & Özellikler',
			'Üst duyuru bandını, ana sayfa hero metinlerini, canlı salon yoğunluğunu ve site özelliklerini tek merkezden yönetin.',
			'cherry-gorunum'
		);
		cherry_sports_admin_render_notice();
		?>

		<form method="post" action="" class="cherry-appearance-form">
			<?php wp_nonce_field( 'cherry_save_appearance', 'cherry_appearance_nonce' ); ?>
			<input type="hidden" name="cherry_admin_action" value="save_appearance">

			<!-- 1. Acil Duyuru Bandı -->
			<div class="cherry-admin-section">
				<div class="cherry-card">
					<div class="cherry-card__head">
						<h2>1. Acil Duyuru Bandı (Üst Şerit)</h2>
						<label class="cherry-switch">
							<input type="checkbox" name="announcement_enabled" value="1"<?php checked( ! empty( $app['announcement_enabled'] ) ); ?>>
							<span class="cherry-switch__slider" aria-hidden="true"></span>
							<span class="cherry-switch__label"><?php echo ! empty( $app['announcement_enabled'] ) ? 'Aktif' : 'Pasif'; ?></span>
						</label>
					</div>

					<div class="cherry-settings-grid">
						<div class="cherry-form-field cherry-form-field--full">
							<label for="ca-ann-text">Duyuru Metni</label>
							<input type="text" id="ca-ann-text" name="announcement_text" value="<?php echo esc_attr( (string) $app['announcement_text'] ); ?>" placeholder="Yeni üyelere ilk PT seansı ücretsiz!">
						</div>
						<div class="cherry-form-field">
							<label for="ca-ann-url">İsteğe Bağlı CTA Bağlantısı (URL)</label>
							<input type="text" id="ca-ann-url" name="announcement_url" value="<?php echo esc_attr( (string) $app['announcement_url'] ); ?>" placeholder="<?php echo esc_attr( cherry_sports_page_url( 'pt-egitmenler' ) ); ?>">
							<p class="description">Boş bırakılırsa sadece duyuru metni görünür.</p>
						</div>
						<div class="cherry-form-field">
							<label for="ca-ann-cta">CTA Buton Metni</label>
							<input type="text" id="ca-ann-cta" name="announcement_cta" value="<?php echo esc_attr( (string) $app['announcement_cta'] ); ?>" placeholder="Hemen Keşfet">
						</div>
					</div>
				</div>
			</div>

			<!-- 2. Hero Bölümü Metin Yönetimi -->
			<div class="cherry-admin-section">
				<div class="cherry-card">
					<div class="cherry-card__head">
						<h2>2. Hero Bölümü Metin Yönetimi</h2>
						<span class="cherry-count-pill">Ana Sayfa</span>
					</div>

					<div class="cherry-settings-grid">
						<div class="cherry-form-field cherry-form-field--full">
							<label for="ca-hero-title">Hero Ana Başlık</label>
							<input type="text" id="ca-hero-title" name="hero_title" value="<?php echo esc_attr( (string) $app['hero_title'] ); ?>" required>
						</div>
						<div class="cherry-form-field cherry-form-field--full">
							<label for="ca-hero-sub">Hero Alt Açıklama</label>
							<textarea id="ca-hero-sub" name="hero_subtitle" rows="3" required><?php echo esc_textarea( (string) $app['hero_subtitle'] ); ?></textarea>
						</div>
						<div class="cherry-form-field">
							<label for="ca-hero-cta">Ana Buton Metni</label>
							<input type="text" id="ca-hero-cta" name="hero_cta_text" value="<?php echo esc_attr( (string) $app['hero_cta_text'] ); ?>" required>
						</div>
					</div>
				</div>
			</div>

			<!-- 3. Canlı Salon Yoğunluğu Yönetimi -->
			<div class="cherry-admin-section">
				<div class="cherry-card">
					<div class="cherry-card__head">
						<h2>3. Canlı Salon Yoğunluğu Yönetimi</h2>
						<div class="cherry-mode-pills" role="radiogroup" aria-label="Salon yoğunluğu kontrol modu">
							<label class="cherry-mode-pill">
								<input type="radio" name="occupancy_mode" value="auto"<?php checked( 'auto', $app['occupancy_mode'] ); ?>>
								<span>Otomatik (Saat Bazlı)</span>
							</label>
							<label class="cherry-mode-pill">
								<input type="radio" name="occupancy_mode" value="manual"<?php checked( 'manual', $app['occupancy_mode'] ); ?>>
								<span>Manuel Kontrol</span>
							</label>
						</div>
					</div>

					<div class="cherry-occupancy-grid" data-cherry-occ-wrap>
						<?php foreach ( $zones as $field_key => $info ) : ?>
							<div class="cherry-slider-card" data-slider-group>
								<div class="cherry-slider-card__top">
									<label for="rng-<?php echo esc_attr( $field_key ); ?>"><?php echo esc_html( $info[0] ); ?></label>
									<strong class="cherry-slider-card__pct" data-slider-badge>%<?php echo esc_html( (string) $info[1] ); ?></strong>
								</div>
								<div class="cherry-slider-card__controls">
									<input
										type="range"
										id="rng-<?php echo esc_attr( $field_key ); ?>"
										min="0"
										max="100"
										value="<?php echo esc_attr( (string) $info[1] ); ?>"
										class="cherry-range-input"
										data-slider-range
									>
									<input
										type="number"
										name="<?php echo esc_attr( $field_key ); ?>"
										min="0"
										max="100"
										value="<?php echo esc_attr( (string) $info[1] ); ?>"
										class="cherry-range-num"
										aria-label="<?php echo esc_attr( $info[0] . ' yoğunluk yüzdesi' ); ?>"
										data-slider-num
									>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<!-- 4. İnteraktif Özellik Anahtarları -->
			<div class="cherry-admin-section">
				<div class="cherry-card">
					<div class="cherry-card__head">
						<h2>4. İnteraktif Özellik Anahtarları</h2>
						<span class="cherry-count-pill">Site Geneli Kontrol</span>
					</div>

					<div class="cherry-toggle-grid">
						<?php foreach ( $features as $f_key => $f_meta ) : ?>
							<label class="cherry-feature-tile">
								<div class="cherry-feature-tile__copy">
									<strong><?php echo esc_html( $f_meta[0] ); ?></strong>
									<span><?php echo esc_html( $f_meta[1] ); ?></span>
								</div>
								<span class="cherry-switch">
									<input type="checkbox" name="<?php echo esc_attr( $f_key ); ?>" value="1"<?php checked( ! empty( $app[ $f_key ] ) ); ?>>
									<span class="cherry-switch__slider" aria-hidden="true"></span>
								</span>
							</label>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<div class="cherry-card cherry-sticky-save">
				<div class="cherry-settings-footer cherry-settings-footer--flush">
					<button type="submit" class="cherry-btn cherry-btn--primary">
						<span class="dashicons dashicons-saved" aria-hidden="true"></span>
						<span>Görünüm ve Özellikleri Kaydet</span>
					</button>
					<a class="cherry-btn cherry-btn--cream" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer">Canlı Sitede Önizle</a>
				</div>
			</div>
		</form>
	</div>
	<script>
	(function () {
		document.querySelectorAll('[data-slider-group]').forEach(function (group) {
			var range = group.querySelector('[data-slider-range]');
			var num = group.querySelector('[data-slider-num]');
			var badge = group.querySelector('[data-slider-badge]');
			if (!range || !num) { return; }
			function sync(val) {
				var v = Math.max(0, Math.min(100, parseInt(val, 10) || 0));
				range.value = String(v);
				num.value = String(v);
				if (badge) { badge.textContent = '%' + v; }
			}
			range.addEventListener('input', function () { sync(range.value); });
			num.addEventListener('input', function () { sync(num.value); });
		});

		var annToggle = document.querySelector('input[name="announcement_enabled"]');
		if (annToggle) {
			var lbl = annToggle.parentElement ? annToggle.parentElement.querySelector('.cherry-switch__label') : null;
			annToggle.addEventListener('change', function () {
				if (lbl) { lbl.textContent = annToggle.checked ? 'Aktif' : 'Pasif'; }
			});
		}
	})();
	</script>
	<?php
}

/* ==========================================================================
   12. SUBMENU 6: TESİS AYARLARI (cherry-ayarlar)
   ========================================================================== */

/**
 * SUBMENU 6: Tesis Ayarları (Kulüp & Tema Seçenekleri).
 */
function cherry_sports_render_admin_settings(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Bu sayfayı görüntüleme yetkiniz yok.', 'cherry-sports' ), 403 );
	}

	$settings = cherry_sports_get_settings();
	?>
	<div class="wrap cherry-admin-wrap">
		<?php
		cherry_sports_admin_render_header(
			'Tesis Ayarları',
			'İletişim bilgileri, çalışma saatleri, üst kayan yazı ve canlı sayaç başlangıç değerini buradan güncelleyin.',
			'cherry-ayarlar'
		);
		cherry_sports_admin_render_notice();
		?>

		<div class="cherry-card cherry-settings-card">
			<div class="cherry-card__head">
				<h2>Kulüp &amp; Web Sitesi Ayarları</h2>
				<span class="cherry-count-pill">Canlı Senkronize</span>
			</div>

			<form method="post" action="" class="cherry-settings-form">
				<?php wp_nonce_field( 'cherry_save_settings', 'cherry_settings_nonce' ); ?>
				<input type="hidden" name="cherry_admin_action" value="save_settings">

				<div class="cherry-settings-grid">
					<div class="cherry-form-field">
						<label for="cherry_phone">Tesis Telefon</label>
						<input type="text" id="cherry_phone" name="cherry_phone" class="regular-text" value="<?php echo esc_attr( $settings['phone'] ); ?>" placeholder="+90 (216) 555 24 26" required>
						<p class="description">Site alt bölümünde (footer) tıklanabilir telefon bağlantısı olarak görünür.</p>
					</div>

					<div class="cherry-form-field">
						<label for="cherry_email">Tesis E-posta</label>
						<input type="email" id="cherry_email" name="cherry_email" class="regular-text" value="<?php echo esc_attr( $settings['email'] ); ?>" placeholder="merhaba@cherrysports.com.tr" required>
						<p class="description">Üye iletişim bağlantısında kullanılan resmi kulüp e-posta adresi.</p>
					</div>

					<div class="cherry-form-field cherry-form-field--full">
						<label for="cherry_address">Tesis Adresi</label>
						<textarea id="cherry_address" name="cherry_address" rows="2" class="large-text" required><?php echo esc_textarea( $settings['address'] ); ?></textarea>
						<p class="description">Alt bölümdeki iletişim adres satırında gösterilir.</p>
					</div>

					<div class="cherry-form-field cherry-form-field--full">
						<label for="cherry_working_hours">Çalışma Saatleri</label>
						<input type="text" id="cherry_working_hours" name="cherry_working_hours" class="large-text" value="<?php echo esc_attr( $settings['working_hours'] ); ?>" placeholder="Hafta İçi: 06:00 - 23:00 | Hafta Sonu: 08:00 - 22:00" required>
						<p class="description">Satırları <code>|</code> işareti ile ayırabilirsiniz (ör. <code>Hafta İçi: 06:00 - 23:00 | Hafta Sonu: 08:00 - 22:00</code>).</p>
					</div>

					<div class="cherry-form-field cherry-form-field--full">
						<label for="cherry_marquee_text">Üst Kayan Yazı (Marquee) Metni</label>
						<textarea id="cherry_marquee_text" name="cherry_marquee_text" rows="3" class="large-text" required><?php echo esc_textarea( $settings['marquee_text'] ); ?></textarea>
						<p class="description">Ana sayfadaki sonsuz kayan yazı şeridi metni. Öğeleri <code>|</code> karakteri ile ayırın.</p>
					</div>

					<div class="cherry-form-field">
						<label for="cherry_member_counter_start">Canlı Üye Sayacı Başlangıç Değeri</label>
						<input type="number" id="cherry_member_counter_start" name="cherry_member_counter_start" class="regular-text" min="1" step="1" value="<?php echo esc_attr( (string) $settings['member_counter_start'] ); ?>" required>
						<p class="description">Ana sayfadaki "Aktif Üye" animasyonlu sayacının hedef başlangıç sayısı.</p>
					</div>
				</div>

				<div class="cherry-settings-footer">
					<button type="submit" class="cherry-btn cherry-btn--primary">
						<span class="dashicons dashicons-saved" aria-hidden="true"></span>
						<span>Ayarları Kaydet</span>
					</button>
					<a class="cherry-btn cherry-btn--cream" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer">Canlı Sitede Kontrol Et</a>
				</div>
			</form>
		</div>
	</div>
	<?php
}

/* ==========================================================================
   13. CANLI QR TURNİKE GİRİŞ KONTROL SİSTEMİ (cherry-qr-kontrol)
   ========================================================================== */

/**
 * SUBMENU: QR Giriş Kontrol (Canlı Turnike Doğrulama + Gerçek Zamanlı Log).
 */
function cherry_sports_render_admin_qr_kontrol(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Bu sayfayı görüntüleme yetkiniz yok.', 'cherry-sports' ), 403 );
	}

	global $wpdb;
	$memberships_table = cherry_sports_table( 'memberships' );
	$today             = wp_date( 'Y-m-d' );

	// Demo testi için veritabanından 1 gerçek aktif üye çek.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$demo_active = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT member_code, plan_name FROM {$memberships_table} WHERE status = %s AND end_date >= %s ORDER BY id DESC LIMIT 1",
			'aktif',
			$today
		),
		ARRAY_A
	);

	// Aktif üye yoksa mevcut yöneticiye hızlı demo için bilgi göster veya ilk kaydı al.
	$demo_active_payload = '';
	$demo_active_code    = '';
	if ( is_array( $demo_active ) && ! empty( $demo_active['member_code'] ) ) {
		$demo_active_code    = (string) $demo_active['member_code'];
		$demo_active_payload = sprintf(
			'CHERRY-SPORTS|MEMBER:%s|PLAN:%s',
			$demo_active_code,
			(string) ( $demo_active['plan_name'] ?? 'Kiraz Pro' )
		);
	}

	$demo_invalid_payload = 'CHERRY-SPORTS|MEMBER:CHR-2026-PASIF99|PLAN:Suresi Dolmus';
	$recent_checkins      = function_exists( 'cherry_sports_get_recent_checkins' ) ? cherry_sports_get_recent_checkins( 15 ) : array();
	$qr_nonce             = wp_create_nonce( 'cherry_qr_turnstile' );
	$ajax_url             = admin_url( 'admin-ajax.php' );
	?>
	<div class="wrap cherry-admin-wrap">
		<?php
		cherry_sports_admin_render_header(
			'QR Giriş Kontrol (Canlı Turnike)',
			'Dijital üye QR kodlarını veya CHR-2026-XXXX üye kodlarını anlık veritabanı doğrulaması ile turnikeden geçirin.',
			'cherry-qr-kontrol'
		);
		cherry_sports_admin_render_notice();
		?>

		<div class="cherry-qr-grid">
			<!-- CANLI TURNİKE TARAYICI KUTUSU -->
			<div class="cherry-card cherry-qr-scanner">
				<div class="cherry-card__head">
					<h2>Canlı Turnike Tarayıcı</h2>
					<span class="cherry-count-pill">Gerçek Zamanlı DB Doğrulama</span>
				</div>

				<form id="cherry-turnstile-form" class="cherry-turnstile-form" autocomplete="off">
					<div class="cherry-form-field">
						<label for="cherry-qr-input">QR Veri Yükü veya Üye Kodu</label>
						<div class="cherry-qr-input-row">
							<input
								type="text"
								id="cherry-qr-input"
								name="qr_input"
								placeholder="Örn: CHR-2026-XXXX veya CHERRY-SPORTS|MEMBER:CHR-2026-XXXX|PLAN:..."
								autofocus
								required
							>
							<button type="submit" class="cherry-btn cherry-btn--primary" id="cherry-qr-submit">
								<span class="dashicons dashicons-yes-alt" aria-hidden="true"></span>
								<span>Turnikeden Geçir / Doğrula</span>
							</button>
						</div>
						<p class="description">Barkod/QR okuyucu cihazları doğrudan bu alana yazıp Enter göndererek anlık doğrulama yapabilir.</p>
					</div>
				</form>

				<div class="cherry-demo-btns" role="group" aria-label="Hızlı turnike demo simülasyonu">
					<span class="cherry-demo-btns__label">Hızlı Canlı Test:</span>
					<?php if ( '' !== $demo_active_payload ) : ?>
						<button type="button" class="cherry-btn cherry-btn--approve-soft cherry-btn--sm" data-qr-sim="<?php echo esc_attr( $demo_active_payload ); ?>">
							<span class="dashicons dashicons-id-alt" aria-hidden="true"></span>
							<span>Aktif Üye QR Simüle Et (<?php echo esc_html( $demo_active_code ); ?>)</span>
						</button>
					<?php else : ?>
						<a class="cherry-btn cherry-btn--cream cherry-btn--sm" href="<?php echo esc_url( admin_url( 'admin.php?page=cherry-uyelikler' ) ); ?>">
							Önce Aktif Üye Tanımla
						</a>
					<?php endif; ?>

					<button type="button" class="cherry-btn cherry-btn--danger-outline cherry-btn--sm" data-qr-sim="<?php echo esc_attr( $demo_invalid_payload ); ?>">
						<span class="dashicons dashicons-warning" aria-hidden="true"></span>
						<span>Geçersiz QR Simüle Et</span>
					</button>
				</div>

				<!-- ANLIK GÖRSEL & SESLİ TURNİKE GERİ BİLDİRİMİ -->
				<div id="cherry-gate-feedback" class="cherry-gate-banner is-idle" role="status" aria-live="assertive">
					<div class="cherry-gate-banner__icon" id="cherry-gate-icon" aria-hidden="true">
						<span class="dashicons dashicons-shield"></span>
					</div>
					<div class="cherry-gate-banner__body">
						<strong id="cherry-gate-headline">TURNİKE HAZIR — QR KOD BEKLENİYOR</strong>
						<p id="cherry-gate-reason">Doğrulama için bir üye QR kodu okutun veya yukarıdaki demo test butonlarından birine tıklayın.</p>
						<div id="cherry-gate-meta" class="cherry-gate-meta" hidden></div>
					</div>
				</div>
			</div>

			<!-- TURNİKE ÖZET BİLGİSİ -->
			<div class="cherry-card cherry-qr-guide">
				<div class="cherry-card__head">
					<h2>Doğrulama Kriterleri</h2>
				</div>
				<ul class="cherry-qr-checklist">
					<li><strong>1. Format Çözümleme:</strong> <code>CHERRY-SPORTS|MEMBER:CHR-...</code> ve ham <code>CHR-2026-XXXX</code> kodlarını otomatik tanır.</li>
					<li><strong>2. Aktiflik Kontrolü:</strong> <code>cherry_memberships</code> tablosunda <code>status = 'aktif'</code> doğrulanır.</li>
					<li><strong>3. Süre Kontrolü:</strong> Bitiş tarihinin bugünden ileri veya bugüne eşit olduğu denetlenir.</li>
					<li><strong>4. Canlı Log &amp; Üye Senkronu:</strong> Her deneme <code>cherry_checkins</code> tablosuna kaydedilir ve üyenin kendi panelinde anında görünür.</li>
				</ul>
			</div>
		</div>

		<!-- SON TURNİKE GİRİŞLERİ CANLI TABLOSU -->
		<div class="cherry-admin-section">
			<div class="cherry-card">
				<div class="cherry-card__head">
					<h2>Son Turnike Girişleri</h2>
					<span class="cherry-count-pill" id="cherry-checkins-count"><?php echo esc_html( sprintf( 'Son %d kayıt', count( $recent_checkins ) ) ); ?></span>
				</div>

				<div class="cherry-table-wrap">
					<table class="wp-list-table widefat fixed striped cherry-table" id="cherry-checkins-table">
						<thead>
							<tr>
								<th scope="col">Üye Adı</th>
								<th scope="col" class="cherry-col-code">Üye Kodu</th>
								<th scope="col">Plan</th>
								<th scope="col" class="cherry-col-status">Durum</th>
								<th scope="col" class="cherry-col-date">Tarih &amp; Saat</th>
							</tr>
						</thead>
						<tbody id="cherry-checkins-tbody">
							<?php if ( empty( $recent_checkins ) ) : ?>
								<tr id="cherry-checkins-empty">
									<td colspan="5" style="text-align:center;padding:24px;">Henüz turnike geçiş kaydı bulunmuyor. Yukarıdan ilk QR doğrulamasını test edin.</td>
								</tr>
							<?php else : ?>
								<?php foreach ( $recent_checkins as $ci ) : ?>
									<?php
									$raw_ts = (string) ( $ci['checked_in_at'] ?? '' );
									$fmt    = '' !== $raw_ts ? (string) mysql2date( 'd.m.Y H:i:s', $raw_ts ) : '—';
									?>
									<tr>
										<td><strong><?php echo esc_html( (string) ( $ci['member_name'] ?? '' ) ); ?></strong></td>
										<td class="cherry-col-code"><code class="cherry-qr-code"><?php echo esc_html( (string) ( $ci['member_code'] ?? '' ) ); ?></code></td>
										<td><?php echo esc_html( (string) ( $ci['plan_name'] ?? '' ) ); ?></td>
										<td class="cherry-col-status"><?php echo cherry_sports_admin_status_badge( (string) ( $ci['gate_status'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
										<td class="cherry-col-date"><?php echo esc_html( $fmt ); ?></td>
									</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<script>
	(function () {
		var form = document.getElementById('cherry-turnstile-form');
		var input = document.getElementById('cherry-qr-input');
		var submitBtn = document.getElementById('cherry-qr-submit');
		var banner = document.getElementById('cherry-gate-feedback');
		var iconBox = document.getElementById('cherry-gate-icon');
		var headline = document.getElementById('cherry-gate-headline');
		var reason = document.getElementById('cherry-gate-reason');
		var metaBox = document.getElementById('cherry-gate-meta');
		var tbody = document.getElementById('cherry-checkins-tbody');
		var countPill = document.getElementById('cherry-checkins-count');
		var ajaxUrl = <?php echo wp_json_encode( $ajax_url ); ?>;
		var nonce = <?php echo wp_json_encode( $qr_nonce ); ?>;

		function playGateSound(approved) {
			try {
				var AudioCtx = window.AudioContext || window.webkitAudioContext;
				if (!AudioCtx) { return; }
				var ctx = new AudioCtx();
				var now = ctx.currentTime;

				if (approved) {
					[880, 1318.5].forEach(function (freq, idx) {
						var osc = ctx.createOscillator();
						var gain = ctx.createGain();
						osc.type = 'sine';
						osc.frequency.setValueAtTime(freq, now + idx * 0.11);
						gain.gain.setValueAtTime(0.001, now + idx * 0.11);
						gain.gain.exponentialRampToValueAtTime(0.14, now + idx * 0.11 + 0.02);
						gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.11 + 0.24);
						osc.connect(gain);
						gain.connect(ctx.destination);
						osc.start(now + idx * 0.11);
						osc.stop(now + idx * 0.11 + 0.26);
					});
				} else {
					[190, 145].forEach(function (freq, idx) {
						var osc = ctx.createOscillator();
						var gain = ctx.createGain();
						osc.type = 'sawtooth';
						osc.frequency.setValueAtTime(freq, now + idx * 0.16);
						gain.gain.setValueAtTime(0.001, now + idx * 0.16);
						gain.gain.exponentialRampToValueAtTime(0.12, now + idx * 0.16 + 0.02);
						gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.16 + 0.15);
						osc.connect(gain);
						gain.connect(ctx.destination);
						osc.start(now + idx * 0.16);
						osc.stop(now + idx * 0.16 + 0.17);
					});
				}
			} catch (e) {
				// Ses engellendi.
			}
		}

		function prependLogRow(d) {
			if (!tbody) { return; }
			var emptyRow = document.getElementById('cherry-checkins-empty');
			if (emptyRow) { emptyRow.remove(); }

			var tr = document.createElement('tr');
			tr.className = 'cherry-row-flash';

			var tdName = document.createElement('td');
			var strongName = document.createElement('strong');
			strongName.textContent = d.member_name || '';
			tdName.appendChild(strongName);

			var tdCode = document.createElement('td');
			tdCode.className = 'cherry-col-code';
			var codeEl = document.createElement('code');
			codeEl.className = 'cherry-qr-code';
			codeEl.textContent = d.member_code || '';
			tdCode.appendChild(codeEl);

			var tdPlan = document.createElement('td');
			tdPlan.textContent = d.plan_name || '';

			var tdStatus = document.createElement('td');
			tdStatus.className = 'cherry-col-status';
			var badge = document.createElement('span');
			badge.className = 'cherry-badge ' + (d.approved ? 'cherry-badge--success' : 'cherry-badge--danger');
			badge.textContent = d.status_label || (d.approved ? 'Onaylandı' : 'Reddedildi');
			tdStatus.appendChild(badge);

			var tdTime = document.createElement('td');
			tdTime.className = 'cherry-col-date';
			tdTime.textContent = d.checked_in_at || '';

			tr.appendChild(tdName);
			tr.appendChild(tdCode);
			tr.appendChild(tdPlan);
			tr.appendChild(tdStatus);
			tr.appendChild(tdTime);

			tbody.insertBefore(tr, tbody.firstChild);

			while (tbody.children.length > 15) {
				tbody.removeChild(tbody.lastChild);
			}
			if (countPill) {
				countPill.textContent = 'Son ' + tbody.children.length + ' kayıt';
			}
		}

		function verifyCode(val) {
			var trimmed = (val || '').trim();
			if (!trimmed) { return; }

			if (submitBtn) { submitBtn.disabled = true; }

			var body = new FormData();
			body.append('action', 'cherry_verify_qr_checkin');
			body.append('nonce', nonce);
			body.append('qr_input', trimmed);

			fetch(ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: body
			})
				.then(function (r) { return r.json(); })
				.then(function (res) {
					if (!res || !res.success || !res.data) {
						var errMsg = (res && res.data && res.data.message) ? res.data.message : 'Doğrulama başarısız oldu.';
						banner.className = 'cherry-gate-banner is-denied';
						headline.textContent = 'DOĞRULAMA HATASI';
						reason.textContent = errMsg;
						metaBox.hidden = true;
						playGateSound(false);
						return;
					}

					var d = res.data;
					banner.className = 'cherry-gate-banner ' + (d.approved ? 'is-approved' : 'is-denied');
					// Animasyonu yeniden tetikle.
					void banner.offsetWidth;
					banner.classList.add('is-animating');

					if (iconBox) {
						iconBox.innerHTML = d.approved
							? '<span class="dashicons dashicons-yes-alt"></span>'
							: '<span class="dashicons dashicons-dismiss"></span>';
					}
					headline.textContent = d.headline;
					reason.textContent = d.reason;

					metaBox.innerHTML = '';
					[
						['Üye', d.member_name],
						['Kod', d.member_code],
						['Plan', d.plan_name],
						['Kalan Gün', d.approved ? (d.remaining_days + ' Gün') : '0 Gün'],
						['Saat', d.checked_in_at]
					].forEach(function (pair) {
						var pill = document.createElement('span');
						pill.className = 'cherry-gate-pill';
						var b = document.createElement('strong');
						b.textContent = pair[0] + ': ';
						pill.appendChild(b);
						pill.appendChild(document.createTextNode(String(pair[1] || '')));
						metaBox.appendChild(pill);
					});
					metaBox.hidden = false;

					playGateSound(Boolean(d.approved));
					prependLogRow(d);
				})
				.catch(function () {
					banner.className = 'cherry-gate-banner is-denied';
					headline.textContent = 'BAĞLANTI HATASI';
					reason.textContent = 'Sunucuyla iletişim kurulamadı. Lütfen tekrar deneyin.';
					metaBox.hidden = true;
					playGateSound(false);
				})
				.finally(function () {
					if (submitBtn) { submitBtn.disabled = false; }
					if (input) {
						input.focus();
						input.select();
					}
				});
		}

		if (form) {
			form.addEventListener('submit', function (e) {
				e.preventDefault();
				verifyCode(input ? input.value : '');
			});
		}

		document.querySelectorAll('[data-qr-sim]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var payload = btn.getAttribute('data-qr-sim') || '';
				if (input) { input.value = payload; }
				verifyCode(payload);
			});
		});
	})();
	</script>
	<?php
}

/* ==========================================================================
   14. ÜYE DEĞERLENDİRMELERİ MODERASYONU (cherry-degerlendirmeler)
   ========================================================================== */

/**
 * SUBMENU: Değerlendirmeler Moderasyon Sayfası.
 */
function cherry_sports_render_admin_reviews(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Bu sayfayı görüntüleme yetkiniz yok.', 'cherry-sports' ), 403 );
	}

	$rows = function_exists( 'cherry_sports_get_all_reviews' ) ? cherry_sports_get_all_reviews( 150 ) : array();
	?>
	<div class="wrap cherry-admin-wrap">
		<?php
		cherry_sports_admin_render_header(
			'Üye Değerlendirmeleri',
			'Antrenörler ve salonlar için gönderilen yıldızlı puanları ve üye yorumlarını yönetin.',
			'cherry-degerlendirmeler'
		);
		cherry_sports_admin_render_notice();
		?>

		<div class="cherry-card">
			<div class="cherry-card__head">
				<h2>Tüm Değerlendirmeler</h2>
				<span class="cherry-count-pill"><?php echo esc_html( sprintf( '%d Değerlendirme', count( $rows ) ) ); ?></span>
			</div>

			<?php if ( empty( $rows ) ) : ?>
				<p class="cherry-empty-state">Henüz kayıtlı bir üye değerlendirmesi bulunmamaktadır.</p>
			<?php else : ?>
				<div class="cherry-table-wrap">
					<table class="wp-list-table widefat fixed striped cherry-table">
						<thead>
							<tr>
								<th scope="col" class="cherry-col-date">Yazar</th>
								<th scope="col">Hedef (Tür &amp; Başlık)</th>
								<th scope="col" class="cherry-col-type">Puan</th>
								<th scope="col">Yorum</th>
								<th scope="col" class="cherry-col-date">Tarih</th>
								<th scope="col" class="cherry-col-id">İşlem</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $rows as $rev ) : ?>
								<?php
								$r_id     = (int) ( $rev['id'] ?? 0 );
								$r_type   = (string) ( $rev['target_type'] ?? '' );
								$r_tid    = (int) ( $rev['target_id'] ?? 0 );
								$r_title  = $r_tid > 0 ? get_the_title( $r_tid ) : '—';
								$r_url    = $r_tid > 0 ? get_permalink( $r_tid ) : '';
								$r_rating = max( 1, min( 5, (int) ( $rev['rating'] ?? 5 ) ) );
								$r_raw_dt = (string) ( $rev['created_at'] ?? '' );
								$r_fmt_dt = '' !== $r_raw_dt ? (string) mysql2date( 'd.m.Y H:i', $r_raw_dt ) : '—';
								?>
								<tr>
									<td class="cherry-col-date">
										<strong><?php echo esc_html( (string) ( $rev['author_name'] ?? 'Üye' ) ); ?></strong>
										<span class="cherry-subtext"><?php echo (int) ( $rev['user_id'] ?? 0 ) > 0 ? 'Kayıtlı Üye' : 'Doğrulanmış Üye'; ?></span>
									</td>
									<td>
										<span class="cherry-type-pill"><?php echo esc_html( 'egitmen' === $r_type ? 'Antrenör' : 'Salon' ); ?></span>
										<strong style="display:block;margin-top:4px;">
											<?php if ( '' !== $r_url ) : ?>
												<a href="<?php echo esc_url( $r_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $r_title ); ?></a>
											<?php else : ?>
												<?php echo esc_html( $r_title ); ?>
											<?php endif; ?>
										</strong>
									</td>
									<td class="cherry-col-type">
										<span style="color:#ea3323;font-size:15px;letter-spacing:1px;" aria-label="<?php echo esc_attr( $r_rating . ' / 5 yıldız' ); ?>">
											<?php echo esc_html( str_repeat( '★', $r_rating ) . str_repeat( '☆', 5 - $r_rating ) ); ?>
										</span>
										<span class="cherry-subtext"><?php echo esc_html( $r_rating . ' / 5' ); ?></span>
									</td>
									<td><?php echo esc_html( (string) ( $rev['comment'] ?? '' ) ); ?></td>
									<td class="cherry-col-date"><?php echo esc_html( $r_fmt_dt ); ?></td>
									<td class="cherry-col-id">
										<form method="post" action="" onsubmit="return confirm('Bu değerlendirmeyi kalıcı olarak silmek istediğinize emin misiniz?');">
											<?php wp_nonce_field( 'cherry_review_delete_' . $r_id, 'cherry_review_nonce' ); ?>
											<input type="hidden" name="cherry_admin_action" value="review_delete">
											<input type="hidden" name="review_id" value="<?php echo esc_attr( (string) $r_id ); ?>">
											<button type="submit" class="cherry-action-btn cherry-action-btn--delete">Sil</button>
										</form>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
