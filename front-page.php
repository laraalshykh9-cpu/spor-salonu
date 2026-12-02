<?php
/**
 * Ana Sayfa şablonu (Front Page).
 *
 * @package CherrySports
 */

$cherry_sports_trainers = get_posts(
	array(
		'post_type'      => 'egitmen',
		'posts_per_page' => 4,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

$cherry_sports_halls = get_posts(
	array(
		'post_type'      => 'salon',
		'posts_per_page' => 4,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

$cherry_sports_packages = get_posts(
	array(
		'post_type'      => 'pt_paket',
		'posts_per_page' => 8,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

$cherry_sports_trainer_count = max( 4, (int) wp_count_posts( 'egitmen' )->publish );
$cherry_sports_hall_count    = max( 4, (int) wp_count_posts( 'salon' )->publish );

$cherry_sports_club_settings = function_exists( 'cherry_sports_get_settings' )
	? cherry_sports_get_settings()
	: array(
		'working_hours'        => 'Hafta İçi: 06:30 - 23:00 | Cumartesi: 08:00 - 21:00 | Pazar: 09:00 - 19:00',
		'marquee_text'         => '3 KATLI MODERN SPOR KOMPLEKSİ | REFORMER PILATES | KAPALI & AÇIK YÜZME HAVUZU | 7/24 DİJİTAL QR GİRİŞ | UZMAN PT KADROSU | KİRAZ KAFE & SMOOTHIE BAR | ÜCRETSİZ OTOPARK',
		'member_counter_start' => 2480,
	);
$cherry_sports_member_counter = max( 1, (int) ( $cherry_sports_club_settings['member_counter_start'] ?? 2480 ) );
$cherry_sports_hero_hours_arr = function_exists( 'cherry_sports_parse_working_hours' )
	? cherry_sports_parse_working_hours( (string) ( $cherry_sports_club_settings['working_hours'] ?? '' ) )
	: array();
$cherry_sports_hero_hours_txt = ! empty( $cherry_sports_hero_hours_arr )
	? trim( $cherry_sports_hero_hours_arr[0]['label'] . ( '' !== $cherry_sports_hero_hours_arr[0]['hours'] ? ': ' . $cherry_sports_hero_hours_arr[0]['hours'] : '' ) )
	: '7 gün 06:30 – 23:00 açık';

$cherry_sports_appearance = function_exists( 'cherry_sports_get_appearance' )
	? cherry_sports_get_appearance()
	: array(
		'hero_title'           => 'Gücünü keşfet, kiraz enerjisiyle harekete geç.',
		'hero_subtitle'        => 'Reformer pilates, fonksiyonel antrenman, yoga ve yüksek yoğunluklu HIIT dersleriyle tasarlanmış modern tesisimizde hedeflerine uzman antrenörlerle ulaş.',
		'hero_cta_text'        => 'Hemen Randevu Al',
		'occupancy_mode'       => 'auto',
		'occupancy_fitness'    => 58,
		'occupancy_havuz'      => 34,
		'occupancy_reformer'   => 62,
		'occupancy_kafe'       => 28,
		'feature_3d_map'       => true,
		'feature_calorie_calc' => true,
		'feature_smoothie'     => true,
		'feature_muscle_guide' => true,
	);

$cherry_sports_hero_title_raw  = (string) ( $cherry_sports_appearance['hero_title'] ?? 'Gücünü keşfet, kiraz enerjisiyle harekete geç.' );
$cherry_sports_hero_title_html = str_replace(
	'kiraz enerjisiyle',
	'<span class="hero__accent">kiraz enerjisiyle</span>',
	esc_html( $cherry_sports_hero_title_raw )
);
$cherry_sports_hero_subtitle   = (string) ( $cherry_sports_appearance['hero_subtitle'] ?? 'Reformer pilates, fonksiyonel antrenman, yoga ve yüksek yoğunluklu HIIT dersleriyle tasarlanmış modern tesisimizde hedeflerine uzman antrenörlerle ulaş.' );
$cherry_sports_hero_cta        = (string) ( $cherry_sports_appearance['hero_cta_text'] ?? 'Hemen Randevu Al' );

$cherry_sports_feat_3d_map   = array_key_exists( 'feature_3d_map', $cherry_sports_appearance ) ? (bool) $cherry_sports_appearance['feature_3d_map'] : true;
$cherry_sports_feat_calc     = array_key_exists( 'feature_calorie_calc', $cherry_sports_appearance ) ? (bool) $cherry_sports_appearance['feature_calorie_calc'] : true;
$cherry_sports_feat_smoothie = array_key_exists( 'feature_smoothie', $cherry_sports_appearance ) ? (bool) $cherry_sports_appearance['feature_smoothie'] : true;
$cherry_sports_feat_muscle   = array_key_exists( 'feature_muscle_guide', $cherry_sports_appearance ) ? (bool) $cherry_sports_appearance['feature_muscle_guide'] : true;

$cherry_sports_occ_zones = array(
	'fitness'  => array( 'Fitness & Gym', (int) ( $cherry_sports_appearance['occupancy_fitness'] ?? 58 ) ),
	'havuz'    => array( 'Kapalı Yüzme Havuzu', (int) ( $cherry_sports_appearance['occupancy_havuz'] ?? 34 ) ),
	'reformer' => array( 'Kiraz Reformer Stüdyosu', (int) ( $cherry_sports_appearance['occupancy_reformer'] ?? 62 ) ),
	'kafe'     => array( 'Cherry Kafe', (int) ( $cherry_sports_appearance['occupancy_kafe'] ?? 28 ) ),
);

// Akıllı Program Danışmanı için gerçek CPT verilerini hazırla.
$cherry_sports_advisor_packages = array();
foreach ( $cherry_sports_packages as $cherry_sports_pkg ) {
	$cherry_sports_advisor_packages[ $cherry_sports_pkg->post_name ] = array(
		'id'      => (int) $cherry_sports_pkg->ID,
		'title'   => get_the_title( $cherry_sports_pkg ),
		'type'    => (string) get_post_meta( $cherry_sports_pkg->ID, '_paket_tip', true ),
		'price'   => cherry_sports_format_tl( (float) get_post_meta( $cherry_sports_pkg->ID, '_paket_fiyat', true ) ),
		'session' => cherry_sports_format_tl( (float) get_post_meta( $cherry_sports_pkg->ID, '_paket_seans_ucreti', true ) ),
		'count'   => (int) get_post_meta( $cherry_sports_pkg->ID, '_paket_seans_sayisi', true ),
		'days'    => (string) get_post_meta( $cherry_sports_pkg->ID, '_paket_gunler', true ),
	);
}

$cherry_sports_advisor_trainers = array();
foreach ( $cherry_sports_trainers as $cherry_sports_tr ) {
	$cherry_sports_advisor_trainers[ $cherry_sports_tr->post_name ] = array(
		'id'   => (int) $cherry_sports_tr->ID,
		'name' => get_the_title( $cherry_sports_tr ),
		'spec' => (string) get_post_meta( $cherry_sports_tr->ID, '_egitmen_uzmanlik', true ),
		'url'  => get_permalink( $cherry_sports_tr ),
	);
}

$cherry_sports_advisor_payload = array(
	'bookingBaseUrl' => cherry_sports_page_url( 'pt-egitmenler' ),
	'packages'       => $cherry_sports_advisor_packages,
	'trainers'       => $cherry_sports_advisor_trainers,
);

$cherry_sports_amenities = array(
	array(
		'icon'  => 'locker',
		'title' => 'Soyunma Odası',
		'desc'  => 'Kişisel dijital şifreli dolaplar, geniş giyinme kabinleri ve gün boyu hijyenik bakım.',
		'tag'   => 'Akıllı Dolaplar',
		'image' => cherry_get_post_image_url( 0, 'soyunma' ),
		'alt'   => 'Cherry Sports modern ve hijyenik soyunma odası ile şifreli dolaplar',
	),
	array(
		'icon'  => 'shower',
		'title' => 'Duş & Bakım',
		'desc'  => 'Sıcak ve soğuk modern yağmur duş kabinleri, saç kurutma ve premium bakım üniteleri.',
		'tag'   => 'Spa Konforu',
		'image' => cherry_get_post_image_url( 0, 'dus' ),
		'alt'   => 'Cherry Sports modern spa konforunda duş kabinleri',
	),
	array(
		'icon'  => 'car',
		'title' => 'Otopark',
		'desc'  => 'Cherry Sports üyelerine özel ücretsiz kapalı ve açık otopark ile hızlı vale erişimi.',
		'tag'   => 'Ücretsiz Erişim',
		'image' => cherry_get_post_image_url( 0, 'otopark' ),
		'alt'   => 'Cherry Sports üyelere özel ücretsiz kapalı otopark alanı',
	),
	array(
		'icon'  => 'coffee',
		'title' => 'Kiraz Kafe',
		'desc'  => 'Taze kiraz smoothie\'leri, spor sonrası protein bar ve diyetisyen onaylı sağlıklı atıştırmalıklar.',
		'tag'   => 'Protein Bar',
		'image' => cherry_get_post_image_url( 0, 'kafe' ),
		'alt'   => 'Cherry Sports Kiraz Kafe protein bar ve taze smoothie alanı',
	),
);

get_header();
?>

<div class="home-flow">
	<!-- 1. HERO BÖLÜMÜ -->
	<section class="shell hero" aria-labelledby="hero-title">
		<div class="hero-band glass" style="--hero-bg: url('<?php echo esc_url( cherry_get_post_image_url( 0, 'hero' ) ); ?>')">
			<div class="hero-blossoms" aria-hidden="true">
				<?php for ( $cherry_sports_p = 1; $cherry_sports_p <= 11; $cherry_sports_p++ ) : ?>
					<span class="hero-petal hero-petal--<?php echo esc_attr( (string) $cherry_sports_p ); ?>"></span>
				<?php endfor; ?>
			</div>
			<div class="hero__grid">
			<div class="hero__copy reveal">
				<span class="eyebrow">
					<?php echo cherry_sports_icon( 'sparkle', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					İstanbul'un Butik Spor Kompleksi
				</span>
				<h1 class="hero__title" id="hero-title">
					<?php echo $cherry_sports_hero_title_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_html ile temizlenip sabit span sarılmıştır. ?>
				</h1>
				<p class="hero__lead">
					<?php echo esc_html( $cherry_sports_hero_subtitle ); ?>
				</p>
				<div class="cluster">
					<a class="btn btn--primary cherry-magnetic" href="<?php echo esc_url( cherry_sports_page_url( 'pt-egitmenler' ) ); ?>">
						<?php echo cherry_sports_icon( 'calendar', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $cherry_sports_hero_cta ); ?></span>
					</a>
					<a class="btn btn--ghost" href="<?php echo esc_url( cherry_sports_page_url( 'uyelik-planlari' ) ); ?>">
						<span>Üyelik Planları</span>
						<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
					<?php if ( $cherry_sports_feat_3d_map ) : ?>
						<a class="btn btn--cream btn--sm" href="#cherry-map-3d-section">
							<?php echo cherry_sports_icon( 'cube', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>3D Tesisi Keşfet ↓</span>
						</a>
					<?php endif; ?>
				</div>
				<ul class="hero__highlights" role="list">
					<li>
						<?php echo cherry_sports_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>Ücretsiz vücut analizi</span>
					</li>
					<li>
						<?php echo cherry_sports_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $cherry_sports_hero_hours_txt ); ?></span>
					</li>
					<li>
						<?php echo cherry_sports_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>Online PT & salon rezervasyonu</span>
					</li>
				</ul>
			</div>

			<div class="hero__stage glass">
				<div class="hero-3d-shell" id="cherry-hero-3d-canvas" data-three-scene="hero" aria-label="Cherry Sports 3D Amblem Sahnesi">
					<div class="hero-3d-fallback">
						<?php echo cherry_sports_blossom_svg( 'blossom--hero-a' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo cherry_sports_blossom_svg( 'blossom--hero-b' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<div class="hero-emblem" aria-hidden="true">
							<?php echo cherry_sports_logo_svg( 128 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<div class="hero-stage-pills">
							<span class="stage-pill">
								<?php echo cherry_sports_icon( 'dumbbell', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span>1.075 m² Butik Tesis</span>
							</span>
							<span class="stage-pill stage-pill--accent">
								<?php echo cherry_sports_icon( 'star', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span>4.9 / 5 Üye Puanı</span>
							</span>
						</div>
					</div>
				</div>
			</div>
		</div>
		</div>
	</section>

	<!-- 1B. LÜKS SONSUZ MARQUEE ŞERİDİ -->
	<?php
	$cherry_sports_marquee_items = function_exists( 'cherry_sports_parse_marquee_items' )
		? cherry_sports_parse_marquee_items( (string) ( $cherry_sports_club_settings['marquee_text'] ?? '' ) )
		: array(
			'3 KATLI MODERN SPOR KOMPLEKSİ',
			'REFORMER PILATES',
			'KAPALI & AÇIK YÜZME HAVUZU',
			'7/24 DİJİTAL QR GİRİŞ',
			'UZMAN PT KADROSU',
			'KİRAZ KAFE & SMOOTHIE BAR',
			'ÜCRETSİZ OTOPARK',
		);
	?>
	<div class="marquee" aria-label="Cherry Sports öne çıkan ayrıcalıklar">
		<div class="marquee__track">
			<ul class="marquee__group" role="list">
				<?php foreach ( $cherry_sports_marquee_items as $cherry_sports_mi ) : ?>
					<li class="marquee__item">
						<span><?php echo esc_html( $cherry_sports_mi ); ?></span>
						<span class="marquee__dot" aria-hidden="true"></span>
					</li>
				<?php endforeach; ?>
			</ul>
			<ul class="marquee__group" role="list" aria-hidden="true">
				<?php foreach ( $cherry_sports_marquee_items as $cherry_sports_mi ) : ?>
					<li class="marquee__item">
						<span><?php echo esc_html( $cherry_sports_mi ); ?></span>
						<span class="marquee__dot" aria-hidden="true"></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>

	<!-- 2. CANLI ÜYE SAYACI & CANLI SALON YOĞUNLUĞU -->
	<section class="shell section" aria-label="Canlı tesis istatistikleri ve salon yoğunluğu">
		<div class="live-bar glass reveal">
			<div class="live-stat">
				<span class="live-stat__value" data-count-to="<?php echo esc_attr( (string) $cherry_sports_member_counter ); ?>" data-count-suffix="+"><?php echo esc_html( number_format( $cherry_sports_member_counter, 0, ',', '.' ) . '+' ); ?></span>
				<span class="live-stat__label">Aktif Üye</span>
			</div>
			<div class="live-stat">
				<span class="live-stat__value" data-count-to="<?php echo esc_attr( (string) $cherry_sports_trainer_count ); ?>"><?php echo esc_html( (string) $cherry_sports_trainer_count ); ?></span>
				<span class="live-stat__label">Uzman Antrenör</span>
			</div>
			<div class="live-stat">
				<span class="live-stat__value" data-count-to="<?php echo esc_attr( (string) $cherry_sports_hall_count ); ?>"><?php echo esc_html( (string) $cherry_sports_hall_count ); ?></span>
				<span class="live-stat__label">Modern Salon</span>
			</div>
			<div class="live-stat live-stat--online">
				<span class="live-stat__live-row">
					<span class="live-dot" aria-hidden="true"></span>
					<span class="live-stat__value" data-count-to="47">47</span>
				</span>
				<span class="live-stat__label">Anlık Salondaki Üye</span>
			</div>
		</div>

		<div class="occupancy-wrap glass reveal" data-live-occupancy aria-labelledby="occupancy-title">
			<div class="occupancy-head">
				<div class="cluster">
					<span class="live-dot" aria-hidden="true"></span>
					<h2 class="occupancy-title" id="occupancy-title">Canlı Salon Yoğunluğu</h2>
				</div>
				<span class="pill pill--cream" data-occ-updated>Gerçek zamanlı güncelleniyor</span>
			</div>

			<div class="occupancy-grid">
				<?php foreach ( $cherry_sports_occ_zones as $cherry_sports_zkey => $cherry_sports_zinfo ) : ?>
					<?php
					$cherry_sports_zval = max( 0, min( 100, (int) $cherry_sports_zinfo[1] ) );
					$cherry_sports_zst  = $cherry_sports_zval >= 75 ? 'Yoğun' : ( $cherry_sports_zval >= 45 ? 'Orta Yoğunluk' : 'Sakin' );
					$cherry_sports_zcls = $cherry_sports_zval >= 75 ? 'is-busy' : ( $cherry_sports_zval >= 45 ? 'is-mid' : 'is-calm' );
					?>
					<article class="occ-card <?php echo esc_attr( $cherry_sports_zcls ); ?>" data-occ-zone="<?php echo esc_attr( $cherry_sports_zkey ); ?>">
						<div class="occ-card__top">
							<span class="occ-card__title"><?php echo esc_html( $cherry_sports_zinfo[0] ); ?></span>
							<span class="occ-badge" data-occ-status><?php echo esc_html( $cherry_sports_zst ); ?></span>
						</div>
						<div class="occ-card__row">
							<strong class="occ-card__pct" data-occ-pct>%<?php echo esc_html( (string) $cherry_sports_zval ); ?></strong>
							<span class="occ-card__sub">Anlık doluluk</span>
						</div>
						<div class="occ-bar" aria-hidden="true"><span class="occ-bar__fill" data-occ-bar style="transform:scaleX(<?php echo esc_attr( number_format( $cherry_sports_zval / 100, 2, '.', '' ) ); ?>)"></span></div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 3. TESİS OLANAKLARI -->
	<section class="shell section" aria-labelledby="amenities-title">
		<header class="section-head reveal">
			<div class="section-head__copy">
				<span class="eyebrow">
					<?php echo cherry_sports_icon( 'shield', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					Tesis Olanakları
				</span>
				<h2 class="section-title" id="amenities-title">Antrenman öncesi ve sonrası eksiksiz konfor</h2>
				<p class="section-lead">Spor deneyiminizi kolaylaştıran hijyenik, ferah ve özenle düşünülmüş alanlarımız her ziyaretinizde hizmetinizde.</p>
			</div>
		</header>

		<div class="amenity-grid">
			<?php foreach ( $cherry_sports_amenities as $cherry_sports_i => $cherry_sports_am ) : ?>
				<article class="amenity-card amenity-card--photo glass reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( $cherry_sports_i * 70 ) ); ?>ms">
					<div class="amenity-card__media">
						<img
							src="<?php echo esc_url( $cherry_sports_am['image'] ); ?>"
							alt="<?php echo esc_attr( $cherry_sports_am['alt'] ); ?>"
							loading="lazy"
							decoding="async"
						>
						<span class="pill pill--cream amenity-card__badge"><?php echo esc_html( $cherry_sports_am['tag'] ); ?></span>
					</div>
					<div class="amenity-card__body">
						<div class="amenity-card__top">
							<span class="amenity-card__icon">
								<?php echo cherry_sports_icon( $cherry_sports_am['icon'], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
							<h3 class="amenity-card__title"><?php echo esc_html( $cherry_sports_am['title'] ); ?></h3>
						</div>
						<p class="amenity-card__desc"><?php echo esc_html( $cherry_sports_am['desc'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- 4. AKILLI PROGRAM DANIŞMANI (INTERACTIVE AI PROGRAM ADVISOR) -->
	<section class="shell section" id="ai-program-advisor" aria-labelledby="advisor-title">
		<div class="advisor glass reveal" data-program-advisor data-advisor-data="<?php echo esc_attr( (string) wp_json_encode( $cherry_sports_advisor_payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ); ?>">
			<header class="advisor__head">
				<span class="eyebrow">
					<?php echo cherry_sports_icon( 'sparkle', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					Akıllı Program Danışmanı
				</span>
				<h2 class="section-title" id="advisor-title">3 adımda sana en uygun programı ve antrenörü bul</h2>
				<p class="section-lead">Hedefini, deneyim seviyeni ve haftalık ayırabileceğin gün sayısını seç; senin için en doğru Cherry Sports planını anında önerelim.</p>

				<ol class="advisor-steps" role="list" aria-label="Danışman adımları">
					<li class="advisor-step is-active" data-advisor-indicator="1"><span>1</span><strong>Hedef</strong></li>
					<li class="advisor-step" data-advisor-indicator="2"><span>2</span><strong>Seviye</strong></li>
					<li class="advisor-step" data-advisor-indicator="3"><span>3</span><strong>Sıklık</strong></li>
				</ol>
			</header>

			<div class="advisor__body">
				<!-- Adım 1 -->
				<div class="advisor-panel is-active" data-advisor-step="1">
					<h3 class="advisor-panel__q">1. Birincil antrenman hedefin nedir?</h3>
					<div class="choice-grid">
						<button type="button" class="choice-card" data-advisor-choice="goal" data-value="yag-yakimi">
							<span class="choice-card__icon"><?php echo cherry_sports_icon( 'flame', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<strong>Kilo Verme &amp; Yağ Yakımı</strong>
							<small>Yüksek tempolu HIIT ve metabolik kondisyon</small>
						</button>
						<button type="button" class="choice-card" data-advisor-choice="goal" data-value="guc">
							<span class="choice-card__icon"><?php echo cherry_sports_icon( 'dumbbell', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<strong>Kas &amp; Güç Kazanımı</strong>
							<small>Kişiselleştirilmiş birebir fonksiyonel ağırlık</small>
						</button>
						<button type="button" class="choice-card" data-advisor-choice="goal" data-value="pilates">
							<span class="choice-card__icon"><?php echo cherry_sports_icon( 'sparkle', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<strong>Postür &amp; Reformer Pilates</strong>
							<small>Core güçlendirme, dik duruş ve sıkılaşma</small>
						</button>
						<button type="button" class="choice-card" data-advisor-choice="goal" data-value="mobilite">
							<span class="choice-card__icon"><?php echo cherry_sports_icon( 'star', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<strong>Esneklik &amp; Zihinsel Denge</strong>
							<small>Vinyasa, Yin yoga ve eklem mobilitesi</small>
						</button>
					</div>
				</div>

				<!-- Adım 2 -->
				<div class="advisor-panel" data-advisor-step="2" hidden>
					<h3 class="advisor-panel__q">2. Spor geçmişin ve deneyim seviyen nedir?</h3>
					<div class="choice-grid choice-grid--3">
						<button type="button" class="choice-card" data-advisor-choice="level" data-value="baslangic">
							<strong>Başlangıç</strong>
							<small>Düzenli spora yeni başlıyorum veya uzun ara verdim</small>
						</button>
						<button type="button" class="choice-card" data-advisor-choice="level" data-value="orta">
							<strong>Orta Seviye</strong>
							<small>Haftada birkaç gün aktifim, temeli biliyorum</small>
						</button>
						<button type="button" class="choice-card" data-advisor-choice="level" data-value="ileri">
							<strong>İleri Seviye</strong>
							<small>Performansımı ve gücümü üst seviyeye taşımak istiyorum</small>
						</button>
					</div>
					<div class="advisor__nav">
						<button type="button" class="btn btn--ghost btn--sm" data-advisor-back="1">Önceki Adım</button>
					</div>
				</div>

				<!-- Adım 3 -->
				<div class="advisor-panel" data-advisor-step="3" hidden>
					<h3 class="advisor-panel__q">3. Haftada kaç gün antrenman yapabilirsin?</h3>
					<div class="choice-grid choice-grid--3">
						<button type="button" class="choice-card" data-advisor-choice="days" data-value="2">
							<strong>Haftada 2 Gün</strong>
							<small>Yoğun tempoda sürdürülebilir ve verimli rutin</small>
						</button>
						<button type="button" class="choice-card" data-advisor-choice="days" data-value="3">
							<strong>Haftada 3 Gün</strong>
							<small>Dengeli güç, kardiyo ve toparlanma dengesi</small>
						</button>
						<button type="button" class="choice-card" data-advisor-choice="days" data-value="4">
							<strong>Haftada 4+ Gün</strong>
							<small>Hızlı dönüşüm ve yüksek disiplinli ilerleme</small>
						</button>
					</div>
					<div class="advisor__nav">
						<button type="button" class="btn btn--ghost btn--sm" data-advisor-back="2">Önceki Adım</button>
					</div>
				</div>

				<!-- Öneri Sonucu -->
				<div class="advisor-result" data-advisor-result hidden aria-live="polite">
					<div class="advisor-result__card">
						<span class="eyebrow">
							<?php echo cherry_sports_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							Senin İçin Önerilen Program
						</span>
						<h3 class="advisor-result__title" data-res-package></h3>
						<p class="advisor-result__summary" data-res-summary></p>
						<div class="advisor-result__meta">
							<div><span>Önerilen Antrenör</span><strong data-res-trainer></strong></div>
							<div><span>Paket Tutarı</span><strong data-res-price></strong></div>
							<div><span>Önerilen Tempo</span><strong data-res-schedule></strong></div>
						</div>
						<div class="cluster">
							<a class="btn btn--primary" href="<?php echo esc_url( cherry_sports_page_url( 'pt-egitmenler' ) ); ?>" data-res-book-link>
								<?php echo cherry_sports_icon( 'calendar', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span>Bu Programla Randevu Al</span>
							</a>
							<a class="btn btn--ghost" href="<?php echo esc_url( cherry_sports_page_url( 'antrenorler' ) ); ?>" data-res-trainer-link>Antrenör Profilini İncele</a>
							<button type="button" class="btn btn--cream btn--sm" data-advisor-restart>
								<?php echo cherry_sports_icon( 'refresh', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span>Yeniden Hesapla</span>
							</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 4B. GÜNLÜK KALORİ, VKİ & SU İHTİYACI HESAPLAYICI -->
	<?php if ( $cherry_sports_feat_calc ) : ?>
	<section class="shell section" id="kalori-vki-hesaplayici" aria-labelledby="calc-title">
		<div class="calc-shell glass reveal" data-fitness-calc data-pt-url="<?php echo esc_url( cherry_sports_page_url( 'pt-egitmenler' ) ); ?>">
			<div class="calc-left">
				<span class="eyebrow">
					<?php echo cherry_sports_icon( 'activity', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					Akıllı Sağlık Analizi
				</span>
				<h2 class="section-title" id="calc-title">Günlük Kalori, VKİ &amp; Su İhtiyacı Hesaplayıcı</h2>
				<p class="section-lead">Mifflin-St Jeor bilimsel formülü ile Vücut Kitle İndeksini (VKİ), günlük kalori hedefini ve ideal su tüketimini anında hesapla.</p>

				<form class="form calc-form" data-calc-form novalidate>
					<div class="field">
						<span class="field__label">Cinsiyet</span>
						<div class="segmented" role="group" aria-label="Cinsiyet seçimi">
							<button type="button" class="segmented__btn is-active" data-calc-gender="kadin" aria-pressed="true">Kadın</button>
							<button type="button" class="segmented__btn" data-calc-gender="erkek" aria-pressed="false">Erkek</button>
						</div>
					</div>

					<div class="calc-inputs-3">
						<div class="field">
							<label class="field__label" for="calc-age">Yaş</label>
							<input class="input" type="number" id="calc-age" name="age" min="14" max="90" value="27" required>
						</div>
						<div class="field">
							<label class="field__label" for="calc-height">Boy (cm)</label>
							<input class="input" type="number" id="calc-height" name="height" min="120" max="230" value="168" required>
						</div>
						<div class="field">
							<label class="field__label" for="calc-weight">Kilo (kg)</label>
							<input class="input" type="number" id="calc-weight" name="weight" min="35" max="220" step="0.5" value="62" required>
						</div>
					</div>

					<div class="field-row">
						<div class="field">
							<label class="field__label" for="calc-activity">Aktivite Düzeyi</label>
							<select class="input" id="calc-activity" name="activity">
								<option value="1.2">Hareketsiz (Masa başı)</option>
								<option value="1.375">Hafif (Haftada 1–2 gün)</option>
								<option value="1.55" selected>Orta (Haftada 3–4 gün)</option>
								<option value="1.725">Yoğun (Haftada 5+ gün)</option>
							</select>
						</div>
						<div class="field">
							<label class="field__label" for="calc-goal">Hedef</label>
							<select class="input" id="calc-goal" name="goal">
								<option value="kilo-ver">Kilo Ver (Yağ Yakımı)</option>
								<option value="koru" selected>Formu Koru</option>
								<option value="kas-kazan">Kas Kazan (Güç)</option>
							</select>
						</div>
					</div>
				</form>
			</div>

			<div class="calc-results" aria-live="polite">
				<div class="calc-bmi-card">
					<div class="calc-bmi-card__top">
						<span>Vücut Kitle İndeksi (VKİ)</span>
						<span class="pill pill--cream" data-calc-bmi-cat>Normal</span>
					</div>
					<strong class="calc-bmi-card__val" data-calc-bmi-val>22.0</strong>
					<div class="calc-bmi-bar" aria-hidden="true">
						<span class="calc-bmi-bar__fill" data-calc-bmi-bar style="transform:scaleX(0.38)"></span>
					</div>
					<div class="calc-bmi-scale" aria-hidden="true">
						<span>Zayıf</span>
						<span>Normal</span>
						<span>Fazla</span>
						<span>Yüksek</span>
					</div>
				</div>

				<div class="calc-metrics">
					<div class="calc-metric">
						<span class="calc-metric__icon"><?php echo cherry_sports_icon( 'flame', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="calc-metric__label">Günlük Kalori Hedefi</span>
						<strong class="calc-metric__val" data-calc-calories>2.080 kcal</strong>
					</div>
					<div class="calc-metric">
						<span class="calc-metric__icon"><?php echo cherry_sports_icon( 'droplet', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="calc-metric__label">Günlük Su İhtiyacı</span>
						<strong class="calc-metric__val" data-calc-water>2.6 Litre</strong>
					</div>
				</div>

				<div class="calc-rec">
					<span class="calc-rec__tag">Önerilen Cherry Sports Programı</span>
					<p class="calc-rec__text" data-calc-rec-text>Formunu korumak ve postürünü güçlendirmek için Reformer Pilates + Fonksiyonel PT kombinasyonu ideal.</p>
					<a class="btn btn--primary btn--block" href="<?php echo esc_url( cherry_sports_page_url( 'pt-egitmenler' ) ); ?>" data-calc-cta>
						<span>Sana Uygun PT Paketini Gör</span>
						<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 4C. İNTERAKTİF KAS & ANTRENMAN REHBERİ -->
	<?php if ( $cherry_sports_feat_muscle ) : ?>
	<section class="shell section" id="kas-antrenman-rehberi" aria-labelledby="muscle-title">
		<header class="section-head reveal">
			<div class="section-head__copy">
				<span class="eyebrow">
					<?php echo cherry_sports_icon( 'dumbbell', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					Anatomik Antrenman Rehberi
				</span>
				<h2 class="section-title" id="muscle-title">İnteraktif Kas &amp; Antrenman Rehberi</h2>
				<p class="section-lead">Geliştirmek istediğin kas grubuna tıkla; önerilen egzersizleri, Cherry Sports'taki çalışma katını ve uzman antrenörünü anında gör.</p>
			</div>
		</header>

		<div class="muscle-shell glass reveal" data-muscle-explorer data-pt-url="<?php echo esc_url( cherry_sports_page_url( 'pt-egitmenler' ) ); ?>">
			<div class="muscle-visual">
				<div class="segmented" role="group" aria-label="Anatomik görünüm seçimi">
					<button type="button" class="segmented__btn is-active" data-body-side="front" aria-pressed="true">Ön Görünüm</button>
					<button type="button" class="segmented__btn" data-body-side="back" aria-pressed="false">Arka Görünüm</button>
				</div>

				<div class="body-stage">
					<!-- ÖN ANATOMİK SİLÜET -->
					<svg class="body-svg" data-body-svg="front" viewBox="0 0 240 420" role="img" aria-label="İnteraktif ön kas haritası">
						<g class="body-base" fill="rgba(43,10,16,0.12)" stroke="rgba(43,10,16,0.28)" stroke-width="2">
							<circle cx="120" cy="34" r="22"/>
							<rect x="109" y="56" width="22" height="14" rx="6"/>
							<path d="M74 78 C74 68 166 68 166 78 L178 196 L160 198 L153 122 L151 224 L89 224 L87 122 L80 198 L62 196 Z"/>
							<path d="M90 226 L116 226 L114 398 L94 398 Z"/>
							<path d="M124 226 L150 226 L146 398 L126 398 Z"/>
						</g>
						<!-- Omuzlar -->
						<g class="muscle-zone" role="button" tabindex="0" data-muscle="omuz" aria-label="Omuzlar">
							<ellipse cx="77" cy="88" rx="15" ry="18"/>
							<ellipse cx="163" cy="88" rx="15" ry="18"/>
						</g>
						<!-- Göğüs -->
						<g class="muscle-zone is-active" role="button" tabindex="0" data-muscle="gogus" aria-label="Göğüs">
							<path d="M89 80 Q104 75 118 82 L118 118 Q101 124 88 112 Z"/>
							<path d="M151 80 Q136 75 122 82 L122 118 Q139 124 152 112 Z"/>
						</g>
						<!-- Biceps -->
						<g class="muscle-zone" role="button" tabindex="0" data-muscle="biceps" aria-label="Biceps (Ön Kol)">
							<rect x="64" y="109" width="16" height="44" rx="8"/>
							<rect x="160" y="109" width="16" height="44" rx="8"/>
						</g>
						<!-- Karın (Core) -->
						<g class="muscle-zone" role="button" tabindex="0" data-muscle="karin" aria-label="Karın (Core)">
							<rect x="97" y="126" width="46" height="74" rx="14"/>
						</g>
						<!-- Ön Bacak (Quadriceps) -->
						<g class="muscle-zone" role="button" tabindex="0" data-muscle="on_bacak" aria-label="Ön Bacak (Quadriceps)">
							<rect x="91" y="232" width="24" height="84" rx="11"/>
							<rect x="125" y="232" width="24" height="84" rx="11"/>
						</g>
					</svg>

					<!-- ARKA ANATOMİK SİLÜET -->
					<svg class="body-svg" data-body-svg="back" viewBox="0 0 240 420" role="img" aria-label="İnteraktif arka kas haritası" hidden>
						<g class="body-base" fill="rgba(43,10,16,0.12)" stroke="rgba(43,10,16,0.28)" stroke-width="2">
							<circle cx="120" cy="34" r="22"/>
							<rect x="109" y="56" width="22" height="14" rx="6"/>
							<path d="M74 78 C74 68 166 68 166 78 L178 196 L160 198 L153 122 L151 224 L89 224 L87 122 L80 198 L62 196 Z"/>
							<path d="M90 226 L116 226 L114 398 L94 398 Z"/>
							<path d="M124 226 L150 226 L146 398 L126 398 Z"/>
						</g>
						<!-- Sırt & Kanat -->
						<g class="muscle-zone" role="button" tabindex="0" data-muscle="sirt" aria-label="Sırt ve Kanat">
							<path d="M84 78 L156 78 L146 150 L94 150 Z"/>
						</g>
						<!-- Triceps -->
						<g class="muscle-zone" role="button" tabindex="0" data-muscle="triceps" aria-label="Triceps (Arka Kol)">
							<rect x="64" y="106" width="16" height="48" rx="8"/>
							<rect x="160" y="106" width="16" height="48" rx="8"/>
						</g>
						<!-- Bel -->
						<g class="muscle-zone" role="button" tabindex="0" data-muscle="bel" aria-label="Bel">
							<rect x="97" y="156" width="46" height="36" rx="10"/>
						</g>
						<!-- Kalça (Glutes) -->
						<g class="muscle-zone" role="button" tabindex="0" data-muscle="kalca" aria-label="Kalça (Glutes)">
							<ellipse cx="105" cy="214" rx="16" ry="20"/>
							<ellipse cx="135" cy="214" rx="16" ry="20"/>
						</g>
						<!-- Arka Bacak (Hamstring) -->
						<g class="muscle-zone" role="button" tabindex="0" data-muscle="arka_bacak" aria-label="Arka Bacak (Hamstring)">
							<rect x="92" y="242" width="23" height="76" rx="10"/>
							<rect x="125" y="242" width="23" height="76" rx="10"/>
						</g>
					</svg>
				</div>

				<div class="muscle-pills" data-muscle-pills aria-label="Hızlı kas seçimi"></div>
			</div>

			<div class="muscle-inspector" aria-live="polite">
				<div class="cluster">
					<span class="pill pill--cherry" data-m-difficulty>Orta Seviye</span>
					<span class="pill pill--cream" data-m-location>3. Kat Fitness &amp; Gym</span>
				</div>
				<h3 class="muscle-inspector__title" data-m-title>Göğüs (Pektoralis)</h3>
				<p class="muscle-inspector__desc" data-m-desc>Üst vücut itiş gücü, postür dengesi ve gövde stabilitesi için temel kas grubu.</p>

				<div class="muscle-exercises">
					<h4>Önerilen 3 Egzersiz</h4>
					<ul class="exercise-list" role="list" data-m-exercises></ul>
				</div>

				<div class="muscle-trainer-box">
					<div>
						<span>Önerilen Branş Antrenörü</span>
						<strong data-m-trainer>Burak Demir — Fonksiyonel Antrenman &amp; PT</strong>
					</div>
					<span class="pill pill--soft" data-m-focus>Güç &amp; Hipertrofi</span>
				</div>

				<a class="btn btn--primary cherry-magnetic btn--block" href="<?php echo esc_url( cherry_sports_page_url( 'pt-egitmenler' ) ); ?>" data-m-cta>
					<span>Bu Bölge İçin PT Randevusu Al</span>
					<?php echo cherry_sports_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 4D. KİRAZ KAFE — KENDİ SMOOTHIE'Nİ TASARLA -->
	<?php if ( $cherry_sports_feat_smoothie ) : ?>
	<section class="shell section" id="kiraz-kafe-smoothie" aria-labelledby="smoothie-title">
		<header class="section-head reveal">
			<div class="section-head__copy">
				<span class="eyebrow">
					<?php echo cherry_sports_icon( 'coffee', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					3. Kat Cherry Kafe &amp; Protein Bar
				</span>
				<h2 class="section-title" id="smoothie-title">Kiraz Kafe — Kendi Smoothie'ni Tasarla</h2>
				<p class="section-lead">Bazını, proteinini ve doğal ekstralarını seç; anlık kalori ve makro değerlerini gör, antrenman çıkışında barda hazır olsun.</p>
			</div>
		</header>

		<div class="smoothie-shell glass reveal" data-smoothie-builder>
			<div class="smoothie-controls">
				<div class="smoothie-group">
					<h3 class="smoothie-group__title">1. Baz (Taban) Seç</h3>
					<div class="smoothie-pills" role="group" aria-label="Smoothie taban seçimi">
						<button type="button" class="sm-pill is-active" data-sm-base="kiraz" aria-pressed="true">
							<span class="sm-swatch" style="background:#EA3323" aria-hidden="true"></span>
							<span>Taze Kiraz Suyu</span>
						</button>
						<button type="button" class="sm-pill" data-sm-base="badem" aria-pressed="false">
							<span class="sm-swatch" style="background:#E8DCC4" aria-hidden="true"></span>
							<span>Badem Sütü</span>
						</button>
						<button type="button" class="sm-pill" data-sm-base="yaban" aria-pressed="false">
							<span class="sm-swatch" style="background:#FFB7C5" aria-hidden="true"></span>
							<span>Yaban Mersini &amp; Yoğurt</span>
						</button>
					</div>
				</div>

				<div class="smoothie-group">
					<h3 class="smoothie-group__title">2. Protein (1 Ölçek)</h3>
					<div class="smoothie-pills" role="group" aria-label="Protein seçimi">
						<button type="button" class="sm-pill is-active" data-sm-protein="whey" aria-pressed="true">Vanilya Whey (+25g)</button>
						<button type="button" class="sm-pill" data-sm-protein="vegan" aria-pressed="false">Vegan Bezelye (+22g)</button>
						<button type="button" class="sm-pill" data-sm-protein="kolajen" aria-pressed="false">Kolajen Peptit (+18g)</button>
					</div>
				</div>

				<div class="smoothie-group">
					<h3 class="smoothie-group__title">3. Ekstralar (Çoklu Seçim)</h3>
					<div class="smoothie-pills" role="group" aria-label="Ekstra malzeme seçimi">
						<button type="button" class="sm-pill is-active" data-sm-extra="chia" aria-pressed="true">Chia Tohumu</button>
						<button type="button" class="sm-pill" data-sm-extra="yulaf" aria-pressed="false">Yulaf Ezmesi</button>
						<button type="button" class="sm-pill" data-sm-extra="fistik" aria-pressed="false">Fıstık Ezmesi</button>
						<button type="button" class="sm-pill is-active" data-sm-extra="muz" aria-pressed="true">Taze Muz</button>
						<button type="button" class="sm-pill" data-sm-extra="kakao" aria-pressed="false">Bitter Kakao</button>
					</div>
				</div>

				<div class="form-feedback" data-smoothie-feedback aria-live="polite"></div>

				<button type="button" class="btn btn--primary cherry-magnetic btn--block" data-smoothie-order>
					<?php echo cherry_sports_icon( 'coffee', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>Antrenman Sonrası İçin Hazırla</span>
				</button>
			</div>

			<div class="smoothie-preview">
				<div class="smoothie-cup-stage">
					<svg class="smoothie-svg" viewBox="0 0 220 300" role="img" aria-label="Tasarlanan Kiraz Kafe smoothie bardağı">
						<defs>
							<clipPath id="cherry-cup-clip">
								<path d="M54 88 L166 88 L150 264 Q148 274 138 274 L82 274 Q72 274 70 264 Z"/>
							</clipPath>
						</defs>
						<!-- Pipet -->
						<path d="M132 18 L120 96" stroke="#EA3323" stroke-width="10" stroke-linecap="round"/>
						<path d="M132 18 L120 96" stroke="#FFF5F7" stroke-width="3" stroke-dasharray="6 8" stroke-linecap="round"/>
						<!-- Bardak içi sıvı katmanları -->
						<g clip-path="url(#cherry-cup-clip)">
							<rect class="sm-layer" id="sm-layer-base" x="45" y="160" width="130" height="120" fill="#EA3323"/>
							<rect class="sm-layer" id="sm-layer-protein" x="45" y="122" width="130" height="46" fill="#F6EFE2"/>
							<rect class="sm-layer" id="sm-layer-extra" x="45" y="96" width="130" height="32" fill="#FFB7C5"/>
						</g>
						<!-- Cam bardak dış hat & parlaklık -->
						<path d="M50 84 L170 84 L152 266 Q150 278 138 278 L82 278 Q70 278 68 266 Z" fill="rgba(255,255,255,0.18)" stroke="rgba(43,10,16,0.28)" stroke-width="3"/>
						<ellipse cx="110" cy="84" rx="60" ry="10" fill="rgba(255,245,247,0.72)" stroke="rgba(43,10,16,0.22)" stroke-width="2"/>
						<path d="M68 106 L78 256" stroke="rgba(255,255,255,0.65)" stroke-width="5" stroke-linecap="round"/>
						<!-- Kenarda parlak kiraz süsü -->
						<path d="M164 62 Q170 42 182 34" stroke="#5C242E" stroke-width="2.5" fill="none" stroke-linecap="round"/>
						<circle cx="164" cy="74" r="13" fill="#EA3323" stroke="#FFF5F7" stroke-width="2"/>
						<ellipse cx="159" cy="69" rx="4" ry="2.2" transform="rotate(-30 159 69)" fill="#FFFFFF" fill-opacity="0.8"/>
					</svg>
				</div>

				<div class="smoothie-macros" aria-live="polite">
					<div class="macro-box"><span>Kalori</span><strong data-sm-kcal>345 kcal</strong></div>
					<div class="macro-box"><span>Protein</span><strong data-sm-prot>31 g</strong></div>
					<div class="macro-box"><span>Karbonhidrat</span><strong data-sm-carb>42 g</strong></div>
					<div class="macro-box macro-box--price"><span>Fiyat</span><strong data-sm-price>₺185</strong></div>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 5. İNTERAKTİF 2D -> 3D TESİS HARİTASI (THREE.JS) -->
	<?php if ( $cherry_sports_feat_3d_map ) : ?>
	<?php
	$cherry_sports_map_halls = array();
	$cherry_sports_default_hall_id = ! empty( $cherry_sports_halls ) ? (int) $cherry_sports_halls[0]->ID : 0;
	foreach ( $cherry_sports_halls as $cherry_sports_h ) {
		$cherry_sports_h_info = array(
			'id'       => (int) $cherry_sports_h->ID,
			'title'    => get_the_title( $cherry_sports_h ),
			'url'      => get_permalink( $cherry_sports_h ),
			'rate'     => cherry_sports_format_tl( (float) get_post_meta( $cherry_sports_h->ID, '_salon_saatlik_ucret', true ) ) . ' / Saat',
			'capacity' => (int) get_post_meta( $cherry_sports_h->ID, '_salon_kapasite', true ) . ' Kişi',
		);
		if ( false !== strpos( $cherry_sports_h->post_name, 'reformer' ) ) {
			$cherry_sports_map_halls['reformer'] = $cherry_sports_h_info;
		} elseif ( false !== strpos( $cherry_sports_h->post_name, 'fitness' ) ) {
			$cherry_sports_map_halls['fitness'] = $cherry_sports_h_info;
		} elseif ( false !== strpos( $cherry_sports_h->post_name, 'yoga' ) ) {
			$cherry_sports_map_halls['yoga'] = $cherry_sports_h_info;
		} elseif ( false !== strpos( $cherry_sports_h->post_name, 'hiit' ) ) {
			$cherry_sports_map_halls['hiit'] = $cherry_sports_h_info;
		}
	}

	$cherry_sports_map_trainers = array();
	foreach ( $cherry_sports_trainers as $cherry_sports_tr ) {
		$cherry_sports_map_trainers[ $cherry_sports_tr->post_name ] = array(
			'id'   => (int) $cherry_sports_tr->ID,
			'name' => get_the_title( $cherry_sports_tr ),
			'spec' => (string) get_post_meta( $cherry_sports_tr->ID, '_egitmen_uzmanlik', true ),
			'exp'  => (int) get_post_meta( $cherry_sports_tr->ID, '_egitmen_deneyim', true ),
			'url'  => get_permalink( $cherry_sports_tr ),
		);
	}

	$cherry_sports_map_config = array(
		'defaultHallId' => $cherry_sports_default_hall_id,
		'urls'          => array(
			'salonlar'   => cherry_sports_page_url( 'salon-ve-kiralama' ),
			'pt'         => cherry_sports_page_url( 'pt-egitmenler' ),
			'uyelik'     => cherry_sports_page_url( 'uyelik-planlari' ),
			'antrenorler' => cherry_sports_page_url( 'antrenorler' ),
		),
		'halls'         => $cherry_sports_map_halls,
		'trainers'      => $cherry_sports_map_trainers,
	);

	$cherry_sports_map_user  = is_user_logged_in() ? wp_get_current_user() : null;
	$cherry_sports_mu_name   = $cherry_sports_map_user ? $cherry_sports_map_user->display_name : '';
	$cherry_sports_mu_email  = $cherry_sports_map_user ? $cherry_sports_map_user->user_email : '';
	$cherry_sports_mu_phone  = $cherry_sports_map_user ? (string) get_user_meta( $cherry_sports_map_user->ID, 'cherry_phone', true ) : '';
	$cherry_sports_map_slots = array(
		array( 'value' => '08:00', 'label' => '08:00 - 09:00' ),
		array( 'value' => '09:00', 'label' => '09:00 - 10:00' ),
		array( 'value' => '10:00', 'label' => '10:00 - 11:00' ),
		array( 'value' => '14:00', 'label' => '14:00 - 15:00' ),
		array( 'value' => '16:00', 'label' => '16:00 - 17:00' ),
		array( 'value' => '18:00', 'label' => '18:00 - 19:00' ),
		array( 'value' => '19:00', 'label' => '19:00 - 20:00' ),
		array( 'value' => '20:00', 'label' => '20:00 - 21:00' ),
	);
	?>
	<section class="shell section" id="cherry-map-3d-section" aria-labelledby="map-3d-title">
		<header class="section-head reveal">
			<div class="section-head__copy">
				<div class="cluster">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'cube', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						2D MİMARİ PLANDAN 3D KAMPÜSE
					</span>
					<span class="pill pill--soft">Canlı Rezervasyon Entegreli</span>
				</div>
				<h2 class="section-title" id="map-3d-title">İnteraktif 3D Tesis Haritası</h2>
				<p class="section-lead">Kuş bakışı 2D kampüs planından dilediğiniz alana tıklayarak 3D yakından inceleyin, katlar arasında geçiş yapın ve anında rezervasyon oluşturun.</p>
			</div>
			<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( cherry_sports_page_url( 'salon-ve-kiralama' ) ); ?>">
				<span>Tüm Salonları İncele</span>
				<?php echo cherry_sports_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</header>

		<div class="map-3d-controls reveal" role="toolbar" aria-label="3D Tesis haritası kontrolleri">
			<button type="button" class="filter-pill is-active" data-map-view="overview" aria-pressed="true">2D Genel Bakış (Sıfırla)</button>
			<button type="button" class="filter-pill" data-map-view="outdoor" aria-pressed="false">Açık Alan</button>
			<button type="button" class="filter-pill" data-map-view="floor1" aria-pressed="false">1. Kat (Kapalı Sahalar &amp; Havuz)</button>
			<button type="button" class="filter-pill" data-map-view="floor2" aria-pressed="false">2. Kat (Stüdyolar &amp; Tesis)</button>
			<button type="button" class="filter-pill" data-map-view="floor3" aria-pressed="false">3. Kat (Fitness &amp; Kulüp)</button>
			<button type="button" class="filter-pill filter-pill--mode" data-map-lighting aria-pressed="false">
				<span class="mode-dot" aria-hidden="true"></span>
				<span data-map-lighting-label>Gündüz / Gece Modu</span>
			</button>
		</div>

		<div class="map-3d-wrap glass" data-map-wrap>
			<div class="map-3d-canvas" id="cherry-map-3d-canvas" data-three-scene="facility-map" data-map-config="<?php echo esc_attr( (string) wp_json_encode( $cherry_sports_map_config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ); ?>" aria-label="İnteraktif 2D-3D Cherry Sports Kampüs Haritası">
				<div class="map-3d-fallback">
					<span class="map-3d-badge">
						<?php echo cherry_sports_icon( 'layers', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>Açık Kampüs &amp; 3 Katlı Ana Bina · Cherry Sports</span>
					</span>
					<div class="map-zones">
						<div class="map-zone"><strong>Açık Alan</strong><span>Futbol, Tenis, Voleybol, Havuz &amp; Otopark</span></div>
						<div class="map-zone"><strong>1. Kat</strong><span>2× Basketbol, Futbol, Voleybol, Tenis &amp; Havuz</span></div>
						<div class="map-zone"><strong>2. Kat</strong><span>Kiraz Reformer, Yoga/HIIT &amp; Soyunma</span></div>
						<div class="map-zone"><strong>3. Kat</strong><span>Fitness &amp; Gym, Masa Tenisi, Kafe &amp; Yönetim</span></div>
					</div>
				</div>

				<div class="map-labels-layer" data-map-labels aria-label="Kampüs bölgeleri"></div>

				<!-- CANLI BÖLGE DETAY VE REZERVASYON ÇEKMECESİ -->
				<aside class="map-drawer" data-map-drawer aria-hidden="true" aria-labelledby="map-drawer-title">
					<div class="map-drawer__top">
						<span class="map-drawer__cat" data-drawer-category>Açık Alan Kampüsü</span>
						<button type="button" class="map-drawer__close" data-drawer-close aria-label="Detay panelini kapat">
							<?php echo cherry_sports_icon( 'close', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					</div>

					<h3 class="map-drawer__title" id="map-drawer-title" data-drawer-title>Cherry Sports Kampüsü</h3>

					<button type="button" class="map-drawer__inspect" data-drawer-inspect aria-pressed="false">
						<?php echo cherry_sports_icon( 'layers', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span data-drawer-inspect-label>3D Modeli Ayrı İncele</span>
					</button>

					<div class="map-drawer__kpi">
						<div class="map-drawer__kpi-card">
							<span>SAATLİK ÜCRET</span>
							<strong data-drawer-price>1.500 ₺ / Saat</strong>
						</div>
						<div class="map-drawer__kpi-card">
							<span>KAPASİTE</span>
							<strong data-drawer-capacity>10 Kişi</strong>
						</div>
					</div>

					<div class="map-drawer__block">
						<span class="map-drawer__label">GÖREVLİ BRANŞ ANTRENÖRLERİ</span>
						<div class="map-drawer__trainer">
							<div class="map-drawer__trainer-info">
								<strong data-drawer-trainer-name>Selin Kaya</strong>
								<span data-drawer-trainer-spec>Pilates &amp; Reformer (9 Yıl)</span>
							</div>
							<a class="map-drawer__profile-btn" href="<?php echo esc_url( cherry_sports_page_url( 'antrenorler' ) ); ?>" data-drawer-trainer-url>Profili Gör</a>
						</div>
					</div>

					<form class="map-drawer__form" data-cherry-form data-booking-form data-drawer-form>
						<input type="hidden" name="booking_type" value="salon_kiralama" data-drawer-booking-type>
						<input type="hidden" name="target_id" value="<?php echo esc_attr( (string) $cherry_sports_default_hall_id ); ?>" data-drawer-target-id>
						<input type="hidden" name="trainer_id" value="0" data-drawer-trainer-id>
						<input type="hidden" name="booking_time" value="" data-drawer-time-input>
						<input type="hidden" name="notes" value="" data-drawer-notes-input>

						<div class="map-drawer__block">
							<label class="map-drawer__label" for="map-drawer-date">Rezervasyon Tarihi Seçin</label>
							<input class="map-drawer__input" type="date" id="map-drawer-date" name="booking_date" required min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( wp_date( 'Y-m-d', time() + DAY_IN_SECONDS ) ); ?>">
						</div>

						<div class="map-drawer__block">
							<span class="map-drawer__label">Canlı Saat Dilimleri (08:00 - 22:00)</span>
							<div class="map-drawer__slots" role="group" aria-label="Canlı saat dilimleri" data-drawer-slots>
								<?php foreach ( $cherry_sports_map_slots as $cherry_sports_ms ) : ?>
									<button type="button" class="map-slot-card" data-drawer-slot="<?php echo esc_attr( $cherry_sports_ms['value'] ); ?>" aria-pressed="false">
										<strong><?php echo esc_html( $cherry_sports_ms['label'] ); ?></strong>
										<span>Müsait</span>
									</button>
								<?php endforeach; ?>
							</div>
						</div>

						<div class="map-drawer__quick-fields" data-drawer-quick-fields hidden>
							<div class="map-drawer__block">
								<label class="map-drawer__label" for="map-q-name">Ad Soyad *</label>
								<input class="map-drawer__input" type="text" id="map-q-name" name="customer_name" required placeholder="Adınız Soyadınız" value="<?php echo esc_attr( $cherry_sports_mu_name ); ?>">
							</div>
							<div class="map-drawer__block">
								<label class="map-drawer__label" for="map-q-email">E-posta *</label>
								<input class="map-drawer__input" type="email" id="map-q-email" name="customer_email" required placeholder="ornek@eposta.com" value="<?php echo esc_attr( $cherry_sports_mu_email ); ?>">
							</div>
							<div class="map-drawer__block">
								<label class="map-drawer__label" for="map-q-phone">Telefon *</label>
								<input class="map-drawer__input" type="tel" id="map-q-phone" name="customer_phone" required pattern="[0-9\s\(\)+\-]{10,20}" placeholder="0532 123 45 67" value="<?php echo esc_attr( $cherry_sports_mu_phone ); ?>">
							</div>

							<div class="form-feedback" data-form-feedback aria-live="polite"></div>

							<button type="submit" class="btn btn--primary btn--block" data-submit-btn>
								<span>Hemen Rezervasyon Yap</span>
								<?php echo cherry_sports_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</div>
					</form>
				</aside>

				<div class="map-hint-bar" aria-hidden="true">
					<span>Sürükle: Döndür • Tekerlek: Yakınlaştır • Tıkla: Seç</span>
					<span class="map-hint-legend"><i class="legend-dot legend-dot--outdoor"></i>Açık Alan</span>
					<span class="map-hint-legend"><i class="legend-dot legend-dot--active"></i>Seçili / Hover</span>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 6. ÖNE ÇIKAN ANTRENÖRLER -->
	<?php if ( $cherry_sports_trainers ) : ?>
		<section class="shell section" aria-labelledby="home-trainers-title">
			<header class="section-head reveal">
				<div class="section-head__copy">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'award', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						Uzman Kadromuz
					</span>
					<h2 class="section-title" id="home-trainers-title">Öne Çıkan Antrenörler</h2>
					<p class="section-lead">Uluslararası sertifikalı eğitmenlerimizle güvenli, ölçülebilir ve keyifli antrenman deneyimi.</p>
				</div>
				<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( cherry_sports_page_url( 'antrenorler' ) ); ?>">
					<span>Tüm Antrenörler</span>
					<?php echo cherry_sports_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</header>

			<div class="trainer-grid">
				<?php
				foreach ( $cherry_sports_trainers as $cherry_sports_i => $cherry_sports_trainer ) {
					get_template_part(
						'template-parts/trainer-card',
						null,
						array(
							'post_id' => (int) $cherry_sports_trainer->ID,
							'index'   => $cherry_sports_i,
						)
					);
				}
				?>
			</div>
		</section>
	<?php endif; ?>

	<!-- 7. ÖNE ÇIKAN SALONLAR -->
	<?php if ( $cherry_sports_halls ) : ?>
		<section class="shell section" aria-labelledby="home-halls-title">
			<header class="section-head reveal">
				<div class="section-head__copy">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'building', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						Salonlar &amp; Stüdyolar
					</span>
					<h2 class="section-title" id="home-halls-title">Modern Salonlarımız ve Saatlik Kiralama</h2>
					<p class="section-lead">Özel grup dersleri, atölyeler veya bireysel çalışmalar için donanımlı salonlarımızı saatlik kiralayın.</p>
				</div>
				<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( cherry_sports_page_url( 'salon-ve-kiralama' ) ); ?>">
					<span>Tüm Salonlar</span>
					<?php echo cherry_sports_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</header>

			<div class="hall-grid">
				<?php
				foreach ( $cherry_sports_halls as $cherry_sports_i => $cherry_sports_hall ) {
					get_template_part(
						'template-parts/hall-card',
						null,
						array(
							'post_id'       => (int) $cherry_sports_hall->ID,
							'index'         => $cherry_sports_i,
							'show_rent_btn' => false,
						)
					);
				}
				?>
			</div>
		</section>
	<?php endif; ?>

	<!-- 7B. KULÜP LİDERLİK TABLOSU (EN AKTİF ÜYELER) -->
	<?php
	$cherry_sports_leaderboard = function_exists( 'cherry_sports_get_leaderboard' ) ? cherry_sports_get_leaderboard( 5 ) : array();
	$cherry_sports_cur_uid     = get_current_user_id();
	?>
	<?php if ( ! empty( $cherry_sports_leaderboard ) ) : ?>
		<section class="shell section" id="liderlik-tablosu" aria-labelledby="leaderboard-title">
			<header class="section-head reveal">
				<div class="section-head__copy">
					<span class="eyebrow">
						<?php echo cherry_sports_icon( 'trophy', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						Canlı Aktivite Sıralaması
					</span>
					<h2 class="section-title" id="leaderboard-title">Kulüp Liderlik Tablosu</h2>
					<p class="section-lead">QR turnike girişleri, onaylı rezervasyonlar, Rakip Bul maçları ve Kiraz Kafe siparişleriyle zirvede yer alan en aktif 5 üyemiz.</p>
				</div>
				<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( cherry_sports_page_url( is_user_logged_in() ? 'uye-paneli' : 'kayit-ol' ) ); ?>">
					<span><?php echo is_user_logged_in() ? 'Sıralamamı Gör' : 'Üye Ol & Yarışa Katıl'; ?></span>
					<?php echo cherry_sports_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</header>

			<div class="leaderboard-card glass reveal">
				<div class="leaderboard-card__legend" aria-label="Puanlama kuralları">
					<span class="pill pill--cherry">QR Giriş: +10 Puan</span>
					<span class="pill pill--cream">Rezervasyon: +20 Puan</span>
					<span class="pill pill--soft">Maç Katılımı: +15 Puan</span>
					<span class="pill pill--cream">Kiraz Kafe: +5 Puan</span>
				</div>

				<ol class="leaderboard-list" role="list">
					<?php foreach ( $cherry_sports_leaderboard as $cherry_sports_lb ) : ?>
						<?php
						$cherry_sports_rank  = (int) $cherry_sports_lb['rank'];
						$cherry_sports_is_me = ( $cherry_sports_cur_uid > 0 && (int) $cherry_sports_lb['user_id'] === $cherry_sports_cur_uid );
						?>
						<li class="lb-row<?php echo $cherry_sports_rank <= 3 ? ' lb-row--top' : ''; ?><?php echo $cherry_sports_is_me ? ' is-current-user' : ''; ?>">
							<div class="lb-row__left">
								<span class="lb-rank lb-rank--<?php echo esc_attr( (string) min( 5, $cherry_sports_rank ) ); ?>" aria-label="<?php echo esc_attr( $cherry_sports_rank . '. sıra' ); ?>">
									<?php echo esc_html( '#' . $cherry_sports_rank ); ?>
								</span>
								<span class="lb-avatar" aria-hidden="true"><?php echo esc_html( (string) $cherry_sports_lb['initials'] ); ?></span>
								<div class="lb-member">
									<div class="lb-member__name-row">
										<strong><?php echo esc_html( (string) $cherry_sports_lb['display_name'] ); ?></strong>
										<?php if ( 1 === $cherry_sports_rank ) : ?>
											<span class="lb-crown-badge">Ayın Lideri</span>
										<?php endif; ?>
										<?php if ( $cherry_sports_is_me ) : ?>
											<span class="pill pill--cherry">Sen</span>
										<?php endif; ?>
									</div>
									<div class="lb-pills">
										<span><?php echo esc_html( (int) $cherry_sports_lb['checkins'] . ' Giriş' ); ?></span>
										<span><?php echo esc_html( (int) $cherry_sports_lb['bookings'] . ' Rezervasyon' ); ?></span>
										<span><?php echo esc_html( (int) $cherry_sports_lb['matches'] . ' Maç' ); ?></span>
										<?php if ( (int) $cherry_sports_lb['cafe_orders'] > 0 ) : ?>
											<span><?php echo esc_html( (int) $cherry_sports_lb['cafe_orders'] . ' Kafe' ); ?></span>
										<?php endif; ?>
									</div>
								</div>
							</div>
							<div class="lb-points">
								<strong><?php echo esc_html( number_format( (int) $cherry_sports_lb['points'], 0, ',', '.' ) ); ?></strong>
								<span>Puan</span>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>
	<?php endif; ?>

	<!-- 8. ÜYE DENEYİMLERİ -->
	<?php
	$cherry_sports_reviews = array(
		array(
			'name'     => 'Elif Yılmaz',
			'initials' => 'EY',
			'plan'     => 'Kiraz VIP Üyesi',
			'quote'    => '3 katlı tesisin ferahlığı ve 2. kattaki Kiraz Reformer stüdyosunun doğal ışığı harika. Selin Hoca ile 3 ayda sırt ağrılarım tamamen geçti, antrenman sonrası Cherry Kafe smoothie\'si vazgeçilmezim oldu.',
		),
		array(
			'name'     => 'Caner Aydın',
			'initials' => 'CA',
			'plan'     => 'Kiraz Pro Üyesi',
			'quote'    => '1. kattaki kapalı basketbol sahaları ve ısıtmalı olimpik havuz İstanbul\'da benzeri olmayan bir standartta. Dijital QR kartla turnikeden saniyeler içinde geçmek ve online randevu almak çok pratik.',
		),
		array(
			'name'     => 'Deniz Koç',
			'initials' => 'DK',
			'plan'     => 'Kiraz VIP Üyesi',
			'quote'    => 'Hem ücretsiz EV şarjlı otoparkı hem de 3. kattaki geniş Technogym fitness alanı sayesinde günün her saatinde keyifle spor yapıyorum. Burak Hoca\'nın hazırladığı PT programı tüm hedeflerime ulaşmamı sağladı.',
		),
	);
	?>
	<section class="shell section" aria-labelledby="reviews-title">
		<header class="section-head reveal">
			<div class="section-head__copy">
				<span class="eyebrow">
					<?php echo cherry_sports_icon( 'star', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					Doğrulanmış Üye Yorumları
				</span>
				<h2 class="section-title" id="reviews-title">Üye Deneyimleri</h2>
				<p class="section-lead">Cherry Sports ailesinin parçası olan üyelerimizin tesisimiz, antrenörlerimiz ve hizmetlerimiz hakkındaki gerçek görüşleri.</p>
			</div>
		</header>

		<div class="reviews-grid">
			<?php foreach ( $cherry_sports_reviews as $cherry_sports_ri => $cherry_sports_rev ) : ?>
				<article class="review-card glass cherry-tilt-card reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( $cherry_sports_ri * 80 ) ); ?>ms">
					<div class="review-stars" aria-label="5 üzerinden 5 yıldız">
						<?php for ( $cherry_sports_s = 0; $cherry_sports_s < 5; $cherry_sports_s++ ) : ?>
							<svg class="review-star" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
						<?php endfor; ?>
					</div>
					<blockquote class="review-quote">“<?php echo esc_html( $cherry_sports_rev['quote'] ); ?>”</blockquote>
					<footer class="review-author">
						<span class="review-avatar" aria-hidden="true"><?php echo esc_html( $cherry_sports_rev['initials'] ); ?></span>
						<div class="review-author__info">
							<strong><?php echo esc_html( $cherry_sports_rev['name'] ); ?></strong>
							<span class="pill pill--cream"><?php echo esc_html( $cherry_sports_rev['plan'] ); ?></span>
						</div>
					</footer>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- 9. SIKÇA SORULAN SORULAR (AKORDEON) -->
	<?php
	$cherry_sports_faqs = array(
		array(
			'q' => 'Üyeliğimi seyahat veya sağlık nedeniyle dondurabilir miyim?',
			'a' => 'Evet. Kiraz Pro üyelerimiz yılda 30 güne, Kiraz VIP üyelerimiz ise yılda 60 güne kadar üyelik dondurma hakkına sahiptir. Dondurma talebinizi üye panelinizden veya danışma birimimizden dakikalar içinde iletebilirsiniz.',
		),
		array(
			'q' => '3D Dijital QR Üyelik Kartı tesiste nasıl kullanılır?',
			'a' => 'Kayıt olduğunuz anda Üye Paneli sayfanızda benzersiz CHR-2026 kodunuz ve çevrimdışı çalışan QR kartınız oluşturulur. Tesis girişindeki turnikelerde telefonunuzdan QR kodunuzu okutarak temassız ve 7/24 hızlı giriş yapabilirsiniz.',
		),
		array(
			'q' => 'Kişisel Antrenör (PT) paketleri öncesinde deneme seansı alabilir miyim?',
			'a' => 'Elbette! Tüm yeni üyelerimize ücretsiz vücut kompozisyonu analizi, postür taraması ve seçeceğiniz uzman antrenörle 30 dakikalık tanışma seansı hediye ediyoruz. PT Eğitmenler sayfasından hemen randevu oluşturabilirsiniz.',
		),
		array(
			'q' => 'Otopark kullanımı ve misafir giriş hakkı nasıl işliyor?',
			'a' => '250 araç kapasiteli kapalı/açık otoparkımız ve EV şarj alanımız tüm Cherry Sports üyelerine ücretsizdir. Kiraz VIP üyelerimiz ayrıca her ay 2 arkadaşını ücretsiz misafir kartı ile tesisimize davet edebilir.',
		),
		array(
			'q' => 'Açık ve kapalı yüzme havuzlarının hijyen ve bakım saatleri nelerdir?',
			'a' => 'Her iki havuzumuz da 24 saat kesintisiz ozon ve UV filtrasyon sistemiyle arıtılır. Detaylı su kalitesi ölçümleri günde 4 kez yapılır; haftalık genel bakım ise her Pazartesi 05:00 – 06:30 saatleri arasında tesis açılışından önce tamamlanır.',
		),
	);
	?>
	<section class="shell section" id="sikca-sorulan-sorular" aria-labelledby="faq-title">
		<header class="section-head reveal">
			<div class="section-head__copy">
				<span class="eyebrow">
					<?php echo cherry_sports_icon( 'info', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					Merak Edilenler
				</span>
				<h2 class="section-title" id="faq-title">Sıkça Sorulan Sorular</h2>
				<p class="section-lead">Üyelik, dijital QR giriş, PT seansları ve tesis kuralları hakkında en çok sorulan soruların yanıtları.</p>
			</div>
		</header>

		<div class="faq-list" data-faq-accordion>
			<?php foreach ( $cherry_sports_faqs as $cherry_sports_fi => $cherry_sports_faq ) : ?>
				<?php $cherry_sports_pid = 'faq-panel-' . ( $cherry_sports_fi + 1 ); ?>
				<div class="faq-item glass reveal" data-faq-item style="--reveal-delay: <?php echo esc_attr( (string) ( $cherry_sports_fi * 55 ) ); ?>ms">
					<h3 class="faq-item__head">
						<button type="button" class="faq-trigger" aria-expanded="false" aria-controls="<?php echo esc_attr( $cherry_sports_pid ); ?>" data-faq-trigger>
							<span><?php echo esc_html( $cherry_sports_faq['q'] ); ?></span>
							<span class="faq-icon" aria-hidden="true"></span>
						</button>
					</h3>
					<div class="faq-panel" id="<?php echo esc_attr( $cherry_sports_pid ); ?>" role="region">
						<div class="faq-panel__inner">
							<p><?php echo esc_html( $cherry_sports_faq['a'] ); ?></p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
</div>

<?php
get_footer();
