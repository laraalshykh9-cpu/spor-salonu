<?php
/**
 * AJAX Rezervasyon ve Üyelik İşleyicileri.
 *
 * @package CherrySports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tüm işlemsel AJAX uçları için katı oturum doğrulaması.
 */
function cherry_sports_require_ajax_auth(): void {
	if ( ! is_user_logged_in() ) {
		wp_send_json_error(
			array(
				'code'         => 'auth_required',
				'message'      => 'Bu işlemi yapabilmek için giriş yapmanız gerekmektedir.',
				'login_url'    => cherry_sports_page_url( 'giris-yap' ),
				'register_url' => cherry_sports_page_url( 'kayit-ol' ),
			),
			401
		);
	}
}

/**
 * Giriş yapmamış (nopriv) işlemsel AJAX çağrılarına doğrudan 401 JSON yanıtı döndür.
 */
function cherry_sports_ajax_auth_required(): void {
	wp_send_json_error(
		array(
			'code'         => 'auth_required',
			'message'      => 'Bu işlemi yapabilmek için giriş yapmanız gerekmektedir.',
			'login_url'    => cherry_sports_page_url( 'giris-yap' ),
			'register_url' => cherry_sports_page_url( 'kayit-ol' ),
		),
		401
	);
}

/**
 * Üyelik planları kataloğu (tek kaynak — şablon ve AJAX ortak kullanır).
 *
 * @return array<string,array<string,mixed>>
 */
function cherry_sports_membership_plans(): array {
	$defaults = array(
		'baslangic' => array(
			'key'             => 'baslangic',
			'name'            => 'Kiraz Başlangıç',
			'badge'           => 'Esnek Başlangıç',
			'tagline'         => 'Düzenli spor alışkanlığı kazanmak isteyenler için temel tesis erişimi.',
			'monthly_price'   => 1850.0,
			'annual_discount' => 20,
			'annual_monthly'  => 1480.0,
			'annual_total'    => 17760.0,
			'featured'        => false,
			'features'        => array(
				'Ana Fitness & Ağırlık Salonu sınırsız giriş',
				'Haftada 2 grup dersi (Yoga veya HIIT)',
				'Ücretsiz başlangıç vücut analizi',
				'Soyunma odası, şifreli dolap & duş',
				'Dijital üyelik kartı ve QR giriş',
			),
		),
		'pro'       => array(
			'key'             => 'pro',
			'name'            => 'Kiraz Pro',
			'badge'           => 'En Popüler',
			'tagline'         => 'Tüm grup dersleri, reformer ayrıcalığı ve aylık PT desteği tek planda.',
			'monthly_price'   => 2950.0,
			'annual_discount' => 20,
			'annual_monthly'  => 2360.0,
			'annual_total'    => 28320.0,
			'featured'        => true,
			'features'        => array(
				'Tüm tesis alanlarına 7 gün sınırsız erişim',
				'Sınırsız grup dersleri (Reformer, Yoga, HIIT)',
				'Ayda 2 ücretsiz birebir PT seansı',
				'Aylık vücut kompozisyonu & postür raporu',
				'Ücretsiz kapalı otopark & Kiraz Kafe %15 indirim',
				'Üyelik dondurma hakkı (yılda 30 gün)',
			),
		),
		'vip'       => array(
			'key'             => 'vip',
			'name'            => 'Kiraz VIP',
			'badge'           => 'Sınırsız Ayrıcalık',
			'tagline'         => 'Kişisel antrenör, öncelikli salon kiralama ve tam kapsamlı wellness deneyimi.',
			'monthly_price'   => 4850.0,
			'annual_discount' => 20,
			'annual_monthly'  => 3880.0,
			'annual_total'    => 46560.0,
			'featured'        => false,
			'features'        => array(
				'Tüm Kiraz Pro ayrıcalıklarına tam erişim',
				'Ayda 6 birebir kişisel antrenör (PT) seansı',
				'Ayda 2 saat ücretsiz özel salon kiralama',
				'Kişisel beslenme danışmanlığı ve aylık takip',
				'Özel havlu, bakım seti ve vale otopark hizmeti',
				'Ayda 2 misafir giriş kartı & Kiraz Kafe %25 indirim',
			),
		),
	);

	$saved = get_option( 'cherry_sports_plans', array() );
	if ( ! is_array( $saved ) || empty( $saved ) ) {
		return $defaults;
	}

	foreach ( $defaults as $key => $plan ) {
		if ( ! isset( $saved[ $key ] ) || ! is_array( $saved[ $key ] ) ) {
			continue;
		}

		$ov      = $saved[ $key ];
		$monthly = isset( $ov['monthly_price'] ) && is_numeric( $ov['monthly_price'] ) && (float) $ov['monthly_price'] > 0
			? round( (float) $ov['monthly_price'], 2 )
			: (float) $plan['monthly_price'];

		$discount = isset( $ov['annual_discount'] ) && is_numeric( $ov['annual_discount'] )
			? max( 0, min( 80, (int) $ov['annual_discount'] ) )
			: (int) $plan['annual_discount'];

		$annual_monthly = round( $monthly * ( 100 - $discount ) / 100, 0 );
		$annual_total   = round( $annual_monthly * 12, 2 );

		$badge = isset( $ov['badge'] ) && is_string( $ov['badge'] ) && '' !== trim( $ov['badge'] )
			? trim( $ov['badge'] )
			: (string) $plan['badge'];

		$features = isset( $ov['features'] ) && is_array( $ov['features'] ) && ! empty( $ov['features'] )
			? array_values( array_filter( array_map( 'strval', $ov['features'] ), static fn( string $v ): bool => '' !== trim( $v ) ) )
			: $plan['features'];

		$defaults[ $key ]['monthly_price']   = $monthly;
		$defaults[ $key ]['annual_discount'] = $discount;
		$defaults[ $key ]['annual_monthly']  = $annual_monthly;
		$defaults[ $key ]['annual_total']    = $annual_total;
		$defaults[ $key ]['badge']           = $badge;
		$defaults[ $key ]['features']        = ! empty( $features ) ? $features : $plan['features'];
	}

	return $defaults;
}

/**
 * AJAX: Online PT ve Salon Kiralama Rezervasyonu (Üye girişi zorunlu).
 */
function cherry_sports_ajax_submit_booking(): void {
	cherry_sports_require_ajax_auth();
	check_ajax_referer( 'cherry_sports_ajax', 'nonce' );

	$customer_name  = isset( $_POST['customer_name'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_name'] ) ) : '';
	$customer_email = isset( $_POST['customer_email'] ) ? sanitize_email( wp_unslash( $_POST['customer_email'] ) ) : '';
	$customer_phone = isset( $_POST['customer_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_phone'] ) ) : '';
	$booking_type   = isset( $_POST['booking_type'] ) ? sanitize_key( wp_unslash( $_POST['booking_type'] ) ) : '';
	$target_id      = isset( $_POST['target_id'] ) ? absint( wp_unslash( $_POST['target_id'] ) ) : 0;
	$trainer_id     = isset( $_POST['trainer_id'] ) ? absint( wp_unslash( $_POST['trainer_id'] ) ) : 0;
	$booking_date   = isset( $_POST['booking_date'] ) ? sanitize_text_field( wp_unslash( $_POST['booking_date'] ) ) : '';
	$booking_time   = isset( $_POST['booking_time'] ) ? sanitize_text_field( wp_unslash( $_POST['booking_time'] ) ) : '';
	$notes          = isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '';
	$duration       = isset( $_POST['duration_hours'] ) ? max( 1, min( 4, absint( wp_unslash( $_POST['duration_hours'] ) ) ) ) : 1;

	$allowed_types = array( 'pt_bireysel', 'pt_grupsal', 'salon_kiralama' );
	if ( ! in_array( $booking_type, $allowed_types, true ) ) {
		wp_send_json_error( array( 'message' => 'Geçersiz rezervasyon türü seçildi.' ), 400 );
	}

	if ( '' === $customer_name || mb_strlen( $customer_name, 'UTF-8' ) < 2 ) {
		wp_send_json_error( array( 'message' => 'Lütfen adınızı ve soyadınızı girin.' ), 400 );
	}

	if ( ! is_email( $customer_email ) ) {
		wp_send_json_error( array( 'message' => 'Lütfen geçerli bir e-posta adresi girin.' ), 400 );
	}

	$digits = (string) preg_replace( '/\D+/', '', $customer_phone );
	if ( strlen( $digits ) < 10 || strlen( $digits ) > 13 ) {
		wp_send_json_error( array( 'message' => 'Lütfen geçerli bir telefon numarası girin (ör. 0532 123 45 67).' ), 400 );
	}

	if ( $target_id <= 0 ) {
		wp_send_json_error( array( 'message' => 'Lütfen rezervasyon yapılacak paket, antrenör veya salonu seçin.' ), 400 );
	}

	$target_post = get_post( $target_id );
	if ( ! $target_post instanceof WP_Post || 'publish' !== $target_post->post_status ) {
		wp_send_json_error( array( 'message' => 'Seçilen hizmet bulunamadı. Lütfen sayfayı yenileyip tekrar deneyin.' ), 404 );
	}

	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $booking_date ) ) {
		wp_send_json_error( array( 'message' => 'Lütfen geçerli bir randevu tarihi seçin.' ), 400 );
	}

	$today = wp_date( 'Y-m-d' );
	if ( $booking_date < $today ) {
		wp_send_json_error( array( 'message' => 'Geçmiş bir tarih için rezervasyon oluşturulamaz.' ), 400 );
	}

	if ( ! preg_match( '/^\d{2}:\d{2}$/', $booking_time ) ) {
		wp_send_json_error( array( 'message' => 'Lütfen uygun bir saat dilimi seçin.' ), 400 );
	}

	if ( $trainer_id > 0 ) {
		$trainer_post = get_post( $trainer_id );
		if ( ! $trainer_post instanceof WP_Post || 'egitmen' !== $trainer_post->post_type ) {
			$trainer_id = 0;
		}
	}

	if ( 'salon_kiralama' === $booking_type && $duration > 1 ) {
		$hourly_rate = (float) get_post_meta( $target_id, '_salon_saatlik_ucret', true );
		$total_fee   = $hourly_rate * $duration;
		$summary     = sprintf( 'Süre: %d saat · Tahmini Tutar: %s', $duration, cherry_sports_format_tl( $total_fee ) );
		$notes       = '' !== $notes ? $summary . "\n" . $notes : $summary;
	}

	global $wpdb;
	$table = cherry_sports_table( 'bookings' );

	// Aynı hedef, tarih ve saat çakışma kontrolü.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$conflict = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(*) FROM {$table} WHERE target_id = %d AND booking_date = %s AND booking_time = %s AND status != %s",
			$target_id,
			$booking_date,
			$booking_time,
			'iptal'
		)
	);

	if ( $conflict > 0 ) {
		wp_send_json_error(
			array(
				'message' => 'Seçtiğiniz tarih ve saatte bu hizmet için başka bir rezervasyon bulunmaktadır. Lütfen farklı bir saat dilimi seçin.',
			),
			409
		);
	}

	// Antrenör bazlı çakışma kontrolü.
	if ( $trainer_id > 0 ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$trainer_conflict = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$table} WHERE trainer_id = %d AND booking_date = %s AND booking_time = %s AND status != %s",
				$trainer_id,
				$booking_date,
				$booking_time,
				'iptal'
			)
		);

		if ( $trainer_conflict > 0 ) {
			wp_send_json_error(
				array(
					'message' => 'Seçtiğiniz antrenör bu tarih ve saatte doludur. Lütfen başka bir saat veya antrenör seçin.',
				),
				409
			);
		}
	}

	$inserted = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$table,
		array(
			'user_id'        => get_current_user_id(),
			'customer_name'  => $customer_name,
			'customer_email' => $customer_email,
			'customer_phone' => $customer_phone,
			'booking_type'   => $booking_type,
			'target_id'      => $target_id,
			'trainer_id'     => $trainer_id,
			'booking_date'   => $booking_date,
			'booking_time'   => $booking_time,
			'notes'          => $notes,
			'status'         => 'onaylandi',
			'created_at'     => current_time( 'mysql' ),
		),
		array( '%d', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s' )
	);

	if ( ! $inserted ) {
		wp_send_json_error(
			array(
				'message' => 'Rezervasyon kaydedilirken beklenmeyen bir hata oluştu. Lütfen tekrar deneyin.',
			),
			500
		);
	}

	$booking_id = (int) $wpdb->insert_id;
	$reference  = sprintf( 'CHR-RZV-%04d', $booking_id );
	$target_lbl = get_the_title( $target_id );

	wp_send_json_success(
		array(
			'booking_id' => $booking_id,
			'reference'  => $reference,
			'message'    => sprintf(
				'Rezervasyonunuz onaylandı! Referans Kodunuz: %1$s — %2$s (%3$s, %4$s).',
				$reference,
				$target_lbl,
				cherry_sports_format_date( $booking_date ),
				$booking_time
			),
		)
	);
}
add_action( 'wp_ajax_cherry_submit_booking', 'cherry_sports_ajax_submit_booking' );
add_action( 'wp_ajax_nopriv_cherry_submit_booking', 'cherry_sports_ajax_auth_required' );

/**
 * AJAX: Üyelik Planı Seçimi ve Aktivasyonu (Üye girişi zorunlu).
 */
function cherry_sports_ajax_select_membership(): void {
	cherry_sports_require_ajax_auth();
	check_ajax_referer( 'cherry_sports_ajax', 'nonce' );

	$plan_key = isset( $_POST['plan_key'] ) ? sanitize_key( wp_unslash( $_POST['plan_key'] ) ) : '';
	$billing  = isset( $_POST['billing_cycle'] ) ? sanitize_key( wp_unslash( $_POST['billing_cycle'] ) ) : 'aylik';

	$plans = cherry_sports_membership_plans();
	if ( ! isset( $plans[ $plan_key ] ) ) {
		wp_send_json_error( array( 'message' => 'Seçilen üyelik planı bulunamadı.' ), 400 );
	}

	$plan       = $plans[ $plan_key ];
	$is_annual  = ( 'yillik' === $billing );
	$plan_name  = $plan['name'] . ( $is_annual ? ' (Yıllık)' : ' (Aylık)' );
	$plan_price = $is_annual ? (float) $plan['annual_total'] : (float) $plan['monthly_price'];
	$days       = $is_annual ? 365 : 30;
	$user_id    = get_current_user_id();

	global $wpdb;
	$table    = cherry_sports_table( 'memberships' );
	$existing = cherry_sports_get_active_membership( $user_id );
	$start    = wp_date( 'Y-m-d' );
	$end      = wp_date( 'Y-m-d', time() + ( $days * DAY_IN_SECONDS ) );

	if ( $existing ) {
		$updated = $wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$table,
			array(
				'plan_name'  => $plan_name,
				'plan_price' => round( $plan_price, 2 ),
				'start_date' => $start,
				'end_date'   => $end,
				'status'     => 'aktif',
			),
			array( 'id' => (int) $existing['id'] ),
			array( '%s', '%f', '%s', '%s', '%s' ),
			array( '%d' )
		);

		if ( false === $updated ) {
			wp_send_json_error( array( 'message' => 'Üyelik planınız güncellenirken bir sorun oluştu.' ), 500 );
		}
		$member_code = $existing['member_code'];
	} else {
		$created = cherry_sports_create_membership( $user_id, $plan_name, $plan_price, $days );
		if ( ! $created ) {
			wp_send_json_error( array( 'message' => 'Üyelik kaydınız oluşturulurken bir sorun oluştu.' ), 500 );
		}
		$active      = cherry_sports_get_active_membership( $user_id );
		$member_code = $active ? $active['member_code'] : '';
	}

	wp_send_json_success(
		array(
			'message'      => sprintf( '%s üyeliğiniz başarıyla aktifleştirildi! Üye panelinize yönlendiriliyorsunuz…', $plan_name ),
			'plan_name'    => $plan_name,
			'member_code'  => $member_code,
			'redirect_url' => cherry_sports_page_url( 'uye-paneli' ),
		)
	);
}
add_action( 'wp_ajax_cherry_select_membership', 'cherry_sports_ajax_select_membership' );
add_action( 'wp_ajax_nopriv_cherry_select_membership', 'cherry_sports_ajax_auth_required' );

/**
 * AJAX: Üyenin Rezervasyon İptal İşlemi.
 */
function cherry_sports_ajax_cancel_booking(): void {
	cherry_sports_require_ajax_auth();
	check_ajax_referer( 'cherry_sports_ajax', 'nonce' );

	$booking_id = isset( $_POST['booking_id'] ) ? absint( wp_unslash( $_POST['booking_id'] ) ) : 0;
	if ( $booking_id <= 0 ) {
		wp_send_json_error( array( 'message' => 'Geçersiz rezervasyon kaydı.' ), 400 );
	}

	global $wpdb;
	$table = cherry_sports_table( 'bookings' );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$booking = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d LIMIT 1", $booking_id ), ARRAY_A );
	if ( ! is_array( $booking ) ) {
		wp_send_json_error( array( 'message' => 'Rezervasyon bulunamadı.' ), 404 );
	}

	$user     = wp_get_current_user();
	$is_owner = ( (int) $booking['user_id'] === (int) $user->ID )
		|| ( strtolower( (string) $booking['customer_email'] ) === strtolower( (string) $user->user_email ) )
		|| current_user_can( 'manage_options' );

	if ( ! $is_owner ) {
		wp_send_json_error( array( 'message' => 'Bu rezervasyonu iptal etme yetkiniz bulunmuyor.' ), 403 );
	}

	if ( 'iptal' === $booking['status'] ) {
		wp_send_json_error( array( 'message' => 'Bu rezervasyon zaten iptal edilmiş.' ), 400 );
	}

	$updated = $wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$table,
		array( 'status' => 'iptal' ),
		array( 'id' => $booking_id ),
		array( '%s' ),
		array( '%d' )
	);

	if ( false === $updated ) {
		wp_send_json_error( array( 'message' => 'Rezervasyon iptal edilirken bir hata oluştu.' ), 500 );
	}

	wp_send_json_success(
		array(
			'booking_id'   => $booking_id,
			'status'       => 'iptal',
			'status_label' => cherry_sports_status_label( 'iptal' ),
			'message'      => 'Rezervasyonunuz başarıyla iptal edildi.',
		)
	);
}
add_action( 'wp_ajax_cherry_cancel_booking', 'cherry_sports_ajax_cancel_booking' );
add_action( 'wp_ajax_nopriv_cherry_cancel_booking', 'cherry_sports_ajax_auth_required' );

/**
 * Giriş yapmış üyenin yaklaşan onaylı rezervasyonlarını JS hatırlatıcısı için hazırla.
 *
 * @param int $user_id Kullanıcı ID.
 * @return array<int,array<string,mixed>>
 */
function cherry_sports_get_upcoming_bookings_for_js( int $user_id ): array {
	if ( $user_id <= 0 ) {
		return array();
	}

	$user = get_userdata( $user_id );
	if ( ! $user instanceof WP_User ) {
		return array();
	}

	$rows  = cherry_sports_get_user_bookings( $user_id, 25, (string) $user->user_email );
	$today = wp_date( 'Y-m-d' );
	$out   = array();

	foreach ( $rows as $row ) {
		if ( 'onaylandi' !== (string) $row['status'] ) {
			continue;
		}
		if ( (string) $row['booking_date'] < $today ) {
			continue;
		}

		$target_title = get_the_title( (int) $row['target_id'] );
		$out[]        = array(
			'id'           => (int) $row['id'],
			'booking_date' => (string) $row['booking_date'],
			'booking_time' => (string) $row['booking_time'],
			'target_title' => '' !== $target_title ? $target_title : cherry_sports_booking_type_label( (string) $row['booking_type'] ),
			'booking_type' => cherry_sports_booking_type_label( (string) $row['booking_type'] ),
		);
	}

	return $out;
}

/**
 * AJAX: Yeni "Rakip Bul" Maç İlanı Oluştur (Üye girişi zorunlu).
 */
function cherry_sports_ajax_create_match(): void {
	cherry_sports_require_ajax_auth();
	check_ajax_referer( 'cherry_sports_ajax', 'nonce' );

	$allowed_sports = array( 'Futbol', 'Basketbol', 'Tenis', 'Voleybol', 'Masa Tenisi' );
	$allowed_levels = array( 'Başlangıç', 'Orta', 'İleri' );

	$sport_type    = isset( $_POST['sport_type'] ) ? sanitize_text_field( wp_unslash( $_POST['sport_type'] ) ) : '';
	$court_name    = isset( $_POST['court_name'] ) ? sanitize_text_field( wp_unslash( $_POST['court_name'] ) ) : '';
	$match_date    = isset( $_POST['match_date'] ) ? sanitize_text_field( wp_unslash( $_POST['match_date'] ) ) : '';
	$match_time    = isset( $_POST['match_time'] ) ? sanitize_text_field( wp_unslash( $_POST['match_time'] ) ) : '';
	$skill_level   = isset( $_POST['skill_level'] ) ? sanitize_text_field( wp_unslash( $_POST['skill_level'] ) ) : '';
	$total_players = isset( $_POST['total_players'] ) ? absint( wp_unslash( $_POST['total_players'] ) ) : 0;
	$total_price   = isset( $_POST['total_price'] ) ? round( max( 0.0, (float) str_replace( ',', '.', sanitize_text_field( wp_unslash( $_POST['total_price'] ) ) ) ), 2 ) : 0.0;
	$notes         = isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '';

	if ( ! in_array( $sport_type, $allowed_sports, true ) ) {
		wp_send_json_error( array( 'message' => 'Lütfen geçerli bir spor branşı seçin.' ), 400 );
	}
	if ( '' === $court_name || mb_strlen( $court_name, 'UTF-8' ) < 2 ) {
		wp_send_json_error( array( 'message' => 'Lütfen saha veya salon adını girin.' ), 400 );
	}
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $match_date ) || $match_date < wp_date( 'Y-m-d' ) ) {
		wp_send_json_error( array( 'message' => 'Lütfen bugün veya ileri bir maç tarihi seçin.' ), 400 );
	}
	if ( ! preg_match( '/^\d{2}:\d{2}$/', $match_time ) ) {
		wp_send_json_error( array( 'message' => 'Lütfen geçerli bir maç saati seçin.' ), 400 );
	}
	if ( ! in_array( $skill_level, $allowed_levels, true ) ) {
		wp_send_json_error( array( 'message' => 'Lütfen geçerli bir seviye seçin.' ), 400 );
	}
	if ( $total_players < 2 || $total_players > 30 ) {
		wp_send_json_error( array( 'message' => 'Toplam oyuncu sayısı 2 ile 30 arasında olmalıdır.' ), 400 );
	}

	$user            = wp_get_current_user();
	$creator_user_id = (int) $user->ID;
	$creator_name    = (string) $user->display_name;
	$now             = current_time( 'mysql' );

	global $wpdb;
	$matches_table = cherry_sports_table( 'matches' );
	$players_table = cherry_sports_table( 'match_players' );

	$inserted = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$matches_table,
		array(
			'creator_user_id' => $creator_user_id,
			'creator_name'    => $creator_name,
			'sport_type'      => $sport_type,
			'court_name'      => $court_name,
			'match_date'      => $match_date,
			'match_time'      => $match_time,
			'skill_level'     => $skill_level,
			'total_players'   => $total_players,
			'current_players' => 1,
			'total_price'     => $total_price,
			'notes'           => $notes,
			'status'          => 'acik',
			'created_at'      => $now,
		),
		array( '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%f', '%s', '%s', '%s' )
	);

	if ( ! $inserted ) {
		wp_send_json_error( array( 'message' => 'Maç ilanı kaydedilirken bir hata oluştu. Lütfen tekrar deneyin.' ), 500 );
	}

	$match_id = (int) $wpdb->insert_id;

	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$players_table,
		array(
			'match_id'    => $match_id,
			'user_id'     => $creator_user_id,
			'player_name' => $creator_name,
			'joined_at'   => $now,
		),
		array( '%d', '%d', '%s', '%s' )
	);

	$per_player = round( $total_price / $total_players, 2 );

	wp_send_json_success(
		array(
			'message' => 'Maç ilanınız yayına alındı! Diğer üyeler hemen katılabilir.',
			'match'   => array(
				'id'              => $match_id,
				'creator_name'    => $creator_name,
				'sport_type'      => $sport_type,
				'court_name'      => $court_name,
				'match_date'      => $match_date,
				'match_date_tr'   => cherry_sports_format_date( $match_date ),
				'match_time'      => $match_time,
				'skill_level'     => $skill_level,
				'total_players'   => $total_players,
				'current_players' => 1,
				'total_price'     => $total_price,
				'total_price_fmt' => cherry_sports_format_tl( $total_price ),
				'per_player'      => $per_player,
				'per_player_fmt'  => cherry_sports_format_tl( $per_player ),
				'notes'           => $notes,
				'status'          => 'acik',
				'is_joined'       => true,
				'players'         => array( $creator_name ),
			),
		)
	);
}
add_action( 'wp_ajax_cherry_create_match', 'cherry_sports_ajax_create_match' );
add_action( 'wp_ajax_nopriv_cherry_create_match', 'cherry_sports_ajax_auth_required' );

/**
 * AJAX: Maça Katıl / Maçtan Ayrıl (Üye girişi zorunlu).
 */
function cherry_sports_ajax_toggle_match_join(): void {
	cherry_sports_require_ajax_auth();
	check_ajax_referer( 'cherry_sports_ajax', 'nonce' );

	$match_id = isset( $_POST['match_id'] ) ? absint( wp_unslash( $_POST['match_id'] ) ) : 0;
	if ( $match_id <= 0 ) {
		wp_send_json_error( array( 'message' => 'Geçersiz maç kaydı.' ), 400 );
	}

	global $wpdb;
	$matches_table = cherry_sports_table( 'matches' );
	$players_table = cherry_sports_table( 'match_players' );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$match = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$matches_table} WHERE id = %d LIMIT 1", $match_id ), ARRAY_A );
	if ( ! is_array( $match ) || 'iptal' === (string) $match['status'] ) {
		wp_send_json_error( array( 'message' => 'Bu maç ilanı bulunamadı veya iptal edilmiş.' ), 404 );
	}

	$user    = wp_get_current_user();
	$user_id = (int) $user->ID;
	$total   = max( 1, (int) $match['total_players'] );
	$current = max( 0, (int) $match['current_players'] );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$existing_player = $wpdb->get_row(
		$wpdb->prepare( "SELECT id FROM {$players_table} WHERE match_id = %d AND user_id = %d LIMIT 1", $match_id, $user_id ),
		ARRAY_A
	);

	if ( is_array( $existing_player ) && ! empty( $existing_player['id'] ) ) {
		$wpdb->delete( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$players_table,
			array( 'id' => (int) $existing_player['id'] ),
			array( '%d' )
		);

		$next_count   = max( 0, $current - 1 );
		$next_status  = $next_count >= $total ? 'dolu' : 'acik';
		$action_taken = 'left';
		$message      = 'Maç kadrosundan ayrıldınız.';
	} else {
		if ( $current >= $total || 'dolu' === (string) $match['status'] ) {
			wp_send_json_error( array( 'message' => 'Üzgünüz, bu maçın kadrosu dolmuştur.' ), 409 );
		}

		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$players_table,
			array(
				'match_id'    => $match_id,
				'user_id'     => $user_id,
				'player_name' => (string) $user->display_name,
				'joined_at'   => current_time( 'mysql' ),
			),
			array( '%d', '%d', '%s', '%s' )
		);

		$next_count   = min( $total, $current + 1 );
		$next_status  = $next_count >= $total ? 'dolu' : 'acik';
		$action_taken = 'joined';
		$message      = 'Harika! Maç kadrosuna başarıyla katıldınız.';
	}

	$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$matches_table,
		array(
			'current_players' => $next_count,
			'status'          => $next_status,
		),
		array( 'id' => $match_id ),
		array( '%d', '%s' ),
		array( '%d' )
	);

	$players_rows = cherry_sports_get_match_players( $match_id );
	$player_names = array_map( static fn( array $p ): string => (string) $p['player_name'], $players_rows );

	wp_send_json_success(
		array(
			'match_id'        => $match_id,
			'action'          => $action_taken,
			'is_joined'       => ( 'joined' === $action_taken ),
			'player_name'     => (string) $user->display_name,
			'current_players' => $next_count,
			'total_players'   => $total,
			'status'          => $next_status,
			'status_label'    => cherry_sports_status_label( $next_status ),
			'players'         => $player_names,
			'message'         => $message,
		)
	);
}
add_action( 'wp_ajax_cherry_toggle_match_join', 'cherry_sports_ajax_toggle_match_join' );
add_action( 'wp_ajax_nopriv_cherry_toggle_match_join', 'cherry_sports_ajax_auth_required' );

/**
 * AJAX: Canlı QR Turnike Doğrulama ve Giriş Kaydı (Yalnızca Yönetici).
 */
function cherry_sports_ajax_verify_qr_checkin(): void {
	check_ajax_referer( 'cherry_qr_turnstile', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'Bu işlem için yönetici yetkisi gereklidir.' ), 403 );
	}

	$raw = isset( $_POST['qr_input'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['qr_input'] ) ) ) : '';
	if ( '' === $raw ) {
		wp_send_json_error( array( 'message' => 'Lütfen bir QR kodu okutun veya CHR-... üye kodunu girin.' ), 400 );
	}

	$member_code = '';
	if ( preg_match( '/MEMBER:([A-Z0-9\-]+)/i', $raw, $m ) ) {
		$member_code = strtoupper( trim( $m[1] ) );
	} elseif ( preg_match( '/\b(CHR-[A-Z0-9\-]{3,40})\b/i', $raw, $m ) ) {
		$member_code = strtoupper( trim( $m[1] ) );
	} else {
		$member_code = strtoupper( substr( $raw, 0, 50 ) );
	}

	global $wpdb;
	$memberships_table = cherry_sports_table( 'memberships' );
	$checkins_table    = cherry_sports_table( 'checkins' );
	$users_table       = $wpdb->users;

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$membership = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT m.*, u.display_name
			 FROM {$memberships_table} AS m
			 LEFT JOIN {$users_table} AS u ON u.ID = m.user_id
			 WHERE UPPER(m.member_code) = %s
			 LIMIT 1",
			$member_code
		),
		ARRAY_A
	);

	$today          = wp_date( 'Y-m-d' );
	$now_mysql      = current_time( 'mysql' );
	$approved       = false;
	$gate_status    = 'reddedildi';
	$reason         = 'Geçersiz üye kodu — sistemde eşleşen üyelik bulunamadı.';
	$user_id        = 0;
	$member_name    = 'Bilinmeyen Ziyaretçi';
	$plan_name      = 'Kayıtsız';
	$remaining_days = 0;

	if ( is_array( $membership ) ) {
		$user_id     = (int) ( $membership['user_id'] ?? 0 );
		$disp        = trim( (string) ( $membership['display_name'] ?? '' ) );
		$member_name = '' !== $disp ? $disp : ( $user_id > 0 ? 'Üye #' . $user_id : 'Bilinmeyen Üye' );
		$plan_name   = (string) ( $membership['plan_name'] ?? 'Tanımsız Plan' );
		$status      = (string) ( $membership['status'] ?? 'pasif' );
		$end_date    = (string) ( $membership['end_date'] ?? '' );

		$end_ts         = strtotime( $end_date . ' 23:59:59' );
		$remaining_days = $end_ts ? max( 0, (int) ceil( ( $end_ts - current_time( 'timestamp' ) ) / DAY_IN_SECONDS ) ) : 0; // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested

		if ( 'aktif' !== $status ) {
			$reason = 'Üyelik durumu pasif (' . cherry_sports_status_label( $status ) . ').';
		} elseif ( '' === $end_date || $end_date < $today ) {
			$reason = 'Üyelik süresi ' . cherry_sports_format_date( $end_date ) . ' tarihinde dolmuştur.';
		} else {
			$approved    = true;
			$gate_status = 'onaylandi';
			$reason      = sprintf( 'Aktif üyelik doğrulandı · Kalan süre: %d gün.', $remaining_days );
		}
	}

	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$checkins_table,
		array(
			'user_id'       => $user_id,
			'member_code'   => $member_code,
			'member_name'   => $member_name,
			'plan_name'     => $plan_name,
			'gate_status'   => $gate_status,
			'checked_in_at' => $now_mysql,
		),
		array( '%d', '%s', '%s', '%s', '%s', '%s' )
	);

	$log_id = (int) $wpdb->insert_id;

	wp_send_json_success(
		array(
			'log_id'         => $log_id,
			'approved'       => $approved,
			'gate_status'    => $gate_status,
			'status_label'   => $approved ? 'Onaylandı' : 'Reddedildi',
			'headline'       => $approved ? 'GİRİŞ ONAYLANDI — TURNİKE AÇILDI' : 'GİRİŞ REDDEDİLDİ — ÜYELİK GEÇERSİZ/PASİF',
			'reason'         => $reason,
			'member_code'    => $member_code,
			'member_name'    => $member_name,
			'plan_name'      => $plan_name,
			'remaining_days' => $remaining_days,
			'checked_in_at'  => (string) mysql2date( 'd.m.Y H:i:s', $now_mysql ),
		)
	);
}
add_action( 'wp_ajax_cherry_verify_qr_checkin', 'cherry_sports_ajax_verify_qr_checkin' );

/**
 * AJAX: Kiraz Kafe Smoothie Siparişi (Üye girişi zorunlu).
 */
function cherry_sports_ajax_order_smoothie(): void {
	cherry_sports_require_ajax_auth();
	check_ajax_referer( 'cherry_sports_ajax', 'nonce' );

	$bases = array(
		'kiraz' => array( 'name' => 'Taze Kiraz Suyu', 'kcal' => 110, 'prot' => 1, 'price' => 85.0 ),
		'badem' => array( 'name' => 'Badem Sütü', 'kcal' => 65, 'prot' => 2, 'price' => 80.0 ),
		'yaban' => array( 'name' => 'Yaban Mersini & Yoğurt', 'kcal' => 135, 'prot' => 7, 'price' => 95.0 ),
	);
	$proteins = array(
		'whey'    => array( 'name' => 'Vanilya Whey', 'kcal' => 120, 'prot' => 25, 'price' => 55.0 ),
		'vegan'   => array( 'name' => 'Vegan Bezelye', 'kcal' => 115, 'prot' => 22, 'price' => 60.0 ),
		'kolajen' => array( 'name' => 'Kolajen Peptit', 'kcal' => 80, 'prot' => 18, 'price' => 65.0 ),
	);
	$extras_catalog = array(
		'chia'   => array( 'name' => 'Chia Tohumu', 'kcal' => 60, 'prot' => 3, 'price' => 20.0 ),
		'yulaf'  => array( 'name' => 'Yulaf Ezmesi', 'kcal' => 95, 'prot' => 4, 'price' => 18.0 ),
		'fistik' => array( 'name' => 'Fıstık Ezmesi', 'kcal' => 120, 'prot' => 5, 'price' => 28.0 ),
		'muz'    => array( 'name' => 'Taze Muz', 'kcal' => 90, 'prot' => 1, 'price' => 22.0 ),
		'kakao'  => array( 'name' => 'Bitter Kakao', 'kcal' => 45, 'prot' => 2, 'price' => 20.0 ),
	);

	$base_key    = isset( $_POST['base'] ) ? sanitize_key( wp_unslash( $_POST['base'] ) ) : 'kiraz';
	$protein_key = isset( $_POST['protein'] ) ? sanitize_key( wp_unslash( $_POST['protein'] ) ) : 'whey';
	$extras_raw  = isset( $_POST['extras'] ) ? sanitize_text_field( wp_unslash( $_POST['extras'] ) ) : '';

	if ( ! isset( $bases[ $base_key ] ) ) {
		$base_key = 'kiraz';
	}
	if ( ! isset( $proteins[ $protein_key ] ) ) {
		$protein_key = 'whey';
	}

	$b = $bases[ $base_key ];
	$p = $proteins[ $protein_key ];

	$calories    = (int) $b['kcal'] + (int) $p['kcal'];
	$protein     = (int) $b['prot'] + (int) $p['prot'];
	$total_price = (float) $b['price'] + (float) $p['price'];
	$parts       = array( $b['name'], $p['name'] );

	if ( '' !== $extras_raw ) {
		$extra_keys = array_unique( array_filter( array_map( 'sanitize_key', explode( ',', $extras_raw ) ) ) );
		foreach ( $extra_keys as $ek ) {
			if ( isset( $extras_catalog[ $ek ] ) ) {
				$ex           = $extras_catalog[ $ek ];
				$calories    += (int) $ex['kcal'];
				$protein     += (int) $ex['prot'];
				$total_price += (float) $ex['price'];
				$parts[]      = $ex['name'];
			}
		}
	}

	$user          = wp_get_current_user();
	$user_id       = (int) $user->ID;
	$customer_name = '' !== trim( (string) $user->display_name ) ? (string) $user->display_name : 'Üye';
	$ingredients   = implode( ' + ', $parts );
	$order_code    = 'KAFE-' . (string) random_int( 1000, 9999 );

	global $wpdb;
	$table  = cherry_sports_table( 'cafe_orders' );
	$exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( $exists !== $table ) {
		cherry_sports_create_tables();
	}

	$inserted = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$table,
		array(
			'user_id'       => $user_id,
			'customer_name' => $customer_name,
			'order_code'    => $order_code,
			'ingredients'   => $ingredients,
			'calories'      => $calories,
			'protein'       => $protein,
			'total_price'   => round( $total_price, 2 ),
			'status'        => 'hazirlaniyor',
			'created_at'    => current_time( 'mysql' ),
		),
		array( '%d', '%s', '%s', '%s', '%d', '%d', '%f', '%s', '%s' )
	);

	if ( ! $inserted ) {
		wp_send_json_error( array( 'message' => 'Siparişiniz kaydedilirken bir sorun oluştu. Lütfen tekrar deneyin.' ), 500 );
	}

	wp_send_json_success(
		array(
			'order_id'        => (int) $wpdb->insert_id,
			'order_code'      => $order_code,
			'customer_name'   => $customer_name,
			'ingredients'     => $ingredients,
			'calories'        => $calories,
			'protein'         => $protein,
			'total_price'     => round( $total_price, 2 ),
			'total_price_fmt' => cherry_sports_format_tl( $total_price ),
			'message'         => sprintf(
				'Siparişiniz alındı %1$s! Teslim Kodu: %2$s — %3$s (%4$d kcal · %5$dg protein · %6$s). 3. Kat Kiraz Kafe barında hazırlanıyor!',
				$customer_name,
				$order_code,
				$ingredients,
				$calories,
				$protein,
				cherry_sports_format_tl( $total_price )
			),
		)
	);
}
add_action( 'wp_ajax_cherry_order_smoothie', 'cherry_sports_ajax_order_smoothie' );
add_action( 'wp_ajax_nopriv_cherry_order_smoothie', 'cherry_sports_ajax_auth_required' );
