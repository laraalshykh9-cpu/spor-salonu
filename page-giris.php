<?php
/**
 * Template Name: Giriş Yap
 *
 * @package CherrySports
 */

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Yalnızca yönlendirme hedefi; doğrulanıyor.
$cherry_sports_redirect = isset( $_GET['redirect_to'] ) ? wp_validate_redirect( esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ), '' ) : '';
if ( '' === $cherry_sports_redirect ) {
	$cherry_sports_redirect = cherry_sports_old( 'redirect_to' ) ? wp_validate_redirect( esc_url_raw( cherry_sports_old( 'redirect_to' ) ), '' ) : '';
}

get_header();
?>

<section class="shell auth">
	<div class="auth__grid">
		<?php
		get_template_part(
			'template-parts/auth-aside',
			null,
			array(
				'eyebrow'  => 'Tekrar Hoş Geldiniz',
				'title'    => 'Antrenmanına kaldığın yerden devam et.',
				'text'     => 'Üye panelinden rezervasyonlarını yönet, dijital üyelik kartına ulaş ve PT seanslarını tek dokunuşla planla.',
				'benefits' => array(
					'Online PT ve salon rezervasyonu',
					'Dijital üyelik kartı ve QR ile giriş',
					'Kişisel antrenman ve üyelik geçmişi',
				),
			)
		);
		?>

		<div class="auth__main">
			<div class="auth-card glass reveal">
				<header class="auth-card__head">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'user', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						Üye Girişi
					</span>
					<h1 class="auth-card__title">Giriş Yap</h1>
					<p class="auth-card__lead">Cherry Sports hesabınıza giriş yapın.</p>
				</header>

				<?php cherry_sports_render_notices(); ?>

				<form class="form" method="post" action="<?php echo esc_url( get_permalink() ); ?>" data-cherry-form>
					<?php wp_nonce_field( 'cherry_login', 'cherry_login_nonce' ); ?>
					<input type="hidden" name="cherry_action" value="login">
					<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $cherry_sports_redirect ); ?>">

					<div class="field">
						<label class="field__label" for="cs-log">E-posta veya Kullanıcı Adı <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="text" id="cs-log" name="log" autocomplete="username" autocapitalize="none" spellcheck="false" required placeholder="ornek@eposta.com" value="<?php echo esc_attr( cherry_sports_old( 'log' ) ); ?>"<?php echo cherry_sports_invalid_attr( array( 'login_empty', 'invalid' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					</div>

					<div class="field">
						<div class="field__top">
							<label class="field__label" for="cs-pwd">Şifre <span class="field__req" aria-hidden="true">*</span></label>
							<a class="field__link" href="<?php echo esc_url( wp_lostpassword_url() ); ?>">Şifremi unuttum</a>
						</div>
						<div class="password-wrap">
							<input class="input" type="password" id="cs-pwd" name="pwd" autocomplete="current-password" required placeholder="Şifrenizi girin"<?php echo cherry_sports_invalid_attr( array( 'pwd_empty', 'invalid' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<button type="button" class="password-toggle" data-toggle-password aria-controls="cs-pwd" aria-pressed="false" aria-label="Şifreyi göster">
								<?php echo cherry_sports_icon( 'eye', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</div>
					</div>

					<label class="check">
						<input type="checkbox" name="rememberme" value="1">
						<span>Beni hatırla</span>
					</label>

					<button type="submit" class="btn btn--primary btn--block">
						<span>Giriş Yap</span>
						<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</form>

				<p class="form__footer">
					Henüz üye değil misiniz?
					<a href="<?php echo esc_url( cherry_sports_page_url( 'kayit-ol' ) ); ?>">Hemen kayıt olun</a>
				</p>

				<aside class="demo-accounts-box" aria-label="Hızlı test hesapları">
					<div class="demo-accounts-box__head">
						<?php echo cherry_sports_icon( 'sparkle', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>Hızlı Test Hesapları</span>
					</div>
					<div class="demo-accounts-list">
						<div class="demo-account-row">
							<div class="demo-account-row__info">
								<strong>Üye Hesabı (Suheyp)</strong>
								<code>uye_demo / Uye123!</code>
							</div>
							<button type="button" class="btn btn--cream btn--sm" data-fill-login="uye_demo" data-fill-pass="Uye123!">Doldur</button>
						</div>
						<div class="demo-account-row">
							<div class="demo-account-row__info">
								<strong>Yönetici Hesabı (Cherry Yönetici)</strong>
								<code>admin_demo / Admin123!</code>
							</div>
							<button type="button" class="btn btn--cream btn--sm" data-fill-login="admin_demo" data-fill-pass="Admin123!">Doldur</button>
						</div>
					</div>
				</aside>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
