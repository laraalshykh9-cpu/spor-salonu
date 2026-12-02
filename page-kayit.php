<?php
/**
 * Template Name: Kayıt Ol
 *
 * @package CherrySports
 */

get_header();
?>

<section class="shell auth">
	<div class="auth__grid">
		<?php
		get_template_part(
			'template-parts/auth-aside',
			null,
			array(
				'eyebrow'  => 'Aramıza Katılın',
				'title'    => 'Cherry Sports ailesine ilk adımı at.',
				'text'     => 'Ücretsiz hesabını oluştur; 30 günlük Kiraz Başlangıç Üyeliği ve dijital üyelik kartın anında tanımlansın.',
				'benefits' => array(
					'30 gün ücretsiz Kiraz Başlangıç Üyeliği',
					'Ücretsiz vücut analizi ve postür değerlendirmesi',
					'Uzman antrenörlerle online randevu',
				),
			)
		);
		?>

		<div class="auth__main">
			<div class="auth-card glass reveal">
				<header class="auth-card__head">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'sparkle', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						Yeni Üyelik
					</span>
					<h1 class="auth-card__title">Kayıt Ol</h1>
					<p class="auth-card__lead">Bilgilerinizi girin, hesabınız saniyeler içinde hazır olsun.</p>
				</header>

				<?php cherry_sports_render_notices(); ?>

				<form class="form" method="post" action="<?php echo esc_url( get_permalink() ); ?>" data-cherry-form>
					<?php wp_nonce_field( 'cherry_register', 'cherry_register_nonce' ); ?>
					<input type="hidden" name="cherry_action" value="register">

					<div class="hp-field" aria-hidden="true">
						<label for="cs-website">Web siteniz (boş bırakın)</label>
						<input type="text" id="cs-website" name="website" tabindex="-1" autocomplete="off">
					</div>

					<div class="field-row">
						<div class="field">
							<label class="field__label" for="cs-first">Ad <span class="field__req" aria-hidden="true">*</span></label>
							<input class="input" type="text" id="cs-first" name="first_name" autocomplete="given-name" required maxlength="60" placeholder="Adınız" value="<?php echo esc_attr( cherry_sports_old( 'first_name' ) ); ?>"<?php echo cherry_sports_invalid_attr( array( 'first_name' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						</div>
						<div class="field">
							<label class="field__label" for="cs-last">Soyad <span class="field__req" aria-hidden="true">*</span></label>
							<input class="input" type="text" id="cs-last" name="last_name" autocomplete="family-name" required maxlength="60" placeholder="Soyadınız" value="<?php echo esc_attr( cherry_sports_old( 'last_name' ) ); ?>"<?php echo cherry_sports_invalid_attr( array( 'last_name' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						</div>
					</div>

					<div class="field">
						<label class="field__label" for="cs-email">E-posta Adresi <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="email" id="cs-email" name="user_email" autocomplete="email" autocapitalize="none" spellcheck="false" required placeholder="ornek@eposta.com" value="<?php echo esc_attr( cherry_sports_old( 'user_email' ) ); ?>"<?php echo cherry_sports_invalid_attr( array( 'user_email' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					</div>

					<div class="field">
						<label class="field__label" for="cs-phone">Telefon <span class="field__req" aria-hidden="true">*</span></label>
						<input class="input" type="tel" id="cs-phone" name="phone" autocomplete="tel" inputmode="tel" required pattern="[0-9\s\(\)+\-]{10,20}" data-pattern-message="Lütfen geçerli bir telefon numarası girin (ör. 0532 123 45 67)." placeholder="0532 123 45 67" value="<?php echo esc_attr( cherry_sports_old( 'phone' ) ); ?>"<?php echo cherry_sports_invalid_attr( array( 'phone' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					</div>

					<div class="field-row">
						<div class="field">
							<label class="field__label" for="cs-pass">Şifre <span class="field__req" aria-hidden="true">*</span></label>
							<div class="password-wrap">
								<input class="input" type="password" id="cs-pass" name="user_pass" autocomplete="new-password" required minlength="8" placeholder="En az 8 karakter" aria-describedby="cs-pass-hint"<?php echo cherry_sports_invalid_attr( array( 'user_pass' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<button type="button" class="password-toggle" data-toggle-password aria-controls="cs-pass" aria-pressed="false" aria-label="Şifreyi göster">
									<?php echo cherry_sports_icon( 'eye', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</button>
							</div>
						</div>
						<div class="field">
							<label class="field__label" for="cs-pass2">Şifre Tekrar <span class="field__req" aria-hidden="true">*</span></label>
							<div class="password-wrap">
								<input class="input" type="password" id="cs-pass2" name="user_pass2" autocomplete="new-password" required minlength="8" placeholder="Şifrenizi tekrar girin" data-match="cs-pass"<?php echo cherry_sports_invalid_attr( array( 'user_pass2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<button type="button" class="password-toggle" data-toggle-password aria-controls="cs-pass2" aria-pressed="false" aria-label="Şifreyi göster">
									<?php echo cherry_sports_icon( 'eye', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</button>
							</div>
						</div>
					</div>
					<p class="field__hint" id="cs-pass-hint">Şifreniz en az 8 karakter olmalı; en az bir harf ve bir rakam içermelidir.</p>

					<label class="check">
						<input type="checkbox" name="kvkk" value="1" required<?php checked( '1', cherry_sports_old( 'kvkk' ) ); ?><?php echo cherry_sports_invalid_attr( array( 'kvkk' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<span>Kişisel verilerimin işlenmesine ilişkin <strong>KVKK Aydınlatma Metni</strong>'ni okudum ve kabul ediyorum. <span class="field__req" aria-hidden="true">*</span></span>
					</label>

					<div class="note">
						<?php echo cherry_sports_icon( 'card', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<p>Kayıt olduğunuzda <strong>30 günlük Kiraz Başlangıç Üyeliği</strong> ve benzersiz üye kodunuz hesabınıza ücretsiz tanımlanır.</p>
					</div>

					<button type="submit" class="btn btn--primary btn--block">
						<span>Kayıt Ol ve Başla</span>
						<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</form>

				<p class="form__footer">
					Zaten üye misiniz?
					<a href="<?php echo esc_url( cherry_sports_page_url( 'giris-yap' ) ); ?>">Giriş yapın</a>
				</p>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
