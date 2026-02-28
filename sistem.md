# AI Sosyal Medya Otomasyon Sistemi - Teknik Rehber

Bu dosya, projenin mevcut durumunu, teknik altyapısını ve gelecek planlarını içeren kapsamlı bir el kitabıdır. Başka bir geliştirici veya yapay zeka asistanı bu dosya ile projeye %100 hakim olabilir.

---

## 🚀 1. Sistemin Amacı ve Özeti
Bu proje, işletmelerin ve bireylerin sosyal medya içeriklerini (Instagram Post/Story) yapay zeka yardımıyla toplu halde üretmelerini, düzenlemelerini ve planlamalarını sağlayan bir Laravel uygulamasıdır. 
- **Temel Özellik:** Tek bir görselden veya tamamen metinden profesyonel içerikler üretir.
- **Toplu Üretim (Bulk):** 20 taneye kadar görseli tek seferde işleyip taslak haline getirebilir.
- **Otomatik Markalama:** Kullanıcının logosunu üretilen görsellere otomatik basar.
- **Akıllı Açıklama:** Görseli analiz ederek (Gemini Vision) kurumsal dilde hashtag ve caption üretir.

---

## 📊 2. Veritabanı Mimarisi (Schema)

### `users` Tablosu
Kullanıcı profilini ve limitlerini tutar.
- `logo_path`: Kullanıcının filigran olarak basılacak logosu.
- `business_name` & `business_description`: AI'nın açıklama yazarken kullandığı kurumsal kimlik verileri.
- `ai_usage_generations` & `ai_usage_edits`: Mevcut aylık kullanım sayaçları.
- `instagram_access_token` & `instagram_account_id`: Facebook API bağlantısı.

### `posts` Tablosu
İçeriklerin kalbidir.
- `original_image`: Yüklenen ham görsel.
- `ai_generated_image`: AI tarafından düzenlenen veya yer tutucu olarak oluşturulan son görsel.
- `ai_task_id`: Midjourney tarafındaki asenkron görevin ID'si.
- `ai_task_status`: `pending` (bekliyor), `processing` (işleniyor), `success` (başarılı), `failed` (hata).
- `type`: `post` veya `story`.
- `status`: `draft`, `approved`, `scheduled`, `posted`.

### `ai_providers` & `ai_api_keys` Tabloları
Sağlayıcı ve anahtar yönetimi.
- **Provideler:** Midjourney (MidAPI), Google Gemini, Grok (xAI).
- **Failover:** Bir API anahtarı biterse veya hata verirse sistem otomatik olarak sıradaki aktif anahtara veya sağlayıcıya geçer.
- `priority`: Servislerin kullanım sırası (Düşük sayı = Öncelikli).

### `special_days` Tablosu
Özel günlerin (Bayramlar, indirim günleri vb.) listesi.
- `fixed` / `relative` / `weekly` tarih tiplerini destekler.
- `region` & `region_type`: Şehre veya ilçeye özel gün tanımlama (Örn: İzmir'in kurtuluşu).

---

## 🧠 3. AI Servis Mimarisi

### `AiGenerationService` (Orkestra Şefi)
Tüm talepler buraya gelir. Dinamik olarak:
1. Provider seçer (Görsel ise Midjourney, Metin ise Gemini önceliklidir).
2. API Anahtarı seçer (Rotation).
3. Hata alursa bir sonraki anahtarı veya provider'ı dener.

### `MidApiService` (Midjourney Entegrasyonu)
- **Async Çalışma:** Midjourney 1 dakikadan uzun sürdüğü için PHP'yi bekletmez. `taskId` döner, frontend AJAX ile durumu sorgular.
- **Localhost Desteği (Proxy):** Midjourney yerel bilgisayardaki resimleri göremez. Bu yüzden resimler geçici olarak `file.io` veya `tmpfiles.org` üzerine yüklenip Midjourney'e link olarak iletilir.
- **record-info:** En güncel MidAPI endpoint'i kullanılarak durum sorgulanır.

### `GeminiService` (Görsel Analiz ve Metin)
- **Multimodal:** `gemini-1.5-flash` modeli kullanılır. Görseli "görerek" açıklama yazar.
- **Failover:** Görsel analiz başarısız olursa düz metin modeline otomatik düşer.

---

## ⚙️ 4. Kritik İş Akışları (Workflows)

### A. Toplu İçerik Üretimi (Bulk Store)
1. Resimler yüklenir.
2. `Post` kaydı oluşturulur, `ai_task_status = pending` set edilir.
3. Midjourney'e istek atılır.
4. **GD Fallback:** Midjourney sonucu gelene kadar kullanıcının sıkılmaması için orijinal resim karartılır ve üzerine "Yapay Zeka İşliyor..." yazısı basılarak geçici bir önizleme oluşturulur.

### B. Polling & Sync (Durum Takibi)
- `preview.blade.php` içindeki JavaScript, her 3 saniyede bir `PostController@taskStatus`'u çağırır.
- Resim hazırsa API'den çekilir, `storage`'a kaydedilir ve yer tutucu (`placeholder`) gerçek görselle değiştirilir.

---

## 🛠️ 5. Önemli Teknik Kararlar ve Fixler
- **Gemini v1 Update:** `v1beta` hataları nedeniyle kararlı `v1` sürümüne geçildi.
- **API Endpoint:** MidAPI'nin `/mj/task` adresi `/mj/record-info` olarak güncellendi (Eski adres 404 veriyordu).
- **Time Limit:** Toplu işlemlerde PHP `set_time_limit(300)` ile 5 dakikaya çıkarıldı.
- **Placeholder:** Asenkron işlemlerde `ImageManipulationService::createPlaceholderWithText` ile kullanıcıya görsel geribildirim sağlandı.

---

## 🎨 6. UI/UX Sistemi (Son Güncelleme: 2026-02-21)

### Tasarım Sistemi
- **Renk Paleti:** Indigo/Purple gradient (`#6366f1` → `#8b5cf6` → `#ec4899`)
- **Font:** Inter (Google Fonts)
- **Layout:** Dark sidebar (260px) + beyaz içerik alanı
- **Dashboard Layout:** `layouts/dashboard.blade.php` — SB Admin 2 bağımlılığı kaldırıldı, tam özel CSS
- **Sidebar:** Dark (`#0f172a`), collapsible, gradient aktif state, responsive
- **Topbar:** Breadcrumb, Instagram durum ikonu, kullanıcı dropdown
- **Toast Sistemi:** `showToast(message, type)` JS fonksiyonu — session flash'ları otomatik toast'a çevirir
- **Confirm Modal:** `showConfirm()` — silme/onay işlemleri için modal dialog
- **Auth Sayfaları:** Split-screen tasarım (sol: brand panel, sağ: form)

### Modernize Edilen Dosyalar
- `resources/views/layouts/dashboard.blade.php` — Tam custom CSS, toast + modal sistemi
- `resources/views/layouts/app.blade.php` — Auth sayfaları için dark layout
- `resources/views/partials/sidebar.blade.php` — Modern dark sidebar
- `resources/views/partials/topbar.blade.php` — Modern topbar
- `resources/views/home.blade.php` — Stat kartları, AI kullanım progress bar, hızlı aksiyon
- `resources/views/admin/dashboard.blade.php` — KPI kartları, Chart.js grafik
- `resources/views/welcome.blade.php` — "Nasıl Çalışır" bölümü, mockup, fiyatlandırma
- `resources/views/auth/login.blade.php` — Split-screen modern login
- `resources/views/auth/register.blade.php` — Split-screen modern register

---

## 📝 7. Yol Haritası (Roadmap)

### ✅ Tamamlananlar:
- [x] Toplu içerik fabrikası (Bulk Creator).
- [x] Asenkron Midjourney entegrasyonu.
- [x] Multimodal (Görsel analizli) açıklama üretimi.
- [x] Logo filigran sistemi.
- [x] Detaylı API hata loglama ve key rotation.
- [x] Modern UI/UX — Dark sidebar, toast bildirimleri, modal onaylar, split-screen auth.
- [x] Google OAuth — Socialite v5 kuruldu, admin panelinden Client ID/Secret girilir.
- [x] Apple Sign In — socialiteproviders/apple kuruldu, admin panelinden yapılandırılır.
- [x] sodium PHP extension aktif edildi (php.ini), apple JWT için gerekli.
- [x] apple_id kolonu users tablosuna eklendi (migration).
- [x] AppServiceProvider — DB'deki settings'ten runtime'da Socialite config güncellenir.

### ⏳ Bekleyenler / Yapılacaklar:
- [ ] **Instagram Video/Reels desteği:** Midjourney video sonuçlarını işleme.
- [ ] **Gelişmiş Takvim:** Sürükle-bırak ile içerik planlama.
- [ ] **Görsel Düzenleyici:** Canvas tabanlı manuel düzenleme katmanı.
- [ ] **İstatistikler:** Paylaşılan postların etkileşim verileri.
- [ ] **Soket Desteği:** Polling (3sn'de bir sorgu) yerine Laravel Echo/Pusher ile real-time bildirim.

---

**NOT:** Bu döküman bir el kitabıdır. Herhangi bir değişiklik yapıldığında bu dosyanın da güncellenmesi rica olunur.
