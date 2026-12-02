<?php
/**
 * Salon kartı bileşeni (yüksek çözünürlüklü yerel salon fotoğrafı ile).
 *
 * @package CherrySports
 *
 * @var array $args { post_id, index, show_rent_btn }
 */

$cherry_sports_id        = isset( $args['post_id'] ) ? (int) $args['post_id'] : (int) get_the_ID();
$cherry_sports_idx       = isset( $args['index'] ) ? (int) $args['index'] : 0;
$cherry_sports_show_rent = ! empty( $args['show_rent_btn'] );
$cherry_sports_title     = get_the_title( $cherry_sports_id );
$cherry_sports_cap       = (int) get_post_meta( $cherry_sports_id, '_salon_kapasite', true );
$cherry_sports_rate      = (float) get_post_meta( $cherry_sports_id, '_salon_saatlik_ucret', true );
$cherry_sports_area      = (float) get_post_meta( $cherry_sports_id, '_salon_alan_m2', true );
$cherry_sports_floor     = (string) get_post_meta( $cherry_sports_id, '_salon_kat', true );
$cherry_sports_equip     = cherry_sports_lines( (string) get_post_meta( $cherry_sports_id, '_salon_ekipmanlar', true ) );
$cherry_sports_url       = get_permalink( $cherry_sports_id );
$cherry_sports_photo     = cherry_get_post_image_url( $cherry_sports_id, 'salon' );
?>
<article class="hall-card glass reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( min( $cherry_sports_idx, 5 ) * 70 ) ); ?>ms">
	<a class="hall-card__visual" href="<?php echo esc_url( $cherry_sports_url ); ?>" aria-label="<?php echo esc_attr( $cherry_sports_title . ' detaylarını incele' ); ?>">
		<img
			src="<?php echo esc_url( $cherry_sports_photo ); ?>"
			alt="<?php echo esc_attr( $cherry_sports_title . ' — Cherry Sports iç mekan fotoğrafı' ); ?>"
			loading="lazy"
			decoding="async"
		>
		<span class="hall-card__rate"><?php echo esc_html( cherry_sports_format_tl( $cherry_sports_rate ) ); ?> <small>/ saat</small></span>
	</a>

	<div class="hall-card__body">
		<?php
		$cherry_sports_hall_rating = function_exists( 'cherry_sports_render_rating_pill' ) ? cherry_sports_render_rating_pill( 'salon', $cherry_sports_id ) : '';
		if ( '' !== $cherry_sports_floor || '' !== $cherry_sports_hall_rating ) :
			?>
			<div class="hall-card__badges">
				<?php if ( '' !== $cherry_sports_floor ) : ?>
					<span class="pill pill--cream"><?php echo esc_html( $cherry_sports_floor ); ?></span>
				<?php endif; ?>
				<?php echo $cherry_sports_hall_rating; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
		<h3 class="hall-card__title">
			<a href="<?php echo esc_url( $cherry_sports_url ); ?>"><?php echo esc_html( $cherry_sports_title ); ?></a>
		</h3>
		<p class="hall-card__desc"><?php echo esc_html( wp_trim_words( get_the_excerpt( $cherry_sports_id ), 22, '…' ) ); ?></p>

		<div class="hall-specs">
			<span class="hall-spec">
				<?php echo cherry_sports_icon( 'users', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<strong><?php echo esc_html( $cherry_sports_cap . ' Kişi' ); ?></strong>
			</span>
			<span class="hall-spec">
				<?php echo cherry_sports_icon( 'maximize', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<strong><?php echo esc_html( number_format( $cherry_sports_area, 0, ',', '.' ) . ' m²' ); ?></strong>
			</span>
		</div>

		<?php if ( $cherry_sports_equip ) : ?>
			<ul class="check-list check-list--compact" role="list">
				<?php foreach ( array_slice( $cherry_sports_equip, 0, 3 ) as $cherry_sports_item ) : ?>
					<li>
						<?php echo cherry_sports_icon( 'check', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $cherry_sports_item ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>

	<div class="hall-card__foot">
		<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( $cherry_sports_url ); ?>">Detayları Gör</a>
		<?php if ( $cherry_sports_show_rent ) : ?>
			<button type="button" class="btn btn--primary btn--sm" data-select-hall="<?php echo esc_attr( (string) $cherry_sports_id ); ?>">
				<span>Bu Salonu Kirala</span>
			</button>
		<?php else : ?>
			<a class="btn btn--primary btn--sm" href="<?php echo esc_url( $cherry_sports_url . '#salon-rezervasyon' ); ?>">Saatlik Kirala</a>
		<?php endif; ?>
	</div>
</article>
