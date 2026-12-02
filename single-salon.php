<?php
/**
 * Tekil Salon Detay + Saatlik Kiralama Sayfası.
 *
 * @package CherrySports
 */

get_header();

while ( have_posts() ) :
	the_post();
	$cherry_sports_id    = (int) get_the_ID();
	$cherry_sports_title = get_the_title();
	$cherry_sports_cap   = (int) get_post_meta( $cherry_sports_id, '_salon_kapasite', true );
	$cherry_sports_rate  = (float) get_post_meta( $cherry_sports_id, '_salon_saatlik_ucret', true );
	$cherry_sports_area  = (float) get_post_meta( $cherry_sports_id, '_salon_alan_m2', true );
	$cherry_sports_floor = (string) get_post_meta( $cherry_sports_id, '_salon_kat', true );
	$cherry_sports_equip = cherry_sports_lines( (string) get_post_meta( $cherry_sports_id, '_salon_ekipmanlar', true ) );

	$cherry_sports_classes = get_posts(
		array(
			'post_type'      => 'ders_programi',
			'posts_per_page' => 10,
			'post_status'    => 'publish',
			'no_found_rows'  => true,
			'meta_key'       => '_ders_salon_id',
			'meta_value'     => $cherry_sports_id,
		)
	);

	$cherry_sports_user       = is_user_logged_in() ? wp_get_current_user() : null;
	$cherry_sports_user_name  = $cherry_sports_user ? $cherry_sports_user->display_name : '';
	$cherry_sports_user_email = $cherry_sports_user ? $cherry_sports_user->user_email : '';
	$cherry_sports_user_phone = $cherry_sports_user ? (string) get_user_meta( $cherry_sports_user->ID, 'cherry_phone', true ) : '';

	$cherry_sports_hours = array( '08:00', '09:00', '10:00', '11:00', '13:00', '15:00', '17:00', '19:00', '20:00' );
	?>

	<div class="shell page-shell" data-hall-booking-root data-fixed-rate="<?php echo esc_attr( (string) $cherry_sports_rate ); ?>">
		<nav class="breadcrumb reveal" aria-label="Sayfa konumu">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Ana Sayfa</a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( cherry_sports_page_url( 'salon-ve-kiralama' ) ); ?>">Salonlar</a>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php echo esc_html( $cherry_sports_title ); ?></span>
		</nav>

		<section class="hall-hero glass reveal">
			<div class="hall-hero__visual">
				<img
					src="<?php echo esc_url( cherry_get_post_image_url( $cherry_sports_id, 'salon' ) ); ?>"
					alt="<?php echo esc_attr( $cherry_sports_title . ' — Cherry Sports salon fotoğrafı' ); ?>"
					decoding="async"
				>
			</div>

			<div class="hall-hero__copy">
				<div class="cluster">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'building', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo esc_html( $cherry_sports_floor ?: 'Cherry Sports Salonu' ); ?>
					</span>
					<?php
					if ( function_exists( 'cherry_sports_render_rating_pill' ) ) {
						echo cherry_sports_render_rating_pill( 'salon', $cherry_sports_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
				<h1 class="page-title"><?php echo esc_html( $cherry_sports_title ); ?></h1>
				<div class="hall-hero__content">
					<?php the_content(); ?>
				</div>

				<div class="hall-kpi-row">
					<div><span>Kapasite</span><strong><?php echo esc_html( $cherry_sports_cap . ' Kişi' ); ?></strong></div>
					<div><span>Alan</span><strong><?php echo esc_html( number_format( $cherry_sports_area, 0, ',', '.' ) . ' m²' ); ?></strong></div>
					<div><span>Saatlik Ücret</span><strong><?php echo esc_html( cherry_sports_format_tl( $cherry_sports_rate ) ); ?></strong></div>
				</div>

				<a class="btn btn--primary" href="#salon-rezervasyon">
					<?php echo cherry_sports_icon( 'calendar', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>Bu Salonu Saatlik Kirala</span>
				</a>
			</div>
		</section>

		<div class="detail-grid">
			<section class="panel-card glass reveal" aria-labelledby="equip-title">
				<h2 class="panel-card__title" id="equip-title">Ekipmanlar ve Özellikler</h2>
				<?php if ( $cherry_sports_equip ) : ?>
					<ul class="check-list" role="list">
						<?php foreach ( $cherry_sports_equip as $cherry_sports_line ) : ?>
							<li>
								<?php echo cherry_sports_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( $cherry_sports_line ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</section>

			<section class="panel-card glass reveal" style="--reveal-delay: 80ms" aria-labelledby="hall-classes-title">
				<h2 class="panel-card__title" id="hall-classes-title">Bu Salondaki Grup Dersleri</h2>
				<?php if ( $cherry_sports_classes ) : ?>
					<ul class="mini-schedule" role="list">
						<?php foreach ( $cherry_sports_classes as $cherry_sports_cls ) : ?>
							<?php $cherry_sports_tr_id = (int) get_post_meta( $cherry_sports_cls->ID, '_ders_egitmen_id', true ); ?>
							<li>
								<div>
									<strong><?php echo esc_html( get_the_title( $cherry_sports_cls ) ); ?></strong>
									<span>
										<?php
										echo esc_html(
											get_post_meta( $cherry_sports_cls->ID, '_ders_gun', true )
											. ' · '
											. get_post_meta( $cherry_sports_cls->ID, '_ders_saat', true )
											. ( $cherry_sports_tr_id ? ' · ' . get_the_title( $cherry_sports_tr_id ) : '' )
										);
										?>
									</span>
								</div>
								<span class="pill pill--cream"><?php echo esc_html( (string) get_post_meta( $cherry_sports_cls->ID, '_ders_seviye', true ) ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="page-lead">Bu salon gün boyu serbest kullanım ve saatlik özel kiralama için müsaittir.</p>
				<?php endif; ?>
			</section>
		</div>

		<section class="section" id="salon-rezervasyon" aria-labelledby="single-hall-book-title">
			<div class="booking-shell glass reveal">
				<div class="booking-shell__intro">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'clock', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						Saatlik Rezervasyon
					</span>
					<h2 class="section-title" id="single-hall-book-title"><?php echo esc_html( $cherry_sports_title ); ?> Kiralama</h2>
					<p class="section-lead">Tarih, başlangıç saati ve süreyi seçerek anında online rezervasyon yapın.</p>

					<div class="fee-box" data-fee-box>
						<span class="fee-box__label">Tahmini Kiralama Tutarı</span>
						<strong class="fee-box__total" data-fee-total><?php echo esc_html( cherry_sports_format_tl( $cherry_sports_rate ) ); ?></strong>
						<span class="fee-box__detail" data-fee-detail><?php echo esc_html( '1 saat × ' . cherry_sports_format_tl( $cherry_sports_rate ) ); ?></span>
					</div>
				</div>

				<form class="form" data-cherry-form data-booking-form>
					<input type="hidden" name="booking_type" value="salon_kiralama">
					<input type="hidden" name="target_id" value="<?php echo esc_attr( (string) $cherry_sports_id ); ?>">

					<div class="field-row">
						<div class="field">
							<label class="field__label" for="sh-date">Tarih <span class="field__req" aria-hidden="true">*</span></label>
							<input class="input" type="date" id="sh-date" name="booking_date" required min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( wp_date( 'Y-m-d', time() + DAY_IN_SECONDS ) ); ?>">
						</div>
						<div class="field">
							<label class="field__label" for="sh-duration">Süre (Saat) <span class="field__req" aria-hidden="true">*</span></label>
							<select class="input" id="sh-duration" name="duration_hours" data-hall-duration>
								<option value="1">1 Saat</option>
								<option value="2">2 Saat</option>
								<option value="3">3 Saat</option>
								<option value="4">4 Saat</option>
							</select>
						</div>
					</div>

					<div class="field">
						<label class="field__label" for="sh-time">Başlangıç Saati <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="text" id="sh-time" name="booking_time" required readonly value="10:00" data-slot-target>
					</div>

					<div class="field">
						<div class="slot-group" role="group" aria-label="Saat dilimleri" data-slot-group>
							<?php foreach ( $cherry_sports_hours as $cherry_sports_hr ) : ?>
								<button type="button" class="slot-btn<?php echo '10:00' === $cherry_sports_hr ? ' is-active' : ''; ?>" data-slot-value="<?php echo esc_attr( $cherry_sports_hr ); ?>" aria-pressed="<?php echo '10:00' === $cherry_sports_hr ? 'true' : 'false'; ?>">
									<?php echo esc_html( $cherry_sports_hr ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="field-row">
						<div class="field">
							<label class="field__label" for="sh-name">Ad Soyad <span class="field__req" aria-hidden="true">*</span></label>
							<input class="input" type="text" id="sh-name" name="customer_name" required placeholder="Adınız Soyadınız" value="<?php echo esc_attr( $cherry_sports_user_name ); ?>">
						</div>
						<div class="field">
							<label class="field__label" for="sh-phone">Telefon <span class="field__req" aria-hidden="true">*</span></label>
							<input class="input" type="tel" id="sh-phone" name="customer_phone" required pattern="[0-9\s\(\)+\-]{10,20}" data-pattern-message="Lütfen geçerli bir telefon numarası girin (ör. 0532 123 45 67)." placeholder="0532 123 45 67" value="<?php echo esc_attr( $cherry_sports_user_phone ); ?>">
						</div>
					</div>

					<div class="field">
						<label class="field__label" for="sh-email">E-posta <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="email" id="sh-email" name="customer_email" required placeholder="ornek@eposta.com" value="<?php echo esc_attr( $cherry_sports_user_email ); ?>">
					</div>

					<div class="field">
						<label class="field__label" for="sh-notes">Notunuz</label>
						<textarea class="input input--area" id="sh-notes" name="notes" rows="2" placeholder="Özel ekipman veya organizasyon notunuz…"></textarea>
					</div>

					<div class="form-feedback" data-form-feedback aria-live="polite"></div>

					<button type="submit" class="btn btn--primary btn--block" data-submit-btn>
						<span>Rezervasyonu Onayla</span>
						<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</form>
			</div>
		</section>

		<?php
		if ( function_exists( 'cherry_sports_render_reviews_section' ) ) {
			cherry_sports_render_reviews_section( 'salon', $cherry_sports_id );
		}
		?>
	</div>

	<?php
endwhile;

get_footer();
