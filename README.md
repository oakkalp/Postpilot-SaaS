# PostPilot — Instagram İçerik Otomasyonu

**Yapay zeka destekli Instagram içerik üretimi ve planlı paylaşım platformu.**

---

## 📌 Projenin Amacı

PostPilot, **işletmelerin ve içerik üreticilerinin** elindeki tek bir fotoğrafla profesyonel Instagram içeriği üretmesini, planlamasını ve tek tıkla yayınlamasını sağlayan bir **SaaS platformudur**. Temel amaç:

- **Zaman tasarrufu:** Görsel düzenleme, caption yazma ve hashtag seçimini AI’a devretmek; kullanıcı sadece konuyu ve tarzı belirler.
- **Tutarlı marka görünümü:** Aynı konu/özneyi (örn. ürün, köpek, kişi) farklı sahnelerde üreterek marka bütünlüğünü korumak.
- **Otomasyon:** Her gün aynı saatte, aynı temada paylaşım yaparak hesabı aktif tutmak; zamanlanmış gönderilerle içerik takvimini doldurmak.
- **Maliyet düşürme:** Ajans veya grafikçiye ihtiyaç duymadan, tek abonelikle sınırsız sayıda görsel ve metin üretmek.

Platform, “**Fotoğrafınızı yükleyin, AI gerisini halletsin**” mottosuyla; kullanıcının yüklediği görseli analiz eder, talimat veya senaryoya göre yeni görsel üretir, caption ve hashtag yazar, ardından istenirse doğrudan Instagram’a (Feed veya Hikaye) gönderir veya belirlenen tarih/saate planlar.

---

## 🎯 Kullanım Yerleri

- **Kişisel marka / influencer:** Günlük paylaşım temposunu korumak, hikaye ve feed için hızlı içerik üretmek.
- **Küçük ve orta ölçekli işletmeler (KOBİ):** Ürün fotoğraflarını stüdyo arka planına taşımak, kampanya görselleri üretmek, sosyal medyada sürekli görünür olmak.
- **Pets / evcil hayvan hesapları:** Aynı hayvanı farklı sahnelerde (koşarken, uyurken, doğada, minimal stüdyo) üreterek takipçi çekmek.
- **Lokal işletmeler (kafe, restoran, mağaza):** Menü, mekân ve ürün görsellerini profesyonelleştirmek; özel gün ve bayramlarda otomatik içerik önerileri almak.
- **E-ticaret:** Ürün görsellerini farklı arka plan ve stillerde çoğaltmak; toplu içerik üretimi (planlanan özellik) ile haftalık paylaşımları tek seferde hazırlamak.
- **Sosyal medya yöneticileri:** Birden fazla hesabı tek panelden yönetmek (ileride çoklu hesap desteği ile), zamanlanmış kuyruk ve raporlarla iş yükünü azaltmak.

---

## ✅ Sağladığı Avantajlar ve Katkılar

| Avantaj | Açıklama |
|--------|----------|
| **Hız** | Dakikalar içinde görsel + caption + hashtag; tek ekrandan düzenleme ve yayınlama. |
| **Kalite** | Birden fazla AI sağlayıcı (Gemini, Leonardo, Midjourney, OpenAI); bir servis yoğunsa diğerine otomatik geçiş (failover). |
| **Esneklik** | Sadece arka plan değiştirme değil; “referans özne” modu ile aynı kişi/nesne/köpek farklı sahnede (koşarken, astronot gibi, golden hour). |
| **Otomasyon** | Günlük içerik: her gün aynı konuda, belirlenen saatte otomatik paylaşım; zamanlanmış gönderi kuyruğu. |
| **Maliyet** | Ajans/grafikçi maliyetini düşürür; kendi API anahtarlarınızı ekleyerek kotayı artırabilirsiniz. |
| **Marka** | Logo overlay ile her görsele işletme logosu otomatik eklenir; tutarlı görsel kimlik. |
| **Erişilebilirlik** | Türkçe arayüz; senaryo prompt’ları Türkçe yazılabilir, sistem otomatik İngilizceye çevirir. |

---

## 👥 Kimler İçin İdeal?

- **Sosyal medyada düzenli paylaşım yapmak isteyen** ancak tasarım ve metin yazımına zaman ayıramayan bireyler ve küçük ekipler.
- **Evcil hayvan, ürün veya kişisel marka** odaklı hesapları olan; aynı özneyi farklı sahnelerde görmek isteyen kullanıcılar.
- **Instagram’ı pazarlama kanalı olarak kullanan** işletmeler; planlı içerik ve günlük otomasyon ihtiyacı olanlar.
- **Birden fazla AI servisi denemek** isteyen; API anahtarı yönetimi ve failover ile kesintisiz üretim isteyen teknik kullanıcılar.
- **Özel gün ve bayram** içerikleri için hatırlatma ve öneri almak isteyen sayfa yöneticileri (Özel Günler modülü).

---

## 🏢 Proje Bilgisi

| | |
|---|---|
| **Geliştirici** | [CagApps](https://cagapps.app) |
| **İletişim** | [info@cagapps.app](mailto:info@cagapps.app) |
| **Canlı Demo** | [postpilot.cagapps.app](https://postpilot.cagapps.app) |

---

# 📱 Sayfa Sayfa Ekran Görüntüleri ve Detaylı Kullanım

Aşağıda her ekran görüntüsü (PNG) tek tek ele alınmakta; ilgili sayfanın amacı, üzerinde yapılan işlemler ve nasıl çalıştığı adım adım anlatılmaktadır.

---

## 1. Ana Sayfa (Dashboard / Home)

![Ana Sayfa](projeresim/home.png)

**Sayfanın amacı:** Giriş yapan kullanıcıyı karşılayan ana panel; hesabın genel durumu, hızlı erişim butonları ve son aktivitelere genel bakış sunar.

**Ne işlemler yapılır:**
- **Özet kartları:** Toplam gönderi sayısı, taslak sayısı, zamanlanmış gönderi sayısı gibi istatistikler görüntülenir.
- **Hızlı aksiyonlar:** “Yeni Gönderi”, “Gelişmiş Düzenleme”, “Toplu İçerik”, “Video/Reels” gibi sayfalara tek tıkla gidilir.
- **Son gönderiler / aktivite:** En son oluşturulan veya yayınlanan içeriklerin kısa listesi; tıklanarak ilgili gönderi detayına veya düzenleme sayfasına gidilir.
- **Instagram bağlantı durumu:** Hesap bağlı mı, bağlı değilse “Instagram’ı Bağla” gibi bir çağrı gösterilebilir.

**Nasıl çalışır:** Sayfa yüklendiğinde backend kullanıcıya ait post ve istatistikleri veritabanından çeker; Blade şablonunda kartlar ve linkler render edilir. Tüm butonlar ilgili route’lara yönlendirir (örn. `/posts`, `/posts/advanced`, `/posts/bulk`).

---

## 2. Gönderiler — Tüm Durumlar (Posts, status=all)

![Gönderi listesi — Tümü](projeresim/posts-status-all.png)

**Sayfanın amacı:** Kullanıcının oluşturduğu tüm gönderileri (taslak, zamanlanmış, yayınlanmış, başarısız) tek listede görmesi; filtreleme, düzenleme, zamanlama ve yayınlama işlemlerinin yapıldığı ana gönderi yönetim ekranı.

**Ne işlemler yapılır:**
- **Filtreleme:** Üstteki sekmeler veya dropdown ile “Taslak”, “Zamanlanmış”, “Yayınlandı” veya “Tümü” seçilir; liste buna göre güncellenir.
- **Kart görünümü:** Her gönderi için önizleme görseli, caption özeti, gönderi türü (Feed / Hikaye), durum etiketi (Taslak, Zamanlandı, Yayınlandı) ve varsa yayın tarihi/saati gösterilir.
- **Aksiyonlar (her kartta):** “Görüntüle” (detay modal), “Düzenle” (caption/tarih değişikliği), “Zamanla” (tarih/saat seçimi), “Hemen Yayınla”, “Sil”. Admin kullanıcılar ek olarak durum güncelleme yapabilir.
- **Yeni içerik:** “Yeni Gönderi”, “Gelişmiş Düzenleme”, “Toplu İçerik”, “Video” gibi butonlarla yeni oluşturma sayfalarına gidilir.
- **Pagination:** Çok sayıda gönderi varsa sayfa numaraları veya “Önceki / Sonraki” ile listelenir.

**Nasıl çalışır:** URL parametresi `?status=all` (veya `draft`, `scheduled`, `posted`) ile filtre backend’e iletilir; `Post` modeli kullanıcıya göre filtrelenip sayfalanır. “Hemen Yayınla” tıklandığında AJAX ile publish endpoint’i çağrılır; başarı/hata mesajı döner. Zamanlama değişikliği form veya modal ile sunucuya gönderilir; `scheduled_date` güncellenir.

---

## 3. Gönderiler — Zamanlanmış (Posts, status=scheduled)

![Gönderi listesi — Zamanlanmış](projeresim/posts-status-scheduled.png)

**Sayfanın amacı:** Sadece “zamanlanmış” durumundaki gönderileri göstermek; kullanıcının hangi içeriklerin ileri bir tarihte otomatik yayınlanacağını net görmesini sağlamak.

**Ne işlemler yapılır:**
- Liste yalnızca `status = scheduled` ve `scheduled_date` dolu olan gönderileri listeler.
- Her kartta **yayınlanma tarihi ve saati** belirgin şekilde gösterilir (sunucu saatine göre).
- Tarih/saat değiştirmek için “Düzenle” veya “Zamanla” ile modal/form açılır; yeni `scheduled_date` kaydedilir.
- Zamanlanmış bir gönderiyi iptal etmek için durum “Taslak”a çekilebilir (admin veya kullanıcı aksiyonu).

**Nasıl çalışır:** Aynı posts listesi controller’ı; `status=scheduled` parametresi ile sorguya ek filtre uygulanır. Zamanlanmış gönderileri gerçekten yayınlayan ise sunucuda periyodik çalışan `posts:publish` komutudur; bu komut `scheduled_date <= şu an` olan kayıtları bulur ve Instagram API’ye gönderir.

---

## 4. Gönderiler — Yayınlandı (Posts, status=posted)

![Gönderi listesi — Yayınlandı](projeresim/posts-status-posted.png)

**Sayfanın amacı:** Daha önce Instagram’a gönderilmiş gönderileri listelemek; ne zaman yayınlandığını ve içeriğini arşiv olarak görmek.

**Ne işlemler yapılır:**
- Sadece `status = posted` veya `published` olan gönderiler listelenir.
- Kartlarda **yayınlanma tarihi** (`published_at`) gösterilir.
- “Görüntüle” ile detay (görsel, caption, hashtag, tam tarih) açılır; düzenleme genelde kısıtlıdır (zaten yayında).

**Nasıl çalışır:** Yine aynı listeleme endpoint’i; `status=posted` ile filtre. Bu gönderiler artık veritabanında “yayınlandı” olarak işaretlendiği için zamanlama veya “Yayınla” butonu anlamsızdır; sadece görüntüleme ve arşiv amaçlı kullanılır.

---

## 5. Yeni Gönderi Oluşturma (Posts Create)

![Yeni Gönderi Oluştur](projeresim/posts-create.png)

**Sayfanın amacı:** Tek bir fotoğraf yükleyip AI ile görsel düzenleme + caption/hashtag üretimi yaparak yeni bir gönderi oluşturmak (basit akış).

**Ne işlemler yapılır:**
- **Görsel yükleme:** Tek (veya çoklu) fotoğraf seçilir; sunucuya upload edilir.
- **Düzenleme talimatı (isteğe bağlı):** Kullanıcı “Arka planı değiştir”, “Stüdyo ışığı ekle” gibi kısa bir prompt yazabilir; AI bu talimatla görseli düzenler (img2img).
- **AI üretim:** Backend `AiGenerationService` ile uygun provider’ı (Gemini, Leonardo vb.) kullanır; düzenlenmiş görsel URL’i veya dosya yolu döner. Ayrıca caption ve hashtag üretilir (vision + metin modeli).
- **Gönderi türü:** Feed veya Hikaye seçilir.
- **Logo:** Ayarlarda logo tanımlıysa “Logoyu ekle” seçeneği işaretlenebilir; üretilen görsele logo overlay uygulanır.
- **Kaydet / Yayınla / Zamanla:** İçerik taslak olarak kaydedilebilir, hemen yayınlanabilir veya ileri bir tarihe planlanabilir.

**Nasıl çalışır:** Form POST ile `PostController` ilgili store metoduna gider. Görsel önce `storage`’a kaydedilir; ardından `edit_image` (veya `generate_image`) ve caption/hashtag için AI servisi çağrılır. Sonuçlar veritabanına `Post` olarak yazılır; `scheduled_date` veya “hemen yayınla” seçimine göre durum atanır. İstenirse aynı anda Instagram’a da gönderilir.

---

## 6. Gelişmiş Görsel Düzenleme (Img2Img — Posts Advanced)

![Gelişmiş Görsel Düzenleme](projeresim/posts-advanced.png)

**Sayfanın amacı:** Daha gelişmiş img2img akışı; çoklu görsel yükleme, **referans özne modu** (aynı kişi/köpek/nesneyi farklı senaryoda üretme) ve detaylı prompt ile profesyonel görsel üretimi.

**Ne işlemler yapılır:**
- **Kaynak görsel(ler):** Bir veya birden fazla fotoğraf yüklenir. Referans özne modu açıksa genelde tek görsel kullanılır (öznenin net göründüğü fotoğraf).
- **Referans özne modu (checkbox):** Açıldığında sistem görseldeki **özneyi** (köpek, kişi, nesne) referans alır; kullanıcının yazdığı **senaryoya** göre aynı özneyi yeni sahnede üretir (koşarken, astronot gibi, golden hour, minimal stüdyo vb.). Sadece arka plan değişimi değil; yeni poz, açı ve ortam üretilir.
- **Senaryo / Düzenleme talimatı:** Türkçe veya İngilizce yazılabilir. Referans özne modunda Türkçe metin Groq ile İngilizceye çevrilir; tam prompt backend’de “özneyi incele, aynı özneyi şu senaryoda oluştur” şeklinde birleştirilir.
- **Hızlı senaryo butonları:** “Koşarken”, “Yatarken”, “Golden hour”, “Minimal stüdyo” gibi hazır senaryolar tek tıkla prompt alanına yazılır.
- **Gönderi türü ve işlem sonrası:** Feed/Hikaye seçimi; Taslak, Hemen yayınla veya Zamanla. İsteğe bağlı logo overlay.

**Nasıl çalışır:** Form `storeAdvanced`’a gider. `use_reference_subject` işaretliyse yalnızca ilk görsel kullanılır; prompt `buildReferenceSubjectPromptForAdvanced` ile İngilizce tam talimata dönüştürülür ve `skip_prompt_translate` ile tekrar çeviri yapılmaz. AI’a `edit_image` çağrısı yapılır; dönen görsel indirilip `storage`’a yazılır, caption/hashtag üretilir ve `Post` kaydı oluşturulur. Çoklu görsel yüklendiyse (referans modu kapalı) her biri ayrı ayrı işlenip ayrı post olarak kaydedilir.

---

## 7. Toplu İçerik (Posts Bulk)

![Toplu İçerik](projeresim/posts-bulk.png)

**Sayfanın amacı:** Birden fazla görseli tek seferde yükleyip toplu olarak AI ile işlemek; her görsel için ayrı caption/hashtag ve isteğe bağlı düzenleme ile çok sayıda gönderi oluşturmak.

**Ne işlemler yapılır:**
- **Çoklu dosya seçimi:** Kullanıcı bir veya daha fazla görsel seçer (sürükle-bırak veya dosya seçici).
- **Ortak ayarlar:** Gönderi türü (Feed/Hikaye), genel düzenleme talimatı veya tema (örn. “ürün stüdyo arka planında”) tüm görseller için uygulanabilir.
- **Toplu işlem:** Her görsel sırayla sunucuya işlenir; AI düzenleme (varsa) ve caption/hashtag üretimi yapılır; her biri için bir `Post` kaydı oluşturulur (genelde taslak).
- **Sonuç:** “X gönderi oluşturuldu” mesajı; kullanıcı gönderi listesine yönlendirilir veya önizleme sayfasına gider.

**Nasıl çalışır:** Form çoklu `images[]` ile gönderilir; backend döngüde her dosyayı ayrı ayrı işler (upload, AI, Post::create). Toplu işlem uzun sürebileceği için bazen kuyruk (queue) veya arka planda işlem planlanabilir; mevcut yapıda senkron da olabilir.

---

## 8. Carousel (Çoklu Slayt) Gönderi

![Carousel Gönderi](projeresim/posts-carousel.png)

**Sayfanın amacı:** Instagram’da tek gönderide birden fazla görsel (carousel/slayt) oluşturmak; görselleri sırayla yükleyip tek caption ile yayınlamak.

**Ne işlemler yapılır:**
- **Birden fazla görsel ekleme:** Carousel için 2–10 arası görsel yüklenir; sıralama sürükle-bırak veya sıra numarası ile değiştirilebilir.
- **Ortak caption ve hashtag:** Tüm slaytlar için tek metin ve hashtag; AI ile üretilebilir veya manuel yazılır.
- **Gönderi türü:** Carousel için genelde Feed seçilir.
- **Önizleme:** Slayt sırası ve görsellerin nasıl görüneceği gösterilir.
- **Kaydet / Zamanla / Yayınla:** Carousel post veritabanında özel bir tip veya ilişkili medya kayıtlarıyla tutulur; yayınlama sırasında Instagram Graph API’nin carousel endpoint’i kullanılır.

**Nasıl çalışır:** Carousel için genelde `posts` tablosunda `type = carousel` veya ayrı bir `post_media` tablosunda sıralı medya saklanır. Yayınlama anında tüm görsel URL’leri Instagram’a tek istekte (veya sırayla) gönderilir; API carousel oluşturur.

---

## 9. Video / Reels

![Video / Reels](projeresim/posts-video.png)

**Sayfanın amacı:** Video veya Reels içeriği yüklemek, isteğe bağlı AI ile işlemek ve Instagram’a video/reel olarak planlamak veya yayınlamak.

**Ne işlemler yapılır:**
- **Video yükleme:** Kullanıcı bir video dosyası seçer (format/süre sınırları uygulama ayarlarına bağlı).
- **Başlık / açıklama:** Reels için caption ve hashtag girilir veya AI ile üretilir.
- **İşlem sonrası:** Taslak, zamanla veya hemen yayınla. Instagram Reels API veya video yükleme endpoint’i ile sunucuya gönderilir.

**Nasıl çalışır:** Video dosyası `storage`’a yüklenir; büyük dosyalar için chunk upload veya arka planda işlem kullanılabilir. `Post` kaydında `type = reel` veya `video` ve medya yolu saklanır. Yayınlama sırasında Instagram’ın video/reel yükleme akışı çağrılır (süre ve format kısıtlarına dikkat).

---

## 10. Takvim (Calendar)

![Takvim](projeresim/calendar.png)

**Sayfanın amacı:** Zamanlanmış ve yayınlanmış gönderileri takvim görünümünde göstermek; hangi günde ne paylaşılacağını veya paylaşıldığını görsel olarak görmek.

**Ne işlemler yapılır:**
- **Ay/hafta görünümü:** Tarih hücrelerinde o güne planlanmış veya yayınlanmış gönderi sayısı veya küçük önizlemeler gösterilir.
- **Tarihe tıklama:** İlgili günün gönderileri listelenir; düzenleme veya zamanlama değişikliği yapılabilir.
- **Renk veya etiket:** Taslak, zamanlanmış, yayınlandı durumlarına göre farklı renk/ikon kullanılabilir.

**Nasıl çalışır:** Backend’den kullanıcının `scheduled_date` veya `published_at` değerlerine göre ay/hafta aralığındaki gönderiler JSON veya HTML olarak döner; frontend’de takvim kütüphanesi (örn. FullCalendar) veya özel grid ile render edilir.

---

## 11. Analitik (Analytics)

![Analitik](projeresim/analytics.png)

**Sayfanın amacı:** Instagram hesabına ait veya PostPilot üzerinden yayınlanan gönderilerin performansını (beğeni, yorum, erişim vb.) özetlemek; basit grafik ve tablolarla sunmak.

**Ne işlemler yapılır:**
- **Metrikler:** Gönderi başına veya toplam beğeni, yorum, kaydetme, erişim; takipçi artışı (veri Instagram API’den alınabiliyorsa).
- **Tarih aralığı:** Belirli bir ay veya tarih aralığı seçilerek filtreleme.
- **Grafikler:** Çizgi veya çubuk grafiklerle zaman içindeki performans; en iyi performans gösteren gönderiler listesi.

**Nasıl çalışır:** Instagram Graph API’den medya insights ve hesap metrikleri çekilir; veritabanında cache’lenebilir. `analytics:fetch` gibi bir komut periyodik çalışarak veriyi güncelleyebilir. Frontend bu veriyi alıp chart kütüphanesi ile gösterir.

---

## 12. Faturalandırma (Billing)

![Faturalandırma](projeresim/billing.png)

**Sayfanın amacı:** Kullanıcının abonelik planını, fatura geçmişini ve ödeme yöntemini yönetmesi; plan yükseltme/düşürme ve fatura indirme.

**Ne işlemler yapılır:**
- **Mevcut plan:** Ücretsiz / Pro / İşletme gibi plan adı ve özellik limitleri (örn. aylık gönderi sayısı, AI kredi).
- **Fatura geçmişi:** Geçmiş aylara ait faturalar listelenir; indirme veya görüntüleme linki.
- **Ödeme yöntemi:** Kredi kartı veya Stripe/Iyzico ile kayıtlı ödeme yöntemi; güncelleme veya ekleme.
- **Plan değiştir:** Yükseltme/düşürme butonları; Stripe/Iyzico checkout veya portal’a yönlendirme.

**Nasıl çalışır:** Abonelik ve fatura bilgisi `subscriptions`, `invoices` veya paket tablolarında tutulur; Stripe/Iyzico webhook’ları ile ödeme sonuçları senkronize edilir. Faturalandırma sayfası bu veriyi okuyup kullanıcıya sunar.

---

## 13. Ayarlar — Genel (Settings)

![Ayarlar — Genel](projeresim/settings.png)

**Sayfanın amacı:** Kullanıcı profil bilgileri, abonelik özeti ve ayarlar sayfalarına giriş (sekme veya linkler); genel hesap yönetimi.

**Ne işlemler yapılır:**
- **Profil kartı:** İsim, e-posta, profil fotoğrafı (varsa); düzenleme linki.
- **Abonelik durumu:** Mevcut plan, kullanılan limit (örn. AI kredi, gönderi sayısı), plan yükseltme linki.
- **Sekmeler / menü:** “Günlük İçerik”, “AI Anahtarları”, “Instagram Hesabı”, “Logo” gibi alt sayfalara geçiş.
- **Genel tercihler:** Dil, bildirim gibi ayarlar (uygulama destekliyorsa).

**Nasıl çalışır:** `UserSettingController` ve `settings/index` view; kullanıcı modeli ve ilişkili ayarlar (ör. `UserDailyContentTheme`, `UserAiKey`) yüklenir. Her sekme ayrı form veya sayfa olabilir; formlar POST ile ilgili update metoduna gider.

---

## 14. Ayarlar — Günlük İçerik

![Ayarlar — Günlük İçerik](projeresim/settings-gunluk-icerik.png)

**Sayfanın amacı:** Her gün aynı konuda otomatik paylaşım yapacak “günlük içerik” özelliğini yapılandırmak; konu metni, referans görsel ve paylaşım saati belirlemek.

**Ne işlemler yapılır:**
- **Konu (topic):** Günlük paylaşımın teması yazılır (örn. “köpeğim”, “kahve keyfi”, “ürün tanıtımı”). AI bu konuya göre caption ve görsel üretiminde rehber alır.
- **Referans görsel:** İsteğe bağlı. Yüklerseniz AI görseldeki **özneyi** (köpek, kişi, ürün) analiz eder; her gün aynı özneyi farklı senaryoda üretir (koşarken, yatarken, golden hour, minimal stüdyo vb.). Sadece arka plan değişmez; yeni poz ve sahne üretilir.
- **Paylaşım saati:** Her gün gönderinin yayınlanacağı saat (örn. 09:00). Sunucu saati ile karşılaştırılır.
- **Gönderi türü:** Feed veya Hikaye.
- **Aktif/Pasif:** Günlük içerik açık veya kapalı.
- **Şimdi paylaş:** Test için bir kez anında paylaşım tetikler; `daily-content:publish` komutu `--ignore-time` ve `--ignore-posted` ile çağrılır.

**Nasıl çalışır:** Ayarlar `user_daily_content_themes` tablosunda kullanıcıya göre saklanır. Sunucuda periyodik (örn. her 15 dakika) çalışan `daily-content:publish` komutu aktif kullanıcıları ve paylaşım saatlerini kontrol eder; saati gelen ve o gün henüz paylaşım yapılmamış kullanıcılar için görsel + caption üretilir ve Instagram’a gönderilir. Referans görsel varsa `buildReferenceImagePrompt` ile senaryo çeşitliliği eklenir.

---

## 15. Ayarlar — AI Anahtarları

![Ayarlar — AI Anahtarları](projeresim/settings-ai-key.png)

**Sayfanın amacı:** Kullanıcının kendi AI sağlayıcı API anahtarlarını (Gemini, Leonardo, OpenAI, Groq vb.) girmesi; böylece sistem kotası yerine kendi kotasını kullanması ve failover’da öncelikli olması.

**Ne işlemler yapılır:**
- **Sağlayıcı listesi:** Gemini, Leonardo, Midjourney/MidAPI, OpenAI, Groq vb. her biri için “API Anahtarı” alanı.
- **Kaydet:** Anahtarlar şifrelenerek veya güvenli şekilde `user_ai_keys` tablosuna yazılır; `is_active` ile açılıp kapatılabilir.
- **Öncelik / sıra:** Bazı arayüzlerde sürükle-bırak ile hangi sağlayıcının önce deneneceği belirlenir (Gemini önce, sonra Leonardo gibi).
- **Bilgi metni:** Her sağlayıcı için “Anahtarı nereden alırım?” linki veya kısa açıklama.

**Nasıl çalışır:** `AiGenerationService` önce kullanıcının aktif anahtarlarını çeker; her istekte sırayla bu sağlayıcıları dener. Anahtar varsa o sağlayıcı kullanılır; yoksa veya hata verirse sistem/site anahtarlarına veya diğer kullanıcı anahtarlarına geçilir (failover).

---

## 16. Ayarlar — Instagram Hesabı

![Ayarlar — Instagram Hesabı](projeresim/user-settings-insragtam-account.png)

**Sayfanın amacı:** Instagram hesabını PostPilot’a bağlamak; OAuth (Meta Graph) veya kullanıcı adı/şifre (private API) ile giriş yapmak ve bağlantı durumunu yönetmek.

**Ne işlemler yapılır:**
- **OAuth ile bağlan:** “Instagram ile Giriş” veya “Meta ile Bağlan” butonu; kullanıcı Meta’ya yönlendirilir, izin verir, callback ile `instagram_access_token` ve `instagram_account_id` kaydedilir.
- **Kullanıcı adı / şifre (Private API):** Alternatif olarak kullanıcı adı ve şifre alanları; backend `InstagramPrivateService` ile oturum açar, cookie/session şifrelenerek `instagram_private_session` alanında saklanır.
- **Bağlı hesap bilgisi:** Bağlandıktan sonra kullanıcı adı ve profil fotoğrafı gösterilir; “Bağlantıyı kaldır” ile token/session silinir.
- **Hata mesajları:** “MAC is invalid”, token süresi doldu vb. durumlarda kullanıcıya yeniden bağlanması söylenir.

**Nasıl çalışır:** OAuth akışı `InstagramController` ve Meta redirect/callback ile yönetilir; token veritabanında saklanır. Private API’de login isteği atılır, dönen cookie’ler Crypt ile şifrelenip `users.instagram_private_session`’a yazılır. Yayınlama sırasında hangi yöntem aktifse ona göre `InstagramService` veya `InstagramPrivateService` kullanılır.

---

## 17. Özel Günler (Special Days)

![Özel Günler](projeresim/special-days.png)

**Sayfanın amacı:** Ulusal bayramlar, sezonlar ve özel günlerde (Yılbaşı, Kadınlar Günü, Ramazan vb.) otomatik içerik önerileri veya hazır şablonlar sunmak; kullanıcının bu günlere özel paylaşım planlamasına yardımcı olmak.

**Ne işlemler yapılır:**
- **Takvim / liste:** Önceden tanımlı özel günler listelenir; tarih ve kısa açıklama.
- **Öneri içerik:** Her gün için örnek caption, hashtag veya görsel konsepti; “Bu içeriği kullan” veya “Zamanla” ile doğrudan gönderi oluşturulabilir.
- **Hatırlatma:** Yaklaşan özel günler için bildirim veya dashboard uyarısı (uygulama destekliyorsa).

**Nasıl çalışır:** Özel günler veritabanında veya config’de sabit liste olarak tutulur; `special-days:publish` gibi bir komut belirli günlerde otomatik içerik oluşturabilir. Sayfa bu listeyi çekip kullanıcıya gösterir; “kullan” tıklandığında ilgili tema ile post oluşturma akışı tetiklenir.

---

## 18. Karşılama DM (Welcome DM)

![Karşılama DM](projeresim/welcome-dm.png)

**Sayfanın amacı:** Yeni takipçılara otomatik hoş geldin mesajı (DM) göndermeyi yapılandırmak; mesaj metnini ve açık/kapalı durumunu ayarlamak.

**Ne işlemler yapılır:**
- **Açık/Kapalı:** “Karşılama DM’i etkinleştir” gibi bir switch; paket özelliği (örn. `welcome_dm_enabled`) ile sınırlı olabilir.
- **Mesaj şablonu:** Gönderilecek DM metni; kişiselleştirme için `{username}` gibi placeholder’lar kullanılabilir.
- **Kaydet:** Ayar kullanıcı veya site genelinde saklanır.
- **Test:** “Test mesajı gönder” ile kendi hesabına örnek DM atılabilir.

**Nasıl çalışır:** Periyodik `dm:check-new-followers` (veya benzeri) komutu yeni takipçileri tespit eder; henüz DM gönderilmemiş kullanıcılara Instagram DM API ile mesaj atar. Mesaj şablonu ve açık/kapalı durumu veritabanından okunur.

---

## 19. Admin — Dashboard

![Admin Dashboard](projeresim/admin-dashboard.png)

**Sayfanın amacı:** Site yöneticisinin tüm sistemine genel bakış; kullanıcı sayısı, gönderi sayısı, zamanlanmış kuyruk ve hızlı yönetim aksiyonları.

**Ne işlemler yapılır:**
- **Özet kartları:** Toplam kullanıcı, toplam gönderi, zamanlanmış gönderi sayısı vb.
- **Zamanlanmış gönderi listesi:** Tüm kullanıcıların zamanlanmış gönderileri; kullanıcı adı, gönderi ID, yayın tarihi/saati, durum. Gerekirse düzenleme veya iptal.
- **Hızlı komutlar:** Migration çalıştır, cache temizle, `schedule:run` veya `posts:publish` tetikle (token veya yetki ile korunmuş).
- **Menü:** Kullanıcı yönetimi, abonelikler, sistem ayarları, AI sağlayıcılar gibi alt sayfalara link.

**Nasıl çalışır:** Sadece admin rolüne sahip kullanıcılar erişir; middleware ile kontrol. Dashboard verileri `User::count()`, `Post::count()`, zamanlanmış post sorguları ile toplanır. Komut tetikleme `Artisan::call()` veya güvenli bir endpoint ile yapılır.

---

## 20. Admin — Kullanıcı Yönetimi

![Admin — Kullanıcı](projeresim/admin-user.png)

**Sayfanın amacı:** Kayıtlı kullanıcıları listelemek, arama yapmak, kullanıcı detayını görüntülemek ve gerekirse düzenlemek (rol, durum, paket vb.).

**Ne işlemler yapılır:**
- **Kullanıcı listesi:** Tablo veya kart görünümü; e-posta, ad, kayıt tarihi, abonelik planı, son giriş.
- **Arama / filtre:** E-posta veya ada göre arama; plana veya duruma göre filtre.
- **Detay:** Bir kullanıcıya tıklanınca profil, gönderileri, AI anahtarları, Instagram bağlantı durumu görüntülenir.
- **Düzenleme:** Rol atama, plan değiştirme, hesap askıya alma (uygulama destekliyorsa).

**Nasıl çalışır:** Admin controller kullanıcı listesini sayfalar; filtre parametreleri ile sorgu daraltılır. Detay sayfası `User` ve ilişkili modelleri yükler.

---

## 21. Admin — Abonelikler (Subscriptions)

![Admin — Abonelikler](projeresim/admin-subscriptions.png)

**Sayfanın amacı:** Abonelik planlarını (paketleri) ve özellik limitlerini yönetmek; hangi planın ne sunduğunu görmek ve düzenlemek.

**Ne işlemler yapılır:**
- **Plan listesi:** Ücretsiz, Pro, İşletme gibi planlar; aylık/yıllık fiyat, AI kredi limiti, gönderi limiti, özellik bayrakları (günlük içerik, karşılama DM, video vb.).
- **Düzenleme:** Plan adı, fiyat, limitler ve özellik açık/kapalı alanları form ile güncellenir.
- **Yeni plan ekleme:** Yeni paket oluşturma; Stripe/Iyzico ürün/fiyat ID’leri bağlanabilir.

**Nasıl çalışır:** `packages` ve `package_features` (veya benzeri) tabloları kullanılır; admin CRUD işlemleri ile planlar güncellenir. Kullanıcı tarafında bu planlara göre özellik kilidi (örn. `canEditImage()`, `canUseDailyContent()`) uygulanır.

---

## 22. Admin — Sistem Ayarları

![Admin — Sistem Ayarları](projeresim/admin-system-settings.png)

**Sayfanın amacı:** Uygulama genelinde kullanılan site ayarlarını (site adı, varsayılan AI sağlayıcı, Groq API anahtarı, e-posta ayarları vb.) yönetmek.

**Ne işlemler yapılır:**
- **Ayar listesi:** Key-value çiftleri (örn. `groq_api_key`, `site_name`, `mail_driver`). Değerler form ile düzenlenir.
- **Kategoriler:** Genel, E-posta, AI, Ödeme gibi gruplar halinde gösterilebilir.
- **Kaydet:** Değerler `settings` tablosuna veya `.env` override eden bir yapıya yazılır; cache temizlenir.

**Nasıl çalışır:** `Setting` modeli veya config dosyaları okunur/yazılır; hassas anahtarlar şifrelenebilir. Değişiklik sonrası `config:clear` veya cache invalidation yapılır.

---

## 23. Admin — Ayarlar (Genel Admin Ayarları)

![Admin — Ayarlar](projeresim/admin-settings.png)

**Sayfanın amacı:** Admin paneline özel ayarlar; örneğin varsayılan sayfa, bildirim tercihleri, bakım modu veya API erişim limitleri.

**Ne işlemler yapılır:**
- **Bakım modu:** Siteyi “bakımda” olarak işaretleme; sadece admin erişebilir.
- **Token / güvenlik:** Admin araçları için token değiştirme (örn. `admin-tools.php?token=...`).
- **Diğer tercihler:** Log saklama süresi, hata raporlama açık/kapalı vb.

**Nasıl çalışır:** Bu ayarlar da `settings` veya config’de tutulur; middleware veya helper ile okunur (bakım modu kontrolü, token doğrulama).

---

## 🛠 Teknolojiler ve Kurulum

### Kullanılan teknolojiler

- **Backend:** PHP 8.x, Laravel 10/11  
- **Veritabanı:** MySQL  
- **AI:** Google Gemini, Leonardo AI, Midjourney (MidAPI), OpenAI, Groq (çeviri), Pollinations (yedek)  
- **Frontend:** Blade, Bootstrap, vanilla JS  
- **Sunucu:** Windows Server (IIS/Plesk) veya Linux (Apache/Nginx)  

### Kurulum (özet)

1. **Gereksinimler:** PHP 8.0+, Composer, MySQL.  
2. **Projeyi alın:** `git clone <repo-url>` ve `composer install --no-dev`.  
3. **Ortam:** `.env` oluşturun; `APP_KEY`, veritabanı, `APP_URL`, AI ve Instagram API anahtarlarını doldurun.  
4. **Veritabanı:** `php artisan migrate --force`  
5. **Storage:** `php artisan storage:link`  
6. **Web kökü:** Document root `public` klasörü olacak şekilde ayarlayın.  
7. **Zamanlanmış görevler:** `posts:publish` ve `daily-content:publish` komutlarını cron veya Plesk Scheduled Task ile periyodik çalıştırın (örn. her 1–5 dakika).  

Detaylı kurulum ve sunucu notları için proje içindeki teknik dokümantasyona bakın.

---

## 📬 İletişim

**CagApps**  
E-posta: [info@cagapps.app](mailto:info@cagapps.app)  
Web: [cagapps.app](https://cagapps.app)

---

*PostPilot — Fotoğrafınızı yükleyin, AI gerisini halletsin.*

© 2026 CagApps. Tüm hakları saklıdır.
