<?php
/**
 * WCAG 2.1 AA+ erişilebilirlik araç çubuğu.
 *
 * @package CherrySports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Kaydedilmiş tercihleri sayfa çizilmeden önce uygula (FOUC önleme).
 */
function cherry_sports_a11y_boot_script(): void {
	$script = "(function(d){var h=d.documentElement;h.classList.remove('no-js');h.classList.add('js');try{var s=JSON.parse(localStorage.getItem('cherrySportsA11y')||'{}');if(s.font===1){h.classList.add('a11y-font-115');}if(s.font===2){h.classList.add('a11y-font-130');}if(s.contrast){h.classList.add('a11y-contrast');}if(s.readable){h.classList.add('a11y-readable');}if(s.links){h.classList.add('a11y-links');}if(s.motion){h.classList.add('a11y-no-motion');d.addEventListener('DOMContentLoaded',function(){d.body.classList.add('cherry-no-anim');});}}catch(e){}})(document);";

	wp_print_inline_script_tag( $script, array( 'id' => 'cherry-sports-a11y-boot' ) );
}
add_action( 'wp_head', 'cherry_sports_a11y_boot_script', 1 );

/**
 * Araç çubuğu seçenekleri.
 */
function cherry_sports_a11y_options(): array {
	return array(
		'contrast' => array(
			'label' => 'Yüksek Kontrast',
			'icon'  => 'contrast',
		),
		'readable' => array(
			'label' => 'Okunabilir Yazı Tipi',
			'icon'  => 'type',
		),
		'links'    => array(
			'label' => 'Bağlantıları Vurgula',
			'icon'  => 'link',
		),
		'motion'   => array(
			'label' => 'Animasyonları Durdur',
			'icon'  => 'pause',
		),
		'tts'      => array(
			'label' => 'Sesli Okuma (Görme Engelli Modu)',
			'icon'  => 'volume',
		),
	);
}

/**
 * Araç çubuğu HTML'i.
 */
function cherry_sports_render_a11y_toolbar(): void {
	?>
	<div class="a11y" id="cherry-a11y">
		<button type="button" class="a11y__toggle" aria-expanded="false" aria-controls="cherry-a11y-panel" aria-label="Erişilebilirlik araçlarını aç">
			<?php echo cherry_sports_icon( 'access', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>

		<div class="a11y__panel" id="cherry-a11y-panel" role="region" aria-labelledby="cherry-a11y-title">
			<div class="a11y__head">
				<h2 class="a11y__title" id="cherry-a11y-title">
					<?php echo cherry_sports_icon( 'access', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>Erişilebilirlik</span>
				</h2>
				<button type="button" class="a11y__close" data-a11y-close aria-label="Erişilebilirlik panelini kapat">
					<?php echo cherry_sports_icon( 'close', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>

			<div class="a11y__font" role="group" aria-labelledby="cherry-a11y-font-label">
				<span class="a11y__label" id="cherry-a11y-font-label">Yazı Boyutu</span>
				<div class="a11y__stepper">
					<button type="button" class="a11y__step" data-a11y-action="font-dec" aria-label="Yazı boyutunu küçült">A−</button>
					<output class="a11y__value" data-a11y-font-output>%100</output>
					<button type="button" class="a11y__step" data-a11y-action="font-inc" aria-label="Yazı boyutunu büyüt">A+</button>
				</div>
			</div>

			<div class="a11y__options">
				<?php foreach ( cherry_sports_a11y_options() as $key => $option ) : ?>
					<button type="button" class="a11y__option<?php echo 'tts' === $key ? ' a11y__option--wide' : ''; ?>" data-a11y-toggle="<?php echo esc_attr( $key ); ?>" data-label="<?php echo esc_attr( $option['label'] ); ?>" aria-pressed="false">
						<?php echo cherry_sports_icon( $option['icon'], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $option['label'] ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="a11y__rate" role="group" aria-labelledby="cherry-a11y-rate-label">
				<span class="a11y__label" id="cherry-a11y-rate-label">Okuma Hızı</span>
				<div class="a11y__rate-btns">
					<button type="button" class="a11y__step" data-tts-rate="0.8" aria-pressed="false">0.8x</button>
					<button type="button" class="a11y__step is-active" data-tts-rate="1" aria-pressed="true">1x</button>
					<button type="button" class="a11y__step" data-tts-rate="1.25" aria-pressed="false">1.25x</button>
				</div>
			</div>

			<button type="button" class="a11y__reset" data-a11y-action="reset">
				<?php echo cherry_sports_icon( 'reset', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span>Sıfırla</span>
			</button>

			<p class="screen-reader-text" aria-live="polite" data-a11y-live></p>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'cherry_sports_render_a11y_toolbar', 5 );
