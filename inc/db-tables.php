<?php
/**
 * Özel veritabanı tabloları (dbDelta) ve üyelik/rezervasyon yardımcıları.
 *
 * @package CherrySports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CHERRY_SPORTS_DB_VERSION', '2.2.0' );

/**
 * Önekli tablo adı.
 *
 * @param string $name bookings | memberships | matches | match_players | checkins | cafe_orders | reviews.
 */
function cherry_sports_table( string $name ): string {
	global $wpdb;
	return $wpdb->prefix . 'cherry_' . $name;
}

/**
 * Tabloları oluştur / güncelle.
 */
function cherry_sports_create_tables(): void {
	global $wpdb;

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset_collate = $wpdb->get_charset_collate();
	$bookings        = cherry_sports_table( 'bookings' );
	$memberships     = cherry_sports_table( 'memberships' );
	$matches         = cherry_sports_table( 'matches' );
	$match_players   = cherry_sports_table( 'match_players' );
	$checkins        = cherry_sports_table( 'checkins' );
	$cafe_orders     = cherry_sports_table( 'cafe_orders' );
	$reviews         = cherry_sports_table( 'reviews' );

	$sql_bookings = "CREATE TABLE {$bookings} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  customer_name varchar(150) NOT NULL,
  customer_email varchar(150) NOT NULL,
  customer_phone varchar(40) NOT NULL,
  booking_type varchar(50) NOT NULL,
  target_id bigint(20) unsigned NOT NULL,
  trainer_id bigint(20) unsigned NOT NULL DEFAULT 0,
  booking_date date NOT NULL,
  booking_time varchar(20) NOT NULL,
  notes text NULL,
  status varchar(30) NOT NULL DEFAULT 'onaylandi',
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY  (id),
  KEY user_id (user_id),
  KEY booking_type (booking_type),
  KEY target_date (target_id,booking_date)
) {$charset_collate};";

	$sql_memberships = "CREATE TABLE {$memberships} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL,
  plan_name varchar(100) NOT NULL,
  plan_price decimal(10,2) NOT NULL DEFAULT 0.00,
  member_code varchar(50) NOT NULL,
  start_date date NOT NULL,
  end_date date NOT NULL,
  status varchar(30) NOT NULL DEFAULT 'aktif',
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY  (id),
  UNIQUE KEY member_code (member_code),
  KEY user_id (user_id),
  KEY status (status)
) {$charset_collate};";

	$sql_matches = "CREATE TABLE {$matches} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  creator_user_id bigint(20) unsigned NOT NULL,
  creator_name varchar(120) NOT NULL,
  sport_type varchar(60) NOT NULL,
  court_name varchar(150) NOT NULL,
  match_date date NOT NULL,
  match_time varchar(20) NOT NULL,
  skill_level varchar(40) NOT NULL,
  total_players int(11) NOT NULL,
  current_players int(11) NOT NULL DEFAULT 1,
  total_price decimal(10,2) NOT NULL DEFAULT 0.00,
  notes text NULL,
  status varchar(20) NOT NULL DEFAULT 'acik',
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY  (id),
  KEY creator_user_id (creator_user_id),
  KEY sport_type (sport_type),
  KEY status (status),
  KEY match_date (match_date)
) {$charset_collate};";

	$sql_match_players = "CREATE TABLE {$match_players} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  match_id bigint(20) unsigned NOT NULL,
  user_id bigint(20) unsigned NOT NULL,
  player_name varchar(120) NOT NULL,
  joined_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY  (id),
  KEY match_user (match_id,user_id),
  KEY match_id (match_id),
  KEY user_id (user_id)
) {$charset_collate};";

	$sql_checkins = "CREATE TABLE {$checkins} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL,
  member_code varchar(50) NOT NULL,
  member_name varchar(150) NOT NULL,
  plan_name varchar(100) NOT NULL,
  gate_status varchar(30) NOT NULL,
  checked_in_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY  (id),
  KEY user_id (user_id),
  KEY member_code (member_code),
  KEY checked_in_at (checked_in_at)
) {$charset_collate};";

	$sql_cafe_orders = "CREATE TABLE {$cafe_orders} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  customer_name varchar(120) NOT NULL,
  order_code varchar(30) NOT NULL,
  ingredients text NOT NULL,
  calories int(11) NOT NULL,
  protein int(11) NOT NULL,
  total_price decimal(10,2) NOT NULL DEFAULT 0.00,
  status varchar(30) NOT NULL DEFAULT 'hazirlaniyor',
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY  (id),
  KEY user_id (user_id),
  KEY order_code (order_code),
  KEY status (status),
  KEY created_at (created_at)
) {$charset_collate};";

	$sql_reviews = "CREATE TABLE {$reviews} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL,
  author_name varchar(120) NOT NULL,
  target_type varchar(30) NOT NULL,
  target_id bigint(20) unsigned NOT NULL,
  rating tinyint(3) unsigned NOT NULL,
  comment text NOT NULL,
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY  (id),
  KEY target_lookup (target_type,target_id),
  KEY user_id (user_id),
  KEY created_at (created_at)
) {$charset_collate};";

	dbDelta( $sql_bookings );
	dbDelta( $sql_memberships );
	dbDelta( $sql_matches );
	dbDelta( $sql_match_players );
	dbDelta( $sql_checkins );
	dbDelta( $sql_cafe_orders );
	dbDelta( $sql_reviews );

	update_option( 'cherry_sports_db_version', CHERRY_SPORTS_DB_VERSION, true );
	delete_transient( 'cherry_sports_tables_ok' );
}
add_action( 'after_switch_theme', 'cherry_sports_create_tables', 5 );

/**
 * Hafif sürüm kontrolü — tablolar her zaman mevcut olsun.
 */
function cherry_sports_maybe_create_tables(): void {
	if ( CHERRY_SPORTS_DB_VERSION !== get_option( 'cherry_sports_db_version' ) ) {
		cherry_sports_create_tables();
	}
}
add_action( 'init', 'cherry_sports_maybe_create_tables', 5 );

/**
 * Yönetim panelinde (12 saatte bir) tablo varlığını doğrula.
 */
function cherry_sports_verify_tables(): void {
	if ( get_transient( 'cherry_sports_tables_ok' ) ) {
		return;
	}

	global $wpdb;
	$required = array( 'bookings', 'memberships', 'matches', 'match_players', 'checkins', 'cafe_orders', 'reviews' );
	foreach ( $required as $key ) {
		$table  = cherry_sports_table( $key );
		$exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( $exists !== $table ) {
			cherry_sports_create_tables();
			break;
		}
	}

	set_transient( 'cherry_sports_tables_ok', 1, 12 * HOUR_IN_SECONDS );
}
add_action( 'admin_init', 'cherry_sports_verify_tables' );

/**
 * Benzersiz üye kodu üret (CHR-2026-XXXX).
 */
function cherry_sports_generate_member_code(): string {
	global $wpdb;

	$table    = cherry_sports_table( 'memberships' );
	$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
	$year     = wp_date( 'Y' );
	$max      = strlen( $alphabet ) - 1;

	for ( $attempt = 0; $attempt < 25; $attempt++ ) {
		$suffix = '';
		for ( $i = 0; $i < 4; $i++ ) {
			$suffix .= $alphabet[ random_int( 0, $max ) ];
		}
		$code = sprintf( 'CHR-%s-%s', $year, $suffix );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$exists = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE member_code = %s", $code ) );
		if ( 0 === $exists ) {
			return $code;
		}
	}

	return sprintf( 'CHR-%s-%s', $year, strtoupper( wp_generate_password( 6, false ) ) );
}

/**
 * Üyelik kaydı oluştur.
 *
 * @param int    $user_id   Kullanıcı ID.
 * @param string $plan_name Plan adı.
 * @param float  $price     Plan ücreti.
 * @param int    $days      Süre (gün).
 * @return int|false Kayıt ID veya false.
 */
function cherry_sports_create_membership( int $user_id, string $plan_name, float $price = 0.0, int $days = 30 ): int|false {
	global $wpdb;

	if ( $user_id <= 0 ) {
		return false;
	}

	$inserted = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		cherry_sports_table( 'memberships' ),
		array(
			'user_id'     => $user_id,
			'plan_name'   => sanitize_text_field( $plan_name ),
			'plan_price'  => round( max( 0.0, $price ), 2 ),
			'member_code' => cherry_sports_generate_member_code(),
			'start_date'  => wp_date( 'Y-m-d' ),
			'end_date'    => wp_date( 'Y-m-d', time() + ( max( 1, $days ) * DAY_IN_SECONDS ) ),
			'status'      => 'aktif',
			'created_at'  => current_time( 'mysql' ),
		),
		array( '%d', '%s', '%f', '%s', '%s', '%s', '%s', '%s' )
	);

	return $inserted ? (int) $wpdb->insert_id : false;
}

/**
 * Kullanıcının aktif üyeliği.
 *
 * @param int $user_id Kullanıcı ID.
 */
function cherry_sports_get_active_membership( int $user_id ): ?array {
	global $wpdb;
	$table = cherry_sports_table( 'memberships' );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE user_id = %d AND status = %s ORDER BY end_date DESC, id DESC LIMIT 1", $user_id, 'aktif' ), ARRAY_A );

	return is_array( $row ) ? $row : null;
}

/**
 * Kullanıcının rezervasyonları (user_id veya eşleşen e-posta).
 *
 * @param int    $user_id Kullanıcı ID.
 * @param int    $limit   Adet.
 * @param string $email   İsteğe bağlı kullanıcı e-postası.
 */
function cherry_sports_get_user_bookings( int $user_id, int $limit = 50, string $email = '' ): array {
	global $wpdb;
	$table = cherry_sports_table( 'bookings' );
	$limit = max( 1, $limit );
	$email = sanitize_email( $email );

	if ( '' !== $email ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE user_id = %d OR customer_email = %s ORDER BY booking_date DESC, booking_time DESC, id DESC LIMIT %d",
				$user_id,
				$email,
				$limit
			),
			ARRAY_A
		);
	} else {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE user_id = %d ORDER BY booking_date DESC, booking_time DESC, id DESC LIMIT %d",
				$user_id,
				$limit
			),
			ARRAY_A
		);
	}

	return is_array( $rows ) ? $rows : array();
}

/**
 * Kullanıcının toplam rezervasyon sayısı.
 *
 * @param int    $user_id Kullanıcı ID.
 * @param string $email   İsteğe bağlı kullanıcı e-postası.
 */
function cherry_sports_count_user_bookings( int $user_id, string $email = '' ): int {
	global $wpdb;
	$table = cherry_sports_table( 'bookings' );
	$email = sanitize_email( $email );

	if ( '' !== $email ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$table} WHERE user_id = %d OR customer_email = %s",
				$user_id,
				$email
			)
		);
	}

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE user_id = %d", $user_id ) );
}

/**
 * Rezervasyon tipi etiketleri.
 */
function cherry_sports_booking_type_label( string $type ): string {
	$labels = array(
		'pt_bireysel'    => 'Bireysel PT',
		'pt_grupsal'     => 'Grup PT',
		'salon_kiralama' => 'Salon Kiralama',
	);
	return $labels[ $type ] ?? 'Rezervasyon';
}

/**
 * Durum etiketleri.
 */
function cherry_sports_status_label( string $status ): string {
	$labels = array(
		'onaylandi'    => 'Onaylandı',
		'reddedildi'   => 'Reddedildi',
		'beklemede'    => 'Beklemede',
		'iptal'        => 'İptal Edildi',
		'tamamlandi'   => 'Tamamlandı',
		'aktif'        => 'Aktif',
		'pasif'        => 'Pasif',
		'suresi_doldu' => 'Süresi Doldu',
		'acik'          => 'Açık',
		'dolu'          => 'Kadro Doldu',
		'hazirlaniyor'  => 'Hazırlanıyor',
		'hazir'         => 'Hazır',
		'teslim_edildi' => 'Teslim Edildi',
	);
	return $labels[ $status ] ?? ucfirst( $status );
}

/**
 * Son Kiraz Kafe smoothie siparişleri.
 *
 * @param int $limit Kayıt adedi.
 * @return array<int,array<string,mixed>>
 */
function cherry_sports_get_recent_cafe_orders( int $limit = 15 ): array {
	global $wpdb;
	$table = cherry_sports_table( 'cafe_orders' );
	$limit = max( 1, $limit );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$rows = $wpdb->get_results(
		$wpdb->prepare( "SELECT * FROM {$table} ORDER BY created_at DESC, id DESC LIMIT %d", $limit ),
		ARRAY_A
	);

	return is_array( $rows ) ? $rows : array();
}

/**
 * Tekil maç için oyuncu listesini döndür.
 *
 * @param int $match_id Maç ID.
 * @return array<int,array<string,mixed>>
 */
function cherry_sports_get_match_players( int $match_id ): array {
	if ( $match_id <= 0 ) {
		return array();
	}
	global $wpdb;
	$table = cherry_sports_table( 'match_players' );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$rows = $wpdb->get_results(
		$wpdb->prepare( "SELECT id, match_id, user_id, player_name, joined_at FROM {$table} WHERE match_id = %d ORDER BY joined_at ASC, id ASC", $match_id ),
		ARRAY_A
	);

	return is_array( $rows ) ? $rows : array();
}

/**
 * Açık ve dolu maç ilanlarını katılımcı listesiyle birlikte getir.
 *
 * @param int $current_user_id Mevcut kullanıcı ID.
 * @return array<int,array<string,mixed>>
 */
function cherry_sports_get_matches( int $current_user_id = 0 ): array {
	global $wpdb;
	$matches_table = cherry_sports_table( 'matches' );
	$players_table = cherry_sports_table( 'match_players' );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$matches = $wpdb->get_results(
		$wpdb->prepare( "SELECT * FROM {$matches_table} WHERE status IN (%s, %s) ORDER BY match_date ASC, match_time ASC, id DESC LIMIT 100", 'acik', 'dolu' ),
		ARRAY_A
	);

	if ( ! is_array( $matches ) || empty( $matches ) ) {
		return array();
	}

	$ids          = array_map( static fn( array $m ): int => (int) $m['id'], $matches );
	$placeholders = implode( ',', array_fill( 0, count( $ids ), '%d' ) );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
	$all_players = $wpdb->get_results(
		$wpdb->prepare( "SELECT match_id, user_id, player_name FROM {$players_table} WHERE match_id IN ({$placeholders}) ORDER BY joined_at ASC, id ASC", ...$ids ),
		ARRAY_A
	);

	$grouped = array();
	if ( is_array( $all_players ) ) {
		foreach ( $all_players as $p ) {
			$mid               = (int) $p['match_id'];
			$grouped[ $mid ][] = array(
				'user_id'     => (int) $p['user_id'],
				'player_name' => (string) $p['player_name'],
			);
		}
	}

	foreach ( $matches as &$match ) {
		$mid                     = (int) $match['id'];
		$plist                   = $grouped[ $mid ] ?? array();
		$total                   = max( 1, (int) $match['total_players'] );
		$match['players']        = $plist;
		$match['per_player']     = round( (float) $match['total_price'] / $total, 2 );
		$match['is_joined']      = false;
		if ( $current_user_id > 0 ) {
			foreach ( $plist as $pl ) {
				if ( (int) $pl['user_id'] === $current_user_id ) {
					$match['is_joined'] = true;
					break;
				}
			}
		}
	}
	unset( $match );

	return $matches;
}

/**
 * Belirli üyenin turnike QR giriş geçmişi.
 *
 * @param int    $user_id     Kullanıcı ID.
 * @param string $member_code İsteğe bağlı üye kodu.
 * @param int    $limit       Kayıt adedi.
 * @return array<int,array<string,mixed>>
 */
function cherry_sports_get_user_checkins( int $user_id, string $member_code = '', int $limit = 10 ): array {
	global $wpdb;
	$table       = cherry_sports_table( 'checkins' );
	$limit       = max( 1, $limit );
	$member_code = trim( sanitize_text_field( $member_code ) );

	if ( '' !== $member_code ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE user_id = %d OR member_code = %s ORDER BY checked_in_at DESC, id DESC LIMIT %d",
				$user_id,
				$member_code,
				$limit
			),
			ARRAY_A
		);
	} else {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE user_id = %d ORDER BY checked_in_at DESC, id DESC LIMIT %d",
				$user_id,
				$limit
			),
			ARRAY_A
		);
	}

	return is_array( $rows ) ? $rows : array();
}

/**
 * Son turnike giriş kayıtları (admin QR kontrol paneli için).
 *
 * @param int $limit Kayıt adedi.
 * @return array<int,array<string,mixed>>
 */
function cherry_sports_get_recent_checkins( int $limit = 15 ): array {
	global $wpdb;
	$table = cherry_sports_table( 'checkins' );
	$limit = max( 1, $limit );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$rows = $wpdb->get_results(
		$wpdb->prepare( "SELECT * FROM {$table} ORDER BY checked_in_at DESC, id DESC LIMIT %d", $limit ),
		ARRAY_A
	);

	return is_array( $rows ) ? $rows : array();
}
