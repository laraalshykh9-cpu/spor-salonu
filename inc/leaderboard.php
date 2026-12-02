<?php
/**
 * Cherry Sports — Canlı Kulüp Liderlik Tablosu (Gerçek Aktivite Puanlaması).
 *
 * Puanlama:
 * - Onaylı QR Turnike Girişi: +10 Puan
 * - Aktif / Onaylı Rezervasyon: +20 Puan
 * - Maç Oluşturma veya Katılım: +15 Puan
 * - Kiraz Kafe Siparişi: +5 Puan
 *
 * @package CherrySports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Liderlik tablosu geçmiş maç puanları için 2 tamamlanmış kulüp maçı oluştur / döndür.
 * Açık /rakip-bul/ ilanlarının kadro sayılarını taşırmamak için ayrı tutulur.
 *
 * @return int[]
 */
function cherry_sports_ensure_completed_club_matches(): array {
	global $wpdb;
	$matches_tbl = cherry_sports_table( 'matches' );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$existing = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT id FROM {$matches_tbl} WHERE status = %s ORDER BY id ASC LIMIT 2",
			'tamamlandi'
		)
	);
	$ids = is_array( $existing ) ? array_map( 'intval', $existing ) : array();
	if ( count( $ids ) >= 2 ) {
		return $ids;
	}

	$seed_archive = array(
		array(
			'sport_type'  => 'Basketbol',
			'court_name'  => 'Ana Salon — Basketbol Sahası',
			'match_date'  => wp_date( 'Y-m-d', time() - ( 4 * DAY_IN_SECONDS ) ),
			'match_time'  => '19:00',
			'skill_level' => 'Orta',
			'total_price' => 1200.00,
			'notes'       => 'Tamamlanan Cherry Sports kulüp içi dostluk karşılaşması.',
		),
		array(
			'sport_type'  => 'Voleybol',
			'court_name'  => 'Kapalı Spor Salonu — Kort B',
			'match_date'  => wp_date( 'Y-m-d', time() - ( 2 * DAY_IN_SECONDS ) ),
			'match_time'  => '20:00',
			'skill_level' => 'İleri',
			'total_price' => 1080.00,
			'notes'       => 'Tamamlanan Cherry Sports kulüp ligi maçı.',
		),
	);

	for ( $i = count( $ids ); $i < 2; $i++ ) {
		$item = $seed_archive[ $i ];
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$matches_tbl,
			array(
				'creator_user_id' => 0,
				'creator_name'    => 'Cherry Sports Kulüp',
				'sport_type'      => $item['sport_type'],
				'court_name'      => $item['court_name'],
				'match_date'      => $item['match_date'],
				'match_time'      => $item['match_time'],
				'total_players'   => 6,
				'current_players' => 6,
				'skill_level'     => $item['skill_level'],
				'total_price'     => $item['total_price'],
				'notes'           => $item['notes'],
				'status'          => 'tamamlandi',
				'created_at'      => current_time( 'mysql' ),
			),
			array( '%d', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%f', '%s', '%s', '%s' )
		);
		$new_id = (int) $wpdb->insert_id;
		if ( $new_id > 0 ) {
			$ids[] = $new_id;
		}
	}

	return $ids;
}

/**
 * İlk yüklemede liderlik tablosunu gerçek veritabanı kayıtlarıyla zenginleştir (idempotent).
 */
function cherry_sports_seed_leaderboard_baseline(): void {
	if ( get_option( 'cherry_leaderboard_seeded_v1' ) ) {
		return;
	}

	global $wpdb;
	$checkins_tbl  = cherry_sports_table( 'checkins' );
	$bookings_tbl  = cherry_sports_table( 'bookings' );
	$matches_tbl   = cherry_sports_table( 'matches' );
	$players_tbl   = cherry_sports_table( 'match_players' );
	$cafe_tbl      = cherry_sports_table( 'cafe_orders' );

	foreach ( array( $checkins_tbl, $bookings_tbl, $matches_tbl, $players_tbl, $cafe_tbl ) as $tbl ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $tbl ) ) );
		if ( $exists !== $tbl ) {
			cherry_sports_create_tables();
			break;
		}
	}

	// Suheyp (uye_demo) kaydını bul.
	$suheyp = get_user_by( 'login', 'uye_demo' );
	if ( ! $suheyp instanceof WP_User ) {
		$suheyp = get_user_by( 'email', 'uye@cherrysports.tr' );
	}
	$suheyp_id = $suheyp instanceof WP_User ? (int) $suheyp->ID : 0;

	// 4 ek kulüp üyesi oluştur (yoksa).
	$demo_members = array(
		array(
			'login'   => 'elif_yilmaz',
			'email'   => 'elif.yilmaz@cherrysports.tr',
			'first'   => 'Elif',
			'last'    => 'Yılmaz',
			'display' => 'Elif Yılmaz',
			'code'    => 'CHR-2026-2101',
			'plan'    => 'Kiraz VIP',
			'checkins' => 6,
			'bookings' => 4,
			'matches'  => 2,
			'cafe'     => 3,
		),
		array(
			'login'   => 'caner_aydin',
			'email'   => 'caner.aydin@cherrysports.tr',
			'first'   => 'Caner',
			'last'    => 'Aydın',
			'display' => 'Caner Aydın',
			'code'    => 'CHR-2026-2102',
			'plan'    => 'Kiraz Pro',
			'checkins' => 4,
			'bookings' => 3,
			'matches'  => 2,
			'cafe'     => 2,
		),
		array(
			'login'   => 'deniz_koc',
			'email'   => 'deniz.koc@cherrysports.tr',
			'first'   => 'Deniz',
			'last'    => 'Koç',
			'display' => 'Deniz Koç',
			'code'    => 'CHR-2026-2103',
			'plan'    => 'Kiraz VIP',
			'checkins' => 4,
			'bookings' => 2,
			'matches'  => 2,
			'cafe'     => 2,
		),
		array(
			'login'   => 'melis_demir',
			'email'   => 'melis.demir@cherrysports.tr',
			'first'   => 'Melis',
			'last'    => 'Demir',
			'display' => 'Melis Demir',
			'code'    => 'CHR-2026-2104',
			'plan'    => 'Kiraz Başlangıç',
			'checkins' => 3,
			'bookings' => 2,
			'matches'  => 1,
			'cafe'     => 2,
		),
	);

	// İlk yayınlanmış PT paketi ve antrenör ID'si.
	$pkg_ids   = get_posts( array( 'post_type' => 'pt_paket', 'posts_per_page' => 1, 'post_status' => 'publish', 'fields' => 'ids', 'no_found_rows' => true ) );
	$tr_ids    = get_posts( array( 'post_type' => 'egitmen', 'posts_per_page' => 1, 'post_status' => 'publish', 'fields' => 'ids', 'no_found_rows' => true ) );
	$target_id = ! empty( $pkg_ids ) ? (int) $pkg_ids[0] : 0;
	$tr_id     = ! empty( $tr_ids ) ? (int) $tr_ids[0] : 0;

	// Tamamlanmış 2 kulüp arşiv maçı (açık ilanların oyuncu sayılarını taşırmaz).
	$match_ids = cherry_sports_ensure_completed_club_matches();

	$now_ts = current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested

	// Suheyp için gerçek aktivite ekle (Top 5'te güçlü 2. sıra: ~155 Puan).
	if ( $suheyp_id > 0 ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$suheyp_ci = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$checkins_tbl} WHERE user_id = %d", $suheyp_id ) );
		if ( 0 === $suheyp_ci ) {
			for ( $i = 1; $i <= 5; $i++ ) {
				$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$checkins_tbl,
					array(
						'user_id'       => $suheyp_id,
						'member_code'   => 'CHR-2026-1001',
						'member_name'   => 'Suheyp',
						'plan_name'     => 'Kiraz Pro',
						'gate_status'   => 'onaylandi',
						'checked_in_at' => gmdate( 'Y-m-d H:i:s', $now_ts - ( $i * DAY_IN_SECONDS ) ),
					),
					array( '%d', '%s', '%s', '%s', '%s', '%s' )
				);
			}
		}

		// Suheyp'i 2 tamamlanmış kulüp maçına ekle (+30 puan) + 2 kafe siparişi (+10 puan) + 2 ek geçmiş rezervasyon (+40 puan).
		for ( $m = 0; $m < min( 2, count( $match_ids ) ); $m++ ) {
			$mid = $match_ids[ $m ];
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$already = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$players_tbl} WHERE match_id = %d AND user_id = %d", $mid, $suheyp_id ) );
			if ( 0 === $already ) {
				$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$players_tbl,
					array(
						'match_id'    => $mid,
						'user_id'     => $suheyp_id,
						'player_name' => 'Suheyp',
						'joined_at'   => current_time( 'mysql' ),
					),
					array( '%d', '%d', '%s', '%s' )
				);
			}
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$suheyp_cafe = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$cafe_tbl} WHERE user_id = %d", $suheyp_id ) );
		if ( 0 === $suheyp_cafe ) {
			for ( $c = 1; $c <= 2; $c++ ) {
				$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$cafe_tbl,
					array(
						'user_id'       => $suheyp_id,
						'customer_name' => 'Suheyp',
						'order_code'    => 'KAFE-' . ( 3100 + $c ),
						'ingredients'   => 'Taze Kiraz Suyu + Vanilya Whey + Chia Tohumu',
						'calories'      => 290,
						'protein'       => 29,
						'total_price'   => 160.00,
						'status'        => 'teslim_edildi',
						'created_at'    => gmdate( 'Y-m-d H:i:s', $now_ts - ( $c * DAY_IN_SECONDS ) ),
					),
					array( '%d', '%s', '%s', '%s', '%d', '%d', '%f', '%s', '%s' )
				);
			}
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$suheyp_bk = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$bookings_tbl} WHERE user_id = %d AND status != 'iptal'", $suheyp_id ) );
		if ( $suheyp_bk < 3 ) {
			for ( $b = $suheyp_bk + 1; $b <= 3; $b++ ) {
				$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$bookings_tbl,
					array(
						'user_id'        => $suheyp_id,
						'customer_name'  => 'Suheyp',
						'customer_email' => 'uye@cherrysports.tr',
						'customer_phone' => '0532 555 10 01',
						'booking_type'   => 'pt_bireysel',
						'target_id'      => $target_id,
						'trainer_id'     => $tr_id,
						'booking_date'   => wp_date( 'Y-m-d', time() + ( ( $b + 1 ) * DAY_IN_SECONDS ) ),
						'booking_time'   => '18:00',
						'notes'          => 'Kiraz Pro PT seansı.',
						'status'         => 'onaylandi',
						'created_at'     => current_time( 'mysql' ),
					),
					array( '%d', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s' )
				);
			}
		}
	}

	// Diğer 4 kulüp üyesini ve gerçek aktivitelerini ekle.
	foreach ( $demo_members as $idx => $dm ) {
		$user = get_user_by( 'login', $dm['login'] );
		if ( ! $user instanceof WP_User ) {
			$user = get_user_by( 'email', $dm['email'] );
		}

		if ( $user instanceof WP_User ) {
			$uid = (int) $user->ID;
		} else {
			$created = wp_insert_user(
				array(
					'user_login'   => $dm['login'],
					'user_pass'    => wp_generate_password( 14, true ),
					'user_email'   => $dm['email'],
					'first_name'   => $dm['first'],
					'last_name'    => $dm['last'],
					'display_name' => $dm['display'],
					'nickname'     => $dm['first'],
					'role'         => 'subscriber',
				)
			);
			$uid = is_wp_error( $created ) ? 0 : (int) $created;
		}

		if ( $uid <= 0 ) {
			continue;
		}

		for ( $i = 1; $i <= $dm['checkins']; $i++ ) {
			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$checkins_tbl,
				array(
					'user_id'       => $uid,
					'member_code'   => $dm['code'],
					'member_name'   => $dm['display'],
					'plan_name'     => $dm['plan'],
					'gate_status'   => 'onaylandi',
					'checked_in_at' => gmdate( 'Y-m-d H:i:s', $now_ts - ( ( $i + $idx ) * DAY_IN_SECONDS ) ),
				),
				array( '%d', '%s', '%s', '%s', '%s', '%s' )
			);
		}

		for ( $b = 1; $b <= $dm['bookings']; $b++ ) {
			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$bookings_tbl,
				array(
					'user_id'        => $uid,
					'customer_name'  => $dm['display'],
					'customer_email' => $dm['email'],
					'customer_phone' => '0532 555 20 0' . ( $idx + 1 ),
					'booking_type'   => 0 === $b % 2 ? 'pt_grupsal' : 'pt_bireysel',
					'target_id'      => $target_id,
					'trainer_id'     => $tr_id,
					'booking_date'   => wp_date( 'Y-m-d', time() - ( $b * DAY_IN_SECONDS ) ),
					'booking_time'   => '17:00',
					'notes'          => '',
					'status'         => 'onaylandi',
					'created_at'     => current_time( 'mysql' ),
				),
				array( '%d', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s' )
			);
		}

		for ( $m = 0; $m < min( $dm['matches'], count( $match_ids ) ); $m++ ) {
			$mid = $match_ids[ ( $m + $idx ) % count( $match_ids ) ];
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$exists = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$players_tbl} WHERE match_id = %d AND user_id = %d", $mid, $uid ) );
			if ( 0 === $exists ) {
				$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$players_tbl,
					array(
						'match_id'    => $mid,
						'user_id'     => $uid,
						'player_name' => $dm['display'],
						'joined_at'   => current_time( 'mysql' ),
					),
					array( '%d', '%d', '%s', '%s' )
				);
			}
		}

		for ( $c = 1; $c <= $dm['cafe']; $c++ ) {
			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$cafe_tbl,
				array(
					'user_id'       => $uid,
					'customer_name' => $dm['display'],
					'order_code'    => 'KAFE-' . ( 4200 + ( $idx * 10 ) + $c ),
					'ingredients'   => 'Badem Sütü + Vegan Bezelye + Taze Muz',
					'calories'      => 270,
					'protein'       => 25,
					'total_price'   => 162.00,
					'status'        => 'teslim_edildi',
					'created_at'    => gmdate( 'Y-m-d H:i:s', $now_ts - ( $c * DAY_IN_SECONDS ) ),
				),
				array( '%d', '%s', '%s', '%s', '%d', '%d', '%f', '%s', '%s' )
			);
		}
	}

	update_option( 'cherry_leaderboard_seeded_v1', current_time( 'mysql' ), true );
}
add_action( 'init', 'cherry_sports_seed_leaderboard_baseline', 30 );

/**
 * Önceden tohumlanmış açık maçlarda liderlik oyuncularının taşma oluşturduğu kayıtları
 * tek seferlik ve güvenli biçimde tamamlanmış kulüp arşiv maçlarına taşır, sayaçları eşitler.
 */
function cherry_sports_repair_seeded_match_counts(): void {
	if ( get_option( 'cherry_match_counts_repaired_v1' ) ) {
		return;
	}

	global $wpdb;
	$matches_tbl = cherry_sports_table( 'matches' );
	$players_tbl = cherry_sports_table( 'match_players' );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$has_matches = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $matches_tbl ) ) );
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$has_players = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $players_tbl ) ) );
	if ( $has_matches !== $matches_tbl || $has_players !== $players_tbl ) {
		return;
	}

	$baseline_logins = array( 'uye_demo', 'elif_yilmaz', 'caner_aydin', 'deniz_koc', 'melis_demir' );
	$baseline_uids   = array();
	foreach ( $baseline_logins as $login ) {
		$u = get_user_by( 'login', $login );
		if ( $u instanceof WP_User ) {
			$baseline_uids[ (int) $u->ID ] = (string) $u->display_name;
		}
	}

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$open_matches = $wpdb->get_results(
		$wpdb->prepare( "SELECT id, creator_user_id, total_players, current_players, status FROM {$matches_tbl} WHERE status IN (%s, %s)", 'acik', 'dolu' ),
		ARRAY_A
	);

	if ( is_array( $open_matches ) && ! empty( $open_matches ) ) {
		$archive_ids = array();

		foreach ( $open_matches as $om ) {
			$mid        = (int) $om['id'];
			$creator_id = (int) $om['creator_user_id'];
			$total      = max( 1, (int) $om['total_players'] );

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$rows = $wpdb->get_results(
				$wpdb->prepare( "SELECT id, user_id, player_name FROM {$players_tbl} WHERE match_id = %d ORDER BY id ASC", $mid ),
				ARRAY_A
			);
			$rows = is_array( $rows ) ? $rows : array();

			// Eğer liderlik seeder'ı yüzünden kadro taşmışsa veya demo kullanıcılar eklenip sayaç bozulmuşsa taşı.
			if ( count( $rows ) > $total || count( $rows ) !== (int) $om['current_players'] ) {
				foreach ( $rows as $row ) {
					$uid = (int) $row['user_id'];
					if ( $uid !== $creator_id && isset( $baseline_uids[ $uid ] ) && count( $rows ) > (int) $om['current_players'] ) {
						if ( empty( $archive_ids ) ) {
							$archive_ids = cherry_sports_ensure_completed_club_matches();
						}
						// Arşiv maçına kopyala (puan kaybı olmasın).
						foreach ( $archive_ids as $aid ) {
							// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
							$exists = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$players_tbl} WHERE match_id = %d AND user_id = %d", $aid, $uid ) );
							if ( 0 === $exists ) {
								$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
									$players_tbl,
									array(
										'match_id'    => $aid,
										'user_id'     => $uid,
										'player_name' => $baseline_uids[ $uid ],
										'joined_at'   => current_time( 'mysql' ),
									),
									array( '%d', '%d', '%s', '%s' )
								);
								break;
							}
						}
						$wpdb->delete( $players_tbl, array( 'id' => (int) $row['id'] ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					}
				}

				// Gerçek oyuncu sayısını yeniden hesapla ve eşitle.
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$actual_cnt  = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$players_tbl} WHERE match_id = %d", $mid ) );
				$sync_cnt    = max( 1, min( $total, $actual_cnt ) );
				$sync_status = $sync_cnt >= $total ? 'dolu' : 'acik';
				$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$matches_tbl,
					array(
						'current_players' => $sync_cnt,
						'status'          => $sync_status,
					),
					array( 'id' => $mid ),
					array( '%d', '%s' ),
					array( '%d' )
				);
			}
		}
	}

	update_option( 'cherry_match_counts_repaired_v1', current_time( 'mysql' ), true );
}
add_action( 'init', 'cherry_sports_repair_seeded_match_counts', 35 );

/**
 * Canlı kulüp liderlik tablosunu gerçek aktivite tablolarından hesapla.
 *
 * @param int $limit Döndürülecek üye sayısı (0 = tümü).
 * @return array<int,array<string,mixed>>
 */
function cherry_sports_get_leaderboard( int $limit = 5 ): array {
	static $all_cache = null;

	if ( null === $all_cache ) {
		global $wpdb;
		$checkins_tbl = cherry_sports_table( 'checkins' );
		$bookings_tbl = cherry_sports_table( 'bookings' );
		$matches_tbl  = cherry_sports_table( 'matches' );
		$players_tbl  = cherry_sports_table( 'match_players' );
		$cafe_tbl     = cherry_sports_table( 'cafe_orders' );

		$stats = array();
		$init  = static function ( int $uid ) use ( &$stats ): void {
			if ( $uid > 0 && ! isset( $stats[ $uid ] ) ) {
				$stats[ $uid ] = array(
					'user_id'     => $uid,
					'checkins'    => 0,
					'bookings'    => 0,
					'matches'     => 0,
					'cafe_orders' => 0,
					'points'      => 0,
				);
			}
		};

		// 1. Onaylı QR Girişleri (+10 Puan).
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$ci_rows = $wpdb->get_results(
			$wpdb->prepare( "SELECT user_id, COUNT(*) AS cnt FROM {$checkins_tbl} WHERE user_id > 0 AND gate_status = %s GROUP BY user_id", 'onaylandi' ),
			ARRAY_A
		);
		if ( is_array( $ci_rows ) ) {
			foreach ( $ci_rows as $r ) {
				$uid = (int) $r['user_id'];
				$init( $uid );
				$stats[ $uid ]['checkins'] = (int) $r['cnt'];
			}
		}

		// 2. Aktif / Onaylı Rezervasyonlar (+20 Puan).
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$bk_rows = $wpdb->get_results(
			$wpdb->prepare( "SELECT user_id, COUNT(*) AS cnt FROM {$bookings_tbl} WHERE user_id > 0 AND status != %s GROUP BY user_id", 'iptal' ),
			ARRAY_A
		);
		if ( is_array( $bk_rows ) ) {
			foreach ( $bk_rows as $r ) {
				$uid = (int) $r['user_id'];
				$init( $uid );
				$stats[ $uid ]['bookings'] = (int) $r['cnt'];
			}
		}

		// 3. Maç Oluşturma veya Katılım (+15 Puan, benzersiz maç başına).
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$mt_rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT user_id, COUNT(DISTINCT match_id) AS cnt FROM (
					SELECT creator_user_id AS user_id, id AS match_id FROM {$matches_tbl} WHERE creator_user_id > 0 AND status != %s
					UNION
					SELECT user_id, match_id FROM {$players_tbl} WHERE user_id > 0
				) AS combined_matches GROUP BY user_id",
				'iptal'
			),
			ARRAY_A
		);
		if ( is_array( $mt_rows ) ) {
			foreach ( $mt_rows as $r ) {
				$uid = (int) $r['user_id'];
				$init( $uid );
				$stats[ $uid ]['matches'] = (int) $r['cnt'];
			}
		}

		// 4. Kiraz Kafe Siparişleri (+5 Puan).
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$cf_rows = $wpdb->get_results(
			"SELECT user_id, COUNT(*) AS cnt FROM {$cafe_tbl} WHERE user_id > 0 GROUP BY user_id",
			ARRAY_A
		);
		if ( is_array( $cf_rows ) ) {
			foreach ( $cf_rows as $r ) {
				$uid = (int) $r['user_id'];
				$init( $uid );
				$stats[ $uid ]['cafe_orders'] = (int) $r['cnt'];
			}
		}

		$list = array();
		foreach ( $stats as $uid => $row ) {
			$user = get_userdata( $uid );
			if ( ! $user instanceof WP_User ) {
				continue;
			}
			// Yöneticileri kulüp üye sıralamasının dışında tut (yalnızca üyeler yarışsın).
			if ( user_can( $user, 'manage_options' ) ) {
				continue;
			}

			$points = ( $row['checkins'] * 10 )
				+ ( $row['bookings'] * 20 )
				+ ( $row['matches'] * 15 )
				+ ( $row['cafe_orders'] * 5 );

			if ( $points <= 0 ) {
				continue;
			}

			$name   = trim( (string) $user->display_name ) ?: (string) $user->user_login;
			$list[] = array(
				'rank'         => 0,
				'user_id'      => $uid,
				'display_name' => $name,
				'initials'     => function_exists( 'cherry_sports_initials' ) ? cherry_sports_initials( $name ) : mb_strtoupper( mb_substr( $name, 0, 2, 'UTF-8' ), 'UTF-8' ),
				'checkins'     => $row['checkins'],
				'bookings'     => $row['bookings'],
				'matches'      => $row['matches'],
				'cafe_orders'  => $row['cafe_orders'],
				'points'       => $points,
			);
		}

		usort(
			$list,
			static function ( array $a, array $b ): int {
				if ( $b['points'] !== $a['points'] ) {
					return $b['points'] <=> $a['points'];
				}
				if ( $b['bookings'] !== $a['bookings'] ) {
					return $b['bookings'] <=> $a['bookings'];
				}
				return $b['checkins'] <=> $a['checkins'];
			}
		);

		foreach ( $list as $i => &$entry ) {
			$entry['rank'] = $i + 1;
		}
		unset( $entry );

		$all_cache = $list;
	}

	return $limit > 0 ? array_slice( $all_cache, 0, $limit ) : $all_cache;
}

/**
 * Belirli üyenin liderlik tablosundaki güncel sırasını ve puanını döndür.
 *
 * @param int $user_id Kullanıcı ID.
 * @return array{rank:int,points:int,checkins:int,bookings:int,matches:int,cafe_orders:int,total_ranked:int}
 */
function cherry_sports_get_user_leaderboard_rank( int $user_id ): array {
	$all   = cherry_sports_get_leaderboard( 0 );
	$total = count( $all );

	foreach ( $all as $entry ) {
		if ( (int) $entry['user_id'] === $user_id ) {
			return array(
				'rank'         => (int) $entry['rank'],
				'points'       => (int) $entry['points'],
				'checkins'     => (int) $entry['checkins'],
				'bookings'     => (int) $entry['bookings'],
				'matches'      => (int) $entry['matches'],
				'cafe_orders'  => (int) $entry['cafe_orders'],
				'total_ranked' => $total,
			);
		}
	}

	return array(
		'rank'         => 0,
		'points'       => 0,
		'checkins'     => 0,
		'bookings'     => 0,
		'matches'      => 0,
		'cafe_orders'  => 0,
		'total_ranked' => $total,
	);
}
