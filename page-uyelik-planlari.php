<?php
/**
 * Template Name: Üyelik Planları
 *
 * Aylık / Yıllık (%20 İndirim) geçişli 3 Glassmorphism üyelik planı + AJAX plan seçimi.
 *
 * @package CherrySports
 */

$cherry_sports_plans     = cherry_sports_membership_plans();
$cherry_sports_active    = is_user_logged_in() ? cherry_sports_get_active_membership( get_current_user_id() ) : null;
$cherry_sports_discounts = array_unique(
	array_map(
		static fn( array $p ): int => (int) ( $p['annual_discount'] ?? 20 ),
		$cherry_sports_plans
	)
);
$cherry_sports_max_disc  = ! empty( $cherry_sports_discounts ) ? max( $cherry_sports_discounts ) : 20;
$cherry_sports_disc_lbl  = 1 === count( $cherry_sports_discounts )
	? sprintf( '%%%d İndirim', $cherry_sports_max_disc )
	: sprintf( '%%%d\'e Varan İndirim', $cherry_sports_max_disc );

get_header();
?>

<div class="shell page-shell" data-membership-page data-logged-in="<?php echo is_user_logged_in() ? '1' : '0'; ?>">
	<header class="plans-hero plans-banner glass reveal" style="--hero-bg: url('<?php echo esc_url( cherry_get_post_image_url( 0, 'hero' ) ); ?>')">
		<span class="eyebrow">
			<?php echo cherry_sports_icon( 'card', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			Esnek Üyelik Seçenekleri
		</span>
		<h1 class="page-title">Üyelik Planları</h1>
		<p class="page-lead">Hedefine uygun planı seç; tüm planlarda ücretsiz vücut analizi, dijital QR üyelik kartı ve şeffaf fiyatlandırma standart.</p>

		<div class="segmented" role="group" aria-label="Ödeme dönemi seçimi" data-billing-toggle>
			<button type="button" class="segmented__btn is-active" data-billing="aylik" aria-pressed="true">Aylık</button>
			<button type="button" class="segmented__btn" data-billing="yillik" aria-pressed="false">
				<span>Yıllık</span>
				<?php if ( $cherry_sports_max_disc > 0 ) : ?>
					<span class="discount-tag"><?php echo esc_html( $cherry_sports_disc_lbl ); ?></span>
				<?php endif; ?>
			</button>
		</div>
	</header>

	<?php if ( $cherry_sports_active ) : ?>
		<div class="alert alert--info reveal" role="status">
			<span class="alert__icon"><?php echo cherry_sports_icon( 'info', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div class="alert__body">
				<p>Mevcut aktif üyeliğiniz: <strong><?php echo esc_html( $cherry_sports_active['plan_name'] ); ?></strong> (Üye Kodu: <strong><?php echo esc_html( $cherry_sports_active['member_code'] ); ?></strong>). Aşağıdan dilediğiniz zaman planınızı yükseltebilirsiniz.</p>
			</div>
		</div>
	<?php endif; ?>

	<div class="form-feedback" data-membership-feedback aria-live="polite"></div>

	<div class="plans-grid">
		<?php
		$cherry_sports_idx = 0;
		foreach ( $cherry_sports_plans as $cherry_sports_plan ) :
			$cherry_sports_featured = ! empty( $cherry_sports_plan['featured'] );
			$cherry_sports_savings  = ( $cherry_sports_plan['monthly_price'] * 12 ) - $cherry_sports_plan['annual_total'];
			?>
			<article class="plan-card glass cherry-tilt-card reveal<?php echo $cherry_sports_featured ? ' plan-card--featured' : ''; ?>" style="--reveal-delay: <?php echo esc_attr( (string) ( $cherry_sports_idx * 80 ) ); ?>ms">
				<div class="plan-card__top">
					<span class="pill <?php echo $cherry_sports_featured ? 'pill--cherry' : 'pill--cream'; ?>">
						<?php echo esc_html( $cherry_sports_plan['badge'] ); ?>
					</span>
				</div>

				<div class="plan-card__head">
					<h2 class="plan-card__name"><?php echo esc_html( $cherry_sports_plan['name'] ); ?></h2>
					<p class="plan-card__tagline"><?php echo esc_html( $cherry_sports_plan['tagline'] ); ?></p>
				</div>

				<div class="plan-price">
					<strong
						class="plan-price__amount"
						data-price-monthly="<?php echo esc_attr( cherry_sports_format_tl( (float) $cherry_sports_plan['monthly_price'] ) ); ?>"
						data-price-annual="<?php echo esc_attr( cherry_sports_format_tl( (float) $cherry_sports_plan['annual_monthly'] ) ); ?>"
					>
						<?php echo esc_html( cherry_sports_format_tl( (float) $cherry_sports_plan['monthly_price'] ) ); ?>
					</strong>
					<span class="plan-price__unit">/ ay</span>
				</div>
				<p
					class="plan-price__sub"
					data-sub-monthly="Aylık esnek ödeme · Taahhütsüz"
					data-sub-annual="<?php echo esc_attr( 'Yıllık toplam ' . cherry_sports_format_tl( (float) $cherry_sports_plan['annual_total'] ) . ' · ' . cherry_sports_format_tl( $cherry_sports_savings ) . ' tasarruf' ); ?>"
				>
					Aylık esnek ödeme · Taahhütsüz
				</p>

				<ul class="check-list" role="list">
					<?php foreach ( $cherry_sports_plan['features'] as $cherry_sports_feat ) : ?>
						<li>
							<?php echo cherry_sports_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $cherry_sports_feat ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>

				<button
					type="button"
					class="btn <?php echo $cherry_sports_featured ? 'btn--primary' : 'btn--ghost'; ?> btn--block"
					data-select-plan="<?php echo esc_attr( $cherry_sports_plan['key'] ); ?>"
					data-plan-name="<?php echo esc_attr( $cherry_sports_plan['name'] ); ?>"
					data-plan-monthly="<?php echo esc_attr( cherry_sports_format_tl( (float) $cherry_sports_plan['monthly_price'] ) ); ?>"
					data-plan-annual-monthly="<?php echo esc_attr( cherry_sports_format_tl( (float) $cherry_sports_plan['annual_monthly'] ) ); ?>"
					data-plan-annual-total="<?php echo esc_attr( cherry_sports_format_tl( (float) $cherry_sports_plan['annual_total'] ) ); ?>"
				>
					<span>Planı Seç</span>
					<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</article>
			<?php
			$cherry_sports_idx++;
		endforeach;
		?>
	</div>

	<section class="trust-strip glass reveal" aria-label="Tüm planlara dahil avantajlar">
		<div>
			<?php echo cherry_sports_icon( 'shield', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span>Gizli ücret yok, şeffaf fiyatlandırma</span>
		</div>
		<div>
			<?php echo cherry_sports_icon( 'card', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span>Anında dijital QR üyelik kartı</span>
		</div>
		<div>
			<?php echo cherry_sports_icon( 'car', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span>Ücretsiz otopark &amp; akıllı soyunma dolabı</span>
		</div>
	</section>
</div>

<?php
get_footer();
