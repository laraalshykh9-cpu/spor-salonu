<?php
/**
 * Template Name: Üye Paneli
 *
 * Phase 3 Tam Özellikli Üye Paneli:
 * - Karşılama çubuğu & durum rozeti
 * - 3D İnteraktif Dijital Üyelik Kartı + %100 Çevrimdışı QR Kod + Yazdır/İndir
 * - Aktif Üyelik Bilgilerim
 * - Randevularım ve Rezervasyonlarım (filtreleme + AJAX İptal Et)
 *
 * @package CherrySports
 */

if ( ! is_user_logged_in() ) {
	wp_safe_redirect( add_query_arg( 'oturum', 'gerekli', cherry_sports_page_url( 'giris-yap' ) ) );
	exit;
}

$cherry_sports_user       = wp_get_current_user();
$cherry_sports_email      = (string) $cherry_sports_user->user_email;
$cherry_sports_is_admin   = current_user_can( 'manage_options' );
$cherry_sports_membership = cherry_sports_get_active_membership( (int) $cherry_sports_user->ID );
$cherry_sports_bookings   = cherry_sports_get_user_bookings( (int) $cherry_sports_user->ID, 50, $cherry_sports_email );
$cherry_sports_checkins   = function_exists( 'cherry_sports_get_user_checkins' )
	? cherry_sports_get_user_checkins( (int) $cherry_sports_user->ID, $cherry_sports_membership ? (string) $cherry_sports_membership['member_code'] : '', 10 )
	: array();
$cherry_sports_lb_rank    = function_exists( 'cherry_sports_get_user_leaderboard_rank' )
	? cherry_sports_get_user_leaderboard_rank( (int) $cherry_sports_user->ID )
	: array(
		'rank'         => 0,
		'points'       => 0,
		'checkins'     => 0,
		'bookings'     => 0,
		'matches'      => 0,
		'cafe_orders'  => 0,
		'total_ranked' => 0,
	);
$cherry_sports_total      = count( $cherry_sports_bookings );
$cherry_sports_active_bk  = 0;
foreach ( $cherry_sports_bookings as $cherry_sports_bk ) {
	if ( 'iptal' !== $cherry_sports_bk['status'] ) {
		$cherry_sports_active_bk++;
	}
}

$cherry_sports_name      = '' !== trim( (string) $cherry_sports_user->first_name ) ? $cherry_sports_user->first_name : $cherry_sports_user->display_name;
$cherry_sports_phone     = (string) get_user_meta( $cherry_sports_user->ID, 'cherry_phone', true );
$cherry_sports_days_left = 0;
$cherry_sports_qr_data   = '';

if ( $cherry_sports_membership ) {
	$cherry_sports_end       = strtotime( $cherry_sports_membership['end_date'] . ' 23:59:59' );
	$cherry_sports_days_left = $cherry_sports_end ? max( 0, (int) ceil( ( $cherry_sports_end - current_time( 'timestamp' ) ) / DAY_IN_SECONDS ) ) : 0; // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested
	$cherry_sports_qr_data   = sprintf(
		'CHERRY-SPORTS|MEMBER:%s|PLAN:%s',
		$cherry_sports_membership['member_code'],
		$cherry_sports_membership['plan_name']
	);
}

$cherry_sports_months = array( 'Oca', 'Şub', 'Mar', 'Nis', 'May', 'Haz', 'Tem', 'Ağu', 'Eyl', 'Eki', 'Kas', 'Ara' );

get_header();
?>

<div class="shell panel" data-member-dashboard>
	<?php cherry_sports_render_notices(); ?>

	<?php if ( $cherry_sports_is_admin ) : ?>
		<section class="admin-mode-banner reveal" role="region" aria-label="Yönetici modu bilgisi">
			<div class="admin-mode-banner__info">
				<span class="admin-mode-banner__badge">
					<?php echo cherry_sports_icon( 'shield', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>Yönetici Modu Aktif</span>
				</span>
				<p>Şu anda yönetici hesabıyla üye panelini görüntülüyorsunuz. Yönetim araçlarına ve canlı QR turnike kontrolüne tek tıkla geçebilirsiniz.</p>
			</div>
			<div class="cluster">
				<a class="btn btn--primary btn--sm" href="<?php echo esc_url( admin_url( 'admin.php?page=cherry-yonetim' ) ); ?>">
					<?php echo cherry_sports_icon( 'shield', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>Cherry Yönetim Paneli</span>
				</a>
				<a class="btn btn--cream btn--sm" href="<?php echo esc_url( admin_url( 'admin.php?page=cherry-qr-kontrol' ) ); ?>">
					<?php echo cherry_sports_icon( 'qr', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>QR Turnike Kontrolü</span>
				</a>
			</div>
		</section>
	<?php endif; ?>

	<!-- 1. ÜST KARŞILAMA ÇUBUĞU -->
	<section class="welcome-bar glass reveal" aria-labelledby="panel-title">
		<div class="welcome-bar__user">
			<div class="trainer-avatar trainer-avatar--sm" aria-hidden="true">
				<span><?php echo esc_html( cherry_sports_initials( $cherry_sports_user->display_name ) ); ?></span>
			</div>
			<div class="welcome-bar__meta">
				<div class="cluster">
					<h1 class="welcome-bar__title" id="panel-title">Merhaba, <?php echo esc_html( $cherry_sports_name ); ?>!</h1>
					<?php if ( $cherry_sports_membership ) : ?>
						<span class="status-badge status-badge--ok">AKTİF ÜYE</span>
					<?php else : ?>
						<span class="status-badge">ÜYELİK BEKLENİYOR</span>
					<?php endif; ?>
				</div>
				<p class="welcome-bar__email"><?php echo esc_html( $cherry_sports_email ); ?></p>
			</div>
		</div>

		<div class="cluster">
			<a class="btn btn--primary btn--sm" href="<?php echo esc_url( cherry_sports_page_url( 'pt-egitmenler' ) ); ?>">
				<?php echo cherry_sports_icon( 'calendar', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span>Yeni Randevu</span>
			</a>
			<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( cherry_sports_logout_url() ); ?>">
				<?php echo cherry_sports_icon( 'logout', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span>Çıkış Yap</span>
			</a>
		</div>
	</section>

	<!-- 2. 3D DİJİTAL ÜYELİK KARTI + ÇEVRİMDIŞI QR KOD & AKTİF ÜYELİK BİLGİLERİM -->
	<section class="dashboard-top" aria-label="Dijital üyelik kartı ve üyelik bilgileri">
		<div class="card-showcase glass reveal">
			<div class="panel-card__head">
				<h2 class="panel-card__title">3D Dijital Üyelik Kartım</h2>
				<?php if ( $cherry_sports_membership ) : ?>
					<button type="button" class="btn btn--cream btn--sm" data-print-card>
						<?php echo cherry_sports_icon( 'card', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>Kartı İndir / Yazdır</span>
					</button>
				<?php endif; ?>
			</div>

			<?php if ( $cherry_sports_membership ) : ?>
				<div class="member-card-3d cherry-tilt-card" id="cherry-printable-card" data-member-card data-member-code="<?php echo esc_attr( $cherry_sports_membership['member_code'] ); ?>" role="group" aria-label="Cherry Sports 3D dijital üyelik kartı">
					<span class="tilt-glare" aria-hidden="true"></span>
					<?php echo cherry_sports_blossom_svg( 'blossom--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

					<div class="member-card-3d__top">
						<span class="member-card__brand">
							<?php echo cherry_sports_logo_svg( 36 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>CHERRY SPORTS</span>
						</span>
						<span class="member-card-3d__status">AKTİF ÜYE</span>
					</div>

					<div class="member-card-3d__middle">
						<div class="member-card-3d__info">
							<span class="member-card__label">Üye Adı Soyadı</span>
							<strong class="member-card-3d__holder"><?php echo esc_html( $cherry_sports_user->display_name ); ?></strong>
							<span class="member-card-3d__plan-pill"><?php echo esc_html( $cherry_sports_membership['plan_name'] ); ?></span>
							<div class="member-card-3d__code">
								<span class="member-card__label">Üye Kodu</span>
								<strong><?php echo esc_html( $cherry_sports_membership['member_code'] ); ?></strong>
							</div>
						</div>

						<div class="member-card-3d__qr-box">
							<div class="qr-mount" data-qr-value="<?php echo esc_attr( $cherry_sports_qr_data ); ?>"></div>
							<span class="member-card-3d__qr-hint">Turnike QR</span>
						</div>
					</div>

					<div class="member-card-3d__foot">
						<div>
							<span class="member-card__label">Başlangıç</span>
							<strong><?php echo esc_html( cherry_sports_format_date( $cherry_sports_membership['start_date'] ) ); ?></strong>
						</div>
						<div>
							<span class="member-card__label">Bitiş</span>
							<strong><?php echo esc_html( cherry_sports_format_date( $cherry_sports_membership['end_date'] ) ); ?></strong>
						</div>
						<div>
							<span class="member-card__label">Kalan Süre</span>
							<strong><?php echo esc_html( $cherry_sports_days_left . ' Gün' ); ?></strong>
						</div>
					</div>
				</div>
			<?php else : ?>
				<div class="member-card member-card--empty" role="group" aria-label="Üyelik durumu">
					<?php echo cherry_sports_blossom_svg( 'blossom--card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div class="member-card__top">
						<span class="member-card__brand"><?php echo cherry_sports_logo_svg( 34 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>CHERRY SPORTS</span></span>
					</div>
					<div class="member-card__code">
						<strong>Aktif üyeliğiniz bulunmuyor</strong>
					</div>
					<div class="member-card__bottom">
						<a class="btn btn--cream btn--sm" href="<?php echo esc_url( cherry_sports_page_url( 'uyelik-planlari' ) ); ?>">Üyelik Planlarını İncele</a>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<!-- AKTİF ÜYELİK BİLGİLERİM -->
		<section class="panel-card glass reveal" style="--reveal-delay: 80ms" aria-labelledby="membership-info-title">
			<div class="panel-card__head">
				<h2 class="panel-card__title" id="membership-info-title">Aktif Üyelik Bilgilerim</h2>
				<?php if ( $cherry_sports_membership ) : ?>
					<span class="status-badge status-badge--ok"><?php echo esc_html( cherry_sports_status_label( $cherry_sports_membership['status'] ) ); ?></span>
				<?php endif; ?>
			</div>

			<?php if ( $cherry_sports_membership ) : ?>
				<dl class="info-list">
					<div><dt>Aktif Plan</dt><dd><?php echo esc_html( $cherry_sports_membership['plan_name'] ); ?></dd></div>
					<div><dt>Plan Ücreti</dt><dd><?php echo esc_html( (float) $cherry_sports_membership['plan_price'] > 0 ? cherry_sports_format_price( (float) $cherry_sports_membership['plan_price'] ) : 'Ücretsiz Başlangıç' ); ?></dd></div>
					<div><dt>Üye Kodu</dt><dd><code><?php echo esc_html( $cherry_sports_membership['member_code'] ); ?></code></dd></div>
					<div><dt>Başlangıç Tarihi</dt><dd><?php echo esc_html( cherry_sports_format_date( $cherry_sports_membership['start_date'] ) ); ?></dd></div>
					<div><dt>Bitiş Tarihi</dt><dd><?php echo esc_html( cherry_sports_format_date( $cherry_sports_membership['end_date'] ) ); ?></dd></div>
					<div><dt>Kalan Gün</dt><dd><strong><?php echo esc_html( $cherry_sports_days_left . ' Gün' ); ?></strong></dd></div>
					<div><dt>Telefon</dt><dd><?php echo esc_html( '' !== $cherry_sports_phone ? $cherry_sports_phone : '—' ); ?></dd></div>
				</dl>
			<?php else : ?>
				<p class="page-lead">Henüz aktif bir üyelik planınız bulunmuyor. Planlarımızı inceleyerek anında dijital üyelik kartınıza kavuşabilirsiniz.</p>
			<?php endif; ?>

			<a class="btn btn--primary btn--block" href="<?php echo esc_url( cherry_sports_page_url( 'uyelik-planlari' ) ); ?>">
				<?php echo cherry_sports_icon( 'star', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span>Planı Yükselt / Değiştir</span>
			</a>
		</section>
	</section>

	<!-- ÖZET İSTATİSTİKLER -->
	<section class="stat-grid stat-grid--4" aria-label="Üyelik özeti">
		<div class="stat glass reveal" style="--reveal-delay: 0ms">
			<span class="stat__icon"><?php echo cherry_sports_icon( 'card', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="stat__label">Aktif Plan</span>
			<span class="stat__value stat__value--sm"><?php echo esc_html( $cherry_sports_membership ? $cherry_sports_membership['plan_name'] : 'Yok' ); ?></span>
		</div>
		<div class="stat glass reveal" style="--reveal-delay: 60ms">
			<span class="stat__icon"><?php echo cherry_sports_icon( 'clock', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="stat__label">Kalan Gün</span>
			<span class="stat__value"><?php echo esc_html( (string) $cherry_sports_days_left ); ?></span>
		</div>
		<div class="stat glass reveal" style="--reveal-delay: 120ms">
			<span class="stat__icon"><?php echo cherry_sports_icon( 'calendar', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="stat__label">Aktif / Toplam Rezervasyon</span>
			<span class="stat__value" data-active-bookings-count><?php echo esc_html( $cherry_sports_active_bk . ' / ' . $cherry_sports_total ); ?></span>
		</div>
		<div class="stat stat--rank glass reveal" style="--reveal-delay: 180ms">
			<span class="stat__icon"><?php echo cherry_sports_icon( 'trophy', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="stat__label">Kulüp Sıralamam</span>
			<span class="stat__value stat__value--sm">
				<?php
				if ( $cherry_sports_lb_rank['rank'] > 0 ) {
					echo esc_html( sprintf( '#%d · %s Puan', $cherry_sports_lb_rank['rank'], number_format( (int) $cherry_sports_lb_rank['points'], 0, ',', '.' ) ) );
				} else {
					echo esc_html( '0 Puan' );
				}
				?>
			</span>
			<span class="stat__sub">
				<?php
				echo esc_html(
					sprintf(
						'%d Giriş · %d Rez · %d Maç',
						(int) $cherry_sports_lb_rank['checkins'],
						(int) $cherry_sports_lb_rank['bookings'],
						(int) $cherry_sports_lb_rank['matches']
					)
				);
				?>
			</span>
		</div>
	</section>

	<!-- 2B. CANLI HIIT & TABATA ZAMANLAYICI + KİRAZ PUAN & AKTİVİTE HARİTASI -->
	<section class="nextgen-dash-grid" aria-label="Antrenman zamanlayıcısı ve başarımlar">
		<!-- CANLI HIIT & TABATA ZAMANLAYICI -->
		<article class="panel-card hiit-card glass reveal" data-hiit-timer aria-labelledby="hiit-timer-title">
			<div class="panel-card__head">
				<h2 class="panel-card__title" id="hiit-timer-title">Canlı HIIT &amp; Tabata Zamanlayıcı</h2>
				<span class="pill pill--cream">+50 Kiraz Puan</span>
			</div>

			<div class="hiit-presets" role="group" aria-label="Zamanlayıcı ön ayarları">
				<button type="button" class="filter-pill is-active" data-hiit-preset="tabata" data-work="20" data-rest="10" data-rounds="8" aria-pressed="true">Tabata (20/10 × 8)</button>
				<button type="button" class="filter-pill" data-hiit-preset="hiit" data-work="40" data-rest="20" data-rounds="6" aria-pressed="false">Kiraz HIIT (40/20 × 6)</button>
				<button type="button" class="filter-pill" data-hiit-preset="stretch" data-work="45" data-rest="15" data-rounds="4" aria-pressed="false">Esneme (45/15 × 4)</button>
			</div>

			<div class="hiit-ring-wrap">
				<svg class="hiit-ring" viewBox="0 0 200 200" aria-hidden="true">
					<circle class="hiit-ring__bg" cx="100" cy="100" r="86"/>
					<circle class="hiit-ring__fg" cx="100" cy="100" r="86" data-hiit-progress/>
				</svg>
				<div class="hiit-ring__center" aria-live="polite">
					<span class="hiit-phase" data-hiit-phase>HAZIR</span>
					<strong class="hiit-seconds" data-hiit-time>20</strong>
					<span class="hiit-round" data-hiit-round>Tur 1 / 8</span>
				</div>
			</div>

			<label class="check hiit-voice-opt">
				<input type="checkbox" checked data-hiit-voice>
				<span>Türkçe sesli yönlendirme ve geri sayım sinyali</span>
			</label>

			<div class="cluster hiit-controls">
				<button type="button" class="btn btn--primary btn--sm" data-hiit-toggle>
					<?php echo cherry_sports_icon( 'play', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span data-hiit-toggle-label>Başlat</span>
				</button>
				<button type="button" class="btn btn--ghost btn--sm" data-hiit-reset>
					<?php echo cherry_sports_icon( 'reset', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>Sıfırla</span>
				</button>
			</div>
		</article>

		<!-- KİRAZ PUAN, ROZETLER & 28 GÜNLÜK AKTİVİTE HARİTASI -->
		<article class="panel-card gamify-card glass reveal" style="--reveal-delay: 80ms" data-gamification data-user-id="<?php echo esc_attr( (string) $cherry_sports_user->ID ); ?>" data-has-booking="<?php echo $cherry_sports_total > 0 ? '1' : '0'; ?>" data-has-qr="<?php echo $cherry_sports_membership ? '1' : '0'; ?>" aria-labelledby="gamify-title">
			<div class="panel-card__head">
				<div class="cluster">
					<h2 class="panel-card__title" id="gamify-title">Kiraz Puan &amp; Başarımlar</h2>
					<span class="pill pill--cherry" data-gm-rank>Kiraz Savaşçısı</span>
				</div>
				<span class="pill pill--cream" data-gm-streak>5 Günlük Seri</span>
			</div>

			<div class="xp-box">
				<div class="xp-box__top">
					<strong data-gm-xp>320 Kiraz Puan</strong>
					<span data-gm-next>Sonraki seviye: 600 Puan</span>
				</div>
				<div class="occ-bar" aria-hidden="true">
					<span class="occ-bar__fill xp-bar__fill" data-gm-bar style="transform:scaleX(0.53)"></span>
				</div>
			</div>

			<div class="badges-section">
				<span class="gamify-sub">Kazanılan Rozetler</span>
				<ul class="badges-grid" role="list">
					<li class="badge-tile" data-badge="ilk_randevu">
						<?php echo cherry_sports_icon( 'calendar', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>İlk Randevu</span>
					</li>
					<li class="badge-tile" data-badge="hiit_ustasi">
						<?php echo cherry_sports_icon( 'zap', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>HIIT Ustası</span>
					</li>
					<li class="badge-tile" data-badge="erken_kus">
						<?php echo cherry_sports_icon( 'flame', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>Erken Kuş</span>
					</li>
					<li class="badge-tile" data-badge="qr_uye">
						<?php echo cherry_sports_icon( 'card', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>QR Dijital Üye</span>
					</li>
					<li class="badge-tile" data-badge="seri_7">
						<?php echo cherry_sports_icon( 'trophy', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>7 Günlük Seri</span>
					</li>
				</ul>
			</div>

			<div class="heatmap-section">
				<div class="heatmap-head">
					<span class="gamify-sub">28 Günlük Antrenman Aktivite Haritası</span>
					<span class="heatmap-legend" aria-hidden="true">Az <i class="hm-lvl-0"></i><i class="hm-lvl-1"></i><i class="hm-lvl-2"></i><i class="hm-lvl-3"></i> Çok</span>
				</div>
				<div class="heatmap-grid" data-gm-heatmap role="grid" aria-label="Son 28 günlük antrenman yoğunluğu"></div>
			</div>

			<button type="button" class="btn btn--primary cherry-magnetic btn--block" data-log-workout>
				<?php echo cherry_sports_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span>Bugünkü Antrenmanı Kaydet (+25 Puan)</span>
			</button>
		</article>
	</section>

	<!-- 3. RANDEVULARIM VE REZERVASYONLARIM -->
	<div class="panel-columns" id="randevular">
		<section class="panel-card glass reveal" aria-labelledby="bookings-title">
			<div class="panel-card__head">
				<h2 class="panel-card__title" id="bookings-title">Randevularım ve Rezervasyonlarım</h2>
				<div class="filter-bar" role="group" aria-label="Rezervasyon durum filtresi">
					<button type="button" class="filter-pill is-active" data-booking-filter="tumu" aria-pressed="true">Tümü</button>
					<button type="button" class="filter-pill" data-booking-filter="onaylandi" aria-pressed="false">Onaylanan</button>
					<button type="button" class="filter-pill" data-booking-filter="iptal" aria-pressed="false">İptal</button>
				</div>
			</div>

			<div class="form-feedback" data-dashboard-feedback aria-live="polite"></div>

			<?php if ( $cherry_sports_bookings ) : ?>
				<ul class="booking-list" role="list" data-booking-list>
					<?php
					$cherry_sports_member_code_ref = $cherry_sports_membership ? (string) $cherry_sports_membership['member_code'] : sprintf( 'UYE-%d', (int) $cherry_sports_user->ID );
					foreach ( $cherry_sports_bookings as $cherry_sports_booking ) :
						$cherry_sports_bd_raw    = trim( (string) $cherry_sports_booking['booking_date'] );
						$cherry_sports_bd_day    = '--';
						$cherry_sports_bd_mon    = '';
						if ( preg_match( '/^(\d{4})-(\d{2})-(\d{2})/', $cherry_sports_bd_raw, $cherry_sports_dm ) ) {
							$cherry_sports_bd_day = $cherry_sports_dm[3];
							$cherry_sports_m_idx  = (int) $cherry_sports_dm[2] - 1;
							$cherry_sports_bd_mon = $cherry_sports_months[ $cherry_sports_m_idx ] ?? '';
						} else {
							$cherry_sports_ts = strtotime( $cherry_sports_bd_raw );
							if ( $cherry_sports_ts ) {
								$cherry_sports_bd_day = wp_date( 'd', $cherry_sports_ts );
								$cherry_sports_bd_mon = $cherry_sports_months[ (int) wp_date( 'n', $cherry_sports_ts ) - 1 ] ?? '';
							}
						}
						$cherry_sports_bk_id     = (int) $cherry_sports_booking['id'];
						$cherry_sports_status    = (string) $cherry_sports_booking['status'];
						$cherry_sports_is_iptal  = ( 'iptal' === $cherry_sports_status );
						$cherry_sports_tr_id     = (int) $cherry_sports_booking['trainer_id'];
						$cherry_sports_tr_title  = $cherry_sports_tr_id > 0 ? get_the_title( $cherry_sports_tr_id ) : '';
						$cherry_sports_target_id = (int) $cherry_sports_booking['target_id'];
						$cherry_sports_bk_title  = get_the_title( $cherry_sports_target_id ) ?: cherry_sports_booking_type_label( $cherry_sports_booking['booking_type'] );
						$cherry_sports_bk_type   = cherry_sports_booking_type_label( $cherry_sports_booking['booking_type'] );
						$cherry_sports_bk_date   = cherry_sports_format_date( $cherry_sports_booking['booking_date'] );
						$cherry_sports_bk_time   = (string) $cherry_sports_booking['booking_time'];
						$cherry_sports_bk_notes  = trim( (string) ( $cherry_sports_booking['notes'] ?? '' ) );
						$cherry_sports_bk_status = cherry_sports_status_label( $cherry_sports_status );

						$cherry_sports_bk_price = 0.0;
						if ( 'salon_kiralama' === (string) $cherry_sports_booking['booking_type'] ) {
							$cherry_sports_rate = (float) get_post_meta( $cherry_sports_target_id, '_salon_saatlik_ucret', true );
							$cherry_sports_hrs  = 1;
							if ( preg_match( '/Süre:\s*(\d+)\s*saat/iu', $cherry_sports_bk_notes, $cherry_sports_hm ) ) {
								$cherry_sports_hrs = max( 1, (int) $cherry_sports_hm[1] );
							}
							$cherry_sports_bk_price = $cherry_sports_rate * $cherry_sports_hrs;
						} elseif ( $cherry_sports_target_id > 0 && 'pt_paket' === get_post_type( $cherry_sports_target_id ) ) {
							$cherry_sports_bk_price = (float) get_post_meta( $cherry_sports_target_id, '_paket_fiyat', true );
						} else {
							$cherry_sports_bk_price = 1200.0;
						}

						$cherry_sports_price_lbl = $cherry_sports_bk_price > 0 ? cherry_sports_format_tl( $cherry_sports_bk_price ) : 'Üyelik Kapsamında';
						$cherry_sports_rec_no    = sprintf( 'CHR-REC-%04d', $cherry_sports_bk_id );
						$cherry_sports_rec_qr    = sprintf(
							'CHERRY-SPORTS|RECEIPT:%s|MEMBER:%s|DATE:%s|TIME:%s',
							$cherry_sports_rec_no,
							$cherry_sports_member_code_ref,
							$cherry_sports_booking['booking_date'],
							$cherry_sports_bk_time
						);
						?>
						<li class="booking-item" data-booking-row="<?php echo esc_attr( (string) $cherry_sports_bk_id ); ?>" data-booking-status="<?php echo esc_attr( $cherry_sports_status ); ?>">
							<span class="booking-item__date" aria-hidden="true">
								<strong><?php echo esc_html( $cherry_sports_bd_day ); ?></strong>
								<small><?php echo esc_html( $cherry_sports_bd_mon ); ?></small>
							</span>
							<div class="booking-item__body">
								<strong><?php echo esc_html( $cherry_sports_bk_title ); ?></strong>
								<span>
									<?php
									echo esc_html(
										$cherry_sports_bk_type
										. ( '' !== $cherry_sports_tr_title && $cherry_sports_target_id !== $cherry_sports_tr_id ? ' · ' . $cherry_sports_tr_title : '' )
										. ' · ' . $cherry_sports_bk_date
										. ' · ' . $cherry_sports_bk_time
									);
									?>
								</span>
							</div>
							<div class="booking-item__actions">
								<span class="status-badge<?php echo 'onaylandi' === $cherry_sports_status ? ' status-badge--ok' : ( $cherry_sports_is_iptal ? ' status-badge--cancel' : '' ); ?>" data-booking-badge>
									<?php echo esc_html( $cherry_sports_bk_status ); ?>
								</span>
								<button
									type="button"
									class="btn btn--cream btn--sm"
									data-open-receipt
									data-receipt-no="<?php echo esc_attr( $cherry_sports_rec_no ); ?>"
									data-receipt-member="<?php echo esc_attr( (string) ( $cherry_sports_booking['customer_name'] ?: $cherry_sports_user->display_name ) ); ?>"
									data-receipt-email="<?php echo esc_attr( (string) ( $cherry_sports_booking['customer_email'] ?: $cherry_sports_email ) ); ?>"
									data-receipt-member-code="<?php echo esc_attr( $cherry_sports_member_code_ref ); ?>"
									data-receipt-type="<?php echo esc_attr( $cherry_sports_bk_type ); ?>"
									data-receipt-target="<?php echo esc_attr( $cherry_sports_bk_title ); ?>"
									data-receipt-trainer="<?php echo esc_attr( '' !== $cherry_sports_tr_title ? $cherry_sports_tr_title : 'Cherry Sports Ekibi' ); ?>"
									data-receipt-date="<?php echo esc_attr( $cherry_sports_bk_date ); ?>"
									data-receipt-time="<?php echo esc_attr( $cherry_sports_bk_time ); ?>"
									data-receipt-status="<?php echo esc_attr( $cherry_sports_bk_status ); ?>"
									data-receipt-status-key="<?php echo esc_attr( $cherry_sports_status ); ?>"
									data-receipt-price="<?php echo esc_attr( $cherry_sports_price_lbl ); ?>"
									data-receipt-notes="<?php echo esc_attr( '' !== $cherry_sports_bk_notes ? $cherry_sports_bk_notes : '—' ); ?>"
									data-receipt-qr="<?php echo esc_attr( $cherry_sports_rec_qr ); ?>"
								>
									<?php echo cherry_sports_icon( 'printer', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span>Makbuz / PDF</span>
								</button>
								<?php if ( ! $cherry_sports_is_iptal ) : ?>
									<button type="button" class="btn btn--cancel btn--sm" data-cancel-booking="<?php echo esc_attr( (string) $cherry_sports_bk_id ); ?>">
										İptal Et
									</button>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<div class="empty-state empty-state--compact">
					<span class="empty-state__icon"><?php echo cherry_sports_icon( 'calendar', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<p><strong>Henüz rezervasyonunuz yok.</strong></p>
					<p>İlk PT seansınızı veya salon kiralamanızı birkaç tıkla oluşturun.</p>
					<a class="btn btn--primary btn--sm" href="<?php echo esc_url( cherry_sports_page_url( 'pt-egitmenler' ) ); ?>">İlk Randevumu Oluştur</a>
				</div>
			<?php endif; ?>
		</section>

		<div class="panel-side">
			<!-- SON TESİS GİRİŞLERİM (QR GEÇMİŞİ) -->
			<section class="panel-card checkin-card glass reveal" aria-labelledby="checkins-title">
				<div class="panel-card__head">
					<h2 class="panel-card__title" id="checkins-title">Son Tesis Girişlerim (QR Geçmişi)</h2>
					<span class="pill pill--cream"><?php echo esc_html( sprintf( '%d Giriş', count( $cherry_sports_checkins ) ) ); ?></span>
				</div>

				<?php if ( ! empty( $cherry_sports_checkins ) ) : ?>
					<ul class="checkin-list" role="list">
						<?php foreach ( $cherry_sports_checkins as $cherry_sports_ci ) : ?>
							<?php
							$cherry_sports_ci_ok  = ( 'onaylandi' === (string) ( $cherry_sports_ci['gate_status'] ?? '' ) );
							$cherry_sports_ci_raw = (string) ( $cherry_sports_ci['checked_in_at'] ?? '' );
							$cherry_sports_ci_fmt = '' !== $cherry_sports_ci_raw ? (string) mysql2date( 'd.m.Y · H:i', $cherry_sports_ci_raw ) : '—';
							?>
							<li class="checkin-item">
								<span class="checkin-item__icon <?php echo $cherry_sports_ci_ok ? 'is-ok' : 'is-no'; ?>" aria-hidden="true">
									<?php echo cherry_sports_icon( 'qr', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<div class="checkin-item__body">
									<strong><?php echo esc_html( $cherry_sports_ci_fmt ); ?></strong>
									<span><?php echo esc_html( (string) ( $cherry_sports_ci['plan_name'] ?? '' ) . ' · ' . (string) ( $cherry_sports_ci['member_code'] ?? '' ) ); ?></span>
								</div>
								<span class="status-badge <?php echo $cherry_sports_ci_ok ? 'status-badge--ok' : 'status-badge--cancel'; ?>">
									<?php echo esc_html( $cherry_sports_ci_ok ? 'Onaylandı' : 'Reddedildi' ); ?>
								</span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="reminder-card__desc">Henüz doğrulanmış bir QR turnike girişiniz bulunmuyor. Tesis girişinde dijital QR kartınızı okuttuğunuzda giriş geçmişiniz burada listelenir.</p>
				<?php endif; ?>
			</section>

			<section class="panel-card reminder-card glass reveal" aria-labelledby="reminder-title">
				<div class="panel-card__head">
					<h2 class="panel-card__title" id="reminder-title">Akıllı 2 Saatlik Hatırlatıcı</h2>
					<span class="pill pill--cream" data-notif-status>Hazır</span>
				</div>
				<p class="reminder-card__desc">Onaylı randevularınıza 2 saatten az kaldığında canlı geri sayım ve tarayıcı bildirimi ile sizi uyarırız.</p>
				<div class="reminder-card__actions">
					<button type="button" class="btn btn--primary btn--sm btn--block" data-notif-permission>
						<?php echo cherry_sports_icon( 'bell', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>Bildirim İzni Ver</span>
					</button>
					<button type="button" class="btn btn--cream btn--sm btn--block" data-notif-test>
						<?php echo cherry_sports_icon( 'clock', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>2 Saatlik Hatırlatıcıyı Test Et</span>
					</button>
				</div>
			</section>

			<section class="panel-card glass reveal" aria-labelledby="quick-title">
				<h2 class="panel-card__title" id="quick-title">Hızlı İşlemler</h2>
				<ul class="quick-actions" role="list">
					<li>
						<a class="quick-action" href="<?php echo esc_url( cherry_sports_page_url( 'pt-egitmenler' ) ); ?>">
							<?php echo cherry_sports_icon( 'dumbbell', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>PT Randevusu Al</span>
							<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</li>
					<li>
						<a class="quick-action" href="<?php echo esc_url( cherry_sports_page_url( 'salon-ve-kiralama' ) ); ?>">
							<?php echo cherry_sports_icon( 'building', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>Salon Kirala</span>
							<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</li>
					<li>
						<a class="quick-action" href="<?php echo esc_url( cherry_sports_page_url( 'antrenorler' ) ); ?>">
							<?php echo cherry_sports_icon( 'award', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>Antrenör Takvimleri</span>
							<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</li>
					<li>
						<a class="quick-action" href="<?php echo esc_url( cherry_sports_page_url( 'rakip-bul' ) ); ?>">
							<?php echo cherry_sports_icon( 'users', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>Rakip &amp; Takım Arkadaşı Bul</span>
							<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</li>
					<li>
						<a class="quick-action" href="<?php echo esc_url( cherry_sports_page_url( 'uyelik-planlari' ) ); ?>">
							<?php echo cherry_sports_icon( 'star', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>Üyeliğimi Yükselt</span>
							<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</li>
				</ul>
			</section>
		</div>
	</div>

	<!-- RESMİ REZERVASYON MAKBUZU / PDF MODALI -->
	<div class="cherry-modal" id="cherry-receipt-modal" data-receipt-modal role="dialog" aria-modal="true" aria-labelledby="receipt-modal-title" hidden>
		<div class="cherry-modal__backdrop" data-receipt-close></div>
		<div class="cherry-modal__card receipt-modal__card glass">
			<button type="button" class="cherry-modal__close cherry-modal__close--corner receipt-modal__close" data-receipt-close aria-label="Makbuzu kapat">
				<?php echo cherry_sports_icon( 'close', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<div class="receipt-doc" id="cherry-receipt-printable">
				<header class="receipt-doc__head">
					<div class="receipt-doc__brand">
						<?php echo cherry_sports_logo_svg( 42 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<div>
							<h2 class="receipt-doc__brand-name" id="receipt-modal-title">CHERRY SPORTS</h2>
							<p class="receipt-doc__brand-sub">Resmi Rezervasyon Fişi</p>
						</div>
					</div>
					<div class="receipt-doc__meta">
						<span class="receipt-doc__label">Makbuz No</span>
						<strong class="receipt-doc__no" data-rc-no>#CHR-REC-0001</strong>
						<span class="status-badge status-badge--ok" data-rc-status>Onaylandı</span>
					</div>
				</header>

				<dl class="receipt-doc__grid">
					<div>
						<dt>Üye Adı Soyadı</dt>
						<dd data-rc-member>—</dd>
					</div>
					<div>
						<dt>Üye Kodu</dt>
						<dd><code data-rc-member-code>—</code></dd>
					</div>
					<div>
						<dt>E-posta</dt>
						<dd data-rc-email>—</dd>
					</div>
					<div>
						<dt>İşlem Türü</dt>
						<dd data-rc-type>—</dd>
					</div>
					<div>
						<dt>Salon / Paket</dt>
						<dd data-rc-target>—</dd>
					</div>
					<div>
						<dt>Antrenör</dt>
						<dd data-rc-trainer>—</dd>
					</div>
					<div>
						<dt>Tarih &amp; Saat</dt>
						<dd data-rc-datetime>—</dd>
					</div>
					<div class="receipt-doc__price-cell">
						<dt>Tutar</dt>
						<dd class="receipt-doc__price" data-rc-price>—</dd>
					</div>
					<div class="receipt-doc__full">
						<dt>Rezervasyon Notu</dt>
						<dd data-rc-notes>—</dd>
					</div>
				</dl>

				<footer class="receipt-doc__verify">
					<div class="receipt-doc__qr-wrap">
						<div class="receipt-doc__qr" data-receipt-qr-mount aria-label="Makbuz doğrulama QR kodu"></div>
						<span>Turnike &amp; Resepsiyon QR</span>
					</div>
					<div class="receipt-doc__stamp">
						<strong>Cherry Sports Spor Kompleksi</strong>
						<p>Bu belge Cherry Sports dijital rezervasyon sistemi tarafından üretilmiştir. Tesis girişinde QR kodunuzu resepsiyona göstermeniz yeterlidir.</p>
						<span class="receipt-doc__issued">Düzenlenme: <time data-rc-issued>—</time></span>
					</div>
				</footer>
			</div>

			<div class="receipt-modal__actions">
				<button type="button" class="btn btn--primary cherry-magnetic" data-print-receipt>
					<?php echo cherry_sports_icon( 'printer', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>Yazdır / PDF Olarak Kaydet</span>
				</button>
				<button type="button" class="btn btn--ghost" data-receipt-close>Kapat</button>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
