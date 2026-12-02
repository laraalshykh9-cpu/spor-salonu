<?php
/**
 * Template Name: Salon ve Kiralama
 *
 * Salon listeleme ve AJAX saatlik salon kiralama rezervasyon sistemi.
 *
 * @package CherrySports
 */

$cherry_sports_halls = get_posts(
	array(
		'post_type'      => 'salon',
		'posts_per_page' => 20,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

$cherry_sports_first_hall = ! empty( $cherry_sports_halls ) ? (int) $cherry_sports_halls[0]->ID : 0;
$cherry_sports_first_rate = $cherry_sports_first_hall ? (float) get_post_meta( $cherry_sports_first_hall, '_salon_saatlik_ucret', true ) : 0.0;

$cherry_sports_user       = is_user_logged_in() ? wp_get_current_user() : null;
$cherry_sports_user_name  = $cherry_sports_user ? $cherry_sports_user->display_name : '';
$cherry_sports_user_email = $cherry_sports_user ? $cherry_sports_user->user_email : '';
$cherry_sports_user_phone = $cherry_sports_user ? (string) get_user_meta( $cherry_sports_user->ID, 'cherry_phone', true ) : '';

$cherry_sports_hours = array( '08:00', '09:00', '10:00', '11:00', '13:00', '15:00', '17:00', '19:00', '20:00' );

get_header();
?>

<div class="shell page-shell" data-hall-booking-root>
	<header class="page-hero reveal">
		<span class="eyebrow">
			<?php echo cherry_sports_icon( 'building', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			Salonlar &amp; Saatlik Kiralama
		</span>
		<h1 class="page-title">Salon ve Kiralama</h1>
		<p class="page-lead">Butik reformer stüdyomuzdan geniş fonksiyonel arenamıza kadar tüm salonlarımızın kapasite, alan ve ekipman detaylarını inceleyip saatlik olarak kiralayabilirsiniz.</p>
	</header>

	<?php if ( $cherry_sports_halls ) : ?>
		<div class="hall-grid">
			<?php
			foreach ( $cherry_sports_halls as $cherry_sports_i => $cherry_sports_hall ) {
				get_template_part(
					'template-parts/hall-card',
					null,
					array(
						'post_id'       => (int) $cherry_sports_hall->ID,
						'index'         => $cherry_sports_i,
						'show_rent_btn' => true,
					)
				);
			}
			?>
		</div>
	<?php endif; ?>

	<!-- SAATLİK SALON KİRALAMA REZERVASYON FORMU -->
	<section class="section" id="salon-kiralama-formu" aria-labelledby="hall-booking-title">
		<div class="booking-shell glass reveal">
			<div class="booking-shell__intro">
				<span class="eyebrow">
					<?php echo cherry_sports_icon( 'clock', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					Saatlik Rezervasyon
				</span>
				<h2 class="section-title" id="hall-booking-title">Online Salon Kiralama</h2>
				<p class="section-lead">Salonunuzu, tarihini, başlangıç saatini ve süresini seçin; toplam kiralama tutarı anında hesaplansın ve rezervasyonunuz hemen onaylansın.</p>

				<div class="fee-box" data-fee-box>
					<span class="fee-box__label">Tahmini Kiralama Tutarı</span>
					<strong class="fee-box__total" data-fee-total><?php echo esc_html( cherry_sports_format_tl( $cherry_sports_first_rate ) ); ?></strong>
					<span class="fee-box__detail" data-fee-detail><?php echo esc_html( '1 saat × ' . cherry_sports_format_tl( $cherry_sports_first_rate ) ); ?></span>
				</div>
			</div>

			<form class="form" data-cherry-form data-booking-form id="hall-booking-form">
				<input type="hidden" name="booking_type" value="salon_kiralama">

				<div class="field-row">
					<div class="field">
						<label class="field__label" for="hall-select">Salon Seçin <span class="field__req" aria-hidden="true">*</span></label>
						<select class="input" id="hall-select" name="target_id" required data-hall-select>
							<?php foreach ( $cherry_sports_halls as $cherry_sports_hall ) : ?>
								<?php $cherry_sports_rate = (float) get_post_meta( $cherry_sports_hall->ID, '_salon_saatlik_ucret', true ); ?>
								<option value="<?php echo esc_attr( (string) $cherry_sports_hall->ID ); ?>" data-rate="<?php echo esc_attr( (string) $cherry_sports_rate ); ?>">
									<?php echo esc_html( get_the_title( $cherry_sports_hall ) . ' (' . cherry_sports_format_tl( $cherry_sports_rate ) . ' / saat)' ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="field">
						<label class="field__label" for="hall-duration">Süre (Saat) <span class="field__req" aria-hidden="true">*</span></label>
						<select class="input" id="hall-duration" name="duration_hours" data-hall-duration>
							<option value="1">1 Saat</option>
							<option value="2">2 Saat</option>
							<option value="3">3 Saat</option>
							<option value="4">4 Saat</option>
						</select>
					</div>
				</div>

				<div class="field-row">
					<div class="field">
						<label class="field__label" for="hall-date">Tarih <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="date" id="hall-date" name="booking_date" required min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( wp_date( 'Y-m-d', time() + DAY_IN_SECONDS ) ); ?>">
					</div>
					<div class="field">
						<label class="field__label" for="hall-time">Başlangıç Saati <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="text" id="hall-time" name="booking_time" required readonly value="10:00" data-slot-target>
					</div>
				</div>

				<div class="field">
					<span class="field__label">Saat Dilimi Seçin</span>
					<div class="slot-group" role="group" aria-label="Saatlik kiralama dilimleri" data-slot-group>
						<?php foreach ( $cherry_sports_hours as $cherry_sports_hr ) : ?>
							<button type="button" class="slot-btn<?php echo '10:00' === $cherry_sports_hr ? ' is-active' : ''; ?>" data-slot-value="<?php echo esc_attr( $cherry_sports_hr ); ?>" aria-pressed="<?php echo '10:00' === $cherry_sports_hr ? 'true' : 'false'; ?>">
								<?php echo esc_html( $cherry_sports_hr ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="field-row">
					<div class="field">
						<label class="field__label" for="hall-name">Ad Soyad <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="text" id="hall-name" name="customer_name" required placeholder="Adınız Soyadınız" value="<?php echo esc_attr( $cherry_sports_user_name ); ?>">
					</div>
					<div class="field">
						<label class="field__label" for="hall-phone">Telefon <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="tel" id="hall-phone" name="customer_phone" required pattern="[0-9\s\(\)+\-]{10,20}" data-pattern-message="Lütfen geçerli bir telefon numarası girin (ör. 0532 123 45 67)." placeholder="0532 123 45 67" value="<?php echo esc_attr( $cherry_sports_user_phone ); ?>">
					</div>
				</div>

				<div class="field">
					<label class="field__label" for="hall-email">E-posta Adresi <span class="field__req" aria-hidden="true">*</span></label>
					<input class="input" type="email" id="hall-email" name="customer_email" required placeholder="ornek@eposta.com" value="<?php echo esc_attr( $cherry_sports_user_email ); ?>">
				</div>

				<div class="field">
					<label class="field__label" for="hall-notes">Etkinlik / Kullanım Notu</label>
					<textarea class="input input--area" id="hall-notes" name="notes" rows="2" placeholder="Katılımcı sayısı veya özel ekipman talebiniz varsa belirtin…"></textarea>
				</div>

				<div class="form-feedback" data-form-feedback aria-live="polite"></div>

				<button type="submit" class="btn btn--primary btn--block" data-submit-btn>
					<span>Salon Kiralamasını Onayla</span>
					<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</form>
		</div>
	</section>
</div>

<?php
get_footer();
