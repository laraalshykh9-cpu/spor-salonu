<?php
/**
 * İdempotent Türkçe otomatik veri yükleyici.
 *
 * @package CherrySports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Paragraf dizisini blok editör uyumlu HTML'e çevir.
 *
 * @param array $paragraphs Paragraflar.
 */
function cherry_sports_seed_blocks( array $paragraphs ): string {
	$html = '';
	foreach ( $paragraphs as $paragraph ) {
		$html .= "<!-- wp:paragraph -->\n<p>" . $paragraph . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	return $html;
}

/**
 * Varsayılan yazar (ilk yönetici).
 */
function cherry_sports_seed_author(): int {
	$admins = get_users(
		array(
			'role'   => 'administrator',
			'number' => 1,
			'fields' => 'ID',
		)
	);
	return ! empty( $admins ) ? (int) $admins[0] : 0;
}

/**
 * Slug'a göre yoksa yazı oluştur, varsa ID döndür.
 *
 * @param string $post_type  Yazı türü.
 * @param string $slug       Slug.
 * @param string $title      Başlık.
 * @param string $content    İçerik.
 * @param string $excerpt    Özet.
 * @param array  $meta       Meta değerleri.
 * @param int    $menu_order Sıra.
 */
function cherry_sports_seed_post( string $post_type, string $slug, string $title, string $content = '', string $excerpt = '', array $meta = array(), int $menu_order = 0 ): int {
	$existing = get_page_by_path( $slug, OBJECT, $post_type );
	if ( $existing instanceof WP_Post ) {
		return (int) $existing->ID;
	}

	$post_id = wp_insert_post(
		array(
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'post_title'     => $title,
			'post_name'      => $slug,
			'post_content'   => $content,
			'post_excerpt'   => $excerpt,
			'menu_order'     => $menu_order,
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
			'post_author'    => cherry_sports_seed_author(),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return 0;
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, $key, wp_slash( $value ) );
	}

	return (int) $post_id;
}

/**
 * JSON yardımcı.
 *
 * @param array $data Veri.
 */
function cherry_sports_seed_json( array $data ): string {
	return (string) wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
}

/**
 * Sayfaları oluştur.
 *
 * @return array<string,int>
 */
function cherry_sports_seed_pages(): array {
	$pages = array(
		'ana-sayfa'         => array(
			'title'    => 'Ana Sayfa',
			'template' => '',
			'content'  => array(
				'Cherry Sports; reformer pilatesten fonksiyonel antrenmana, yogadan HIIT\'e kadar her hedefe uygun programlarıyla İstanbul\'un butik spor kompleksidir.',
				'Uzman antrenör kadromuz, modern salonlarımız ve kişiye özel PT paketlerimizle sağlıklı yaşam yolculuğunuza bugün başlayın.',
			),
		),
		'pt-egitmenler'     => array(
			'title'    => 'PT Eğitmenler',
			'template' => 'page-pt-egitmenler.php',
			'content'  => array(
				'Bireysel ve grupsal kişisel antrenman (PT) paketlerimizi inceleyin, size en uygun antrenörü seçin ve online randevunuzu dakikalar içinde oluşturun.',
			),
		),
		'antrenorler'       => array(
			'title'    => 'Antrenörler',
			'template' => 'page-antrenorler.php',
			'content'  => array(
				'Uluslararası sertifikalara sahip, alanında deneyimli antrenör kadromuzla tanışın. Her antrenörün uzmanlık alanını, sertifikalarını ve müsait saatlerini profil sayfasında bulabilirsiniz.',
			),
		),
		'salon-ve-kiralama' => array(
			'title'    => 'Salon ve Kiralama',
			'template' => 'page-salon-ve-kiralama.php',
			'content'  => array(
				'Reformer stüdyosundan fonksiyonel arenaya kadar tüm salonlarımızı saatlik olarak kiralayabilirsiniz. Kapasite, ekipman ve ücret bilgilerini inceleyip online rezervasyon yapın.',
			),
		),
		'rakip-bul'         => array(
			'title'    => 'Rakip Bul',
			'template' => 'page-rakip-bul.php',
			'content'  => array(
				'Futbol, basketbol, tenis, voleybol ve masa tenisi maçlarına katılın veya kendi maç ilanınızı oluşturup saha ücretini oyuncular arasında otomatik bölün.',
			),
		),
		'uyelik-planlari'   => array(
			'title'    => 'Üyelik Planları',
			'template' => 'page-uyelik-planlari.php',
			'content'  => array(
				'Esnek aylık, 3 aylık ve yıllık üyelik planlarımızla Cherry Sports ayrıcalıklarından yararlanın. Tüm planlar ücretsiz vücut analizi ve dijital üyelik kartı içerir.',
			),
		),
		'giris-yap'         => array(
			'title'    => 'Giriş Yap',
			'template' => 'page-giris.php',
			'content'  => array(),
		),
		'kayit-ol'          => array(
			'title'    => 'Kayıt Ol',
			'template' => 'page-kayit.php',
			'content'  => array(),
		),
		'uye-paneli'        => array(
			'title'    => 'Üye Paneli',
			'template' => 'page-uye-paneli.php',
			'content'  => array(),
		),
	);

	$ids   = array();
	$order = 0;

	foreach ( $pages as $slug => $page ) {
		$id = cherry_sports_seed_post( 'page', $slug, $page['title'], cherry_sports_seed_blocks( $page['content'] ), '', array(), $order++ );

		if ( $id && '' !== $page['template'] ) {
			update_post_meta( $id, '_wp_page_template', $page['template'] );
		}

		$ids[ $slug ] = $id;
	}

	return $ids;
}

/**
 * Antrenörleri oluştur.
 *
 * @return array<string,int>
 */
function cherry_sports_seed_trainers(): array {
	$trainers = array(
		'selin-kaya'   => array(
			'title'   => 'Selin Kaya',
			'excerpt' => 'Reformer ve klinik pilates alanında 9 yıllık deneyime sahip postür uzmanı.',
			'content' => array(
				'Marmara Üniversitesi Spor Bilimleri Fakültesi mezunu olan Selin Kaya, 9 yıldır reformer ve klinik pilates alanında çalışmaktadır.',
				'Postür bozuklukları, bel ve boyun ağrıları ile doğum sonrası toparlanma programlarında uzmandır. Derslerinde nefes, kontrol ve merkez gücünü ön plana çıkarır.',
			),
			'meta'    => array(
				'_egitmen_uzmanlik'      => 'Pilates & Reformer Uzmanı',
				'_egitmen_deneyim'       => 9,
				'_egitmen_sertifikalar'  => "STOTT PILATES® Reformer Eğitmenliği\nBASI Pilates Mat & Reformer Sertifikası\nKlinik Pilates ve Rehabilitasyon Eğitimi\nPostür Analizi ve Düzeltici Egzersiz Sertifikası",
				'_egitmen_ozgecmis'      => 'Marmara Üniversitesi Spor Bilimleri mezunu. 9 yıldır reformer ve klinik pilates alanında; postür, bel-boyun ağrıları ve doğum sonrası toparlanma programlarında uzman.',
				'_egitmen_musait_gunler' => cherry_sports_seed_json(
					array(
						'Pazartesi' => array( '08:00', '09:00', '18:00', '19:00' ),
						'Çarşamba'  => array( '08:00', '09:00', '18:00', '19:00' ),
						'Cuma'      => array( '10:00', '11:00', '17:00' ),
						'Cumartesi' => array( '10:00', '11:00', '12:00' ),
					)
				),
				'_egitmen_tip'           => 'her_ikisi',
			),
		),
		'burak-demir'  => array(
			'title'   => 'Burak Demir',
			'excerpt' => 'Fonksiyonel antrenman ve kişisel antrenörlükte 11 yıllık tecrübe.',
			'content' => array(
				'Burak Demir, 11 yıllık kariyerinde amatör sporculardan kurumsal yöneticilere kadar yüzlerce danışanla çalışmış bir fonksiyonel antrenman uzmanıdır.',
				'Hareket kalitesini artırmaya, sakatlık riskini azaltmaya ve sürdürülebilir güç kazanımına odaklanan kişiye özel programlar hazırlar.',
			),
			'meta'    => array(
				'_egitmen_uzmanlik'      => 'Fonksiyonel Antrenman & Kişisel Antrenör (PT)',
				'_egitmen_deneyim'       => 11,
				'_egitmen_sertifikalar'  => "NASM Certified Personal Trainer (CPT)\nTRX Suspension Training Eğitmenliği\nFonksiyonel Hareket Taraması (FMS) Level 2\nİlk Yardım ve CPR Sertifikası",
				'_egitmen_ozgecmis'      => '11 yıllık deneyime sahip fonksiyonel antrenman uzmanı. Hareket kalitesi, sakatlık önleme ve sürdürülebilir güç kazanımı odaklı kişisel programlar.',
				'_egitmen_musait_gunler' => cherry_sports_seed_json(
					array(
						'Pazartesi' => array( '07:00', '12:00', '19:00', '20:00' ),
						'Salı'      => array( '07:00', '18:00', '19:00' ),
						'Perşembe'  => array( '07:00', '18:00', '19:00', '20:00' ),
						'Cumartesi' => array( '09:00', '10:00' ),
					)
				),
				'_egitmen_tip'           => 'bireysel',
			),
		),
		'zeynep-arslan' => array(
			'title'   => 'Zeynep Arslan',
			'excerpt' => 'Yoga, mobilite ve nefes çalışmalarında 7 yıllık deneyimli eğitmen.',
			'content' => array(
				'Zeynep Arslan, Hindistan ve Bali\'de aldığı eğitimlerle 7 yıldır yoga ve mobilite dersleri vermektedir.',
				'Vinyasa, Yin ve mobilite odaklı derslerinde esnekliği, zihinsel dinginliği ve doğru nefes alışkanlıklarını bir arada geliştirmeyi hedefler.',
			),
			'meta'    => array(
				'_egitmen_uzmanlik'      => 'Yoga & Mobilite Uzmanı',
				'_egitmen_deneyim'       => 7,
				'_egitmen_sertifikalar'  => "Yoga Alliance RYT-500\nYin Yoga Eğitmenliği\nFunctional Range Conditioning (FRC®) Mobilite Uzmanlığı\nMeditasyon ve Nefes Teknikleri Eğitimi",
				'_egitmen_ozgecmis'      => 'Hindistan ve Bali\'de eğitim almış, 7 yıllık yoga ve mobilite eğitmeni. Vinyasa, Yin ve nefes çalışmalarında uzman.',
				'_egitmen_musait_gunler' => cherry_sports_seed_json(
					array(
						'Salı'      => array( '09:00', '10:00', '19:00' ),
						'Çarşamba'  => array( '19:00', '20:00' ),
						'Cuma'      => array( '18:30', '19:30' ),
						'Pazar'     => array( '10:00', '11:00' ),
					)
				),
				'_egitmen_tip'           => 'grupsal',
			),
		),
		'mert-yilmaz'  => array(
			'title'   => 'Mert Yılmaz',
			'excerpt' => 'Güç, kondisyon ve yüksek yoğunluklu interval antrenmanlarında uzman koç.',
			'content' => array(
				'Eski milli atlet Mert Yılmaz, 8 yıldır güç ve kondisyon koçu olarak sporculara ve fitness tutkunlarına rehberlik etmektedir.',
				'HIIT, kettlebell ve atletik performans programlarıyla kısa sürede ölçülebilir sonuçlar elde etmenizi sağlar.',
			),
			'meta'    => array(
				'_egitmen_uzmanlik'      => 'Güç, Kondisyon & HIIT Koçu',
				'_egitmen_deneyim'       => 8,
				'_egitmen_sertifikalar'  => "NSCA Certified Strength and Conditioning Specialist (CSCS)\nCrossFit Level 2 Trainer\nStrongFirst SFG I Kettlebell Uzmanlığı\nSporcu Beslenmesi Temel Sertifikası",
				'_egitmen_ozgecmis'      => 'Eski milli atlet; 8 yıldır güç ve kondisyon koçu. HIIT, kettlebell ve atletik performans programlarında uzman.',
				'_egitmen_musait_gunler' => cherry_sports_seed_json(
					array(
						'Pazartesi' => array( '07:30', '20:00' ),
						'Çarşamba'  => array( '07:30', '20:00' ),
						'Perşembe'  => array( '07:30', '18:00' ),
						'Cumartesi' => array( '11:00', '12:00' ),
					)
				),
				'_egitmen_tip'           => 'her_ikisi',
			),
		),
	);

	$ids   = array();
	$order = 0;
	foreach ( $trainers as $slug => $trainer ) {
		$ids[ $slug ] = cherry_sports_seed_post( 'egitmen', $slug, $trainer['title'], cherry_sports_seed_blocks( $trainer['content'] ), $trainer['excerpt'], $trainer['meta'], $order++ );
	}
	return $ids;
}

/**
 * Salonları oluştur.
 *
 * @return array<string,int>
 */
function cherry_sports_seed_halls(): array {
	$halls = array(
		'kiraz-reformer-studyosu'  => array(
			'title'   => 'Kiraz Reformer Stüdyosu',
			'excerpt' => '10 reformer cihazlı, doğal ışık alan butik pilates stüdyosu.',
			'content' => 'Kiraz Reformer Stüdyosu; yerden ısıtmalı zemini, doğal aydınlatması ve 10 adet profesyonel reformer cihazıyla birebir ve küçük grup pilates seansları için tasarlandı.',
			'meta'    => array(
				'_salon_kapasite'      => 10,
				'_salon_saatlik_ucret' => 1500,
				'_salon_alan_m2'       => 85,
				'_salon_ekipmanlar'    => "10 adet Balanced Body Allegro 2 Reformer\nCadillac ve Wunda Chair\nYerden ısıtma ve doğal aydınlatma\nAyna duvar ve Bluetooth ses sistemi",
				'_salon_kat'           => '1. Kat — Doğu Kanadı',
			),
		),
		'ana-fitness-agirlik-salonu' => array(
			'title'   => 'Ana Fitness & Ağırlık Salonu',
			'excerpt' => '650 m² alanda kardiyo, serbest ağırlık ve makine parkuru.',
			'content' => 'Ana Fitness & Ağırlık Salonu; 40\'tan fazla kardiyo cihazı, geniş serbest ağırlık bölgesi ve olimpik platformlarıyla tüm seviyelere hitap eden tesisimizin kalbidir.',
			'meta'    => array(
				'_salon_kapasite'      => 60,
				'_salon_saatlik_ucret' => 3500,
				'_salon_alan_m2'       => 650,
				'_salon_ekipmanlar'    => "Technogym kardiyo ekipmanları (40+ cihaz)\nSerbest ağırlık bölgesi (2–60 kg dambıl)\n6 adet olimpik squat rack ve platform\nKablo istasyonları ve makine parkuru",
				'_salon_kat'           => 'Zemin Kat',
			),
		),
		'zen-yoga-esneme-salonu'   => array(
			'title'   => 'Zen Yoga & Esneme Salonu',
			'excerpt' => 'Bahçe manzaralı, akustik yalıtımlı sakin yoga salonu.',
			'content' => 'Zen Yoga & Esneme Salonu; bahçe manzarası, ayarlanabilir loş aydınlatması ve akustik yalıtımıyla yoga, meditasyon ve esneme dersleri için huzurlu bir ortam sunar.',
			'meta'    => array(
				'_salon_kapasite'      => 20,
				'_salon_saatlik_ucret' => 1200,
				'_salon_alan_m2'       => 120,
				'_salon_ekipmanlar'    => "Mantar yoga matları ve blok seti\nAskılı yoga (aerial) bağlantı noktaları\nAyarlanabilir loş aydınlatma ve aromaterapi\nAkustik yalıtımlı sessiz ortam",
				'_salon_kat'           => '2. Kat — Bahçe Cephesi',
			),
		),
		'hiit-fonksiyonel-arena'   => array(
			'title'   => 'HIIT & Fonksiyonel Arena',
			'excerpt' => 'Sprint pistli, kauçuk zeminli yüksek enerjili antrenman alanı.',
			'content' => 'HIIT & Fonksiyonel Arena; 20 metrelik sprint pisti, ergometreleri ve fonksiyonel istasyonlarıyla yüksek yoğunluklu grup antrenmanları ve atletik performans çalışmaları için idealdir.',
			'meta'    => array(
				'_salon_kapasite'      => 25,
				'_salon_saatlik_ucret' => 2000,
				'_salon_alan_m2'       => 220,
				'_salon_ekipmanlar'    => "Kauçuk spor zemini ve 20 m sprint pisti\nAssault Bike, SkiErg ve kürek ergometresi\nTRX, kettlebell ve battle rope istasyonları\nGeniş ekranlı interval zamanlayıcı",
				'_salon_kat'           => 'Bodrum Kat (-1)',
			),
		),
	);

	$ids   = array();
	$order = 0;
	foreach ( $halls as $slug => $hall ) {
		$ids[ $slug ] = cherry_sports_seed_post( 'salon', $slug, $hall['title'], cherry_sports_seed_blocks( array( $hall['content'] ) ), $hall['excerpt'], $hall['meta'], $order++ );
	}
	return $ids;
}

/**
 * PT paketlerini oluştur.
 */
function cherry_sports_seed_packages(): void {
	$packages = array(
		'kiraz-baslangic-8-seans' => array(
			'title'   => 'Kiraz Başlangıç 8 Seans',
			'excerpt' => 'Spora yeni başlayanlar için birebir, 8 seanslık temel PT paketi.',
			'meta'    => array(
				'_paket_tip'          => 'Bireysel',
				'_paket_seans_sayisi' => 8,
				'_paket_fiyat'        => 9600,
				'_paket_seans_ucreti' => 1200,
				'_paket_icerik'       => "Ücretsiz vücut analizi ve postür değerlendirmesi\nKişiye özel antrenman programı\nHaftalık ilerleme takibi\nBeslenme önerileri rehberi",
				'_paket_gunler'       => 'Pazartesi, Çarşamba, Cuma (esnek saat)',
			),
		),
		'kiraz-pro-16-seans'      => array(
			'title'   => 'Kiraz Pro 16 Seans',
			'excerpt' => 'Hedef odaklı, yoğun ve ölçülebilir sonuç veren 16 seanslık birebir paket.',
			'meta'    => array(
				'_paket_tip'          => 'Bireysel',
				'_paket_seans_sayisi' => 16,
				'_paket_fiyat'        => 17600,
				'_paket_seans_ucreti' => 1100,
				'_paket_icerik'       => "Detaylı vücut kompozisyonu ve hareket analizi\nPeriyodize edilmiş kişisel antrenman planı\nAylık ölçüm ve performans raporu\nKişisel beslenme planı ve WhatsApp destek hattı",
				'_paket_gunler'       => 'Haftada 4 gün — Pazartesi\'den Cumartesi\'ye esnek',
			),
		),
		'grup-reformer-12-seans'  => array(
			'title'   => 'Grup Reformer 12 Seans',
			'excerpt' => 'En fazla 8 kişilik gruplarla reformer pilates deneyimi.',
			'meta'    => array(
				'_paket_tip'          => 'Grupsal',
				'_paket_seans_sayisi' => 12,
				'_paket_fiyat'        => 7200,
				'_paket_seans_ucreti' => 600,
				'_paket_icerik'       => "Maksimum 8 kişilik küçük gruplar\nSeviyeye göre gruplandırma\nPostür ve core güçlendirme odaklı akış\nÜcretsiz deneme dersi",
				'_paket_gunler'       => 'Salı ve Perşembe 19:00, Cumartesi 11:00',
			),
		),
		'grup-hiit-enerji-10-seans' => array(
			'title'   => 'Grup HIIT Enerji 10 Seans',
			'excerpt' => 'Yüksek tempolu, yağ yakımı ve kondisyon odaklı grup antrenmanı.',
			'meta'    => array(
				'_paket_tip'          => 'Grupsal',
				'_paket_seans_sayisi' => 10,
				'_paket_fiyat'        => 4500,
				'_paket_seans_ucreti' => 450,
				'_paket_icerik'       => "45 dakikalık yüksek yoğunluklu interval dersleri\nNabız takibi ile kişisel efor ölçümü\nKettlebell, TRX ve ergometre istasyonları\nMotivasyon dolu grup enerjisi",
				'_paket_gunler'       => 'Pazartesi ve Çarşamba 07:30 / 20:00',
			),
		),
	);

	$order = 0;
	foreach ( $packages as $slug => $package ) {
		cherry_sports_seed_post( 'pt_paket', $slug, $package['title'], cherry_sports_seed_blocks( array( $package['excerpt'] ) ), $package['excerpt'], $package['meta'], $order++ );
	}
}

/**
 * Ders programını oluştur.
 *
 * @param array $trainers Antrenör ID'leri.
 * @param array $halls    Salon ID'leri.
 */
function cherry_sports_seed_classes( array $trainers, array $halls ): void {
	$classes = array(
		'sabah-reformer-akisi'    => array( 'Sabah Reformer Akışı', 'Pazartesi', '09:00', 'Orta', 'selin-kaya', 'kiraz-reformer-studyosu', 'Güne enerjik başlamak için core ve postür odaklı reformer akışı.' ),
		'fonksiyonel-guc'         => array( 'Fonksiyonel Güç', 'Salı', '18:00', 'Başlangıç', 'burak-demir', 'ana-fitness-agirlik-salonu', 'Temel hareket kalıplarıyla tüm vücut fonksiyonel güç antrenmanı.' ),
		'vinyasa-yoga'            => array( 'Vinyasa Yoga', 'Çarşamba', '19:00', 'Tüm Seviyeler', 'zeynep-arslan', 'zen-yoga-esneme-salonu', 'Nefesle senkronize akışlarla esneklik ve zihinsel denge.' ),
		'hiit-enerji-patlamasi'   => array( 'HIIT Enerji Patlaması', 'Perşembe', '07:30', 'İleri', 'mert-yilmaz', 'hiit-fonksiyonel-arena', 'Yüksek yoğunluklu interval antrenmanıyla maksimum kalori yakımı.' ),
		'mobilite-esneme'         => array( 'Mobilite & Esneme', 'Cuma', '18:30', 'Başlangıç', 'zeynep-arslan', 'zen-yoga-esneme-salonu', 'Eklem hareket açıklığını artıran rahatlatıcı mobilite seansı.' ),
		'kettlebell-kondisyon'    => array( 'Kettlebell Kondisyon', 'Cumartesi', '11:00', 'Orta', 'mert-yilmaz', 'hiit-fonksiyonel-arena', 'Kettlebell ile güç, dayanıklılık ve koordinasyon antrenmanı.' ),
	);

	$order = 0;
	foreach ( $classes as $slug => $class ) {
		cherry_sports_seed_post(
			'ders_programi',
			$slug,
			$class[0],
			cherry_sports_seed_blocks( array( $class[6] ) ),
			$class[6],
			array(
				'_ders_gun'        => $class[1],
				'_ders_saat'       => $class[2],
				'_ders_seviye'     => $class[3],
				'_ders_egitmen_id' => (int) ( $trainers[ $class[4] ] ?? 0 ),
				'_ders_salon_id'   => (int) ( $halls[ $class[5] ] ?? 0 ),
			),
			$order++
		);
	}
}

/**
 * Ana menüyü oluştur ve "primary" konumuna ata.
 *
 * @param array $pages Sayfa ID'leri.
 */
function cherry_sports_seed_menu( array $pages ): void {
	$name = 'Ana Menü';
	$menu = wp_get_nav_menu_object( $name );

	if ( $menu ) {
		$menu_id = (int) $menu->term_id;
	} else {
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			return;
		}

		$position = 1;
		foreach ( cherry_sports_primary_links() as $slug => $label ) {
			if ( empty( $pages[ $slug ] ) ) {
				continue;
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $label,
					'menu-item-object'    => 'page',
					'menu-item-object-id' => (int) $pages[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $position++,
				)
			);
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'    => 'Giriş Yap',
				'menu-item-url'      => ! empty( $pages['giris-yap'] ) ? (string) get_permalink( $pages['giris-yap'] ) : home_url( '/giris-yap/' ),
				'menu-item-type'     => 'custom',
				'menu-item-classes'  => 'menu-auth-cta',
				'menu-item-status'   => 'publish',
				'menu-item-position' => $position,
			)
		);
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$locations = is_array( $locations ) ? $locations : array();

	if ( empty( $locations['primary'] ) ) {
		$locations['primary'] = (int) $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}

/**
 * Statik ön sayfa ve kalıcı bağlantı ayarları.
 *
 * @param array $pages Sayfa ID'leri.
 */
function cherry_sports_seed_settings( array $pages ): void {
	if ( ! empty( $pages['ana-sayfa'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $pages['ana-sayfa'] );
	}

	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}

	update_option( 'cherry_sports_flush_rewrite', 1 );
}

/**
 * Seeder'ı çalıştır (yalnızca bir kez).
 */
function cherry_sports_run_seeder(): void {
	if ( get_option( 'cherry_sports_seeded_v1' ) || get_transient( 'cherry_sports_seeding' ) ) {
		return;
	}

	set_transient( 'cherry_sports_seeding', 1, MINUTE_IN_SECONDS );

	if ( ! post_type_exists( 'egitmen' ) ) {
		cherry_sports_register_post_types();
	}

	$pages    = cherry_sports_seed_pages();
	$trainers = cherry_sports_seed_trainers();
	$halls    = cherry_sports_seed_halls();

	cherry_sports_seed_packages();
	cherry_sports_seed_classes( $trainers, $halls );
	cherry_sports_seed_menu( $pages );
	cherry_sports_seed_settings( $pages );

	update_option( 'cherry_sports_seeded_v1', current_time( 'mysql' ), true );
	delete_transient( 'cherry_sports_seeding' );
}
add_action( 'after_switch_theme', 'cherry_sports_run_seeder', 20 );

/**
 * Tema zaten etkinse ilk istekte seeder'ı çalıştır (autoload seçenek kontrolü — maliyetsiz).
 */
function cherry_sports_maybe_run_seeder(): void {
	if ( ! get_option( 'cherry_sports_seeded_v1' ) ) {
		cherry_sports_run_seeder();
	}
	cherry_sports_sync_page_templates();
	cherry_sports_sync_media_attachments();
	cherry_sports_sync_rakip_bul();
	cherry_sports_seed_matches();
	cherry_sports_seed_demo_users();
}
add_action( 'init', 'cherry_sports_maybe_run_seeder', 20 );

/**
 * 2 hazır demo kullanıcı hesabını (uye_demo + admin_demo) ve başlangıç üyelik/randevu verisini otomatik oluştur.
 */
function cherry_sports_seed_demo_users(): void {
	if ( get_option( 'cherry_demo_users_seeded_v1' ) ) {
		return;
	}

	global $wpdb;
	$memberships_table = cherry_sports_table( 'memberships' );
	$bookings_table    = cherry_sports_table( 'bookings' );

	$m_exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $memberships_table ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( $m_exists !== $memberships_table ) {
		cherry_sports_create_tables();
	}

	// 1. Normal Üye (subscriber): uye_demo / Uye123!
	$member_user = get_user_by( 'login', 'uye_demo' );
	if ( ! $member_user instanceof WP_User ) {
		$member_user = get_user_by( 'email', 'uye@cherrysports.tr' );
	}

	if ( $member_user instanceof WP_User ) {
		$member_id = (int) $member_user->ID;
	} else {
		$created_member = wp_insert_user(
			array(
				'user_login'   => 'uye_demo',
				'user_pass'    => 'Uye123!',
				'user_email'   => 'uye@cherrysports.tr',
				'first_name'   => 'Suheyp',
				'last_name'    => '',
				'display_name' => 'Suheyp',
				'nickname'     => 'Suheyp',
				'role'         => 'subscriber',
			)
		);
		$member_id = is_wp_error( $created_member ) ? 0 : (int) $created_member;
	}

	if ( $member_id > 0 ) {
		update_user_meta( $member_id, 'cherry_phone', '0532 555 10 01' );
		update_user_meta( $member_id, 'cherry_kvkk_onay', current_time( 'mysql' ) );

		// Aktif üyelik kaydı (CHR-2026-1001).
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$has_membership = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$memberships_table} WHERE user_id = %d OR member_code = %s",
				$member_id,
				'CHR-2026-1001'
			)
		);

		if ( 0 === $has_membership ) {
			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$memberships_table,
				array(
					'user_id'     => $member_id,
					'plan_name'   => 'Kiraz Pro',
					'plan_price'  => 1850.00,
					'member_code' => 'CHR-2026-1001',
					'start_date'  => wp_date( 'Y-m-d' ),
					'end_date'    => wp_date( 'Y-m-d', time() + ( 365 * DAY_IN_SECONDS ) ),
					'status'      => 'aktif',
					'created_at'  => current_time( 'mysql' ),
				),
				array( '%d', '%s', '%f', '%s', '%s', '%s', '%s', '%s' )
			);
		}

		// 1 örnek onaylı randevu kaydı.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$has_booking = (int) $wpdb->get_var(
			$wpdb->prepare( "SELECT COUNT(*) FROM {$bookings_table} WHERE user_id = %d", $member_id )
		);

		if ( 0 === $has_booking ) {
			$pkgs = get_posts(
				array(
					'post_type'      => 'pt_paket',
					'posts_per_page' => 1,
					'orderby'        => 'menu_order',
					'order'          => 'ASC',
					'post_status'    => 'publish',
					'no_found_rows'  => true,
					'fields'         => 'ids',
				)
			);
			$trs = get_posts(
				array(
					'post_type'      => 'egitmen',
					'posts_per_page' => 1,
					'orderby'        => 'menu_order',
					'order'          => 'ASC',
					'post_status'    => 'publish',
					'no_found_rows'  => true,
					'fields'         => 'ids',
				)
			);

			$target_id  = ! empty( $pkgs ) ? (int) $pkgs[0] : 0;
			$trainer_id = ! empty( $trs ) ? (int) $trs[0] : 0;

			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$bookings_table,
				array(
					'user_id'        => $member_id,
					'customer_name'  => 'Suheyp',
					'customer_email' => 'uye@cherrysports.tr',
					'customer_phone' => '0532 555 10 01',
					'booking_type'   => 'pt_bireysel',
					'target_id'      => $target_id,
					'trainer_id'     => $trainer_id,
					'booking_date'   => wp_date( 'Y-m-d', time() + DAY_IN_SECONDS ),
					'booking_time'   => '19:00',
					'notes'          => 'Kiraz Pro üyelik kapsamı birebir PT başlangıç seansı.',
					'status'         => 'onaylandi',
					'created_at'     => current_time( 'mysql' ),
				),
				array( '%d', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s' )
			);
		}
	}

	// 2. Yönetici (administrator): admin_demo / Admin123!
	if ( ! username_exists( 'admin_demo' ) && ! email_exists( 'admin@cherrysports.tr' ) ) {
		wp_insert_user(
			array(
				'user_login'   => 'admin_demo',
				'user_pass'    => 'Admin123!',
				'user_email'   => 'admin@cherrysports.tr',
				'first_name'   => 'Cherry',
				'last_name'    => 'Yönetici',
				'display_name' => 'Cherry Yönetici',
				'nickname'     => 'Cherry Yönetici',
				'role'         => 'administrator',
			)
		);
	}

	update_option( 'cherry_demo_users_seeded_v1', current_time( 'mysql' ), true );
}

/**
 * Mevcut veritabanındaki demo üye (uye_demo) ve ilgili tablo kayıtlarını tek seferlik "Suheyp" olarak güncelle.
 */
function cherry_sports_rename_demo_member_suheyp(): void {
	if ( get_option( 'cherry_rename_suheyp_v1' ) ) {
		return;
	}

	$user = get_user_by( 'login', 'uye_demo' );
	if ( ! $user instanceof WP_User ) {
		$user = get_user_by( 'email', 'uye@cherrysports.tr' );
	}

	if ( $user instanceof WP_User ) {
		wp_update_user(
			array(
				'ID'           => (int) $user->ID,
				'display_name' => 'Suheyp',
				'nickname'     => 'Suheyp',
				'first_name'   => 'Suheyp',
				'last_name'    => '',
			)
		);
		update_user_meta( (int) $user->ID, 'first_name', 'Suheyp' );
		update_user_meta( (int) $user->ID, 'last_name', '' );
		update_user_meta( (int) $user->ID, 'nickname', 'Suheyp' );
	}

	global $wpdb;
	$targets = array(
		array( cherry_sports_table( 'bookings' ), 'customer_name' ),
		array( cherry_sports_table( 'checkins' ), 'member_name' ),
		array( cherry_sports_table( 'match_players' ), 'player_name' ),
		array( cherry_sports_table( 'matches' ), 'creator_name' ),
	);

	foreach ( $targets as $target ) {
		list( $table, $column ) = $target;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) );
		if ( $exists !== $table ) {
			continue;
		}
		$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$table,
			array( $column => 'Suheyp' ),
			array( $column => 'Ahmet Yılmaz' ),
			array( '%s' ),
			array( '%s' )
		);
	}

	update_option( 'cherry_rename_suheyp_v1', current_time( 'mysql' ), true );
}
add_action( 'init', 'cherry_sports_rename_demo_member_suheyp', 25 );

/**
 * Rakip Bul sayfasını ve Ana Menü öğesini mevcut kurulumlarda otomatik senkronize et.
 */
function cherry_sports_sync_rakip_bul(): void {
	if ( get_option( 'cherry_rakip_bul_synced_v1' ) ) {
		return;
	}

	$page_id = cherry_sports_seed_post(
		'page',
		'rakip-bul',
		'Rakip Bul',
		cherry_sports_seed_blocks(
			array(
				'Futbol, basketbol, tenis, voleybol ve masa tenisi maçlarına katılın veya kendi maç ilanınızı oluşturup saha ücretini oyuncular arasında otomatik bölün.',
			)
		),
		'',
		array(),
		4
	);

	if ( $page_id > 0 ) {
		update_post_meta( $page_id, '_wp_page_template', 'page-rakip-bul.php' );

		$menu = wp_get_nav_menu_object( 'Ana Menü' );
		if ( $menu ) {
			$items     = wp_get_nav_menu_items( (int) $menu->term_id );
			$has_item  = false;
			$auth_pos  = 0;

			if ( is_array( $items ) ) {
				foreach ( $items as $item ) {
					if ( (int) $item->object_id === $page_id || false !== strpos( (string) $item->url, 'rakip-bul' ) ) {
						$has_item = true;
						break;
					}
					$classes = is_array( $item->classes ) ? $item->classes : array();
					if ( in_array( 'menu-auth-cta', $classes, true ) ) {
						$auth_pos = (int) $item->menu_order;
					}
				}
			}

			if ( ! $has_item ) {
				wp_update_nav_menu_item(
					(int) $menu->term_id,
					0,
					array(
						'menu-item-title'     => 'Rakip Bul',
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $page_id,
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $auth_pos > 1 ? $auth_pos : 5,
					)
				);
			}
		}

		update_option( 'cherry_sports_flush_rewrite', 1 );
	}

	update_option( 'cherry_rakip_bul_synced_v1', '1', true );
}

/**
 * 4 gerçekçi Türkçe açık maç ilanını otomatik yükle (idempotent).
 */
function cherry_sports_seed_matches(): void {
	if ( get_option( 'cherry_matches_seeded_v1' ) ) {
		return;
	}

	global $wpdb;
	$matches_table = cherry_sports_table( 'matches' );
	$players_table = cherry_sports_table( 'match_players' );

	// Tablo yoksa önce oluştur.
	$exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $matches_table ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( $exists !== $matches_table ) {
		cherry_sports_create_tables();
	}

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$existing_count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$matches_table}" );
	if ( $existing_count > 0 ) {
		update_option( 'cherry_matches_seeded_v1', current_time( 'mysql' ), true );
		return;
	}

	$creator_id = cherry_sports_seed_author();

	$seed_matches = array(
		array(
			'creator_name'  => 'Emre Karahan',
			'sport_type'    => 'Futbol',
			'court_name'    => 'Açık Futbol Sahası',
			'match_date'    => wp_date( 'Y-m-d', time() + ( 1 * DAY_IN_SECONDS ) ),
			'match_time'    => '20:00',
			'skill_level'   => 'Orta',
			'total_players' => 10,
			'total_price'   => 1500.00,
			'notes'         => '5v5 halı saha maçı, kaleciler dahil. Forma ve krampon serbest, keyifli ve centilmence bir maç arıyoruz!',
			'players'       => array( 'Emre K.', 'Kerem A.', 'Burak T.', 'Oğuzhan D.', 'Mert Y.', 'Kaan S.', 'Caner Ö.', 'Berkay M.' ),
		),
		array(
			'creator_name'  => 'Arda Çelik',
			'sport_type'    => 'Basketbol',
			'court_name'    => 'Kapalı Basketbol Sahası 1',
			'match_date'    => wp_date( 'Y-m-d', time() + ( 2 * DAY_IN_SECONDS ) ),
			'match_time'    => '19:00',
			'skill_level'   => 'İleri',
			'total_players' => 6,
			'total_price'   => 900.00,
			'notes'         => '3v3 tempolu yarı saha maçı. Parke ayakkabısı zorunludur, 2 deneyimli oyuncu daha arıyoruz.',
			'players'       => array( 'Arda Ç.', 'Efe B.', 'Sinan K.', 'Tolga H.' ),
		),
		array(
			'creator_name'  => 'Elif Nur Yılmaz',
			'sport_type'    => 'Tenis',
			'court_name'    => 'Açık Tenis Kortu',
			'match_date'    => wp_date( 'Y-m-d', time() + ( 3 * DAY_IN_SECONDS ) ),
			'match_time'    => '10:00',
			'skill_level'   => 'Başlangıç',
			'total_players' => 2,
			'total_price'   => 600.00,
			'notes'         => 'Sabah ralli ve tekler pratik maçı. Yeni başlayan veya düzenli oynayan bir partner arıyorum.',
			'players'       => array( 'Elif N.' ),
		),
		array(
			'creator_name'  => 'Selin Kaya',
			'sport_type'    => 'Voleybol',
			'court_name'    => 'Kapalı Voleybol Sahası',
			'match_date'    => wp_date( 'Y-m-d', time() + ( 4 * DAY_IN_SECONDS ) ),
			'match_time'    => '18:30',
			'skill_level'   => 'Orta',
			'total_players' => 12,
			'total_price'   => 1200.00,
			'notes'         => '6v6 karma voleybol akşamı! 3 kişi daha katıldığında kadro tamamlanıyor.',
			'players'       => array( 'Selin K.', 'Zeynep A.', 'Derya T.', 'Deniz P.', 'Ceren U.', 'Buse E.', 'İrem Ş.', 'Melis G.', 'Nazlı R.' ),
		),
	);

	$now = current_time( 'mysql' );
	foreach ( $seed_matches as $m ) {
		$pcount   = count( $m['players'] );
		$inserted = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$matches_table,
			array(
				'creator_user_id' => $creator_id,
				'creator_name'    => $m['creator_name'],
				'sport_type'      => $m['sport_type'],
				'court_name'      => $m['court_name'],
				'match_date'      => $m['match_date'],
				'match_time'      => $m['match_time'],
				'skill_level'     => $m['skill_level'],
				'total_players'   => $m['total_players'],
				'current_players' => $pcount,
				'total_price'     => $m['total_price'],
				'notes'           => $m['notes'],
				'status'          => $pcount >= $m['total_players'] ? 'dolu' : 'acik',
				'created_at'      => $now,
			),
			array( '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%f', '%s', '%s', '%s' )
		);

		if ( $inserted ) {
			$match_id = (int) $wpdb->insert_id;
			foreach ( $m['players'] as $pname ) {
				$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$players_table,
					array(
						'match_id'    => $match_id,
						'user_id'     => 0,
						'player_name' => $pname,
						'joined_at'   => $now,
					),
					array( '%d', '%d', '%s', '%s' )
				);
			}
		}
	}

	update_option( 'cherry_matches_seeded_v1', $now, true );
}

/**
 * Yerel tema fotoğrafını WordPress Medya Kütüphanesine ekleyip öne çıkan görsel yap.
 *
 * @param int    $post_id       Hedef yazı ID.
 * @param string $relative_path assets/images/ altındaki dosya yolu.
 * @param string $title         Medya başlığı / alt metni.
 */
function cherry_sports_attach_local_image( int $post_id, string $relative_path, string $title ): int {
	if ( $post_id <= 0 || has_post_thumbnail( $post_id ) ) {
		return 0;
	}

	$source = CHERRY_SPORTS_DIR . '/assets/images/' . ltrim( $relative_path, '/' );
	if ( ! file_exists( $source ) || filesize( $source ) < 1024 ) {
		return 0;
	}

	$uploads = wp_upload_dir();
	if ( ! empty( $uploads['error'] ) ) {
		return 0;
	}

	$filename = wp_unique_filename( $uploads['path'], 'cherry-' . basename( $source ) );
	$dest     = trailingslashit( $uploads['path'] ) . $filename;

	if ( ! @copy( $source, $dest ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		return 0;
	}

	$filetype  = wp_check_filetype( $filename, null );
	$attach_id = wp_insert_attachment(
		array(
			'post_mime_type' => $filetype['type'] ?: 'image/jpeg',
			'post_title'     => sanitize_text_field( $title ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$dest,
		$post_id
	);

	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		return 0;
	}

	if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}

	$meta = wp_generate_attachment_metadata( (int) $attach_id, $dest );
	if ( is_array( $meta ) ) {
		wp_update_attachment_metadata( (int) $attach_id, $meta );
	}
	update_post_meta( (int) $attach_id, '_wp_attachment_image_alt', sanitize_text_field( $title ) );
	set_post_thumbnail( $post_id, (int) $attach_id );

	return (int) $attach_id;
}

/**
 * Mevcut demo antrenör ve salon yazılarına yerel fotoğrafları bir kez ata (idempotent).
 */
function cherry_sports_sync_media_attachments(): void {
	if ( get_option( 'cherry_sports_images_v1' ) || get_transient( 'cherry_sports_syncing_images' ) ) {
		return;
	}

	set_transient( 'cherry_sports_syncing_images', 1, MINUTE_IN_SECONDS );

	$assignments = array(
		'egitmen' => array(
			'selin-kaya'    => 'trainers/trainer-selin.jpg',
			'burak-demir'   => 'trainers/trainer-burak.jpg',
			'zeynep-arslan' => 'trainers/trainer-zeynep.jpg',
			'mert-yilmaz'   => 'trainers/trainer-mert.jpg',
		),
		'salon'   => array(
			'kiraz-reformer-studyosu'    => 'halls/salon-reformer.jpg',
			'ana-fitness-agirlik-salonu' => 'halls/salon-fitness.jpg',
			'zen-yoga-esneme-salonu'     => 'halls/salon-yoga.jpg',
			'hiit-fonksiyonel-arena'     => 'halls/salon-hiit.jpg',
		),
	);

	foreach ( $assignments as $post_type => $map ) {
		foreach ( $map as $slug => $relative ) {
			$post = get_page_by_path( $slug, OBJECT, $post_type );
			if ( $post instanceof WP_Post ) {
				cherry_sports_attach_local_image( (int) $post->ID, $relative, get_the_title( $post ) );
			}
		}
	}

	update_option( 'cherry_sports_images_v1', current_time( 'mysql' ), true );
	delete_transient( 'cherry_sports_syncing_images' );
}

/**
 * Phase 2 şablonlarını mevcut sayfalara otomatik eşle (idempotent).
 */
function cherry_sports_sync_page_templates(): void {
	if ( get_option( 'cherry_sports_templates_v2' ) ) {
		return;
	}

	$map = array(
		'pt-egitmenler'     => 'page-pt-egitmenler.php',
		'antrenorler'       => 'page-antrenorler.php',
		'salon-ve-kiralama' => 'page-salon-ve-kiralama.php',
		'uyelik-planlari'   => 'page-uyelik-planlari.php',
		'giris-yap'         => 'page-giris.php',
		'kayit-ol'          => 'page-kayit.php',
		'uye-paneli'        => 'page-uye-paneli.php',
	);

	foreach ( $map as $slug => $template ) {
		$page = get_page_by_path( $slug );
		if ( $page instanceof WP_Post ) {
			update_post_meta( $page->ID, '_wp_page_template', $template );
		}
	}

	update_option( 'cherry_sports_templates_v2', '1', true );
}
