<?php
/**
 * Site üst bölümü — 3-Bölgeli Modern Navbar + Kullanıcı Açılır Menüsü.
 *
 * @package CherrySports
 */

$cherry_sports_app          = function_exists( 'cherry_sports_get_appearance' ) ? cherry_sports_get_appearance() : array();
$cherry_sports_ann_enabled  = ! empty( $cherry_sports_app['announcement_enabled'] );
$cherry_sports_ann_text     = trim( (string) ( $cherry_sports_app['announcement_text'] ?? '' ) );
$cherry_sports_ann_url      = trim( (string) ( $cherry_sports_app['announcement_url'] ?? '' ) );
$cherry_sports_ann_cta      = trim( (string) ( $cherry_sports_app['announcement_cta'] ?? 'Hemen Keşfet' ) );
$cherry_sports_voice_active = array_key_exists( 'feature_voice_cmd', $cherry_sports_app ) ? (bool) $cherry_sports_app['feature_voice_cmd'] : true;

$cherry_sports_logged_in    = is_user_logged_in();
$cherry_sports_current_user = $cherry_sports_logged_in ? wp_get_current_user() : null;
$cherry_sports_is_admin     = $cherry_sports_logged_in && current_user_can( 'manage_options' );
$cherry_sports_user_display = $cherry_sports_current_user instanceof WP_User ? (string) $cherry_sports_current_user->display_name : '';
$cherry_sports_user_email   = $cherry_sports_current_user instanceof WP_User ? (string) $cherry_sports_current_user->user_email : '';
$cherry_sports_role_label   = $cherry_sports_is_admin ? 'Yönetici' : 'Üye';
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#FFB7C5">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="scroll-progress" id="cherry-scroll-progress" aria-hidden="true">
	<span class="scroll-progress__bar" data-scroll-progress></span>
</div>
<a class="skip-link" href="#main-content">İçeriğe Geç</a>

<div class="site" id="page">
	<?php if ( $cherry_sports_ann_enabled && '' !== $cherry_sports_ann_text ) : ?>
		<?php $cherry_sports_ann_hash = md5( $cherry_sports_ann_text . '|' . $cherry_sports_ann_url ); ?>
		<div class="cherry-announce" role="region" aria-label="Önemli duyuru" data-cherry-announce data-announce-hash="<?php echo esc_attr( $cherry_sports_ann_hash ); ?>">
			<div class="shell cherry-announce__inner">
				<span class="cherry-announce__dot" aria-hidden="true"></span>
				<p class="cherry-announce__text"><?php echo esc_html( $cherry_sports_ann_text ); ?></p>
				<?php if ( '' !== $cherry_sports_ann_url ) : ?>
					<a class="cherry-announce__cta" href="<?php echo esc_url( $cherry_sports_ann_url ); ?>">
						<span><?php echo esc_html( '' !== $cherry_sports_ann_cta ? $cherry_sports_ann_cta : 'İncele' ); ?></span>
						<span aria-hidden="true">→</span>
					</a>
				<?php endif; ?>
				<button type="button" class="cherry-announce__close" data-announce-close aria-label="Duyuruyu kapat">
					<?php echo cherry_sports_icon( 'close', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
		</div>
	<?php endif; ?>

	<header class="site-header" id="site-header">
		<div class="shell">
			<div class="header-bar">
				<!-- SOL BÖLGE: MARKA KİMLİĞİ -->
				<div class="header-zone header-zone--brand">
					<?php cherry_sports_logo( 'header' ); ?>
				</div>

				<!-- ORTA BÖLGE: SAF NAVİGASYON BAĞLANTILARI (MASAÜSTÜ ORTA + MOBİL ÇEKMECE) -->
				<nav class="primary-nav" id="primary-nav" aria-label="Ana menü">
					<?php cherry_sports_render_center_nav(); ?>

					<!-- Mobil çekmece altı hızlı hesap bağlantıları (<= 1180px görünür) -->
					<div class="drawer-account-mobile">
						<?php if ( $cherry_sports_logged_in ) : ?>
							<div class="drawer-user-head">
								<strong><?php echo esc_html( $cherry_sports_user_display ); ?></strong>
								<span><?php echo esc_html( $cherry_sports_user_email ); ?></span>
							</div>
							<?php if ( $cherry_sports_is_admin ) : ?>
								<a class="btn btn--sm nav-admin-pill" href="<?php echo esc_url( admin_url( 'admin.php?page=cherry-yonetim' ) ); ?>">
									<?php echo cherry_sports_icon( 'shield', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span>Yönetim Paneli (Admin)</span>
								</a>
								<a class="btn btn--cream btn--sm" href="<?php echo esc_url( admin_url( 'admin.php?page=cherry-qr-kontrol' ) ); ?>">
									<?php echo cherry_sports_icon( 'qr', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span>QR Turnike Kontrolü</span>
								</a>
							<?php endif; ?>
							<a class="btn btn--primary btn--sm" href="<?php echo esc_url( cherry_sports_page_url( 'uye-paneli' ) ); ?>">
								<?php echo cherry_sports_icon( 'user', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span>Üye Paneli</span>
							</a>
							<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( cherry_sports_logout_url() ); ?>">
								<?php echo cherry_sports_icon( 'logout', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span>Çıkış Yap</span>
							</a>
						<?php else : ?>
							<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( cherry_sports_page_url( 'giris-yap' ) ); ?>">Giriş Yap</a>
							<a class="btn btn--primary btn--sm" href="<?php echo esc_url( cherry_sports_page_url( 'kayit-ol' ) ); ?>">Kayıt Ol</a>
						<?php endif; ?>
					</div>
				</nav>

				<!-- SAĞ BÖLGE: KOMPAKT İKONLAR & KULLANICI AÇILIR MENÜSÜ -->
				<div class="header-zone header-zone--actions">
					<?php if ( $cherry_sports_voice_active ) : ?>
						<button
							type="button"
							class="nav-icon-btn"
							data-voice-open
							title="Sesli Komut"
							aria-expanded="false"
							aria-controls="cherry-voice-palette"
							aria-label="Sesli Komut"
						>
							<?php echo cherry_sports_icon( 'mic', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					<?php endif; ?>

					<button
						type="button"
						class="nav-icon-btn nav-icon-btn--bell"
						data-nav-bell
						data-bell-url="<?php echo esc_url( cherry_sports_page_url( 'uye-paneli' ) . '#randevular' ); ?>"
						title="Hatırlatıcılar"
						aria-label="Hatırlatıcılar"
					>
						<?php echo cherry_sports_icon( 'bell', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="nav-icon-btn__dot" aria-hidden="true"></span>
					</button>

					<?php if ( $cherry_sports_logged_in ) : ?>
						<div class="user-menu-wrap" data-user-menu>
							<button
								type="button"
								class="nav-account-pill<?php echo $cherry_sports_is_admin ? ' nav-account-pill--admin' : ''; ?>"
								data-user-menu-toggle
								aria-expanded="false"
								aria-haspopup="menu"
								aria-controls="cherry-user-dropdown"
							>
								<span><?php echo esc_html( $cherry_sports_role_label ); ?></span>
								<?php echo cherry_sports_icon( 'chevron-down', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>

							<div class="user-dropdown" id="cherry-user-dropdown" role="menu" data-user-dropdown hidden>
								<div class="user-dropdown__head">
									<strong class="user-dropdown__name"><?php echo esc_html( $cherry_sports_user_display ); ?></strong>
									<span class="user-dropdown__email"><?php echo esc_html( $cherry_sports_user_email ); ?></span>
								</div>
								<div class="user-dropdown__list">
									<?php if ( $cherry_sports_is_admin ) : ?>
										<a class="user-dropdown__item user-dropdown__item--admin" role="menuitem" href="<?php echo esc_url( admin_url( 'admin.php?page=cherry-yonetim' ) ); ?>">
											<?php echo cherry_sports_icon( 'shield', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span>Yönetim Paneli (Admin)</span>
										</a>
										<a class="user-dropdown__item user-dropdown__item--qr" role="menuitem" href="<?php echo esc_url( admin_url( 'admin.php?page=cherry-qr-kontrol' ) ); ?>">
											<?php echo cherry_sports_icon( 'qr', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span>QR Turnike Kontrolü</span>
										</a>
									<?php endif; ?>
									<a class="user-dropdown__item<?php echo is_page( 'uye-paneli' ) ? ' is-active' : ''; ?>" role="menuitem" href="<?php echo esc_url( cherry_sports_page_url( 'uye-paneli' ) ); ?>">
										<?php echo cherry_sports_icon( 'user', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span>Üye Paneli</span>
									</a>
									<a class="user-dropdown__item<?php echo is_page( 'rakip-bul' ) ? ' is-active' : ''; ?>" role="menuitem" href="<?php echo esc_url( cherry_sports_page_url( 'rakip-bul' ) ); ?>">
										<?php echo cherry_sports_icon( 'users', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span>Rakip Bul</span>
									</a>
									<span class="user-dropdown__divider" role="separator"></span>
									<a class="user-dropdown__item user-dropdown__item--logout" role="menuitem" href="<?php echo esc_url( cherry_sports_logout_url() ); ?>">
										<?php echo cherry_sports_icon( 'logout', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span>Çıkış Yap</span>
									</a>
								</div>
							</div>
						</div>
					<?php else : ?>
						<div class="nav-guest-actions">
							<a class="nav-pill-btn nav-pill-btn--outline" href="<?php echo esc_url( cherry_sports_page_url( 'giris-yap' ) ); ?>">Giriş Yap</a>
							<a class="nav-pill-btn nav-pill-btn--cherry" href="<?php echo esc_url( cherry_sports_page_url( 'kayit-ol' ) ); ?>">Kayıt Ol</a>
						</div>
					<?php endif; ?>

					<button type="button" class="nav-toggle" aria-controls="primary-nav" aria-expanded="false" aria-label="Menüyü aç">
						<span class="nav-toggle__bar" aria-hidden="true"></span>
						<span class="nav-toggle__bar" aria-hidden="true"></span>
						<span class="nav-toggle__bar" aria-hidden="true"></span>
					</button>
				</div>

				<div class="nav-overlay" data-nav-overlay aria-hidden="true"></div>
			</div>
		</div>
	</header>

	<?php if ( $cherry_sports_voice_active ) : ?>
		<!-- TÜRKÇE SESLİ KOMUT ASİSTANI PALETİ -->
		<div class="voice-palette glass" id="cherry-voice-palette" role="dialog" aria-labelledby="voice-palette-title" aria-hidden="true" hidden>
			<div class="voice-palette__head">
				<span class="voice-palette__title" id="voice-palette-title">
					<?php echo cherry_sports_icon( 'mic', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>Cherry Sesli Asistan (TR)</span>
				</span>
				<button type="button" class="voice-palette__close" data-voice-close aria-label="Sesli komut paletini kapat">
					<?php echo cherry_sports_icon( 'close', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
			<div class="voice-palette__body">
				<button type="button" class="voice-mic-btn" data-voice-listen aria-pressed="false">
					<span class="voice-mic-btn__ring" aria-hidden="true"></span>
					<?php echo cherry_sports_icon( 'mic', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span data-voice-btn-label>Dinlemeyi Başlat</span>
				</button>
				<p class="voice-palette__status" data-voice-status aria-live="polite">Bir komut söyleyin veya aşağıdan hızlı test seçin.</p>
				<div class="voice-chips" role="group" aria-label="Hızlı sesli komut örnekleri">
					<button type="button" class="voice-chip" data-voice-cmd="3D Harita">“3D Harita”</button>
					<button type="button" class="voice-chip" data-voice-cmd="Randevu Al">“Randevu Al”</button>
					<button type="button" class="voice-chip" data-voice-cmd="Kalori Hesapla">“Kalori Hesapla”</button>
					<button type="button" class="voice-chip" data-voice-cmd="Antrenörler">“Antrenörler”</button>
					<button type="button" class="voice-chip" data-voice-cmd="Gece Modu">“Gece Modu”</button>
					<button type="button" class="voice-chip" data-voice-cmd="Üye Paneli">“Üye Paneli”</button>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<main id="main-content" class="site-main" tabindex="-1">
