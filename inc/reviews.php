<?php
/**
 * Cherry Sports — Yıldızlı Değerlendirme & Üye Yorumları Sistemi.
 *
 * @package CherrySports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * İlk kurulumda antrenör ve salonlar için 6 gerçekçi Türkçe değerlendirme yükle (idempotent).
 */
function cherry_sports_seed_reviews(): void {
	if ( get_option( 'cherry_reviews_seeded_v1' ) ) {
		return;
	}

	global $wpdb;
	$table = cherry_sports_table( 'reviews' );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) );
	if ( $exists !== $table ) {
		cherry_sports_create_tables();
	}

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
	if ( $count > 0 ) {
		update_option( 'cherry_reviews_seeded_v1', current_time( 'mysql' ), true );
		return;
	}

	$trainers = get_posts(
		array(
			'post_type'      => 'egitmen',
			'posts_per_page' => 4,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
			'no_found_rows'  => true,
		)
	);
	$halls = get_posts(
		array(
			'post_type'      => 'salon',
			'posts_per_page' => 4,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
			'no_found_rows'  => true,
		)
	);

	$suheyp    = get_user_by( 'login', 'uye_demo' );
	$suheyp_id = $suheyp instanceof WP_User ? (int) $suheyp->ID : 0;
	$now_ts    = current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested

	$seed_data = array();

	if ( isset( $trainers[0] ) ) {
		$seed_data[] = array(
			'user_id'     => $suheyp_id,
			'author_name' => 'Suheyp',
			'target_type' => 'egitmen',
			'target_id'   => (int) $trainers[0]->ID,
			'rating'      => 5,
			'comment'     => 'Postür analizi ve reformer seanslarında inanılmaz titiz. 6 haftada sırt ağrılarım neredeyse tamamen kayboldu!',
			'days_ago'    => 6,
		);
		$seed_data[] = array(
			'user_id'     => 0,
			'author_name' => 'Elif Yılmaz',
			'target_type' => 'egitmen',
			'target_id'   => (int) $trainers[0]->ID,
			'rating'      => 5,
			'comment'     => 'Enerjisi ve hareket tekniklerini anlatışı harika. Her dersin sonunda kendimi hem güçlü hem esnek hissediyorum.',
			'days_ago'    => 3,
		);
	}

	if ( isset( $trainers[1] ) ) {
		$seed_data[] = array(
			'user_id'     => 0,
			'author_name' => 'Caner Aydın',
			'target_type' => 'egitmen',
			'target_id'   => (int) $trainers[1]->ID,
			'rating'      => 5,
			'comment'     => 'Kişiye özel fonksiyonel antrenman planı sayesinde güç değerlerim ciddi oranda arttı. Kesinlikle tavsiye ederim.',
			'days_ago'    => 5,
		);
	}

	if ( isset( $halls[0] ) ) {
		$seed_data[] = array(
			'user_id'     => $suheyp_id,
			'author_name' => 'Suheyp',
			'target_type' => 'salon',
			'target_id'   => (int) $halls[0]->ID,
			'rating'      => 5,
			'comment'     => 'Doğal gün ışığı, yerden ısıtması ve son model reformer ekipmanlarıyla İstanbul\'daki en ferah stüdyo.',
			'days_ago'    => 4,
		);
	}

	if ( isset( $halls[1] ) ) {
		$seed_data[] = array(
			'user_id'     => 0,
			'author_name' => 'Deniz Koç',
			'target_type' => 'salon',
			'target_id'   => (int) $halls[1]->ID,
			'rating'      => 5,
			'comment'     => 'Ekipman çeşitliliği mükemmel, yoğun saatlerde bile sıra beklemeden tüm ağırlık istasyonlarını rahatça kullanabiliyorum.',
			'days_ago'    => 2,
		);
	}

	if ( isset( $halls[2] ) ) {
		$seed_data[] = array(
			'user_id'     => 0,
			'author_name' => 'Melis Demir',
			'target_type' => 'salon',
			'target_id'   => (int) $halls[2]->ID,
			'rating'      => 4,
			'comment'     => 'Bahçe manzarası ve sessiz akustiği yoga ve esneme dersleri için muhteşem bir atmosfer yaratıyor.',
			'days_ago'    => 1,
		);
	}

	foreach ( $seed_data as $item ) {
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$table,
			array(
				'user_id'     => (int) $item['user_id'],
				'author_name' => (string) $item['author_name'],
				'target_type' => (string) $item['target_type'],
				'target_id'   => (int) $item['target_id'],
				'rating'      => (int) $item['rating'],
				'comment'     => (string) $item['comment'],
				'created_at'  => gmdate( 'Y-m-d H:i:s', $now_ts - ( (int) $item['days_ago'] * DAY_IN_SECONDS ) ),
			),
			array( '%d', '%s', '%s', '%d', '%d', '%s', '%s' )
		);
	}

	update_option( 'cherry_reviews_seeded_v1', current_time( 'mysql' ), true );
}
add_action( 'init', 'cherry_sports_seed_reviews', 32 );

/**
 * Belirli bir antrenör veya salon için ortalama puan ve değerlendirme sayısı.
 *
 * @param string $target_type egitmen | salon.
 * @param int    $target_id   Yazı ID.
 * @return array{avg:float,count:int,formatted:string}
 */
function cherry_sports_get_rating_summary( string $target_type, int $target_id ): array {
	static $cache = array();

	$key = $target_type . ':' . $target_id;
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}

	if ( $target_id <= 0 ) {
		return array( 'avg' => 0.0, 'count' => 0, 'formatted' => '' );
	}

	global $wpdb;
	$table = cherry_sports_table( 'reviews' );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$row = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT AVG(rating) AS avg_rating, COUNT(*) AS total FROM {$table} WHERE target_type = %s AND target_id = %d",
			$target_type,
			$target_id
		),
		ARRAY_A
	);

	$cnt = is_array( $row ) ? (int) ( $row['total'] ?? 0 ) : 0;
	$avg = ( $cnt > 0 && is_array( $row ) ) ? round( (float) ( $row['avg_rating'] ?? 0.0 ), 1 ) : 0.0;

	$cache[ $key ] = array(
		'avg'       => $avg,
		'count'     => $cnt,
		'formatted' => $cnt > 0 ? number_format( $avg, 1, '.', '' ) : '',
	);

	return $cache[ $key ];
}

/**
 * Kartlar ve başlıklar için yıldızlı ortalama puan rozeti HTML'i.
 *
 * @param string $target_type egitmen | salon.
 * @param int    $target_id   Yazı ID.
 * @param bool   $with_count  Değerlendirme sayısını parantez içinde göster.
 */
function cherry_sports_render_rating_pill( string $target_type, int $target_id, bool $with_count = true ): string {
	$summary = cherry_sports_get_rating_summary( $target_type, $target_id );
	if ( $summary['count'] <= 0 ) {
		return '';
	}

	$text = $with_count
		? sprintf( '★ %s (%d)', $summary['formatted'], $summary['count'] )
		: sprintf( '★ %s', $summary['formatted'] );

	return sprintf(
		'<span class="rating-pill" data-rating-summary="%1$s-%2$d" aria-label="%3$s">%4$s</span>',
		esc_attr( $target_type ),
		$target_id,
		esc_attr( sprintf( '5 üzerinden %s yıldız (%d değerlendirme)', $summary['formatted'], $summary['count'] ) ),
		esc_html( $text )
	);
}

/**
 * Belirli bir antrenör veya salona ait yorumları getir.
 *
 * @param string $target_type egitmen | salon.
 * @param int    $target_id   Yazı ID.
 * @param int    $limit       Adet.
 * @return array<int,array<string,mixed>>
 */
function cherry_sports_get_reviews( string $target_type, int $target_id, int $limit = 30 ): array {
	global $wpdb;
	$table = cherry_sports_table( 'reviews' );
	$limit = max( 1, $limit );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT * FROM {$table} WHERE target_type = %s AND target_id = %d ORDER BY created_at DESC, id DESC LIMIT %d",
			$target_type,
			$target_id,
			$limit
		),
		ARRAY_A
	);

	return is_array( $rows ) ? $rows : array();
}

/**
 * Tüm yorumları getir (wp-admin moderasyonu için).
 *
 * @param int $limit Adet.
 * @return array<int,array<string,mixed>>
 */
function cherry_sports_get_all_reviews( int $limit = 100 ): array {
	global $wpdb;
	$table = cherry_sports_table( 'reviews' );
	$limit = max( 1, $limit );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$rows = $wpdb->get_results(
		$wpdb->prepare( "SELECT * FROM {$table} ORDER BY created_at DESC, id DESC LIMIT %d", $limit ),
		ARRAY_A
	);

	return is_array( $rows ) ? $rows : array();
}

/**
 * Tekil antrenör ve salon sayfalarında "Üye Değerlendirmeleri" bölümünü render et.
 *
 * @param string $target_type egitmen | salon.
 * @param int    $target_id   Yazı ID.
 */
function cherry_sports_render_reviews_section( string $target_type, int $target_id ): void {
	$summary = cherry_sports_get_rating_summary( $target_type, $target_id );
	$reviews = cherry_sports_get_reviews( $target_type, $target_id, 30 );
	$title   = 'egitmen' === $target_type ? 'Bu antrenör hakkındaki gerçek üye görüşleri' : 'Bu salon hakkındaki gerçek üye görüşleri';
	?>
	<section class="section" id="uye-degerlendirmeleri" aria-labelledby="reviews-section-title" data-reviews-section data-target-type="<?php echo esc_attr( $target_type ); ?>" data-target-id="<?php echo esc_attr( (string) $target_id ); ?>">
		<div class="reviews-box glass reveal">
			<header class="reviews-box__head">
				<div class="reviews-box__head-copy">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'star', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						Doğrulanmış Üye Puanları
					</span>
					<h2 class="section-title" id="reviews-section-title">Üye Değerlendirmeleri</h2>
					<p class="section-lead"><?php echo esc_html( $title ); ?></p>
				</div>

				<div class="reviews-avg-box" data-reviews-avg-box>
					<strong class="reviews-avg-box__score" data-reviews-avg-score><?php echo esc_html( $summary['count'] > 0 ? $summary['formatted'] : '—' ); ?></strong>
					<div class="reviews-avg-box__meta">
						<span class="reviews-stars-inline" aria-hidden="true">★★★★★</span>
						<span data-reviews-avg-count><?php echo esc_html( $summary['count'] > 0 ? sprintf( '%d Değerlendirme', $summary['count'] ) : 'İlk yorumu sen yaz' ); ?></span>
					</div>
				</div>
			</header>

			<div class="reviews-layout">
				<!-- DEĞERLENDİRME FORMU -->
				<form class="form review-form" data-review-form novalidate>
					<input type="hidden" name="target_type" value="<?php echo esc_attr( $target_type ); ?>">
					<input type="hidden" name="target_id" value="<?php echo esc_attr( (string) $target_id ); ?>">
					<input type="hidden" name="rating" value="5" data-star-value>

					<h3 class="review-form__title">Değerlendirme Yaz</h3>

					<div class="field">
						<span class="field__label">Puanınız <span class="field__req">*</span></span>
						<div class="star-picker" role="radiogroup" aria-label="1 ile 5 arası yıldız puanı" data-star-picker>
							<?php for ( $s = 1; $s <= 5; $s++ ) : ?>
								<button
									type="button"
									class="star-picker__btn is-active"
									data-star-btn="<?php echo esc_attr( (string) $s ); ?>"
									aria-label="<?php echo esc_attr( $s . ' yıldız' ); ?>"
									aria-checked="<?php echo 5 === $s ? 'true' : 'false'; ?>"
									role="radio"
								>★</button>
							<?php endfor; ?>
							<span class="star-picker__label" data-star-label>5 / 5 — Mükemmel</span>
						</div>
					</div>

					<div class="field">
						<label class="field__label" for="cherry-review-comment">Yorumunuz <span class="field__req">*</span></label>
						<textarea
							class="input input--area"
							id="cherry-review-comment"
							name="comment"
							rows="3"
							required
							minlength="5"
							maxlength="1000"
							placeholder="Deneyiminizi, memnuniyetinizi ve diğer üyelere tavsiyelerinizi paylaşın…"
						></textarea>
					</div>

					<div class="form-feedback" data-review-feedback aria-live="polite"></div>

					<button type="submit" class="btn btn--primary cherry-magnetic btn--block" data-review-submit>
						<?php echo cherry_sports_icon( 'star', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>Değerlendirmeyi Gönder</span>
					</button>
				</form>

				<!-- YORUM LİSTESİ -->
				<div class="reviews-feed">
					<ul class="review-items-list" role="list" data-reviews-list>
						<?php if ( empty( $reviews ) ) : ?>
							<li class="review-empty-item" data-reviews-empty>Henüz değerlendirme yapılmamış. Deneyiminizi paylaşan ilk üye olun!</li>
						<?php else : ?>
							<?php foreach ( $reviews as $rev ) : ?>
								<?php
								$r_rating = max( 1, min( 5, (int) ( $rev['rating'] ?? 5 ) ) );
								$r_author = (string) ( $rev['author_name'] ?? 'Üye' );
								$r_raw_dt = (string) ( $rev['created_at'] ?? '' );
								$r_date   = '' !== $r_raw_dt ? (string) mysql2date( 'd.m.Y', $r_raw_dt ) : '';
								?>
								<li class="review-feed-card">
									<div class="review-feed-card__top">
										<div class="review-feed-card__author">
											<span class="review-avatar review-avatar--sm" aria-hidden="true"><?php echo esc_html( cherry_sports_initials( $r_author ) ); ?></span>
											<div>
												<strong><?php echo esc_html( $r_author ); ?></strong>
												<?php if ( '' !== $r_date ) : ?>
													<span><?php echo esc_html( $r_date ); ?></span>
												<?php endif; ?>
											</div>
										</div>
										<span class="review-feed-stars" aria-label="<?php echo esc_attr( '5 üzerinden ' . $r_rating . ' yıldız' ); ?>">
											<?php echo esc_html( str_repeat( '★', $r_rating ) . str_repeat( '☆', 5 - $r_rating ) ); ?>
										</span>
									</div>
									<p class="review-feed-card__body"><?php echo esc_html( (string) ( $rev['comment'] ?? '' ) ); ?></p>
								</li>
							<?php endforeach; ?>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<?php
}

/**
 * AJAX: Yeni yıldızlı değerlendirme gönder (Üye girişi zorunlu).
 */
function cherry_sports_ajax_submit_review(): void {
	cherry_sports_require_ajax_auth();
	check_ajax_referer( 'cherry_sports_ajax', 'nonce' );

	$target_type = isset( $_POST['target_type'] ) ? sanitize_key( wp_unslash( $_POST['target_type'] ) ) : '';
	$target_id   = isset( $_POST['target_id'] ) ? absint( wp_unslash( $_POST['target_id'] ) ) : 0;
	$rating      = isset( $_POST['rating'] ) ? absint( wp_unslash( $_POST['rating'] ) ) : 0;
	$comment     = isset( $_POST['comment'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['comment'] ) ) ) : '';

	if ( ! in_array( $target_type, array( 'egitmen', 'salon' ), true ) ) {
		wp_send_json_error( array( 'message' => 'Geçersiz değerlendirme hedefi.' ), 400 );
	}

	$post = $target_id > 0 ? get_post( $target_id ) : null;
	if ( ! $post instanceof WP_Post || $post->post_type !== $target_type || 'publish' !== $post->post_status ) {
		wp_send_json_error( array( 'message' => 'Değerlendirilecek kayıt bulunamadı.' ), 404 );
	}

	if ( $rating < 1 || $rating > 5 ) {
		wp_send_json_error( array( 'message' => 'Lütfen 1 ile 5 arasında bir yıldız puanı seçin.' ), 400 );
	}

	if ( mb_strlen( $comment, 'UTF-8' ) < 5 ) {
		wp_send_json_error( array( 'message' => 'Lütfen en az 5 karakterlik bir yorum yazın.' ), 400 );
	}
	if ( mb_strlen( $comment, 'UTF-8' ) > 1000 ) {
		$comment = mb_substr( $comment, 0, 1000, 'UTF-8' );
	}

	$user        = wp_get_current_user();
	$author_name = '' !== trim( (string) $user->display_name ) ? (string) $user->display_name : (string) $user->user_login;
	$now_mysql   = current_time( 'mysql' );

	global $wpdb;
	$table  = cherry_sports_table( 'reviews' );
	$exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( $exists !== $table ) {
		cherry_sports_create_tables();
	}

	$inserted = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$table,
		array(
			'user_id'     => (int) $user->ID,
			'author_name' => $author_name,
			'target_type' => $target_type,
			'target_id'   => $target_id,
			'rating'      => $rating,
			'comment'     => $comment,
			'created_at'  => $now_mysql,
		),
		array( '%d', '%s', '%s', '%d', '%d', '%s', '%s' )
	);

	if ( ! $inserted ) {
		wp_send_json_error( array( 'message' => 'Değerlendirmeniz kaydedilirken bir sorun oluştu. Lütfen tekrar deneyin.' ), 500 );
	}

	// Güncel ortalamayı doğrudan hesapla.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$row = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT AVG(rating) AS avg_rating, COUNT(*) AS total FROM {$table} WHERE target_type = %s AND target_id = %d",
			$target_type,
			$target_id
		),
		ARRAY_A
	);
	$total = is_array( $row ) ? (int) ( $row['total'] ?? 1 ) : 1;
	$avg   = is_array( $row ) ? round( (float) ( $row['avg_rating'] ?? $rating ), 1 ) : (float) $rating;

	wp_send_json_success(
		array(
			'message' => 'Değerlendirmeniz başarıyla yayınlandı! Görüşünüz için teşekkür ederiz.',
			'review'  => array(
				'id'          => (int) $wpdb->insert_id,
				'author_name' => $author_name,
				'initials'    => cherry_sports_initials( $author_name ),
				'rating'      => $rating,
				'comment'     => $comment,
				'date'        => (string) mysql2date( 'd.m.Y', $now_mysql ),
			),
			'summary' => array(
				'avg'       => $avg,
				'count'     => $total,
				'formatted' => number_format( $avg, 1, '.', '' ),
			),
		)
	);
}
add_action( 'wp_ajax_cherry_submit_review', 'cherry_sports_ajax_submit_review' );
add_action( 'wp_ajax_nopriv_cherry_submit_review', 'cherry_sports_ajax_auth_required' );
