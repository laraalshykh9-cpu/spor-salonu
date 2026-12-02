<?php
/**
 * Auth sayfaları yan paneli.
 *
 * @package CherrySports
 *
 * @var array $args { eyebrow, title, text, benefits }
 */

$cherry_sports_aside = wp_parse_args(
	$args ?? array(),
	array(
		'eyebrow'  => 'Cherry Sports',
		'title'    => '',
		'text'     => '',
		'benefits' => array(),
	)
);
?>
<aside class="auth__aside reveal" aria-label="Cherry Sports ayrıcalıkları">
	<?php echo cherry_sports_blossom_svg( 'blossom--a' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php echo cherry_sports_blossom_svg( 'blossom--b' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

	<div class="auth__aside-top">
		<?php cherry_sports_logo( 'auth' ); ?>
		<span class="eyebrow eyebrow--light"><?php echo esc_html( $cherry_sports_aside['eyebrow'] ); ?></span>
		<h2 class="auth__aside-title"><?php echo esc_html( $cherry_sports_aside['title'] ); ?></h2>
		<p class="auth__aside-text"><?php echo esc_html( $cherry_sports_aside['text'] ); ?></p>
	</div>

	<?php if ( ! empty( $cherry_sports_aside['benefits'] ) ) : ?>
		<ul class="benefits" role="list">
			<?php foreach ( $cherry_sports_aside['benefits'] as $cherry_sports_benefit ) : ?>
				<li>
					<span class="benefits__icon"><?php echo cherry_sports_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><?php echo esc_html( $cherry_sports_benefit ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<div class="auth__stats">
		<div><strong>4.9/5</strong><span>Üye memnuniyeti</span></div>
		<div><strong>2.400+</strong><span>Aktif üye</span></div>
		<div><strong>12</strong><span>Uzman eğitmen</span></div>
	</div>
</aside>
