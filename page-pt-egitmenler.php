<?php
/**
 * Template Name: PT Eğitmenler
 *
 * Bireysel & Grupsal PT sekmeleri, paket/seans ücretleri, eğitim kapsamı & günler,
 * antrenör seçimi ve AJAX Online Randevu formu.
 *
 * @package CherrySports
 */

$cherry_sports_packages = get_posts(
	array(
		'post_type'      => 'pt_paket',
		'posts_per_page' => 20,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

$cherry_sports_bireysel = array();
$cherry_sports_grupsal  = array();
foreach ( $cherry_sports_packages as $cherry_sports_pkg ) {
	$cherry_sports_tip = (string) get_post_meta( $cherry_sports_pkg->ID, '_paket_tip', true );
	if ( 'Grupsal' === $cherry_sports_tip ) {
		$cherry_sports_grupsal[] = $cherry_sports_pkg;
	} else {
		$cherry_sports_bireysel[] = $cherry_sports_pkg;
	}
}

$cherry_sports_trainers = get_posts(
	array(
		'post_type'      => 'egitmen',
		'posts_per_page' => 20,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

$cherry_sports_classes = get_posts(
	array(
		'post_type'      => 'ders_programi',
		'posts_per_page' => 30,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

// URL ön seçimleri (ör. Akıllı Program Danışmanı'ndan gelen ?paket=&egitmen=).
// phpcs:disable WordPress.Security.NonceVerification.Recommended
$cherry_sports_pre_pkg = isset( $_GET['paket'] ) ? absint( wp_unslash( $_GET['paket'] ) ) : 0;
$cherry_sports_pre_tr  = isset( $_GET['egitmen'] ) ? absint( wp_unslash( $_GET['egitmen'] ) ) : 0;
// phpcs:enable

$cherry_sports_default_tab = 'bireysel';
if ( $cherry_sports_pre_pkg > 0 && 'Grupsal' === (string) get_post_meta( $cherry_sports_pre_pkg, '_paket_tip', true ) ) {
	$cherry_sports_default_tab = 'grupsal';
}

$cherry_sports_first_pkg = $cherry_sports_pre_pkg ?: ( ! empty( $cherry_sports_bireysel ) ? (int) $cherry_sports_bireysel[0]->ID : ( ! empty( $cherry_sports_grupsal ) ? (int) $cherry_sports_grupsal[0]->ID : 0 ) );
$cherry_sports_first_tr  = $cherry_sports_pre_tr ?: ( ! empty( $cherry_sports_trainers ) ? (int) $cherry_sports_trainers[0]->ID : 0 );

$cherry_sports_user       = is_user_logged_in() ? wp_get_current_user() : null;
$cherry_sports_user_name  = $cherry_sports_user ? $cherry_sports_user->display_name : '';
$cherry_sports_user_email = $cherry_sports_user ? $cherry_sports_user->user_email : '';
$cherry_sports_user_phone = $cherry_sports_user ? (string) get_user_meta( $cherry_sports_user->ID, 'cherry_phone', true ) : '';

$cherry_sports_time_slots = array( '08:00', '09:00', '10:00', '11:00', '14:00', '16:00', '18:00', '19:00', '20:00' );

get_header();
?>

<div class="shell page-shell" data-pt-page>
	<header class="page-hero reveal">
		<span class="eyebrow">
			<?php echo cherry_sports_icon( 'dumbbell', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			Kişisel &amp; Grup Antrenmanları
		</span>
		<h1 class="page-title">PT Eğitmenler ve Paketler</h1>
		<p class="page-lead">Bireysel veya grupsal PT paketlerimizi karşılaştırın, haftalık ders takvimimizi inceleyin, uzman antrenörünüzü seçip online randevunuzu saniyeler içinde oluşturun.</p>
	</header>

	<!-- 1 & 2. BİREYSEL VS GRUPSAL SEKMELER + PT PAKETLER & SEANS ÜCRETLERİ -->
	<section class="section" aria-labelledby="pt-packages-title">
		<div class="pt-tabs-bar reveal">
			<h2 class="section-title" id="pt-packages-title">PT Paketleri ve Seans Ücretleri</h2>
			<div class="segmented" role="tablist" aria-label="Antrenman türü seçimi">
				<button type="button" class="segmented__btn<?php echo 'bireysel' === $cherry_sports_default_tab ? ' is-active' : ''; ?>" role="tab" id="tab-bireysel" aria-selected="<?php echo 'bireysel' === $cherry_sports_default_tab ? 'true' : 'false'; ?>" aria-controls="panel-bireysel" data-pt-tab="bireysel">
					<?php echo cherry_sports_icon( 'user', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>Bireysel Antrenman</span>
				</button>
				<button type="button" class="segmented__btn<?php echo 'grupsal' === $cherry_sports_default_tab ? ' is-active' : ''; ?>" role="tab" id="tab-grupsal" aria-selected="<?php echo 'grupsal' === $cherry_sports_default_tab ? 'true' : 'false'; ?>" aria-controls="panel-grupsal" data-pt-tab="grupsal">
					<?php echo cherry_sports_icon( 'users', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>Grupsal Antrenman</span>
				</button>
			</div>
		</div>

		<?php
		$cherry_sports_tab_groups = array(
			'bireysel' => array(
				'booking_type' => 'pt_bireysel',
				'items'        => $cherry_sports_bireysel,
				'banner_img'   => cherry_get_post_image_url( 0, 'pt-bireysel' ),
				'banner_alt'   => 'Cherry Sports birebir kişisel antrenörlük (PT) antrenmanı',
				'banner_title' => '1\'e 1 Bireysel PT Deneyimi',
				'banner_desc'  => 'Vücut analizine göre kişiselleştirilmiş program, esnek randevu saatleri ve tam odaklanma.',
			),
			'grupsal'  => array(
				'booking_type' => 'pt_grupsal',
				'items'        => $cherry_sports_grupsal,
				'banner_img'   => cherry_get_post_image_url( 0, 'pt-grupsal' ),
				'banner_alt'   => 'Cherry Sports yüksek enerjili grupsal fitness ve reformer dersi',
				'banner_title' => 'Yüksek Enerjili Grupsal PT & Stüdyo Dersleri',
				'banner_desc'  => 'Maksimum 8-12 kişilik butik gruplarda uzman eşliğinde yüksek motivasyon.',
			),
		);

		foreach ( $cherry_sports_tab_groups as $cherry_sports_tab_key => $cherry_sports_group ) :
			$cherry_sports_active_panel = ( $cherry_sports_default_tab === $cherry_sports_tab_key );
			?>
			<div id="panel-<?php echo esc_attr( $cherry_sports_tab_key ); ?>" class="pt-panel" role="tabpanel" aria-labelledby="tab-<?php echo esc_attr( $cherry_sports_tab_key ); ?>" data-pt-panel="<?php echo esc_attr( $cherry_sports_tab_key ); ?>"<?php echo $cherry_sports_active_panel ? '' : ' hidden'; ?>>
				<figure class="pt-banner reveal">
					<img
						src="<?php echo esc_url( $cherry_sports_group['banner_img'] ); ?>"
						alt="<?php echo esc_attr( $cherry_sports_group['banner_alt'] ); ?>"
						loading="lazy"
						decoding="async"
					>
					<figcaption class="pt-banner__caption">
						<h3><?php echo esc_html( $cherry_sports_group['banner_title'] ); ?></h3>
						<p><?php echo esc_html( $cherry_sports_group['banner_desc'] ); ?></p>
					</figcaption>
				</figure>

				<div class="package-grid">
					<?php
					foreach ( $cherry_sports_group['items'] as $cherry_sports_idx => $cherry_sports_pkg ) :
						$cherry_sports_pid      = (int) $cherry_sports_pkg->ID;
						$cherry_sports_count    = (int) get_post_meta( $cherry_sports_pid, '_paket_seans_sayisi', true );
						$cherry_sports_price    = (float) get_post_meta( $cherry_sports_pid, '_paket_fiyat', true );
						$cherry_sports_per      = (float) get_post_meta( $cherry_sports_pid, '_paket_seans_ucreti', true );
						$cherry_sports_days     = (string) get_post_meta( $cherry_sports_pid, '_paket_gunler', true );
						$cherry_sports_scope    = cherry_sports_lines( (string) get_post_meta( $cherry_sports_pid, '_paket_icerik', true ) );
						$cherry_sports_selected = ( $cherry_sports_pid === $cherry_sports_first_pkg );
						?>
						<article class="package-card glass cherry-tilt-card reveal<?php echo $cherry_sports_selected ? ' is-selected' : ''; ?>" data-package-card="<?php echo esc_attr( (string) $cherry_sports_pid ); ?>" style="--reveal-delay: <?php echo esc_attr( (string) ( $cherry_sports_idx * 70 ) ); ?>ms">
							<div class="package-card__top">
								<span class="pill pill--cream"><?php echo esc_html( 'bireysel' === $cherry_sports_tab_key ? 'Bireysel PT' : 'Grup PT' ); ?></span>
								<span class="pill pill--cherry"><?php echo esc_html( $cherry_sports_count . ' Seans' ); ?></span>
							</div>

							<h3 class="package-card__title"><?php echo esc_html( get_the_title( $cherry_sports_pid ) ); ?></h3>
							<p class="package-card__excerpt"><?php echo esc_html( get_the_excerpt( $cherry_sports_pid ) ); ?></p>

							<div class="package-pricing">
								<div class="package-pricing__total">
									<strong><?php echo esc_html( cherry_sports_format_tl( $cherry_sports_price ) ); ?></strong>
									<span>Toplam Paket Ücreti</span>
								</div>
								<div class="package-pricing__per">
									<strong><?php echo esc_html( cherry_sports_format_tl( $cherry_sports_per ) ); ?></strong>
									<span>Seans Ücreti</span>
								</div>
							</div>

							<?php if ( '' !== $cherry_sports_days ) : ?>
								<div class="package-days">
									<?php echo cherry_sports_icon( 'calendar', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><strong>Günler:</strong> <?php echo esc_html( $cherry_sports_days ); ?></span>
								</div>
							<?php endif; ?>

							<?php if ( $cherry_sports_scope ) : ?>
								<div class="package-scope">
									<h4>Eğitim Detayları ve Kapsamı</h4>
									<ul class="check-list" role="list">
										<?php foreach ( $cherry_sports_scope as $cherry_sports_line ) : ?>
											<li>
												<?php echo cherry_sports_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
												<span><?php echo esc_html( $cherry_sports_line ); ?></span>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>

							<button type="button" class="btn btn--primary btn--block" data-select-package="<?php echo esc_attr( (string) $cherry_sports_pid ); ?>" data-package-name="<?php echo esc_attr( get_the_title( $cherry_sports_pid ) ); ?>" data-package-type="<?php echo esc_attr( $cherry_sports_group['booking_type'] ); ?>">
								<span>Bu Paketi Seç ve Randevu Al</span>
								<?php echo cherry_sports_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</section>

	<!-- 3. HAFTALIK DERS PROGRAMI VE GÜNLER -->
	<?php if ( $cherry_sports_classes ) : ?>
		<section class="section" aria-labelledby="schedule-title">
			<header class="section-head reveal">
				<div class="section-head__copy">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'calendar', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						Haftalık Ders Takvimi
					</span>
					<h2 class="section-title" id="schedule-title">Eğitim Günleri ve Grup Ders Programı</h2>
					<p class="section-lead">Grup derslerimizin haftalık gün, saat, seviye, eğitmen ve salon bilgilerini aşağıdan inceleyebilirsiniz.</p>
				</div>
			</header>

			<div class="schedule-grid">
				<?php
				foreach ( $cherry_sports_classes as $cherry_sports_i => $cherry_sports_cls ) :
					$cherry_sports_gun   = (string) get_post_meta( $cherry_sports_cls->ID, '_ders_gun', true );
					$cherry_sports_saat  = (string) get_post_meta( $cherry_sports_cls->ID, '_ders_saat', true );
					$cherry_sports_sev   = (string) get_post_meta( $cherry_sports_cls->ID, '_ders_seviye', true );
					$cherry_sports_tr_id = (int) get_post_meta( $cherry_sports_cls->ID, '_ders_egitmen_id', true );
					$cherry_sports_sl_id = (int) get_post_meta( $cherry_sports_cls->ID, '_ders_salon_id', true );
					?>
					<article class="schedule-card glass reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( min( $cherry_sports_i, 5 ) * 60 ) ); ?>ms">
						<div class="schedule-card__top">
							<span class="pill pill--cherry"><?php echo esc_html( $cherry_sports_gun . ' · ' . $cherry_sports_saat ); ?></span>
							<span class="pill pill--cream"><?php echo esc_html( $cherry_sports_sev ); ?></span>
						</div>
						<h3 class="schedule-card__title"><?php echo esc_html( get_the_title( $cherry_sports_cls ) ); ?></h3>
						<p class="schedule-card__desc"><?php echo esc_html( get_the_excerpt( $cherry_sports_cls ) ); ?></p>
						<div class="schedule-card__meta">
							<?php if ( $cherry_sports_tr_id > 0 ) : ?>
								<a href="<?php echo esc_url( get_permalink( $cherry_sports_tr_id ) ); ?>">
									<?php echo cherry_sports_icon( 'user', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( get_the_title( $cherry_sports_tr_id ) ); ?></span>
								</a>
							<?php endif; ?>
							<?php if ( $cherry_sports_sl_id > 0 ) : ?>
								<a href="<?php echo esc_url( get_permalink( $cherry_sports_sl_id ) ); ?>">
									<?php echo cherry_sports_icon( 'building', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( get_the_title( $cherry_sports_sl_id ) ); ?></span>
								</a>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- 4. ANTRENÖR SEÇİMİ -->
	<?php if ( $cherry_sports_trainers ) : ?>
		<section class="section" aria-labelledby="trainer-pick-title">
			<header class="section-head reveal">
				<div class="section-head__copy">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'award', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						Antrenör Seçimi
					</span>
					<h2 class="section-title" id="trainer-pick-title">Çalışmak İstediğin Antrenörü Seç</h2>
					<p class="section-lead">Bir antrenör seçtiğinde aşağıdaki online randevu formuna otomatik olarak aktarılır.</p>
				</div>
			</header>

			<div class="trainer-pick-grid">
				<?php
				foreach ( $cherry_sports_trainers as $cherry_sports_idx => $cherry_sports_tr ) :
					$cherry_sports_tid      = (int) $cherry_sports_tr->ID;
					$cherry_sports_tname    = get_the_title( $cherry_sports_tid );
					$cherry_sports_tspec    = (string) get_post_meta( $cherry_sports_tid, '_egitmen_uzmanlik', true );
					$cherry_sports_texp     = (int) get_post_meta( $cherry_sports_tid, '_egitmen_deneyim', true );
					$cherry_sports_ttip     = (string) get_post_meta( $cherry_sports_tid, '_egitmen_tip', true );
					$cherry_sports_selected = ( $cherry_sports_tid === $cherry_sports_first_tr );
					?>
					<article class="trainer-pick glass reveal<?php echo $cherry_sports_selected ? ' is-selected' : ''; ?>" data-trainer-pick-card="<?php echo esc_attr( (string) $cherry_sports_tid ); ?>" style="--reveal-delay: <?php echo esc_attr( (string) ( $cherry_sports_idx * 65 ) ); ?>ms">
						<div class="trainer-pick__top">
							<div class="trainer-avatar trainer-avatar--sm">
								<img
									src="<?php echo esc_url( cherry_get_post_image_url( $cherry_sports_tid, 'egitmen' ) ); ?>"
									alt="<?php echo esc_attr( $cherry_sports_tname . ' — ' . $cherry_sports_tspec ); ?>"
									loading="lazy"
									decoding="async"
								>
							</div>
							<div>
								<h3 class="trainer-pick__name"><?php echo esc_html( $cherry_sports_tname ); ?></h3>
								<p class="trainer-pick__spec"><?php echo esc_html( $cherry_sports_tspec ); ?></p>
							</div>
						</div>
						<div class="cluster">
							<span class="pill pill--cream"><?php echo esc_html( cherry_sports_trainer_type_label( $cherry_sports_ttip ) ); ?></span>
							<span class="pill pill--soft"><?php echo esc_html( $cherry_sports_texp . ' Yıl' ); ?></span>
						</div>
						<div class="trainer-pick__actions">
							<button type="button" class="btn btn--primary btn--sm" data-select-trainer="<?php echo esc_attr( (string) $cherry_sports_tid ); ?>" data-trainer-name="<?php echo esc_attr( $cherry_sports_tname ); ?>" aria-pressed="<?php echo $cherry_sports_selected ? 'true' : 'false'; ?>">
								<span><?php echo esc_html( $cherry_sports_selected ? 'Seçili Antrenör' : 'Antrenörü Seç' ); ?></span>
							</button>
							<a class="text-link" href="<?php echo esc_url( get_permalink( $cherry_sports_tid ) ); ?>">Profil</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- 5. ONLINE RANDEVU VE REZERVASYON FORMU (AJAX) -->
	<section class="section" id="pt-randevu" aria-labelledby="pt-booking-title">
		<div class="booking-shell glass reveal">
			<div class="booking-shell__intro">
				<span class="eyebrow">
					<?php echo cherry_sports_icon( 'calendar', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					Online Randevu
				</span>
				<h2 class="section-title" id="pt-booking-title">PT Randevunu Hemen Oluştur</h2>
				<p class="section-lead">Sayfa yenilenmeden anında onay alın. Seçtiğiniz paket, antrenör, tarih ve saat doğrudan rezervasyon sistemimize kaydedilir.</p>

				<div class="booking-summary">
					<div>
						<span>Seçili Paket</span>
						<strong data-summary-package><?php echo esc_html( $cherry_sports_first_pkg ? get_the_title( $cherry_sports_first_pkg ) : 'Seçiniz' ); ?></strong>
					</div>
					<div>
						<span>Seçili Antrenör</span>
						<strong data-summary-trainer><?php echo esc_html( $cherry_sports_first_tr ? get_the_title( $cherry_sports_first_tr ) : 'Seçiniz' ); ?></strong>
					</div>
					<div>
						<span>Antrenman Tipi</span>
						<strong data-summary-type><?php echo esc_html( 'grupsal' === $cherry_sports_default_tab ? 'Grup PT' : 'Bireysel PT' ); ?></strong>
					</div>
				</div>
			</div>

			<form class="form" data-cherry-form data-booking-form id="pt-booking-form">
				<input type="hidden" name="booking_type" value="<?php echo esc_attr( 'grupsal' === $cherry_sports_default_tab ? 'pt_grupsal' : 'pt_bireysel' ); ?>" data-field-booking-type>

				<div class="field-row">
					<div class="field">
						<label class="field__label" for="pt-package-select">PT Paketi <span class="field__req" aria-hidden="true">*</span></label>
						<select class="input" id="pt-package-select" name="target_id" required data-field-package>
							<?php foreach ( $cherry_sports_packages as $cherry_sports_pkg ) : ?>
								<?php
								$cherry_sports_ptip = (string) get_post_meta( $cherry_sports_pkg->ID, '_paket_tip', true );
								$cherry_sports_pfiy = cherry_sports_format_tl( (float) get_post_meta( $cherry_sports_pkg->ID, '_paket_fiyat', true ) );
								?>
								<option value="<?php echo esc_attr( (string) $cherry_sports_pkg->ID ); ?>" data-pkg-type="<?php echo esc_attr( 'Grupsal' === $cherry_sports_ptip ? 'pt_grupsal' : 'pt_bireysel' ); ?>"<?php selected( $cherry_sports_first_pkg, (int) $cherry_sports_pkg->ID ); ?>>
									<?php echo esc_html( get_the_title( $cherry_sports_pkg ) . ' (' . $cherry_sports_ptip . ' — ' . $cherry_sports_pfiy . ')' ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="field">
						<label class="field__label" for="pt-trainer-select">Antrenör <span class="field__req" aria-hidden="true">*</span></label>
						<select class="input" id="pt-trainer-select" name="trainer_id" required data-field-trainer>
							<?php foreach ( $cherry_sports_trainers as $cherry_sports_tr ) : ?>
								<option value="<?php echo esc_attr( (string) $cherry_sports_tr->ID ); ?>"<?php selected( $cherry_sports_first_tr, (int) $cherry_sports_tr->ID ); ?>>
									<?php echo esc_html( get_the_title( $cherry_sports_tr ) . ' — ' . get_post_meta( $cherry_sports_tr->ID, '_egitmen_uzmanlik', true ) ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>

				<div class="field-row">
					<div class="field">
						<label class="field__label" for="pt-date">Randevu Tarihi <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="date" id="pt-date" name="booking_date" required min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( wp_date( 'Y-m-d', time() + DAY_IN_SECONDS ) ); ?>">
					</div>
					<div class="field">
						<label class="field__label" for="pt-time">Saat Dilimi <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="text" id="pt-time" name="booking_time" required readonly value="10:00" data-slot-target>
					</div>
				</div>

				<div class="field">
					<span class="field__label">Uygun Saat Seçin</span>
					<div class="slot-group" role="group" aria-label="Saat dilimleri" data-slot-group>
						<?php foreach ( $cherry_sports_time_slots as $cherry_sports_slot ) : ?>
							<button type="button" class="slot-btn<?php echo '10:00' === $cherry_sports_slot ? ' is-active' : ''; ?>" data-slot-value="<?php echo esc_attr( $cherry_sports_slot ); ?>" aria-pressed="<?php echo '10:00' === $cherry_sports_slot ? 'true' : 'false'; ?>">
								<?php echo esc_html( $cherry_sports_slot ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="field-row">
					<div class="field">
						<label class="field__label" for="pt-name">Ad Soyad <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="text" id="pt-name" name="customer_name" required placeholder="Adınız Soyadınız" value="<?php echo esc_attr( $cherry_sports_user_name ); ?>">
					</div>
					<div class="field">
						<label class="field__label" for="pt-phone">Telefon <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="tel" id="pt-phone" name="customer_phone" required pattern="[0-9\s\(\)+\-]{10,20}" data-pattern-message="Lütfen geçerli bir telefon numarası girin (ör. 0532 123 45 67)." placeholder="0532 123 45 67" value="<?php echo esc_attr( $cherry_sports_user_phone ); ?>">
					</div>
				</div>

				<div class="field">
					<label class="field__label" for="pt-email">E-posta Adresi <span class="field__req" aria-hidden="true">*</span></label>
					<input class="input" type="email" id="pt-email" name="customer_email" required placeholder="ornek@eposta.com" value="<?php echo esc_attr( $cherry_sports_user_email ); ?>">
				</div>

				<div class="field">
					<label class="field__label" for="pt-notes">Hedefiniz veya Özel Notunuz</label>
					<textarea class="input input--area" id="pt-notes" name="notes" rows="3" placeholder="Varsa sakatlık geçmişi, hedef veya tercih ettiğiniz saat aralığını yazabilirsiniz…"></textarea>
				</div>

				<div class="form-feedback" data-form-feedback aria-live="polite"></div>

				<button type="submit" class="btn btn--primary btn--block" data-submit-btn>
					<span>Online Randevuyu Onayla</span>
					<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</form>
		</div>
	</section>
</div>

<?php
get_footer();
