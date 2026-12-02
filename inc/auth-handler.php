<?php
/**
 * Özel giriş, kayıt, çıkış, rol ve yönlendirme yönetimi.
 *
 * @package CherrySports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * "Cherry Üye" rolünü oluştur.
 */
function cherry_sports_register_role(): void {
	if ( ! get_role( 'cherry_uye' ) ) {
		add_role( 'cherry_uye', 'Cherry Üye', array( 'read' => true ) );
	}
}
add_action( 'after_switch_theme', 'cherry_sports_register_role' );
add_action( 'init', 'cherry_sports_register_role', 5 );

/**
 * İstek boyunca paylaşılan hata nesnesi.
 */
function cherry_sports_auth_errors(): WP_Error {
	static $errors = null;
	if ( null === $errors ) {
		$errors = new WP_Error();
	}
	return $errors;
}

/**
 * Belirli auth sayfasında mıyız?
 *
 * @param string $type login | register | panel.
 */
function cherry_sports_is_auth_page( string $type ): bool {
	$map = array(
		'login'    => array( 'page-giris.php', 'giris-yap' ),
		'register' => array( 'page-kayit.php', 'kayit-ol' ),
		'panel'    => array( 'page-uye-paneli.php', 'uye-paneli' ),
	);

	if ( ! isset( $map[ $type ] ) || ! is_page() ) {
		return false;
	}

	return is_page_template( $map[ $type ][0] ) || is_page( $map[ $type ][1] );
}

/**
 * Form gönderimi sonrası eski (temizlenmiş) değer.
 *
 * @param string $key Alan adı.
 */
function cherry_sports_old( string $key ): string {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Yalnızca yeniden doldurma; çıktı esc_attr ile.
	return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
}

/**
 * Hata kodlarından herhangi biri varsa aria-invalid özniteliği.
 *
 * @param array $codes Hata kodları.
 */
function cherry_sports_invalid_attr( array $codes ): string {
	$errors = cherry_sports_auth_errors();
	foreach ( $codes as $code ) {
		if ( $errors->get_error_message( $code ) ) {
			return ' aria-invalid="true"';
		}
	}
	return '';
}

/**
 * İstemci IP anahtarı (deneme sınırlama).
 */
function cherry_sports_client_key(): string {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'bilinmiyor';
	return 'cherry_login_fail_' . md5( $ip );
}

/**
 * POST formlarını template_redirect aşamasında işle.
 */
function cherry_sports_handle_auth_forms(): void {
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '';

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce ilgili işleyicide doğrulanır.
	if ( 'POST' !== $method || empty( $_POST['cherry_action'] ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$action = sanitize_key( wp_unslash( $_POST['cherry_action'] ) );

	if ( 'login' === $action ) {
		cherry_sports_process_login();
	} elseif ( 'register' === $action ) {
		cherry_sports_process_register();
	}
}
add_action( 'template_redirect', 'cherry_sports_handle_auth_forms', 5 );

/**
 * Giriş işlemi.
 */
function cherry_sports_process_login(): void {
	$errors = cherry_sports_auth_errors();
	$nonce  = isset( $_POST['cherry_login_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['cherry_login_nonce'] ) ) : '';

	if ( ! wp_verify_nonce( $nonce, 'cherry_login' ) ) {
		$errors->add( 'nonce', 'Oturum süreniz doldu. Lütfen sayfayı yenileyip tekrar deneyin.' );
		return;
	}

	$key      = cherry_sports_client_key();
	$attempts = (int) get_transient( $key );
	if ( $attempts >= 5 ) {
		$errors->add( 'throttle', 'Çok fazla başarısız giriş denemesi yapıldı. Lütfen 10 dakika sonra tekrar deneyin.' );
		return;
	}

	$login = isset( $_POST['log'] ) ? sanitize_text_field( wp_unslash( $_POST['log'] ) ) : '';
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Şifreler değiştirilmeden doğrulanmalıdır.
	$password = isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : '';
	$remember = ! empty( $_POST['rememberme'] );

	if ( '' === $login ) {
		$errors->add( 'login_empty', 'Lütfen e-posta adresinizi veya kullanıcı adınızı girin.' );
	}
	if ( '' === $password ) {
		$errors->add( 'pwd_empty', 'Lütfen şifrenizi girin.' );
	}
	if ( $errors->has_errors() ) {
		return;
	}

	if ( is_email( $login ) ) {
		$by_email = get_user_by( 'email', sanitize_email( $login ) );
		if ( $by_email instanceof WP_User ) {
			$login = $by_email->user_login;
		}
	}

	$user = wp_signon(
		array(
			'user_login'    => $login,
			'user_password' => $password,
			'remember'      => $remember,
		),
		is_ssl()
	);

	if ( is_wp_error( $user ) ) {
		set_transient( $key, $attempts + 1, 10 * MINUTE_IN_SECONDS );
		$errors->add( 'invalid', 'E-posta / kullanıcı adı veya şifre hatalı. Lütfen bilgilerinizi kontrol edin.' );
		return;
	}

	delete_transient( $key );
	wp_set_current_user( $user->ID );

	$requested = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';
	wp_safe_redirect( cherry_sports_login_destination( $user, $requested ) );
	exit;
}

/**
 * Role göre giriş sonrası hedef.
 *
 * @param WP_User $user      Kullanıcı.
 * @param string  $requested İstenen yönlendirme.
 */
function cherry_sports_login_destination( WP_User $user, string $requested = '' ): string {
	if ( '' !== $requested ) {
		$validated = wp_validate_redirect( $requested, '' );
		if ( '' !== $validated ) {
			return $validated;
		}
	}

	return user_can( $user, 'manage_options' )
		? admin_url( 'admin.php?page=cherry-yonetim' )
		: cherry_sports_page_url( 'uye-paneli' );
}

/**
 * E-postadan benzersiz kullanıcı adı üret.
 *
 * @param string $email E-posta.
 */
function cherry_sports_unique_username( string $email ): string {
	$base = strtolower( (string) preg_replace( '/[^a-z0-9]/i', '', (string) strstr( $email, '@', true ) ) );
	$base = '' !== $base ? substr( $base, 0, 40 ) : 'uye';

	$username = $base;
	while ( username_exists( $username ) ) {
		$username = $base . random_int( 100, 9999 );
	}

	return $username;
}

/**
 * Kayıt işlemi.
 */
function cherry_sports_process_register(): void {
	$errors = cherry_sports_auth_errors();
	$nonce  = isset( $_POST['cherry_register_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['cherry_register_nonce'] ) ) : '';

	if ( ! wp_verify_nonce( $nonce, 'cherry_register' ) ) {
		$errors->add( 'nonce', 'Oturum süreniz doldu. Lütfen sayfayı yenileyip tekrar deneyin.' );
		return;
	}

	// Bal küpü (spam botları).
	if ( ! empty( $_POST['website'] ) ) {
		$errors->add( 'spam', 'Kaydınız şu anda tamamlanamadı. Lütfen daha sonra tekrar deneyin.' );
		return;
	}

	$first = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
	$last  = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
	$email = isset( $_POST['user_email'] ) ? sanitize_email( wp_unslash( $_POST['user_email'] ) ) : '';
	$phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Şifreler değiştirilmemelidir.
	$pass = isset( $_POST['user_pass'] ) ? (string) wp_unslash( $_POST['user_pass'] ) : '';
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$pass2 = isset( $_POST['user_pass2'] ) ? (string) wp_unslash( $_POST['user_pass2'] ) : '';
	$kvkk  = ! empty( $_POST['kvkk'] );

	if ( '' === $first ) {
		$errors->add( 'first_name', 'Lütfen adınızı girin.' );
	} elseif ( mb_strlen( $first ) > 60 ) {
		$errors->add( 'first_name', 'Adınız en fazla 60 karakter olabilir.' );
	}

	if ( '' === $last ) {
		$errors->add( 'last_name', 'Lütfen soyadınızı girin.' );
	} elseif ( mb_strlen( $last ) > 60 ) {
		$errors->add( 'last_name', 'Soyadınız en fazla 60 karakter olabilir.' );
	}

	if ( ! is_email( $email ) ) {
		$errors->add( 'user_email', 'Lütfen geçerli bir e-posta adresi girin.' );
	} elseif ( email_exists( $email ) ) {
		$errors->add( 'user_email', 'Bu e-posta adresiyle kayıtlı bir hesap zaten mevcut. Lütfen giriş yapın.' );
	}

	$digits = (string) preg_replace( '/\D+/', '', $phone );
	if ( strlen( $digits ) < 10 || strlen( $digits ) > 13 ) {
		$errors->add( 'phone', 'Lütfen geçerli bir telefon numarası girin (ör. 0532 123 45 67).' );
	}

	if ( strlen( $pass ) < 8 ) {
		$errors->add( 'user_pass', 'Şifreniz en az 8 karakter olmalıdır.' );
	} elseif ( ! preg_match( '/\pL/u', $pass ) || ! preg_match( '/\d/', $pass ) ) {
		$errors->add( 'user_pass', 'Şifreniz en az bir harf ve bir rakam içermelidir.' );
	}

	if ( $pass !== $pass2 ) {
		$errors->add( 'user_pass2', 'Şifreler birbiriyle eşleşmiyor.' );
	}

	if ( ! $kvkk ) {
		$errors->add( 'kvkk', 'Devam etmek için KVKK Aydınlatma Metni\'ni onaylamanız gerekir.' );
	}

	if ( $errors->has_errors() ) {
		return;
	}

	$user_id = wp_insert_user(
		array(
			'user_login'   => cherry_sports_unique_username( $email ),
			'user_pass'    => $pass,
			'user_email'   => $email,
			'first_name'   => $first,
			'last_name'    => $last,
			'display_name' => trim( $first . ' ' . $last ),
			'nickname'     => $first,
			'role'         => 'cherry_uye',
		)
	);

	if ( is_wp_error( $user_id ) ) {
		$errors->add( 'create', 'Hesabınız oluşturulurken bir sorun oluştu. Lütfen daha sonra tekrar deneyin.' );
		return;
	}

	update_user_meta( $user_id, 'cherry_phone', $phone );
	update_user_meta( $user_id, 'cherry_kvkk_onay', current_time( 'mysql' ) );

	cherry_sports_create_membership( (int) $user_id, 'Kiraz Başlangıç Üyeliği', 0.0, 30 );

	wp_set_current_user( (int) $user_id );
	wp_set_auth_cookie( (int) $user_id, true, is_ssl() );

	$user = get_userdata( (int) $user_id );
	if ( $user instanceof WP_User ) {
		do_action( 'wp_login', $user->user_login, $user ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	}

	wp_safe_redirect( add_query_arg( 'hosgeldin', '1', cherry_sports_page_url( 'uye-paneli' ) ) );
	exit;
}

/**
 * Sayfa korumaları: Üye Paneli girişsiz açılamaz; giriş yapmış kullanıcı auth sayfalarını görmez.
 */
function cherry_sports_auth_guards(): void {
	if ( cherry_sports_is_auth_page( 'panel' ) && ! is_user_logged_in() ) {
		$login = add_query_arg(
			array(
				'oturum'      => 'gerekli',
				'redirect_to' => rawurlencode( cherry_sports_page_url( 'uye-paneli' ) ),
			),
			cherry_sports_page_url( 'giris-yap' )
		);
		wp_safe_redirect( $login );
		exit;
	}

	if ( is_user_logged_in() && ( cherry_sports_is_auth_page( 'login' ) || cherry_sports_is_auth_page( 'register' ) ) ) {
		$target = current_user_can( 'manage_options' )
			? admin_url( 'admin.php?page=cherry-yonetim' )
			: cherry_sports_page_url( 'uye-paneli' );
		wp_safe_redirect( $target );
		exit;
	}
}
add_action( 'template_redirect', 'cherry_sports_auth_guards', 10 );

/**
 * Yöneticiler dışındaki üyeler için WordPress üst yönetim çubuğunu gizle.
 *
 * @param bool $show Göster.
 */
function cherry_sports_admin_bar( bool $show ): bool {
	return current_user_can( 'manage_options' ) ? $show : false;
}
add_filter( 'show_admin_bar', 'cherry_sports_admin_bar' );

/**
 * Yönetici yetkisi olmayan üyeleri wp-admin'den Üye Paneli'ne yönlendir.
 */
function cherry_sports_block_admin_for_members(): void {
	global $pagenow;

	if ( wp_doing_ajax() || ( defined( 'DOING_CRON' ) && DOING_CRON ) || 'admin-post.php' === $pagenow ) {
		return;
	}

	if ( is_user_logged_in() && ! current_user_can( 'manage_options' ) ) {
		wp_safe_redirect( cherry_sports_page_url( 'uye-paneli' ) );
		exit;
	}
}
add_action( 'admin_init', 'cherry_sports_block_admin_for_members' );

/**
 * wp-login.php üzerinden girişte de rol bazlı yönlendirme (Admin -> Cherry Yönetim, Üye -> Üye Paneli).
 *
 * @param string           $redirect_to Hedef.
 * @param string           $requested   İstenen.
 * @param WP_User|WP_Error $user        Kullanıcı.
 */
function cherry_sports_login_redirect( $redirect_to, $requested, $user ) {
	if ( $user instanceof WP_User ) {
		if ( user_can( $user, 'manage_options' ) ) {
			return admin_url( 'admin.php?page=cherry-yonetim' );
		}
		return cherry_sports_page_url( 'uye-paneli' );
	}
	return $redirect_to;
}
add_filter( 'login_redirect', 'cherry_sports_login_redirect', 10, 3 );

/**
 * Cam efektli Türkçe uyarılar.
 */
function cherry_sports_render_notices(): void {
	$errors  = cherry_sports_auth_errors();
	$success = array();
	$info    = array();

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Yalnızca görüntüleme bayrakları.
	if ( isset( $_GET['cikis'] ) ) {
		$success[] = 'Güvenli bir şekilde çıkış yaptınız. Tekrar görüşmek üzere!';
	}
	if ( isset( $_GET['oturum'] ) ) {
		$info[] = 'Bu sayfayı görüntülemek için lütfen giriş yapın.';
	}
	if ( isset( $_GET['hosgeldin'] ) && is_user_logged_in() ) {
		$success[] = 'Kaydınız başarıyla tamamlandı! Cherry Sports ailesine hoş geldiniz. 30 günlük Kiraz Başlangıç Üyeliğiniz tanımlandı.';
	}
	// phpcs:enable

	if ( $errors->has_errors() ) {
		echo '<div class="alert alert--error" role="alert">';
		echo '<span class="alert__icon">' . cherry_sports_icon( 'alert', 22 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<div class="alert__body"><p class="alert__title">Lütfen aşağıdaki hataları kontrol edin:</p><ul>';
		foreach ( $errors->get_error_messages() as $message ) {
			echo '<li>' . esc_html( $message ) . '</li>';
		}
		echo '</ul></div></div>';
	}

	foreach ( $success as $message ) {
		echo '<div class="alert alert--success" role="status">';
		echo '<span class="alert__icon">' . cherry_sports_icon( 'check', 22 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<div class="alert__body"><p>' . esc_html( $message ) . '</p></div></div>';
	}

	foreach ( $info as $message ) {
		echo '<div class="alert alert--info" role="status">';
		echo '<span class="alert__icon">' . cherry_sports_icon( 'info', 22 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<div class="alert__body"><p>' . esc_html( $message ) . '</p></div></div>';
	}
}
