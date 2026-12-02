<?php
/**
 * Template Name: Rakip Bul
 *
 * Rakip & Takım Arkadaşı Bul — canlı maç ilanları, kişi başı otomatik saha ücreti bölme ve AJAX katılım.
 *
 * @package CherrySports
 */

$cherry_sports_user_id   = get_current_user_id();
$cherry_sports_logged_in = is_user_logged_in();
$cherry_sports_matches   = function_exists( 'cherry_sports_get_matches' ) ? cherry_sports_get_matches( $cherry_sports_user_id ) : array();
$cherry_sports_rakip_url = cherry_sports_page_url( 'rakip-bul' );
$cherry_sports_login_url = add_query_arg( 'redirect_to', rawurlencode( $cherry_sports_rakip_url ), cherry_sports_page_url( 'giris-yap' ) );
$cherry_sports_reg_url   = cherry_sports_page_url( 'kayit-ol' );

$cherry_sports_open_count   = 0;
$cherry_sports_needed_spots = 0;
foreach ( $cherry_sports_matches as $cherry_sports_m ) {
	if ( 'acik' === (string) $cherry_sports_m['status'] ) {
		$cherry_sports_open_count++;
		$cherry_sports_needed_spots += max( 0, (int) $cherry_sports_m['total_players'] - (int) $cherry_sports_m['current_players'] );
	}
}

$cherry_sports_sport_list = array( 'Futbol', 'Basketbol', 'Tenis', 'Voleybol', 'Masa Tenisi' );
$cherry_sports_level_list = array( 'Başlangıç', 'Orta', 'İleri' );
$cherry_sports_courts     = array(
	'Açık Futbol Sahası',
	'Kapalı Futbol Sahası',
	'Kapalı Basketbol Sahası 1',
	'Kapalı Basketbol Sahası 2',
	'Açık Tenis Kortu',
	'Kapalı Tenis Kortu',
	'Kapalı Voleybol Sahası',
	'Açık Voleybol Sahası',
	'Masa Tenisi Alanı',
);

get_header();
?>

<div class="shell page-shell match-page" data-matchmaking-root data-logged-in="<?php echo $cherry_sports_logged_in ? '1' : '0'; ?>" data-login-url="<?php echo esc_url( $cherry_sports_login_url ); ?>" data-register-url="<?php echo esc_url( $cherry_sports_reg_url ); ?>">
	<!-- 1. HERO -->
	<header class="match-hero glass reveal">
		<div class="match-hero__copy">
			<span class="eyebrow">
				<?php echo cherry_sports_icon( 'users', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				Cherry Sports Topluluk Eşleşmesi
			</span>
			<h1 class="page-title">Rakip &amp; Takım Arkadaşı Bul</h1>
			<p class="page-lead">Eksik oyuncunu saniyeler içinde tamamla, seviyene uygun maçlara katıl ve toplam saha ücretini oyuncular arasında otomatik böl.</p>
			<div class="cluster">
				<button type="button" class="btn btn--primary cherry-magnetic" data-match-toggle-form aria-expanded="false" aria-controls="cherry-create-match-panel">
					<?php echo cherry_sports_icon( 'plus', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>+ Yeni Maç İlanı Oluştur</span>
				</button>
				<a class="btn btn--ghost" href="#acik-maclar">
					<span>Açık Maçları İncele</span>
					<?php echo cherry_sports_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</div>

		<div class="match-hero__stats" aria-label="Canlı maç özeti">
			<div class="match-mini-stat">
				<strong data-match-open-count><?php echo esc_html( (string) $cherry_sports_open_count ); ?></strong>
				<span>Açık Maç İlanı</span>
			</div>
			<div class="match-mini-stat">
				<strong data-match-needed-count><?php echo esc_html( (string) $cherry_sports_needed_spots ); ?></strong>
				<span>Aranan Oyuncu</span>
			</div>
			<div class="match-mini-stat">
				<strong>5</strong>
				<span>Farklı Branş</span>
			</div>
		</div>
	</header>

	<!-- 2. + YENİ MAÇ İLANI OLUŞTUR (AÇILIR GLASSMORPHISM PANEL) -->
	<section class="match-creator glass" id="cherry-create-match-panel" data-match-form-panel hidden aria-labelledby="create-match-title">
		<div class="match-creator__head">
			<div>
				<span class="eyebrow">
					<?php echo cherry_sports_icon( 'trophy', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					Yeni İlan
				</span>
				<h2 class="section-title" id="create-match-title">Yeni Maç İlanı Oluştur</h2>
			</div>
			<button type="button" class="match-creator__close" data-match-close-form aria-label="Formu kapat">
				<?php echo cherry_sports_icon( 'close', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>

		<form class="form match-form" data-create-match-form novalidate>
			<div class="match-form__grid">
				<div class="field">
					<label class="field__label" for="mf-sport">Branş <span class="field__req">*</span></label>
					<select class="input" id="mf-sport" name="sport_type" required>
						<?php foreach ( $cherry_sports_sport_list as $cherry_sports_sp ) : ?>
							<option value="<?php echo esc_attr( $cherry_sports_sp ); ?>"><?php echo esc_html( $cherry_sports_sp ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="field">
					<label class="field__label" for="mf-court">Saha / Salon <span class="field__req">*</span></label>
					<input class="input" type="text" id="mf-court" name="court_name" list="cherry-courts-list" required placeholder="Örn: Açık Futbol Sahası" value="Açık Futbol Sahası">
					<datalist id="cherry-courts-list">
						<?php foreach ( $cherry_sports_courts as $cherry_sports_ct ) : ?>
							<option value="<?php echo esc_attr( $cherry_sports_ct ); ?>">
						<?php endforeach; ?>
					</datalist>
				</div>

				<div class="field">
					<label class="field__label" for="mf-level">Seviye <span class="field__req">*</span></label>
					<select class="input" id="mf-level" name="skill_level" required>
						<?php foreach ( $cherry_sports_level_list as $cherry_sports_lv ) : ?>
							<option value="<?php echo esc_attr( $cherry_sports_lv ); ?>"<?php selected( 'Orta', $cherry_sports_lv ); ?>><?php echo esc_html( $cherry_sports_lv ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="field">
					<label class="field__label" for="mf-date">Tarih <span class="field__req">*</span></label>
					<input class="input" type="date" id="mf-date" name="match_date" required min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( wp_date( 'Y-m-d', time() + DAY_IN_SECONDS ) ); ?>">
				</div>

				<div class="field">
					<label class="field__label" for="mf-time">Saat <span class="field__req">*</span></label>
					<input class="input" type="time" id="mf-time" name="match_time" required value="20:00">
				</div>

				<div class="field">
					<label class="field__label" for="mf-players">Toplam Oyuncu Sayısı <span class="field__req">*</span></label>
					<input class="input" type="number" id="mf-players" name="total_players" min="2" max="30" step="1" value="10" required data-split-players>
				</div>

				<div class="field">
					<label class="field__label" for="mf-price">Toplam Saha Ücreti (₺) <span class="field__req">*</span></label>
					<input class="input" type="number" id="mf-price" name="total_price" min="0" step="50" value="1500" required data-split-price>
				</div>

				<div class="field match-split-live" aria-live="polite">
					<span class="match-split-live__label">Otomatik Ücret Bölme Önizlemesi</span>
					<strong class="match-split-live__value" data-split-preview>Otomatik Kişi Başı Ücret: 150 ₺</strong>
				</div>

				<div class="field match-form__full">
					<label class="field__label" for="mf-notes">Maç Notu (Opsiyonel)</label>
					<textarea class="input" id="mf-notes" name="notes" rows="2" placeholder="Örn: 5v5 halı saha, kaleciler dahil, centilmence bir oyun arıyoruz."></textarea>
				</div>
			</div>

			<div class="form-feedback" data-create-match-feedback aria-live="polite"></div>

			<div class="cluster">
				<button type="submit" class="btn btn--primary cherry-magnetic" data-create-match-submit>
					<?php echo cherry_sports_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>Maç İlanını Yayınla</span>
				</button>
				<button type="button" class="btn btn--ghost" data-match-close-form>Vazgeç</button>
			</div>
		</form>
	</section>

	<!-- 3. FİLTRE ÇUBUĞU -->
	<section class="match-filters glass reveal" id="acik-maclar" aria-label="Maç filtreleri">
		<div class="match-filters__group">
			<span class="match-filters__label">Branş:</span>
			<div class="filter-bar" role="group" aria-label="Branş filtresi">
				<button type="button" class="filter-pill is-active" data-match-sport-filter="tumu" aria-pressed="true">Tümü</button>
				<?php foreach ( $cherry_sports_sport_list as $cherry_sports_sp ) : ?>
					<button type="button" class="filter-pill" data-match-sport-filter="<?php echo esc_attr( $cherry_sports_sp ); ?>" aria-pressed="false"><?php echo esc_html( $cherry_sports_sp ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="match-filters__group">
			<span class="match-filters__label">Seviye:</span>
			<div class="filter-bar" role="group" aria-label="Seviye filtresi">
				<button type="button" class="filter-pill is-active" data-match-level-filter="tumu" aria-pressed="true">Tümü</button>
				<?php foreach ( $cherry_sports_level_list as $cherry_sports_lv ) : ?>
					<button type="button" class="filter-pill" data-match-level-filter="<?php echo esc_attr( $cherry_sports_lv ); ?>" aria-pressed="false"><?php echo esc_html( $cherry_sports_lv ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<div class="form-feedback" data-match-global-feedback aria-live="polite"></div>

	<!-- 4. MAÇ İLANLARI IZGARASI -->
	<div class="match-grid" data-matches-grid>
		<?php foreach ( $cherry_sports_matches as $cherry_sports_idx => $cherry_sports_match ) : ?>
			<?php
			$cherry_sports_mid     = (int) $cherry_sports_match['id'];
			$cherry_sports_cur     = (int) $cherry_sports_match['current_players'];
			$cherry_sports_tot     = max( 1, (int) $cherry_sports_match['total_players'] );
			$cherry_sports_pct     = min( 100, (int) round( ( $cherry_sports_cur / $cherry_sports_tot ) * 100 ) );
			$cherry_sports_is_full = ( $cherry_sports_cur >= $cherry_sports_tot || 'dolu' === (string) $cherry_sports_match['status'] );
			$cherry_sports_joined  = ! empty( $cherry_sports_match['is_joined'] );
			$cherry_sports_left    = max( 0, $cherry_sports_tot - $cherry_sports_cur );
			$cherry_sports_players = is_array( $cherry_sports_match['players'] ?? null ) ? $cherry_sports_match['players'] : array();
			$cherry_sports_per     = (float) ( $cherry_sports_match['per_player'] ?? 0.0 );
			$cherry_sports_tprice  = (float) ( $cherry_sports_match['total_price'] ?? 0.0 );
			?>
			<article
				class="match-card glass cherry-tilt-card reveal<?php echo $cherry_sports_is_full ? ' is-full' : ''; ?><?php echo $cherry_sports_joined ? ' is-joined' : ''; ?>"
				style="--reveal-delay: <?php echo esc_attr( (string) ( ( $cherry_sports_idx % 4 ) * 60 ) ); ?>ms"
				data-match-card="<?php echo esc_attr( (string) $cherry_sports_mid ); ?>"
				data-match-sport="<?php echo esc_attr( (string) $cherry_sports_match['sport_type'] ); ?>"
				data-match-level="<?php echo esc_attr( (string) $cherry_sports_match['skill_level'] ); ?>"
			>
				<div class="match-card__top">
					<span class="pill pill--cherry"><?php echo esc_html( (string) $cherry_sports_match['sport_type'] ); ?></span>
					<div class="cluster">
						<span class="pill pill--cream"><?php echo esc_html( (string) $cherry_sports_match['skill_level'] ); ?></span>
						<span class="status-badge <?php echo $cherry_sports_is_full ? 'status-badge--cancel' : 'status-badge--ok'; ?>" data-match-status-badge>
							<?php echo esc_html( $cherry_sports_is_full ? 'Kadro Doldu' : 'Açık' ); ?>
						</span>
					</div>
				</div>

				<div class="match-card__head">
					<h3 class="match-card__title"><?php echo esc_html( (string) $cherry_sports_match['court_name'] ); ?></h3>
					<div class="match-card__meta">
						<span>
							<?php echo cherry_sports_icon( 'calendar', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php echo esc_html( cherry_sports_format_date( (string) $cherry_sports_match['match_date'] ) ); ?>
						</span>
						<span>
							<?php echo cherry_sports_icon( 'clock', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php echo esc_html( (string) $cherry_sports_match['match_time'] ); ?>
						</span>
						<span>
							<?php echo cherry_sports_icon( 'user', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php echo esc_html( (string) $cherry_sports_match['creator_name'] ); ?>
						</span>
					</div>
				</div>

				<div class="match-price-box">
					<div class="match-price-box__main">
						<span class="match-price-box__tag">Otomatik Bölünmüş Ücret</span>
						<strong class="match-price-box__split">Kişi Başı: <?php echo esc_html( number_format( $cherry_sports_per, 0, ',', '.' ) ); ?> ₺</strong>
					</div>
					<span class="match-price-box__total">Toplam: <?php echo esc_html( number_format( $cherry_sports_tprice, 0, ',', '.' ) ); ?> ₺</span>
				</div>

				<div class="match-progress">
					<div class="match-progress__row">
						<strong data-match-count-text><?php echo esc_html( sprintf( '%d/%d Oyuncu', $cherry_sports_cur, $cherry_sports_tot ) ); ?></strong>
						<span data-match-left-text><?php echo esc_html( $cherry_sports_left > 0 ? sprintf( '%d kişi aranıyor', $cherry_sports_left ) : 'Kadro tamamlandı' ); ?></span>
					</div>
					<div class="match-progress__track" aria-hidden="true">
						<span class="match-progress__fill" data-match-bar style="width: <?php echo esc_attr( (string) $cherry_sports_pct ); ?>%"></span>
					</div>
				</div>

				<?php if ( ! empty( $cherry_sports_match['notes'] ) ) : ?>
					<p class="match-card__notes"><?php echo esc_html( (string) $cherry_sports_match['notes'] ); ?></p>
				<?php endif; ?>

				<div class="match-players">
					<span class="match-players__label">Katılan Oyuncular</span>
					<ul class="match-players__list" role="list" data-match-players>
						<?php foreach ( $cherry_sports_players as $cherry_sports_pl ) : ?>
							<li class="match-player-chip"><?php echo esc_html( (string) $cherry_sports_pl['player_name'] ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="match-card__foot">
					<?php if ( $cherry_sports_joined ) : ?>
						<button type="button" class="btn btn--ghost btn--block" data-toggle-match-join="<?php echo esc_attr( (string) $cherry_sports_mid ); ?>">
							<span>Maçtan Ayrıl</span>
						</button>
					<?php elseif ( $cherry_sports_is_full ) : ?>
						<button type="button" class="btn btn--cream btn--block" data-toggle-match-join="<?php echo esc_attr( (string) $cherry_sports_mid ); ?>" disabled>
							<span>Kadro Doldu</span>
						</button>
					<?php else : ?>
						<button type="button" class="btn btn--primary cherry-magnetic btn--block" data-toggle-match-join="<?php echo esc_attr( (string) $cherry_sports_mid ); ?>">
							<?php echo cherry_sports_icon( 'check', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>Maça Katıl</span>
						</button>
					<?php endif; ?>
				</div>
			</article>
		<?php endforeach; ?>
	</div>

	<div class="empty-state glass" data-match-empty <?php echo ! empty( $cherry_sports_matches ) ? 'hidden' : ''; ?>>
		<span class="empty-state__icon"><?php echo cherry_sports_icon( 'trophy', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<p><strong>Bu filtrelere uygun açık maç bulunamadı.</strong></p>
		<p>Farklı bir branş seçebilir veya hemen kendi maç ilanınızı oluşturabilirsiniz.</p>
	</div>
</div>

<?php
get_footer();
