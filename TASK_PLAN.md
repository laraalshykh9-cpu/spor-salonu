# Cherry Sports — WordPress Tema Yol Haritası (TASK_PLAN)

> Özel, üretim seviyesinde klasik WordPress teması · %100 Türkçe arayüz (`tr_TR`) · PHP 8+ · WCAG 2.1 AA+
> Renk sistemi (60-30-10): `#FFB7C5` Kiraz Çiçeği Pembesi (60) · `#EA3323` Kiraz Kırmızısı (30) · `#E8DCC4` Sıcak Krem (10)

---

## Phase 1 — Temel Altyapı (EXECUTE NOW)

### A. Tema İskeleti ve Modüler Yapı
- [x] `TASK_PLAN.md` yol haritası oluşturuldu
- [x] `style.css` tema başlığı (Theme Name: Cherry Sports, Text Domain: cherry-sports, v1.0.0)
- [x] `functions.php` — `/inc/` modül yükleyici, tema destekleri (`title-tag`, `post-thumbnails`, `html5`, `custom-logo`, `menus`), `filemtime()` önbellek kırıcı enqueue
- [x] `header.php` — `İçeriğe Geç` bağlantısı, cam efektli yapışkan header, `white-space: nowrap` menü, `<=1180px` mobil çekmece
- [x] `footer.php` — marka, hızlı bağlantılar, iletişim, çalışma saatleri, sosyal medya
- [x] `index.php` — temiz yedek şablon (tekil, arşiv, 404, sayfalama)
- [x] `inc/template-tags.php` — SVG logo, ikon seti, sayfa URL yardımcıları, dinamik menü CTA

### B. Tasarım Sistemi
- [x] `assets/css/main.css` — CSS tasarım tokenları (60-30-10), reset, tipografi
- [x] Flexbox/Grid düzen sistemi (`.shell`, `gap` tabanlı; gereksiz margin/padding yok)
- [x] Glassmorphism kartlar (`backdrop-filter: blur(16px)`)
- [x] WCAG AA kontrast tokenları (`#2B0A10`, `#5C242E`, beyaz metin için AA uyumlu kırmızı tonları)
- [x] Scroll Reveal (`IntersectionObserver` → `.is-visible`) + mikro etkileşimler, `prefers-reduced-motion` desteği
- [x] Özel inline SVG logo — iki parlak kiraz, kıvrık sap ve yaprak + `CHERRY SPORTS` yazısı (Header, Footer, Auth)

### C. PHP 8+ Modülleri
- [x] `inc/cpt-register.php` — 4 CPT (`egitmen`, `salon`, `pt_paket`, `ders_programi`), Türkçe etiketler, `show_in_rest`
- [x] PHP 8 güvenli `register_post_meta()` (closure tabanlı `sanitize_callback`) + Türkçe meta kutuları (nonce + yetki kontrolü)
- [x] `inc/db-tables.php` — `cherry_bookings` ve `cherry_memberships` tabloları (`dbDelta`, `after_switch_theme` + sürüm kontrolü)
- [x] Üyelik yardımcıları (benzersiz `CHR-2026-XXXX` üye kodu, aktif üyelik, rezervasyon geçmişi)
- [x] `inc/seeder.php` — idempotent Türkçe otomatik veri yükleyici (`cherry_sports_seeded_v1`)
  - [x] 8 sayfa (Ana Sayfa, PT Eğitmenler, Antrenörler, Salon ve Kiralama, Üyelik Planları, Giriş Yap, Kayıt Ol, Üye Paneli) + statik ön sayfa
  - [x] 4 Antrenör, 4 Salon, 4 PT Paketi (2 Bireysel, 2 Grupsal), 6 Ders Programı
  - [x] `primary` menü (Ana Sayfa, PT Eğitmenler, Antrenörler, Salonlar, Üyelik + dinamik Giriş Yap / Üye Paneli CTA)
  - [x] Kalıcı bağlantı yapısı (`/%postname%/`) + rewrite flush

### D. Özel Üyelik Sistemi
- [x] `inc/auth-handler.php` — giriş, kayıt, çıkış, `cherry_uye` rolü, yönlendirmeler, nonce + sanitizasyon, deneme sınırlama
- [x] `page-giris.php` (Template Name: Giriş Yap)
- [x] `page-kayit.php` (Template Name: Kayıt Ol) — kayıtta otomatik başlangıç üyeliği + otomatik giriş + `/uye-paneli/` yönlendirmesi
- [x] `page-uye-paneli.php` (Template Name: Üye Paneli) — yetki koruması, karşılama, üyelik kartı iskeleti, rezervasyon geçmişi
- [x] Çıkış Yap (`wp_logout_url` güvenli uç nokta)
- [x] Türkçe cam efektli hata/başarı uyarıları + Türkçe istemci tarafı doğrulama mesajları

### E. Erişilebilirlik (WCAG 2.1 AA+)
- [x] `inc/accessibility.php` — sabit sağ-alt araç çubuğu (`bottom/right: 20px`, `z-index: 9999`), ARIA, klavye (Tab/Enter/Escape)
- [x] Yazı Boyutu + / − (%100 → %115 → %130)
- [x] Yüksek Kontrast · Okunabilir Yazı Tipi · Bağlantıları Vurgula · Animasyonları Durdur · Sıfırla
- [x] `localStorage` kalıcılığı + sayfa yüklenmeden önce uygulama (FOUC yok)
- [x] `assets/js/main.js` — mobil menü (odak tuzağı, Escape), header scroll durumu, reveal, erişilebilirlik, form doğrulama
- [x] PHP sözdizimi kontrolü (`php -l`) — sıfır hata

---

## Phase 2 — Sayfalar ve Rezervasyon (DONE)
- [x] `front-page.php` — Hero, Canlı Üye Sayacı, Tesis Olanakları, Akıllı Program Danışmanı (AI Program Advisor), 3D Harita yer tutucusu, Antrenör & Salon önizleme
- [x] `page-pt-egitmenler.php` — Bireysel & Grupsal sekmeler, paketler/ücretler, eğitim detayları/günler, haftalık program, antrenör seçimi
- [x] `inc/ajax-handlers.php` — AJAX Online Randevu (`cherry_submit_booking`) ve Üyelik Aktivasyonu (`cherry_select_membership`), nonce, sanitizasyon, `cherry_bookings` kaydı, çakışma kontrolü
- [x] `page-antrenorler.php`, `archive-egitmen.php`, `single-egitmen.php` — filtreli arşiv + tekil profil (özgeçmiş, uzmanlık, sertifikalar, interaktif online takvim)
- [x] `page-salon-ve-kiralama.php`, `archive-salon.php`, `single-salon.php` — salon listesi + tekil sayfa (bilgiler, ekipmanlar, canlı ücret hesaplayıcılı saatlik AJAX rezervasyon)
- [x] `page-uyelik-planlari.php` — Aylık/Yıllık (%20 indirim) geçişli 3 plan kartı ve AJAX üyelik aktivasyon akışı

## Phase 3 — 3D Deneyim ve Üye Paneli (DONE)
- [x] Yerel çevrimdışı Three.js r128 UMD (`/assets/js/vendor/three.min.js`), `alpha: true` şeffaf arka plan
- [x] İnteraktif 3D Cherry Sports Tesis Haritası (`assets/js/cherry-3d.js`, Raycaster, sürükle-döndür, kamera kısayolları, cam bilgi kartı)
- [x] 3D Kiraz Amblemi / Hero sahnesi (`#cherry-hero-3d-canvas`, fare takibi, tıklamada yaylı zıplama & 360° dönüş) + Kiraz Fiziği & 3D Kart Eğimi (`assets/js/cherry-fx.js`)
- [x] Üye Paneli: 3D interaktif dijital üyelik kartı + %100 çevrimdışı saf JS QR kod (`assets/js/cherry-qr.js`) + Kartı İndir / Yazdır
- [x] Rezervasyon ve üyelik geçmişi (durum filtreleme, AJAX `cherry_cancel_booking` iptal)

## Phase 4 — Yönetim, Topluluk & Etkileşim Yükseltmeleri (DONE)
- [x] Native WP-Admin Kontrol Merkezi (`inc/admin-panel.php` + `assets/css/admin.css`): Genel Bakış (canlı metrikler, gelir/dağılım grafikleri, Kiraz Kafe siparişleri, Sistem Temizliği), Randevular (manuel ekleme, canlı arama, CSV dışa aktarma), Üyelikler (plan atama, CSV), QR Turnike Kontrolü, Üyelik Fiyatları, Görünüm & Özellikler, Tesis Ayarları ve Değerlendirmeler moderasyonu
- [x] Rakip & Takım Arkadaşı Bul (`page-rakip-bul.php` + `cherry_matches` / `cherry_match_players` tabloları): otomatik kişi başı ücret bölme, branş/seviye filtreleri, AJAX maç oluşturma & katılım
- [x] Canlı QR Turnike & Giriş Geçmişi (`cherry_checkins` + Üye Paneli QR Geçmişi + Yönetici QR Kontrol)
- [x] 3 Bölgeli Cam Efektli Üst Menü & Kullanıcı Açılır Menüsü (`header.php`) + Demo Hesaplar (`uye_demo` / `Suheyp`, `admin_demo`)
- [x] Sıkı Güvenlik & Oturum Koruması: tüm yazma/işlem AJAX uç noktalarında oturum zorunluluğu + yeniden kullanılabilir `Üye Girişi Gerekli` modalı (`#cherry-auth-required-modal`)
- [x] **Kulüp Liderlik Tablosu (`inc/leaderboard.php`)**: QR giriş (+10), rezervasyon (+20), maç (+15) ve Kiraz Kafe (+5) puanlamasıyla canlı Top 5 ana sayfa vitrini ve Üye Paneli kişisel sıralama kartı
- [x] **Yazdırılabilir Resmi Rezervasyon Makbuzu / PDF (`page-uye-paneli.php`)**: her rezervasyonda `Makbuz / PDF` butonu, çevrimdışı SVG QR doğrulama kodlu cam efektli makbuz modalı ve özel `@media print` baskı stili
- [x] **Yıldızlı Değerlendirme & Yorumlar (`inc/reviews.php` + `cherry_reviews`)**: antrenör/salon kartlarında canlı ortalama puan rozetleri, tekil sayfalarda 1–5 yıldız etkileşimli AJAX yorum formu ve WP-Admin `Değerlendirmeler` moderasyon sayfası

## Phase 5 — Kalite Güvencesi ve Teslim (DONE)
- [x] PHP 8+ (`php -l`) ve JS (`node --check`) sözdizimi, güvenlik (nonce, `$wpdb->prepare`, closure `register_post_meta`) ve mantık denetimi — sıfır hata
- [x] 7 özel veritabanı tablosu doğrulaması, rol bazlı yönlendirme, tarih/saat dilimi düzeltmesi ve maç kadro senkronizasyonu
- [x] Responsive QA (`1440px`, `1180px`, `768px`, `390px`) ve `@media print` PDF makbuz / 3D kart baskı denetimi
- [x] WCAG 2.1 AA+ ve 100 puanlık rubrik doğrulaması (%100 Türkçe, sıfır harici CDN)
- [x] GitHub teslim paketleme: `.gitignore` ve kapsamlı Türkçe `README.md` oluşturuldu
