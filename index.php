<?php
/**
 * Yedek ana şablon.
 *
 * @package CherrySports
 */

get_header();
?>

<div class="shell page-shell">
	<?php if ( is_singular() && have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			$cherry_sports_type = get_post_type_object( (string) get_post_type() );
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<header class="page-hero reveal">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'sparkle', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo esc_html( is_page() || ! $cherry_sports_type ? 'Cherry Sports' : $cherry_sports_type->labels->singular_name ); ?>
					</span>
					<?php the_title( '<h1 class="page-title">', '</h1>' ); ?>
					<?php if ( has_excerpt() && ! is_page() ) : ?>
						<p class="page-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry-thumb reveal">
						<?php the_post_thumbnail( 'large' ); ?>
					</figure>
				<?php endif; ?>

				<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
					<div class="entry-content glass reveal">
						<?php
						the_content();
						wp_link_pages(
							array(
								'before' => '<nav class="page-links" aria-label="Sayfa bölümleri">',
								'after'  => '</nav>',
							)
						);
						?>
					</div>
				<?php endif; ?>
			</article>
		<?php endwhile; ?>

	<?php elseif ( have_posts() ) : ?>
		<header class="page-hero reveal">
			<span class="eyebrow">
				<?php echo cherry_sports_icon( 'sparkle', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				Cherry Sports
			</span>
			<h1 class="page-title">
				<?php
				if ( is_search() ) {
					/* translators: %s: arama terimi */
					printf( esc_html( 'Arama Sonuçları: %s' ), esc_html( get_search_query() ) );
				} elseif ( is_home() ) {
					echo esc_html( 'Güncel Yazılar' );
				} else {
					echo wp_kses_post( get_the_archive_title() );
				}
				?>
			</h1>
		</header>

		<div class="card-grid">
			<?php
			$cherry_sports_index = 0;
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'card glass reveal' ); ?> style="--reveal-delay: <?php echo esc_attr( (string) ( min( $cherry_sports_index, 5 ) * 70 ) ); ?>ms">
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php the_post_thumbnail( 'cherry-card', array( 'loading' => 'lazy' ) ); ?>
						</a>
					<?php endif; ?>
					<h2 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '…' ) ); ?></p>
					<a class="card__link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() . ' — devamını oku' ); ?>">
						<span>Devamını Oku</span>
						<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</article>
				<?php
				$cherry_sports_index++;
			endwhile;
			?>
		</div>

		<?php
		the_posts_pagination(
			array(
				'prev_text'          => 'Önceki',
				'next_text'          => 'Sonraki',
				'screen_reader_text' => 'Sayfalar arası gezinme',
				'aria_label'         => 'Yazılar',
			)
		);
		?>

	<?php else : ?>
		<section class="empty-state glass reveal">
			<span class="empty-state__icon"><?php echo cherry_sports_blossom_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<h1 class="page-title"><?php echo esc_html( is_404() ? 'Sayfa Bulunamadı' : 'İçerik Bulunamadı' ); ?></h1>
			<p><?php echo esc_html( is_404() ? 'Aradığınız sayfa taşınmış ya da kaldırılmış olabilir.' : 'Bu bölümde henüz içerik bulunmuyor.' ); ?></p>
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span>Ana Sayfaya Dön</span>
				<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</section>
	<?php endif; ?>
</div>

<?php
get_footer();
