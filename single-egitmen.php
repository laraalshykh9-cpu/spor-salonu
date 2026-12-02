<?php
/**
 * Tekil Antrenör Profili + Sertifikalar + İnteraktif Online Takvim.
 *
 * @package CherrySports
 */

get_header();

while ( have_posts() ) :
	the_post();
	$cherry_sports_id    = (int) get_the_ID();
	$cherry_sports_name  = get_the_title();
	$cherry_sports_spec  = (string) get_post_meta( $cherry_sports_id, '_egitmen_uzmanlik', true );
	$cherry_sports_exp   = (int) get_post_meta( $cherry_sports_id, '_egitmen_deneyim', true );
	$cherry_sports_bio   = (string) get_post_meta( $cherry_sports_id, '_egitmen_ozgecmis', true );
	$cherry_sports_tip   = (string) get_post_meta( $cherry_sports_id, '_egitmen_tip', true );
	$cherry_sports_certs = cherry_sports_lines( (string) get_post_meta( $cherry_sports_id, '_egitmen_sertifikalar', true ) );
	$cherry_sports_raw   = (string) get_post_meta( $cherry_sports_id, '_egitmen_musait_gunler', true );
	$cherry_sports_slots = json_decode( $cherry_sports_raw, true );
	$cherry_sports_slots = is_array( $cherry_sports_slots ) ? $cherry_sports_slots : array();

	$cherry_sports_booking_type = 'grupsal' === $cherry_sports_tip ? 'pt_grupsal' : 'pt_bireysel';

	$cherry_sports_classes = get_posts(
		array(
			'post_type'      => 'ders_programi',
			'posts_per_page' => 10,
			'post_status'    => 'publish',
			'no_found_rows'  => true,
			'meta_key'       => '_ders_egitmen_id',
			'meta_value'     => $cherry_sports_id,
		)
	);

	// İlk müsait gün/saat ön seçimi.
	$cherry_sports_init_day     = '';
	$cherry_sports_init_date    = wp_date( 'Y-m-d', time() + DAY_IN_SECONDS );
	$cherry_sports_init_display = '';
	$cherry_sports_init_time    = '10:00';
	foreach ( $cherry_sports_slots as $cherry_sports_day => $cherry_sports_hours ) {
		if ( is_array( $cherry_sports_hours ) && ! empty( $cherry_sports_hours ) ) {
			$cherry_sports_next         = cherry_sports_next_weekday( (string) $cherry_sports_day );
			$cherry_sports_init_day     = (string) $cherry_sports_day;
			$cherry_sports_init_date    = $cherry_sports_next['date'];
			$cherry_sports_init_display = $cherry_sports_next['display'];
			$cherry_sports_init_time    = (string) $cherry_sports_hours[0];
			break;
		}
	}

	$cherry_sports_user       = is_user_logged_in() ? wp_get_current_user() : null;
	$cherry_sports_user_name  = $cherry_sports_user ? $cherry_sports_user->display_name : '';
	$cherry_sports_user_email = $cherry_sports_user ? $cherry_sports_user->user_email : '';
	$cherry_sports_user_phone = $cherry_sports_user ? (string) get_user_meta( $cherry_sports_user->ID, 'cherry_phone', true ) : '';
	?>

	<div class="shell page-shell">
		<nav class="breadcrumb reveal" aria-label="Sayfa konumu">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Ana Sayfa</a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( cherry_sports_page_url( 'antrenorler' ) ); ?>">Antrenörler</a>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php echo esc_html( $cherry_sports_name ); ?></span>
		</nav>

		<!-- PROFİL KARTI -->
		<section class="profile-hero glass reveal" aria-labelledby="trainer-name">
			<div class="profile-hero__avatar profile-hero__avatar--photo">
				<img
					src="<?php echo esc_url( cherry_get_post_image_url( $cherry_sports_id, 'egitmen' ) ); ?>"
					alt="<?php echo esc_attr( $cherry_sports_name . ' — ' . ( $cherry_sports_spec ?: 'Cherry Sports Antrenörü' ) ); ?>"
					decoding="async"
				>
			</div>

			<div class="profile-hero__copy">
				<div class="cluster">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'award', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo esc_html( $cherry_sports_spec ?: 'Uzman Antrenör' ); ?>
					</span>
					<span class="pill pill--soft"><?php echo esc_html( $cherry_sports_exp . ' Yıl Deneyim' ); ?></span>
					<span class="pill pill--cream"><?php echo esc_html( cherry_sports_trainer_type_label( $cherry_sports_tip ) ); ?></span>
					<?php
					if ( function_exists( 'cherry_sports_render_rating_pill' ) ) {
						echo cherry_sports_render_rating_pill( 'egitmen', $cherry_sports_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
				<h1 class="page-title" id="trainer-name"><?php echo esc_html( $cherry_sports_name ); ?></h1>
				<div class="profile-hero__bio">
					<?php
					if ( '' !== trim( (string) get_the_content() ) ) {
						the_content();
					} elseif ( '' !== $cherry_sports_bio ) {
						echo '<p>' . esc_html( $cherry_sports_bio ) . '</p>';
					}
					?>
				</div>
				<div class="cluster">
					<a class="btn btn--primary" href="#egitmen-takvim">
						<?php echo cherry_sports_icon( 'calendar', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>Online Takvimden Randevu Al</span>
					</a>
					<a class="btn btn--ghost" href="<?php echo esc_url( add_query_arg( 'egitmen', $cherry_sports_id, cherry_sports_page_url( 'pt-egitmenler' ) ) . '#pt-randevu' ); ?>">PT Paketlerini İncele</a>
				</div>
			</div>
		</section>

		<!-- SERTİFİKALAR VE VERDİĞİ DERSLER -->
		<div class="detail-grid">
			<section class="panel-card glass reveal" aria-labelledby="certs-title">
				<h2 class="panel-card__title" id="certs-title">Sertifikalar ve Belgeler</h2>
				<?php if ( $cherry_sports_certs ) : ?>
					<ul class="cert-list" role="list">
						<?php foreach ( $cherry_sports_certs as $cherry_sports_cert ) : ?>
							<li class="cert-item">
								<span class="cert-item__icon"><?php echo cherry_sports_icon( 'award', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span><?php echo esc_html( $cherry_sports_cert ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="page-lead">Sertifika bilgisi yakında güncellenecektir.</p>
				<?php endif; ?>
			</section>

			<section class="panel-card glass reveal" style="--reveal-delay: 80ms" aria-labelledby="trainer-classes-title">
				<h2 class="panel-card__title" id="trainer-classes-title">Haftalık Grup Dersleri</h2>
				<?php if ( $cherry_sports_classes ) : ?>
					<ul class="mini-schedule" role="list">
						<?php foreach ( $cherry_sports_classes as $cherry_sports_cls ) : ?>
							<?php
							$cherry_sports_sl_id = (int) get_post_meta( $cherry_sports_cls->ID, '_ders_salon_id', true );
							?>
							<li>
								<div>
									<strong><?php echo esc_html( get_the_title( $cherry_sports_cls ) ); ?></strong>
									<span>
										<?php
										echo esc_html(
											get_post_meta( $cherry_sports_cls->ID, '_ders_gun', true )
											. ' · '
											. get_post_meta( $cherry_sports_cls->ID, '_ders_saat', true )
											. ( $cherry_sports_sl_id ? ' · ' . get_the_title( $cherry_sports_sl_id ) : '' )
										);
										?>
									</span>
								</div>
								<span class="pill pill--cream"><?php echo esc_html( (string) get_post_meta( $cherry_sports_cls->ID, '_ders_seviye', true ) ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="page-lead"><?php echo esc_html( $cherry_sports_name ); ?> ağırlıklı olarak birebir kişisel antrenman (PT) seansları vermektedir.</p>
				<?php endif; ?>
			</section>
		</div>

		<!-- İNTERAKTİF ONLINE TAKVİM + RANDEVU FORMU -->
		<section class="section" id="egitmen-takvim" aria-labelledby="calendar-title" data-online-calendar>
			<div class="calendar-layout glass reveal">
				<div class="calendar-panel">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'calendar', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						Online Takvim
					</span>
					<h2 class="section-title" id="calendar-title">Müsait Gün ve Saatler</h2>
					<p class="section-lead">Randevu almak istediğiniz uygun bir saat dilimine tıklayın; form otomatik olarak dolacaktır.</p>

					<?php if ( $cherry_sports_slots ) : ?>
						<div class="calendar-days">
							<?php
							$cherry_sports_first_marked = false;
							foreach ( $cherry_sports_slots as $cherry_sports_day => $cherry_sports_hours ) :
								if ( ! is_array( $cherry_sports_hours ) || empty( $cherry_sports_hours ) ) {
									continue;
								}
								$cherry_sports_next = cherry_sports_next_weekday( (string) $cherry_sports_day );
								?>
								<div class="calendar-day">
									<div class="calendar-day__head">
										<strong><?php echo esc_html( (string) $cherry_sports_day ); ?></strong>
										<span><?php echo esc_html( $cherry_sports_next['display'] ); ?></span>
									</div>
									<div class="calendar-day__slots">
										<?php
										foreach ( $cherry_sports_hours as $cherry_sports_hour ) :
											$cherry_sports_active = ! $cherry_sports_first_marked;
											$cherry_sports_first_marked = true;
											?>
											<button
												type="button"
												class="slot-btn<?php echo $cherry_sports_active ? ' is-active' : ''; ?>"
												data-cal-slot
												data-cal-day="<?php echo esc_attr( (string) $cherry_sports_day ); ?>"
												data-cal-date="<?php echo esc_attr( $cherry_sports_next['date'] ); ?>"
												data-cal-display="<?php echo esc_attr( $cherry_sports_next['display'] ); ?>"
												data-cal-time="<?php echo esc_attr( (string) $cherry_sports_hour ); ?>"
												aria-pressed="<?php echo $cherry_sports_active ? 'true' : 'false'; ?>"
											>
												<?php echo esc_html( (string) $cherry_sports_hour ); ?>
											</button>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<p class="page-lead">Haftalık müsait saatler için doğrudan tarih ve saat seçerek talebinizi iletebilirsiniz.</p>
					<?php endif; ?>
				</div>

				<div class="calendar-form-wrap">
					<div class="selected-slot-banner" data-cal-summary>
						<?php echo cherry_sports_icon( 'clock', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>
							Seçili Seans:
							<strong data-cal-summary-text>
								<?php
								echo esc_html(
									'' !== $cherry_sports_init_day
										? $cherry_sports_init_day . ' (' . $cherry_sports_init_display . ') · ' . $cherry_sports_init_time
										: cherry_sports_format_date( $cherry_sports_init_date ) . ' · ' . $cherry_sports_init_time
								);
								?>
							</strong>
						</span>
					</div>

					<form class="form" data-cherry-form data-booking-form>
						<input type="hidden" name="booking_type" value="<?php echo esc_attr( $cherry_sports_booking_type ); ?>">
						<input type="hidden" name="target_id" value="<?php echo esc_attr( (string) $cherry_sports_id ); ?>">
						<input type="hidden" name="trainer_id" value="<?php echo esc_attr( (string) $cherry_sports_id ); ?>">

						<div class="field-row">
							<div class="field">
								<label class="field__label" for="tr-date">Tarih <span class="field__req" aria-hidden="true">*</span></label>
								<input class="input" type="date" id="tr-date" name="booking_date" required min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( $cherry_sports_init_date ); ?>" data-cal-date-input>
							</div>
							<div class="field">
								<label class="field__label" for="tr-time">Saat <span class="field__req" aria-hidden="true">*</span></label>
								<input class="input" type="text" id="tr-time" name="booking_time" required readonly value="<?php echo esc_attr( $cherry_sports_init_time ); ?>" data-cal-time-input>
							</div>
						</div>

						<div class="field">
							<label class="field__label" for="tr-name">Ad Soyad <span class="field__req" aria-hidden="true">*</span></label>
							<input class="input" type="text" id="tr-name" name="customer_name" required placeholder="Adınız Soyadınız" value="<?php echo esc_attr( $cherry_sports_user_name ); ?>">
						</div>

						<div class="field-row">
							<div class="field">
								<label class="field__label" for="tr-email">E-posta <span class="field__req" aria-hidden="true">*</span></label>
								<input class="input" type="email" id="tr-email" name="customer_email" required placeholder="ornek@eposta.com" value="<?php echo esc_attr( $cherry_sports_user_email ); ?>">
							</div>
							<div class="field">
								<label class="field__label" for="tr-phone">Telefon <span class="field__req" aria-hidden="true">*</span></label>
								<input class="input" type="tel" id="tr-phone" name="customer_phone" required pattern="[0-9\s\(\)+\-]{10,20}" data-pattern-message="Lütfen geçerli bir telefon numarası girin (ör. 0532 123 45 67)." placeholder="0532 123 45 67" value="<?php echo esc_attr( $cherry_sports_user_phone ); ?>">
							</div>
						</div>

						<div class="field">
							<label class="field__label" for="tr-notes">Notunuz</label>
							<textarea class="input input--area" id="tr-notes" name="notes" rows="2" placeholder="Çalışmak istediğiniz alan veya hedefiniz…"></textarea>
						</div>

						<div class="form-feedback" data-form-feedback aria-live="polite"></div>

						<button type="submit" class="btn btn--primary btn--block" data-submit-btn>
							<span><?php echo esc_html( $cherry_sports_name ); ?> ile Randevu Onayla</span>
							<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					</form>
				</div>
			</div>
		</section>

		<?php
		if ( function_exists( 'cherry_sports_render_reviews_section' ) ) {
			cherry_sports_render_reviews_section( 'egitmen', $cherry_sports_id );
		}
		?>
	</div>

	<?php
endwhile;

get_footer();
