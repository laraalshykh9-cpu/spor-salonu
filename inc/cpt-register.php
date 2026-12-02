<?php
/**
 * Özel yazı türleri (CPT) ve PHP 8 güvenli meta alanları.
 *
 * @package CherrySports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Türkçe CPT etiketleri.
 *
 * @param string $singular Tekil ad.
 * @param string $plural   Çoğul ad.
 * @param string $menu     Menü adı.
 */
function cherry_sports_cpt_labels( string $singular, string $plural, string $menu = '' ): array {
	return array(
		'name'                  => $plural,
		'singular_name'         => $singular,
		'menu_name'             => '' !== $menu ? $menu : $plural,
		'name_admin_bar'        => $singular,
		'add_new'               => 'Yeni Ekle',
		'add_new_item'          => 'Yeni ' . $singular . ' Ekle',
		'new_item'              => 'Yeni ' . $singular,
		'edit_item'             => $singular . ' Düzenle',
		'view_item'             => $singular . ' Görüntüle',
		'view_items'            => $plural . ' Görüntüle',
		'all_items'             => 'Tüm ' . $plural,
		'search_items'          => $plural . ' İçinde Ara',
		'not_found'             => $singular . ' bulunamadı.',
		'not_found_in_trash'    => 'Çöp kutusunda ' . mb_strtolower( $singular, 'UTF-8' ) . ' bulunamadı.',
		'archives'              => $singular . ' Arşivi',
		'attributes'            => $singular . ' Özellikleri',
		'featured_image'        => 'Öne Çıkan Görsel',
		'set_featured_image'    => 'Öne çıkan görseli ayarla',
		'remove_featured_image' => 'Öne çıkan görseli kaldır',
		'use_featured_image'    => 'Öne çıkan görsel olarak kullan',
		'items_list'            => $plural . ' listesi',
		'items_list_navigation' => $plural . ' listesi gezinmesi',
		'item_published'        => $singular . ' yayımlandı.',
		'item_updated'          => $singular . ' güncellendi.',
		'item_scheduled'        => $singular . ' zamanlandı.',
		'item_reverted_to_draft' => $singular . ' taslağa çevrildi.',
	);
}

/**
 * CPT kayıtları.
 */
function cherry_sports_register_post_types(): void {
	register_post_type(
		'egitmen',
		array(
			'labels'        => cherry_sports_cpt_labels( 'Antrenör', 'Antrenörler' ),
			'public'        => true,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-groups',
			'menu_position' => 26,
			'has_archive'   => false,
			'rewrite'       => array(
				'slug'       => 'antrenor',
				'with_front' => false,
			),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'page-attributes' ),
		)
	);

	register_post_type(
		'salon',
		array(
			'labels'        => cherry_sports_cpt_labels( 'Salon', 'Salonlar ve Alanlar', 'Salonlar ve Alanlar' ),
			'public'        => true,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-building',
			'menu_position' => 27,
			'has_archive'   => false,
			'rewrite'       => array(
				'slug'       => 'salon',
				'with_front' => false,
			),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'page-attributes' ),
		)
	);

	register_post_type(
		'pt_paket',
		array(
			'labels'              => cherry_sports_cpt_labels( 'PT Paketi', 'PT Paketleri' ),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'menu_icon'           => 'dashicons-tickets-alt',
			'menu_position'       => 28,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'page-attributes' ),
		)
	);

	register_post_type(
		'ders_programi',
		array(
			'labels'              => cherry_sports_cpt_labels( 'Ders', 'Ders Programı' ),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'menu_icon'           => 'dashicons-calendar-alt',
			'menu_position'       => 29,
			'supports'            => array( 'title', 'editor', 'custom-fields', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'cherry_sports_register_post_types' );

/**
 * Gün listesi.
 */
function cherry_sports_days(): array {
	return array(
		'Pazartesi' => 'Pazartesi',
		'Salı'      => 'Salı',
		'Çarşamba'  => 'Çarşamba',
		'Perşembe'  => 'Perşembe',
		'Cuma'      => 'Cuma',
		'Cumartesi' => 'Cumartesi',
		'Pazar'     => 'Pazar',
	);
}

/**
 * Tüm meta alan tanımları.
 *
 * Türler: text, textarea, json, int, float, select, post_select.
 */
function cherry_sports_meta_fields(): array {
	return array(
		'egitmen'       => array(
			'_egitmen_uzmanlik'      => array(
				'label' => 'Uzmanlık Alanı',
				'type'  => 'text',
			),
			'_egitmen_deneyim'       => array(
				'label' => 'Deneyim Yılı',
				'type'  => 'int',
			),
			'_egitmen_sertifikalar'  => array(
				'label' => 'Sertifikalar ve Belgeler',
				'type'  => 'textarea',
				'help'  => 'Her satıra bir sertifika yazın.',
			),
			'_egitmen_ozgecmis'      => array(
				'label' => 'Kısa Özgeçmiş',
				'type'  => 'textarea',
			),
			'_egitmen_musait_gunler' => array(
				'label' => 'Müsait Günler ve Saatler (JSON)',
				'type'  => 'json',
				'help'  => 'Örnek: {"Pazartesi":["09:00","10:00"],"Çarşamba":["18:00"]}',
			),
			'_egitmen_tip'           => array(
				'label'   => 'Eğitim Tipi',
				'type'    => 'select',
				'options' => array(
					'bireysel'  => 'Bireysel',
					'grupsal'   => 'Grupsal',
					'her_ikisi' => 'Her İkisi',
				),
			),
		),
		'salon'         => array(
			'_salon_kapasite'     => array(
				'label' => 'Kapasite (kişi)',
				'type'  => 'int',
			),
			'_salon_saatlik_ucret' => array(
				'label' => 'Saatlik Kiralama Ücreti (TL)',
				'type'  => 'float',
			),
			'_salon_alan_m2'      => array(
				'label' => 'Alan (m²)',
				'type'  => 'float',
			),
			'_salon_ekipmanlar'   => array(
				'label' => 'Ekipman ve Özellikler',
				'type'  => 'textarea',
				'help'  => 'Her satıra bir özellik yazın.',
			),
			'_salon_kat'          => array(
				'label' => 'Kat / Konum',
				'type'  => 'text',
			),
		),
		'pt_paket'      => array(
			'_paket_tip'          => array(
				'label'   => 'Paket Tipi',
				'type'    => 'select',
				'options' => array(
					'Bireysel' => 'Bireysel',
					'Grupsal'  => 'Grupsal',
				),
			),
			'_paket_seans_sayisi' => array(
				'label' => 'Seans Sayısı',
				'type'  => 'int',
			),
			'_paket_fiyat'        => array(
				'label' => 'Paket Fiyatı (TL)',
				'type'  => 'float',
			),
			'_paket_seans_ucreti' => array(
				'label' => 'Seans Başı Ücret (TL)',
				'type'  => 'float',
			),
			'_paket_icerik'       => array(
				'label' => 'Eğitim Detayları ve Kapsamı',
				'type'  => 'textarea',
				'help'  => 'Her satıra bir madde yazın.',
			),
			'_paket_gunler'       => array(
				'label' => 'Haftalık Günler',
				'type'  => 'text',
			),
		),
		'ders_programi' => array(
			'_ders_gun'        => array(
				'label'   => 'Gün',
				'type'    => 'select',
				'options' => cherry_sports_days(),
			),
			'_ders_saat'       => array(
				'label' => 'Saat (SS:DD)',
				'type'  => 'text',
			),
			'_ders_seviye'     => array(
				'label'   => 'Seviye',
				'type'    => 'select',
				'options' => array(
					'Başlangıç'     => 'Başlangıç',
					'Orta'          => 'Orta',
					'İleri'         => 'İleri',
					'Tüm Seviyeler' => 'Tüm Seviyeler',
				),
			),
			'_ders_egitmen_id' => array(
				'label'     => 'Bağlı Eğitmen',
				'type'      => 'post_select',
				'post_type' => 'egitmen',
			),
			'_ders_salon_id'   => array(
				'label'     => 'Bağlı Salon',
				'type'      => 'post_select',
				'post_type' => 'salon',
			),
		),
	);
}

/**
 * JSON meta temizleyici.
 *
 * @param string $value Ham değer.
 */
function cherry_sports_sanitize_json_meta( string $value ): string {
	$value = trim( $value );
	if ( '' === $value ) {
		return '';
	}

	$decoded = json_decode( $value, true );
	if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $decoded ) ) {
		return sanitize_textarea_field( $value );
	}

	$json = wp_json_encode( cherry_sports_sanitize_recursive( $decoded ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	return false === $json ? '' : $json;
}

/**
 * Dizi değerlerini özyinelemeli temizle.
 *
 * @param array $data Veri.
 */
function cherry_sports_sanitize_recursive( array $data ): array {
	$clean = array();
	foreach ( $data as $key => $item ) {
		$key = is_int( $key ) ? $key : sanitize_text_field( (string) $key );
		if ( is_array( $item ) ) {
			$clean[ $key ] = cherry_sports_sanitize_recursive( $item );
		} elseif ( is_scalar( $item ) ) {
			$clean[ $key ] = sanitize_text_field( (string) $item );
		}
	}
	return $clean;
}

/**
 * Alan tipine göre meta değeri temizle (yalnızca tek değer + alan tanımı alır).
 *
 * @param mixed $value Ham değer.
 * @param array $field Alan tanımı.
 * @return mixed
 */
function cherry_sports_sanitize_meta_value( $value, array $field ) {
	$scalar = is_scalar( $value ) ? (string) $value : '';

	switch ( $field['type'] ) {
		case 'int':
		case 'post_select':
			return absint( $scalar );

		case 'float':
			$number = (float) str_replace( ',', '.', $scalar );
			return round( max( 0.0, $number ), 2 );

		case 'select':
			$scalar = sanitize_text_field( $scalar );
			return array_key_exists( $scalar, $field['options'] ) ? $scalar : (string) array_key_first( $field['options'] );

		case 'textarea':
			return sanitize_textarea_field( $scalar );

		case 'json':
			return cherry_sports_sanitize_json_meta( $scalar );

		default:
			return sanitize_text_field( $scalar );
	}
}

/**
 * Meta alanlarını REST destekli ve PHP 8 güvenli şekilde kaydet.
 */
function cherry_sports_register_meta(): void {
	$schema_map = array(
		'int'         => 'integer',
		'post_select' => 'integer',
		'float'       => 'number',
	);

	foreach ( cherry_sports_meta_fields() as $post_type => $fields ) {
		foreach ( $fields as $key => $field ) {
			$schema  = $schema_map[ $field['type'] ] ?? 'string';
			$default = 'integer' === $schema ? 0 : ( 'number' === $schema ? 0.0 : '' );

			register_post_meta(
				$post_type,
				$key,
				array(
					'type'              => $schema,
					'description'       => $field['label'],
					'single'            => true,
					'default'           => $default,
					'show_in_rest'      => true,
					// PHP 8: yerleşik fonksiyon yerine yalnızca ($value) alan closure.
					'sanitize_callback' => static function ( $value ) use ( $field ) {
						return cherry_sports_sanitize_meta_value( $value, $field );
					},
					'auth_callback'     => static function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}
}
add_action( 'init', 'cherry_sports_register_meta' );

/**
 * Meta kutularını ekle.
 */
function cherry_sports_add_meta_boxes(): void {
	$titles = array(
		'egitmen'       => 'Antrenör Bilgileri',
		'salon'         => 'Salon Bilgileri',
		'pt_paket'      => 'Paket Detayları',
		'ders_programi' => 'Ders Detayları',
	);

	foreach ( cherry_sports_meta_fields() as $post_type => $fields ) {
		add_meta_box(
			'cherry_sports_meta_' . $post_type,
			$titles[ $post_type ],
			'cherry_sports_render_meta_box',
			$post_type,
			'normal',
			'high',
			array( 'fields' => $fields )
		);
	}
}
add_action( 'add_meta_boxes', 'cherry_sports_add_meta_boxes' );

/**
 * Meta kutusu çıktısı.
 *
 * @param WP_Post $post Yazı.
 * @param array   $box  Kutu argümanları.
 */
function cherry_sports_render_meta_box( WP_Post $post, array $box ): void {
	wp_nonce_field( 'cherry_sports_save_meta', 'cherry_sports_meta_nonce' );

	echo '<div style="display:grid;gap:16px;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">';

	foreach ( $box['args']['fields'] as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		$id    = 'cherry-' . sanitize_html_class( ltrim( $key, '_' ) );
		$wide  = in_array( $field['type'], array( 'textarea', 'json' ), true );

		printf(
			'<div style="display:grid;gap:6px;%1$s"><label for="%2$s" style="font-weight:600;">%3$s</label>',
			$wide ? 'grid-column:1/-1;' : '',
			esc_attr( $id ),
			esc_html( $field['label'] )
		);

		switch ( $field['type'] ) {
			case 'textarea':
			case 'json':
				printf(
					'<textarea id="%1$s" name="%2$s" rows="%3$d" class="widefat"%4$s>%5$s</textarea>',
					esc_attr( $id ),
					esc_attr( $key ),
					'json' === $field['type'] ? 6 : 4,
					'json' === $field['type'] ? ' style="font-family:monospace;"' : '',
					esc_textarea( (string) $value )
				);
				break;

			case 'select':
				printf( '<select id="%1$s" name="%2$s" class="widefat">', esc_attr( $id ), esc_attr( $key ) );
				foreach ( $field['options'] as $option_value => $option_label ) {
					printf(
						'<option value="%1$s"%2$s>%3$s</option>',
						esc_attr( (string) $option_value ),
						selected( (string) $value, (string) $option_value, false ),
						esc_html( $option_label )
					);
				}
				echo '</select>';
				break;

			case 'post_select':
				$posts = get_posts(
					array(
						'post_type'      => $field['post_type'],
						'posts_per_page' => 100,
						'orderby'        => 'title',
						'order'          => 'ASC',
						'post_status'    => 'publish',
						'no_found_rows'  => true,
					)
				);
				printf( '<select id="%1$s" name="%2$s" class="widefat"><option value="0">— Seçiniz —</option>', esc_attr( $id ), esc_attr( $key ) );
				foreach ( $posts as $item ) {
					printf(
						'<option value="%1$d"%2$s>%3$s</option>',
						(int) $item->ID,
						selected( (int) $value, (int) $item->ID, false ),
						esc_html( get_the_title( $item ) )
					);
				}
				echo '</select>';
				break;

			case 'int':
			case 'float':
				printf(
					'<input type="number" id="%1$s" name="%2$s" value="%3$s" min="0" step="%4$s" class="widefat">',
					esc_attr( $id ),
					esc_attr( $key ),
					esc_attr( (string) $value ),
					'float' === $field['type'] ? '0.01' : '1'
				);
				break;

			default:
				printf(
					'<input type="text" id="%1$s" name="%2$s" value="%3$s" class="widefat">',
					esc_attr( $id ),
					esc_attr( $key ),
					esc_attr( (string) $value )
				);
		}

		if ( ! empty( $field['help'] ) ) {
			printf( '<span class="description">%s</span>', esc_html( $field['help'] ) );
		}

		echo '</div>';
	}

	echo '</div>';
}

/**
 * Meta kutusu kaydı (nonce + yetki + autosave kontrolü).
 *
 * @param int     $post_id Yazı ID.
 * @param WP_Post $post    Yazı.
 */
function cherry_sports_save_meta( int $post_id, WP_Post $post ): void {
	$nonce = isset( $_POST['cherry_sports_meta_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['cherry_sports_meta_nonce'] ) ) : '';

	if ( '' === $nonce || ! wp_verify_nonce( $nonce, 'cherry_sports_save_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$all = cherry_sports_meta_fields();
	if ( ! isset( $all[ $post->post_type ] ) ) {
		return;
	}

	foreach ( $all[ $post->post_type ] as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Alan tipine göre aşağıda temizleniyor.
		$clean = cherry_sports_sanitize_meta_value( wp_unslash( $_POST[ $key ] ), $field );
		update_post_meta( $post_id, $key, wp_slash( $clean ) );
	}
}
add_action( 'save_post', 'cherry_sports_save_meta', 10, 2 );
