<?php
/**
 * Template Name: Antrenörler
 *
 * @package CherrySports
 */

$cherry_sports_trainers = get_posts(
	array(
		'post_type'      => 'egitmen',
		'posts_per_page' => 50,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

get_header();
?>

<div class="shell page-shell" data-trainer-archive>
	<header class="page-hero reveal">
		<span class="eyebrow">
			<?php echo cherry_sports_icon( 'award', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			Uzman Antrenör Kadromuz
		</span>
		<h1 class="page-title">Antrenörler</h1>
		<p class="page-lead">Uluslararası sertifikalı eğitmenlerimizin uzmanlık alanlarını, deneyimlerini ve haftalık müsaitlik takvimlerini inceleyin.</p>
	</header>

	<div class="filter-bar reveal" role="group" aria-label="Antrenör uzmanlık filtresi">
		<button type="button" class="filter-pill is-active" data-trainer-filter="tumu" aria-pressed="true">Tüm Antrenörler</button>
		<button type="button" class="filter-pill" data-trainer-filter="bireysel" aria-pressed="false">Bireysel PT</button>
		<button type="button" class="filter-pill" data-trainer-filter="grupsal" aria-pressed="false">Grup Dersleri</button>
	</div>

	<?php if ( $cherry_sports_trainers ) : ?>
		<div class="trainer-grid">
			<?php
			foreach ( $cherry_sports_trainers as $cherry_sports_i => $cherry_sports_tr ) {
				get_template_part(
					'template-parts/trainer-card',
					null,
					array(
						'post_id' => (int) $cherry_sports_tr->ID,
						'index'   => $cherry_sports_i,
					)
				);
			}
			?>
		</div>
	<?php else : ?>
		<section class="empty-state glass reveal">
			<span class="empty-state__icon"><?php echo cherry_sports_icon( 'users', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<p><strong>Henüz antrenör kaydı bulunmuyor.</strong></p>
		</section>
	<?php endif; ?>
</div>

<?php
get_footer();
