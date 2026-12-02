<?php
/**
 * Cherry Sports — tema fonksiyonları ve modül yükleyici.
 *
 * @package CherrySports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CHERRY_SPORTS_VERSION', '1.0.0' );
define( 'CHERRY_SPORTS_DIR', get_template_directory() );
define( 'CHERRY_SPORTS_URI', get_template_directory_uri() );

/*
 * Modülleri yükle.
 */
$cherry_sports_modules = array(
	'template-tags',
	'cpt-register',
	'db-tables',
	'auth-handler',
	'ajax-handlers',
	'seeder',
	'accessibility',
	'leaderboard',
	'reviews',
	'admin-panel',
);

foreach ( $cherry_sports_modules as $cherry_sports_module ) {
	require_once CHERRY_SPORTS_DIR . '/inc/' . $cherry_sports_module . '.php';
}
unset( $cherry_sports_modules, $cherry_sports_module );

/**
 * Tema kurulumu ve destekleri.
 */
function cherry_sports_setup(): void {
	load_theme_textdomain( 'cherry-sports', CHERRY_SPORTS_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'menus' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => 'Ana Menü',
			'footer'  => 'Alt Menü',
		)
	);

	add_image_size( 'cherry-card', 720, 540, true );

	$GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'cherry_sports_setup' );

/**
 * Tema içi yerel görsel URL'si.
 *
 * @param string $relative assets/images/ altındaki göreli yol.
 */
function cherry_sports_asset_image( string $relative ): string {
	return CHERRY_SPORTS_URI . '/assets/images/' . ltrim( $relative, '/' );
}

/**
 * Herhangi bir yazı için öne çıkan görsel veya yerel yüksek çözünürlüklü yedek görsel URL'si.
 *
 * @param int    $post_id Yazı ID (statik görsel için 0).
 * @param string $type    egitmen | salon | pt_paket | soyunma | dus | otopark | kafe | pt-bireysel | pt-grupsal | hero.
 */
function cherry_get_post_image_url( int $post_id, string $type = '' ): string {
	if ( $post_id > 0 && has_post_thumbnail( $post_id ) ) {
		$thumb = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( is_string( $thumb ) && '' !== $thumb ) {
			return $thumb;
		}
	}

	$static_map = array(
		'soyunma'     => 'facilities/tesis-soyunma.jpg',
		'dus'         => 'facilities/tesis-dus.jpg',
		'otopark'     => 'facilities/tesis-otopark.jpg',
		'kafe'        => 'facilities/tesis-kafe.jpg',
		'pt-bireysel' => 'general/pt-bireysel.jpg',
		'pt-grupsal'  => 'general/pt-grupsal.jpg',
		'hero'        => 'general/hero-banner.jpg',
	);

	if ( '' !== $type && isset( $static_map[ $type ] ) ) {
		return cherry_sports_asset_image( $static_map[ $type ] );
	}

	$post      = $post_id > 0 ? get_post( $post_id ) : null;
	$post_type = '' !== $type ? $type : ( $post instanceof WP_Post ? $post->post_type : '' );
	$slug      = $post instanceof WP_Post ? strtolower( (string) $post->post_name ) : '';

	if ( 'egitmen' === $post_type ) {
		if ( false !== strpos( $slug, 'selin' ) ) {
			return cherry_sports_asset_image( 'trainers/trainer-selin.jpg' );
		}
		if ( false !== strpos( $slug, 'burak' ) ) {
			return cherry_sports_asset_image( 'trainers/trainer-burak.jpg' );
		}
		if ( false !== strpos( $slug, 'zeynep' ) ) {
			return cherry_sports_asset_image( 'trainers/trainer-zeynep.jpg' );
		}
		if ( false !== strpos( $slug, 'mert' ) ) {
			return cherry_sports_asset_image( 'trainers/trainer-mert.jpg' );
		}
		$pool = array(
			'trainers/trainer-selin.jpg',
			'trainers/trainer-burak.jpg',
			'trainers/trainer-zeynep.jpg',
			'trainers/trainer-mert.jpg',
		);
		return cherry_sports_asset_image( $pool[ abs( $post_id ) % count( $pool ) ] );
	}

	if ( 'salon' === $post_type ) {
		if ( false !== strpos( $slug, 'reformer' ) ) {
			return cherry_sports_asset_image( 'halls/salon-reformer.jpg' );
		}
		if ( false !== strpos( $slug, 'fitness' ) ) {
			return cherry_sports_asset_image( 'halls/salon-fitness.jpg' );
		}
		if ( false !== strpos( $slug, 'yoga' ) ) {
			return cherry_sports_asset_image( 'halls/salon-yoga.jpg' );
		}
		if ( false !== strpos( $slug, 'hiit' ) ) {
			return cherry_sports_asset_image( 'halls/salon-hiit.jpg' );
		}
		$pool = array(
			'halls/salon-reformer.jpg',
			'halls/salon-fitness.jpg',
			'halls/salon-yoga.jpg',
			'halls/salon-hiit.jpg',
		);
		return cherry_sports_asset_image( $pool[ abs( $post_id ) % count( $pool ) ] );
	}

	if ( 'pt_paket' === $post_type ) {
		$tip = (string) get_post_meta( $post_id, '_paket_tip', true );
		return cherry_sports_asset_image( 'Grupsal' === $tip ? 'general/pt-grupsal.jpg' : 'general/pt-bireysel.jpg' );
	}

	return cherry_sports_asset_image( 'general/hero-banner.jpg' );
}

/**
 * Dosya değişim zamanına göre sürüm (cache-busting).
 *
 * @param string $relative Tema köküne göre göreli yol.
 */
function cherry_sports_asset_version( string $relative ): string {
	$path = CHERRY_SPORTS_DIR . $relative;
	return file_exists( $path ) ? (string) filemtime( $path ) : CHERRY_SPORTS_VERSION;
}

/**
 * Stil ve betikleri sıraya al.
 */
function cherry_sports_enqueue_assets(): void {
	wp_enqueue_style(
		'cherry-sports-main',
		CHERRY_SPORTS_URI . '/assets/css/main.css',
		array(),
		cherry_sports_asset_version( '/assets/css/main.css' )
	);

	wp_enqueue_script(
		'cherry-sports-main',
		CHERRY_SPORTS_URI . '/assets/js/main.js',
		array(),
		cherry_sports_asset_version( '/assets/js/main.js' ),
		true
	);

	wp_enqueue_script(
		'cherry-sports-fx',
		CHERRY_SPORTS_URI . '/assets/js/cherry-fx.js',
		array(),
		cherry_sports_asset_version( '/assets/js/cherry-fx.js' ),
		true
	);

	wp_enqueue_script(
		'cherry-sports-nextgen',
		CHERRY_SPORTS_URI . '/assets/js/cherry-nextgen.js',
		array(),
		cherry_sports_asset_version( '/assets/js/cherry-nextgen.js' ),
		true
	);

	$appearance = function_exists( 'cherry_sports_get_appearance' ) ? cherry_sports_get_appearance() : array();

	wp_localize_script(
		'cherry-sports-fx',
		'cherryFxConfig',
		array(
			'rainEnabled' => array_key_exists( 'feature_cherry_rain', $appearance ) ? (bool) $appearance['feature_cherry_rain'] : true,
		)
	);

	wp_localize_script(
		'cherry-sports-nextgen',
		'cherryNextGen',
		array(
			'userId'   => get_current_user_id(),
			'features' => array(
				'map3d'       => array_key_exists( 'feature_3d_map', $appearance ) ? (bool) $appearance['feature_3d_map'] : true,
				'voiceCmd'    => array_key_exists( 'feature_voice_cmd', $appearance ) ? (bool) $appearance['feature_voice_cmd'] : true,
				'smoothie'    => array_key_exists( 'feature_smoothie', $appearance ) ? (bool) $appearance['feature_smoothie'] : true,
				'muscleGuide' => array_key_exists( 'feature_muscle_guide', $appearance ) ? (bool) $appearance['feature_muscle_guide'] : true,
			),
			'urls'     => array(
				'home'        => home_url( '/' ),
				'pt'          => cherry_sports_page_url( 'pt-egitmenler' ),
				'antrenorler' => cherry_sports_page_url( 'antrenorler' ),
				'salonlar'    => cherry_sports_page_url( 'salon-ve-kiralama' ),
				'rakipBul'    => cherry_sports_page_url( 'rakip-bul' ),
				'uyelik'      => cherry_sports_page_url( 'uyelik-planlari' ),
				'panel'       => cherry_sports_page_url( 'uye-paneli' ),
			),
		)
	);

	wp_localize_script(
		'cherry-sports-main',
		'cherryOccupancy',
		array(
			'mode'  => (string) ( $appearance['occupancy_mode'] ?? 'auto' ),
			'zones' => array(
				'fitness'  => (int) ( $appearance['occupancy_fitness'] ?? 58 ),
				'havuz'    => (int) ( $appearance['occupancy_havuz'] ?? 34 ),
				'reformer' => (int) ( $appearance['occupancy_reformer'] ?? 62 ),
				'kafe'     => (int) ( $appearance['occupancy_kafe'] ?? 28 ),
			),
		)
	);

	if ( is_front_page() || is_home() ) {
		wp_enqueue_script(
			'three-js',
			CHERRY_SPORTS_URI . '/assets/js/vendor/three.min.js',
			array(),
			cherry_sports_asset_version( '/assets/js/vendor/three.min.js' ),
			true
		);

		wp_enqueue_script(
			'cherry-sports-3d',
			CHERRY_SPORTS_URI . '/assets/js/cherry-3d.js',
			array( 'three-js' ),
			cherry_sports_asset_version( '/assets/js/cherry-3d.js' ),
			true
		);
	}

	if ( function_exists( 'cherry_sports_is_auth_page' ) && cherry_sports_is_auth_page( 'panel' ) ) {
		wp_enqueue_script(
			'cherry-sports-qr',
			CHERRY_SPORTS_URI . '/assets/js/cherry-qr.js',
			array(),
			cherry_sports_asset_version( '/assets/js/cherry-qr.js' ),
			true
		);
	}

	$ajax_nonce = wp_create_nonce( 'cherry_sports_ajax' );

	wp_localize_script(
		'cherry-sports-main',
		'cherryAjax',
		array(
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'nonce'       => $ajax_nonce,
			'isLoggedIn'  => is_user_logged_in(),
			'loginUrl'    => cherry_sports_page_url( 'giris-yap' ),
			'registerUrl' => cherry_sports_page_url( 'kayit-ol' ),
		)
	);

	wp_localize_script(
		'cherry-sports-main',
		'cherryUserBookings',
		is_user_logged_in() && function_exists( 'cherry_sports_get_upcoming_bookings_for_js' )
			? cherry_sports_get_upcoming_bookings_for_js( get_current_user_id() )
			: array()
	);

	wp_localize_script(
		'cherry-sports-main',
		'cherrySports',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => $ajax_nonce,
			'i18n'    => array(
				'required'  => 'Bu alan zorunludur.',
				'email'     => 'Lütfen geçerli bir e-posta adresi girin.',
				'tooShort'  => 'Bu alan en az %d karakter olmalıdır.',
				'pattern'   => 'Lütfen geçerli bir değer girin.',
				'checkbox'  => 'Devam etmek için bu kutuyu işaretlemelisiniz.',
				'mismatch'  => 'Şifreler birbiriyle eşleşmiyor.',
				'menuOpen'  => 'Menüyü aç',
				'menuClose' => 'Menüyü kapat',
				'showPass'  => 'Şifreyi göster',
				'hidePass'  => 'Şifreyi gizle',
				'a11yOpen'  => 'Erişilebilirlik araçlarını aç',
				'a11yClose' => 'Erişilebilirlik araçlarını kapat',
				'on'        => 'açıldı',
				'off'       => 'kapatıldı',
				'fontSize'  => 'Yazı boyutu',
				'reset'     => 'Erişilebilirlik ayarları sıfırlandı.',
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'cherry_sports_enqueue_assets' );

/**
 * Performans: emoji betiklerini kaldır.
 */
function cherry_sports_disable_emojis(): void {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'cherry_sports_disable_emojis' );

/**
 * Tema etkinleştirildiğinde rewrite kurallarını yenilemek için işaretle.
 */
function cherry_sports_flag_rewrite_flush(): void {
	update_option( 'cherry_sports_flush_rewrite', 1 );
}
add_action( 'after_switch_theme', 'cherry_sports_flag_rewrite_flush' );

/**
 * İşaretlendiyse rewrite kurallarını (.htaccess dahil) yenile.
 */
function cherry_sports_maybe_flush_rewrite(): void {
	if ( ! get_option( 'cherry_sports_flush_rewrite' ) ) {
		return;
	}
	if ( ! function_exists( 'save_mod_rewrite_rules' ) ) {
		require_once ABSPATH . 'wp-admin/includes/misc.php';
	}
	if ( ! function_exists( 'get_home_path' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
	}
	flush_rewrite_rules( true );
	delete_option( 'cherry_sports_flush_rewrite' );
}
add_action( 'wp_loaded', 'cherry_sports_maybe_flush_rewrite' );
