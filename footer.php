<?php
/**
 * Site alt bölümü.
 *
 * @package CherrySports
 */

?>
	</main>

	<footer class="site-footer" id="site-footer">
		<?php echo cherry_sports_blossom_svg( 'blossom--footer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="shell footer-shell">
			<div class="footer-grid">
				<div class="footer-brand">
					<?php cherry_sports_logo( 'footer' ); ?>
					<p>İstanbul'un butik spor kompleksi. Reformer pilates, fonksiyonel antrenman, yoga ve HIIT ile güçlü, dengeli ve mutlu bir yaşam.</p>
					<ul class="social" role="list">
						<li>
							<a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram (yeni sekmede açılır)">
								<?php echo cherry_sports_icon( 'instagram', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</li>
						<li>
							<a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube (yeni sekmede açılır)">
								<?php echo cherry_sports_icon( 'youtube', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</li>
					</ul>
				</div>

				<nav class="footer-col" aria-labelledby="footer-explore">
					<h2 class="footer-title" id="footer-explore">Keşfet</h2>
					<ul class="footer-links" role="list">
						<?php foreach ( cherry_sports_primary_links() as $cherry_sports_slug => $cherry_sports_label ) : ?>
							<li><a href="<?php echo esc_url( cherry_sports_page_url( $cherry_sports_slug ) ); ?>"><?php echo esc_html( $cherry_sports_label ); ?></a></li>
						<?php endforeach; ?>
						<?php if ( is_user_logged_in() ) : ?>
							<li><a href="<?php echo esc_url( cherry_sports_page_url( 'uye-paneli' ) ); ?>">Üye Paneli</a></li>
						<?php else : ?>
							<li><a href="<?php echo esc_url( cherry_sports_page_url( 'kayit-ol' ) ); ?>">Kayıt Ol</a></li>
						<?php endif; ?>
					</ul>
				</nav>

				<?php
				$cherry_sports_settings   = function_exists( 'cherry_sports_get_settings' ) ? cherry_sports_get_settings() : array(
					'phone'         => '+90 (216) 555 24 26',
					'email'         => 'merhaba@cherrysports.com.tr',
					'address'       => 'Bağdat Caddesi No: 214, Caddebostan, Kadıköy / İstanbul',
					'working_hours' => 'Hafta İçi: 06:30 - 23:00 | Cumartesi: 08:00 - 21:00 | Pazar: 09:00 - 19:00',
				);
				$cherry_sports_phone_href = (string) preg_replace( '/[^0-9+]/', '', (string) $cherry_sports_settings['phone'] );
				$cherry_sports_hours_rows = function_exists( 'cherry_sports_parse_working_hours' )
					? cherry_sports_parse_working_hours( (string) $cherry_sports_settings['working_hours'] )
					: array(
						array( 'label' => 'Hafta içi', 'hours' => '06:30 – 23:00' ),
						array( 'label' => 'Cumartesi', 'hours' => '08:00 – 21:00' ),
						array( 'label' => 'Pazar', 'hours' => '09:00 – 19:00' ),
					);
				?>

				<div class="footer-col">
					<h2 class="footer-title">İletişim</h2>
					<address>
						<ul class="footer-contact" role="list">
							<li>
								<?php echo cherry_sports_icon( 'map', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( (string) $cherry_sports_settings['address'] ); ?></span>
							</li>
							<li>
								<?php echo cherry_sports_icon( 'phone', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<a href="tel:<?php echo esc_attr( $cherry_sports_phone_href ); ?>"><?php echo esc_html( (string) $cherry_sports_settings['phone'] ); ?></a>
							</li>
							<li>
								<?php echo cherry_sports_icon( 'mail', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<a href="mailto:<?php echo esc_attr( (string) $cherry_sports_settings['email'] ); ?>"><?php echo esc_html( (string) $cherry_sports_settings['email'] ); ?></a>
							</li>
						</ul>
					</address>
				</div>

				<div class="footer-col">
					<h2 class="footer-title">Çalışma Saatleri</h2>
					<ul class="footer-hours" role="list">
						<?php foreach ( $cherry_sports_hours_rows as $cherry_sports_hr ) : ?>
							<li>
								<span><?php echo esc_html( $cherry_sports_hr['label'] ); ?></span>
								<?php if ( '' !== $cherry_sports_hr['hours'] ) : ?>
									<span><?php echo esc_html( $cherry_sports_hr['hours'] ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>

			<div class="footer-bottom">
				<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Cherry Sports. Tüm hakları saklıdır.</p>
				<?php
				$cherry_sports_privacy = get_privacy_policy_url();
				if ( $cherry_sports_privacy ) :
					?>
					<a href="<?php echo esc_url( $cherry_sports_privacy ); ?>">Gizlilik ve KVKK Politikası</a>
				<?php endif; ?>
			</div>
		</div>
	</footer>
</div><!-- .site -->

<!-- YENİDEN KULLANILABİLİR ÜYE GİRİŞİ GEREKLİ MODALI -->
<div class="cherry-modal" id="cherry-auth-required-modal" data-auth-modal role="dialog" aria-modal="true" aria-labelledby="cherry-auth-modal-title" hidden>
	<div class="cherry-modal__backdrop" data-auth-modal-close></div>
	<div class="cherry-modal__card cherry-modal__card--auth glass">
		<button type="button" class="cherry-modal__close cherry-modal__close--corner" data-auth-modal-close aria-label="Pencereyi kapat">
			<?php echo cherry_sports_icon( 'close', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
		<div class="auth-gate-icon" aria-hidden="true">
			<?php echo cherry_sports_icon( 'lock', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<h2 class="cherry-modal__title auth-gate-title" id="cherry-auth-modal-title">Üye Girişi Gerekli</h2>
		<p class="auth-gate-msg" data-auth-modal-msg>Bu işlemi yapabilmek için giriş yapmalısınız.</p>
		<div class="auth-gate-actions">
			<a class="btn btn--primary btn--block cherry-magnetic" href="<?php echo esc_url( cherry_sports_page_url( 'giris-yap' ) ); ?>" data-auth-modal-login>
				<?php echo cherry_sports_icon( 'user', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span>Giriş Yap</span>
			</a>
			<a class="btn btn--cream btn--block" href="<?php echo esc_url( cherry_sports_page_url( 'kayit-ol' ) ); ?>" data-auth-modal-register>
				<span>Hemen Kayıt Ol</span>
				<?php echo cherry_sports_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
