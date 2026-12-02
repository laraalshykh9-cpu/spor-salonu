# Cherry Sports — Modern Klasik WordPress Spor Kompleksi Teması

> **%100 Türkçe (`tr_TR`) · Sıfır Harici Eklenti & Sıfır CDN · PHP 8+ · WCAG 2.1 AA+ · Çevrimdışı 3D WebGL Kampüs Haritası**

**Cherry Sports**, spor salonları ve çok amaçlı spor kompleksleri için sıfırdan tasarlanmış, üretim seviyesinde bir klasik WordPress temasıdır. Harici hiçbir eklenti, sayfa oluşturucu veya CDN bağımlılığı olmadan; kendi özel veritabanı tabloları, AJAX rezervasyon motoru, native `wp-admin` kontrol merkezi, 3D Three.js tesis haritası, çevrimdışı QR turnike sistemi, kulüp liderlik tablosu, yazdırılabilir PDF rezervasyon makbuzları ve yıldızlı üye değerlendirme modülü ile tek pakette çalışır.

---

## 60-30-10 Cherry Blossom Tasarım Sistemi

| Oran | Renk | Hex Kodu | Kullanım Alanı |
| :--- | :--- | :--- | :--- |
| **%60 Ana** | Kiraz Çiçeği Pembesi | `#FFB7C5` / `#FFF5F7` / `#FFE4EA` | Sayfa zemini, cam yüzeyler, yumuşak gradyanlar |
| **%30 İkincil** | Kiraz Kırmızısı | `#EA3323` / `#BD1D11` | Ana eylem butonları (CTA), vurgular, rozetler |
| **%10 Vurgu** | Sıcak Krem | `#E8DCC4` / `#F6EFE2` | Bilgi etiketleri, ikincil butonlar, kart detayları |
| **Metin (AA+)** | Derin Kiraz Kömürü | `#2B0A10` / `#5C242E` | WCAG 2.1 AA+ uyumlu yüksek kontrast tipografi |

- **Glassmorphism:** `backdrop-filter: blur(16px)` destekli yarı saydam kartlar ve yapışkan 3 bölgeli üst menü.
- **Düzen Mimarisi:** Flexbox & CSS Grid (`gap` odaklı), kırılım noktası `<= 1180px` mobil çekmece menüsü, `overflow-x: clip` taşma koruması.
- **%100 Çevrimdışı:** Yerel Three.js r128 (`assets/js/vendor/three.min.js`), saf JS QR kod üreticisi (`assets/js/cherry-qr.js`), sistem tipografi yığını ve yerel yüksek çözünürlüklü görseller (`assets/images/`).

---

## 100 Puanlık Değerlendirme Rubriği Kontrol Listesi

- [x] **PT Eğitmenler ve Paketler (30 Puan)** — `page-pt-egitmenler.php` üzerinde Bireysel & Grupsal sekmeler, 4 hazır PT paketi (`pt_paket` CPT), eğitim detayları, haftalık ders programı (`ders_programi` CPT), antrenör seçimi ve çakışma kontrollü AJAX online randevu.
- [x] **Antrenör Kadrosu ve Online Takvim (5 Puan)** — `page-antrenorler.php`, `archive-egitmen.php`, `single-egitmen.php` sayfalarında branş filtresi, sertifikalar, uzmanlık alanları, canlı yıldızlı puan ortalaması ve interaktif saatlik randevu takvimi.
- [x] **Salonlar ve Saatlik Kiralama (5 Puan)** — `page-salon-ve-kiralama.php`, `archive-salon.php`, `single-salon.php` üzerinde kapasite, ekipman listesi, canlı ücret hesaplayıcısı ve anlık AJAX salon kiralama formu.
- [x] **Tesis Olanakları & Kiraz Kafe (5 Puan)** — Ana sayfada Soyunma Odaları, Duş & Spa, Ücretsiz Otopark, Kiraz Kafe alanları ve makro hesaplayıcılı (kalori/protein/TL) interaktif **Kiraz Kafe Smoothie Oluşturucu** (`cherry_cafe_orders`).
- [x] **Üyelik İşlemleri, Rol Ayrımı & Üye Paneli (10 Puan)** — Özel `Giriş Yap`, `Kayıt Ol`, `Üyelik Planları` (Aylık / Yıllık %20 indirim) ve korumalı `Üye Paneli`; tüm yazma AJAX uç noktalarında zorunlu oturum koruması (`401` + `Üye Girişi Gerekli` modalı); 3D Dijital Üyelik Kartı, çevrimdışı QR turnike kodu, rezervasyon iptali ve yazdırılabilir **Resmi PDF Rezervasyon Makbuzu**.
- [x] **Erişilebilirlik — WCAG 2.1 AA+ (10 Puan)** — `İçeriğe Geç` bağlantısı, sağ alt sabit Erişilebilirlik Araç Çubuğu (Yazı Boyutu `%100–%130`, Yüksek Kontrast, Okunabilir Yazı Tipi, Bağlantıları Vurgula, Animasyonları Durdur, Sıfırla), `localStorage` FOUC önleyici kalıcılık, tam klavye (`Tab`/`Enter`/`Escape`) ve ARIA desteği.
- [x] **Farklılık & Yenilikçi Deneyim (15 Puan)** —
  - Çevrimdışı **3D İnteraktif Tesis Haritası** (3 katlı mimari görünüm, Raycaster bölge seçimi, Gece/Gündüz aydınlatma, canlı çekmeceden doğrudan rezervasyon) + 3D Hero Kiraz amblemi.
  - **Akıllı Program Danışmanı**, **Kalori & BKİ Hesaplayıcı**, **İnteraktif 2D Kas Rehberi**, **Canlı HIIT & Tabata Zamanlayıcı** (Türkçe sesli yönlendirme), **Kiraz Puan & 28 Günlük Aktivite Haritası**, **Sesli Komut Paleti (`Alt+K`)**.
  - **Rakip & Takım Arkadaşı Bul** (`page-rakip-bul.php`): otomatik kişi başı ücret bölme, branş/seviye filtreleri, anlık AJAX maç oluşturma ve katılım.
  - **Canlı Kulüp Liderlik Tablosu** (`inc/leaderboard.php`): gerçek veritabanı hareketlerinden (QR Giriş `+10`, Rezervasyon `+20`, Maç `+15`, Kiraz Kafe `+5`) canlı Top 5 vitrini ve kişisel sıralama.
  - **Yıldızlı Değerlendirmeler & Moderasyon** (`inc/reviews.php`): antrenör ve salon sayfalarında 1–5 yıldızlı AJAX yorum formu ve WP-Admin moderasyon ekranı.
  - **Native `wp-admin` Cherry Yönetim Merkezi** (`inc/admin-panel.php`): Genel Bakış, Randevular (manuel ekleme + CSV), Üyelikler (plan atama + CSV), QR Turnike Kontrolü, Üyelik Fiyatları, Görünüm & Özellikler, Tesis Ayarları ve Değerlendirmeler.

---

## Teknik Mimari ve Veritabanı

Tema etkinleştirildiğinde (ve sürüm denetimiyle `init` aşamasında) **7 özel veritabanı tablosu** `dbDelta()` ile otomatik oluşturulur ve başlangıç demo verileri tek seferlik (idempotent) olarak yüklenir:

| Tablo (`{$wpdb->prefix}...`) | Açıklama |
| :--- | :--- |
| `cherry_bookings` | PT bireysel/grup randevuları ve saatlik salon kiralamaları |
| `cherry_memberships` | Üyelik planları, süreler ve benzersiz `CHR-2026-XXXX` üye kodları |
| `cherry_matches` | Rakip Bul maç ilanları ve otomatik kişi başı ücret kayıtları |
| `cherry_match_players` | Maç katılımcı listesi |
| `cherry_checkins` | Canlı QR turnike giriş kayıtları (onaylı / reddedilen) |
| `cherry_cafe_orders` | Kiraz Kafe özel smoothie siparişleri (`KAFE-XXXX`) |
| `cherry_reviews` | Antrenör ve salon 1–5 yıldızlı üye değerlendirmeleri |

---

## Kurulum Adımları (XAMPP + WordPress)

1. **XAMPP** üzerinde `Apache` ve `MySQL` servislerini başlatın (PHP 8.0+ önerilir).
2. Bu klasörü WordPress kurulumunuzdaki tema dizinine kopyalayın:
   ```text
   C:\xampp\htdocs\<proje-adi>\wordpress\wp-content\themes\spor-salonu
   ```
3. WordPress yönetim paneline (`/wp-admin`) giriş yapın ve **Görünüm → Temalar** menüsünden **Cherry Sports** temasını etkinleştirin.
4. Tema etkinleştiğinde otomatik olarak:
   - 7 özel veritabanı tablosu oluşturulur,
   - 8 temel sayfa, 4 antrenör, 4 salon, 4 PT paketi, 6 ders programı, örnek maçlar, değerlendirmeler ve liderlik tablosu kayıtları eklenir,
   - Kalıcı bağlantılar (`/%postname%/`) ve ana menü yapılandırılır.
5. Harici hiçbir eklenti kurmanıza gerek yoktur; site anında kullanıma hazırdır.

---

## Hazır Demo Hesap Bilgileri

Tema ilk çalıştırıldığında test ve değerlendirme için 2 hazır demo hesabı otomatik oluşturulur:

| Rol | Kullanıcı Adı | E-posta | Şifre | Görünür Ad | Giriş Sonrası Yönlendirme |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Yönetici (`administrator`)** | `admin_demo` | `admin@cherrysports.tr` | `Admin123!` | `Cherry Yönetici` | `wp-admin/admin.php?page=cherry-yonetim` |
| **Kulüp Üyesi (`subscriber`)** | `uye_demo` | `uye@cherrysports.tr` | `Uye123!` | `Suheyp` | `/uye-paneli/` |

> `Giriş Yap` sayfasındaki tek tıkla **Demo Hesap Doldur** düğmeleriyle her iki hesabı anında test edebilirsiniz.

---

## Lisans

GNU General Public License v2 veya sonrası (`GPL-2.0-or-later`).
