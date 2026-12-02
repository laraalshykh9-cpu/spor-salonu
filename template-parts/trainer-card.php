<?php
/**
 * Antrenör portre kartı bileşeni.
 *
 * @package CherrySports
 *
 * @var array $args { post_id, index }
 */

$cherry_sports_id    = isset( $args['post_id'] ) ? (int) $args['post_id'] : (int) get_the_ID();
$cherry_sports_idx   = isset( $args['index'] ) ? (int) $args['index'] : 0;
$cherry_sports_name  = get_the_title( $cherry_sports_id );
$cherry_sports_spec  = (string) get_post_meta( $cherry_sports_id, '_egitmen_uzmanlik', true );
$cherry_sports_exp   = (int) get_post_meta( $cherry_sports_id, '_egitmen_deneyim', true );
$cherry_sports_bio   = (string) get_post_meta( $cherry_sports_id, '_egitmen_ozgecmis', true );
$cherry_sports_tip   = (string) get_post_meta( $cherry_sports_id, '_egitmen_tip', true );
$cherry_sports_certs = cherry_sports_lines( (string) get_post_meta( $cherry_sports_id, '_egitmen_sertifikalar', true ) );
$cherry_sports_url   = get_permalink( $cherry_sports_id );
$cherry_sports_photo = cherry_get_post_image_url( $cherry_sports_id, 'egitmen' );
?>
<article class="trainer-card glass cherry-tilt-card reveal" data-trainer-item data-trainer-tip="<?php echo esc_attr( $cherry_sports_tip ?: 'her_ikisi' ); ?>" style="--reveal-delay: <?php echo esc_attr( (string) ( min( $cherry_sports_idx, 5 ) * 70 ) ); ?>ms">
	<a class="trainer-card__media" href="<?php echo esc_url( $cherry_sports_url ); ?>" aria-label="<?php echo esc_attr( $cherry_sports_name . ' profilini görüntüle' ); ?>">
		<img
			src="<?php echo esc_url( $cherry_sports_photo ); ?>"
			alt="<?php echo esc_attr( $cherry_sports_name . ' — ' . ( $cherry_sports_spec ?: 'Cherry Sports Antrenörü' ) ); ?>"
			loading="lazy"
			decoding="async"
		>
		<div class="trainer-card__media-overlay">
			<span class="pill pill--cream"><?php echo esc_html( cherry_sports_trainer_type_label( $cherry_sports_tip ) ); ?></span>
			<span class="pill pill--cherry"><?php echo esc_html( $cherry_sports_exp . ' Yıl Deneyim' ); ?></span>
		</div>
	</a>

	<div class="trainer-card__body">
		<div class="trainer-card__head">
			<h3 class="trainer-card__name">
				<a href="<?php echo esc_url( $cherry_sports_url ); ?>"><?php echo esc_html( $cherry_sports_name ); ?></a>
			</h3>
			<?php
			if ( function_exists( 'cherry_sports_render_rating_pill' ) ) {
				echo cherry_sports_render_rating_pill( 'egitmen', $cherry_sports_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>
		<p class="trainer-card__spec"><?php echo esc_html( $cherry_sports_spec ); ?></p>
		<p class="trainer-card__bio"><?php echo esc_html( wp_trim_words( $cherry_sports_bio ?: get_the_excerpt( $cherry_sports_id ), 20, '…' ) ); ?></p>
	</div>

	<div class="trainer-card__foot">
		<span class="trainer-card__certs">
			<?php echo cherry_sports_icon( 'award', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php echo esc_html( count( $cherry_sports_certs ) . ' Uluslararası Sertifika' ); ?></span>
		</span>
		<a class="btn btn--primary btn--sm btn--block" href="<?php echo esc_url( $cherry_sports_url ); ?>">
			<span>Profili ve Takvimi Gör</span>
			<?php echo cherry_sports_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	</div>
</article>
