<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SpecialDay;

class SpecialDaySeeder extends Seeder
{
    public function run()
    {
        // First, let's remove the old Jan 1st New Year if it exists
        // But since we use updateOrCreate, we can just repurpose the slug or delete it.
        // User wants Jan 1st removed.
        SpecialDay::where('slug', 'new_year')->where('month', 1)->where('day', 1)->delete();

        $days = [
            [
                'name'            => 'Hayırlı Cumalar',
                'slug'            => 'friday_blessing',
                'scope'           => 'religious',
                'date_type'       => 'weekly',
                'day_of_week'     => 5, // Friday
                'month'           => null, 'day' => null,
                'default_prompt'  => '"Hayırlı Cumalar" mesajı ile profesyonel, manevi ve huzur veren bir Instagram story tasarımı. Zarif hat sanatı, çiçek motifleri veya cami silueti, pastel tonlar, günün anlam ve önemine uygun şık tasarım.',
                'default_hashtags'=> '#HayırlıCumalar #Cuma #MübarekOlsun #Dua #Huzur',
                'icon'            => '🕌',
                'default_post_type' => 'story',
            ],
            // ─── MİLLİ BAYRAMLAR ───────────────────────────────────────────────
            [
                'name'            => 'Cumhuriyet Bayramı',
                'slug'            => 'republic_day',
                'scope'           => 'national',
                'date_type'       => 'fixed',
                'month'           => 10, 'day' => 29,
                'default_prompt'  => 'Türk bayrağı, Atatürk portresi ve "29 Ekim Cumhuriyet Bayramımız Kutlu Olsun" yazısı ile profesyonel, modern ve vatansever bir Instagram story tasarımı. Kırmızı-beyaz renk paleti, altın vurgular, şık tipografi.',
                'default_hashtags'=> '#29Ekim #CumhuriyetBayramı #CumhuriyetinYüzüncüYılı #Atatürk #TürkiyeCumhuriyeti',
                'icon'            => '🇹🇷',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Atatürk\'ü Anma, Gençlik ve Spor Bayramı',
                'slug'            => 'youth_day',
                'scope'           => 'national',
                'date_type'       => 'fixed',
                'month'           => 5, 'day' => 19,
                'default_prompt'  => '"19 Mayıs Atatürk\'ü Anma, Gençlik ve Spor Bayramı Kutlu Olsun" temalı, genç ve dinamik Instagram story. Türk bayrağı, spor ve gençlik görselleri, modern tasarım.',
                'default_hashtags'=> '#19Mayıs #GençlikVeSporBayramı #Atatürk #GençTürkiye',
                'icon'            => '🏃',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Ulusal Egemenlik ve Çocuk Bayramı',
                'slug'            => 'childrens_day',
                'scope'           => 'national',
                'date_type'       => 'fixed',
                'month'           => 4, 'day' => 23,
                'default_prompt'  => '"23 Nisan Ulusal Egemenlik ve Çocuk Bayramı Kutlu Olsun" temalı, renkli ve neşeli Instagram story. Çocuk siluetleri, balonlar, Türk bayrağı, pastel renkler, şenlikli tasarım.',
                'default_hashtags'=> '#23Nisan #ÇocukBayramı #UlusalEgemenlik #Atatürk',
                'icon'            => '🎈',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Zafer Bayramı',
                'slug'            => 'victory_day',
                'scope'           => 'national',
                'date_type'       => 'fixed',
                'month'           => 8, 'day' => 30,
                'default_prompt'  => '"30 Ağustos Zafer Bayramı Kutlu Olsun" mesajı ile Türk bayrağı, asker siluetleri ve zafer temalı profesyonel Instagram story. Kırmızı-beyaz-altın renk paleti, güçlü ve etkileyici tasarım.',
                'default_hashtags'=> '#30Ağustos #ZaferBayramı #BüyükZafer #Atatürk #Türkiye',
                'icon'            => '⚔️',
                'default_post_type' => 'story',
            ],

            // ─── DİNİ BAYRAMLAR (2026 için güncellendi) ───────────────────────
            [
                'name'            => 'Ramazan Bayramı',
                'slug'            => 'eid_al_fitr',
                'scope'           => 'religious',
                'date_type'       => 'fixed',
                'month'           => 3, 'day' => 20, // 2026 başlangıç
                'default_prompt'  => '"Ramazan Bayramınız Mübarek Olsun" temalı, sıcak ve manevi Instagram story. Hilal ve yıldız, fener, altın-yeşil renk paleti, zarif İslami motifler, şık tipografi.',
                'default_hashtags'=> '#RamazanBayramı #BayramMübarek #EidMubarak #Bayram',
                'icon'            => '🌙',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Kurban Bayramı',
                'slug'            => 'eid_al_adha',
                'scope'           => 'religious',
                'date_type'       => 'fixed',
                'month'           => 5, 'day' => 27, // 2026 başlangıç
                'default_prompt'  => '"Kurban Bayramınız Mübarek Olsun" temalı, sıcak ve manevi Instagram story. Hilal, fener, altın-yeşil renk paleti, zarif İslami motifler, aile ve birlik teması.',
                'default_hashtags'=> '#KurbanBayramı #BayramMübarek #EidAlAdha #Bayram',
                'icon'            => '🐑',
                'default_post_type' => 'story',
            ],

            // ─── ULUSLARARASI VE DİĞER ÖZEL GÜNLER ──────────────────────────────
            [
                'name'            => 'Yılbaşı',
                'slug'            => 'new_year_eve', // Changed slug to avoid confusion
                'scope'           => 'international',
                'date_type'       => 'fixed',
                'month'           => 12, 'day' => 31,
                'default_prompt'  => '"Yılbaşınız Kutlu Olsun! Happy New Year!" temalı, kutlama atmosferli Instagram story. Havai fişekler, konfeti, altın-gümüş renk paleti, şık tasarım.',
                'default_hashtags'=> '#Yılbaşı #MutluYıllar #HappyNewYear #2027 #Hoşgeldin2027',
                'icon'            => '🎆',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Sevgililer Günü',
                'slug'            => 'valentines_day',
                'scope'           => 'international',
                'date_type'       => 'fixed',
                'month'           => 2, 'day' => 14,
                'default_prompt'  => '"Sevgililer Günün Kutlu Olsun" temalı, romantik ve şık Instagram story. Kırmızı kalpler, güller, pembe-kırmızı renk paleti, zarif tipografi, aşk teması.',
                'default_hashtags'=> '#SevgililerGünü #ValentinesDay #Aşk #Love',
                'icon'            => '❤️',
                'default_post_type' => 'story',
            ],
            [
                'name'            => '8 Mart Dünya Kadınlar Günü',
                'slug'            => 'womens_day',
                'scope'           => 'international',
                'date_type'       => 'fixed',
                'month'           => 3, 'day' => 8,
                'default_prompt'  => '"8 Mart Dünya Kadınlar Günü Kutlu Olsun" temalı, güçlü ve ilham verici Instagram story. Mor-pembe renk paleti, çiçekler, kadın silueti, feminist ve modern tasarım.',
                'default_hashtags'=> '#8Mart #KadınlarGünü #WomensDay #KadınGücü',
                'icon'            => '💜',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Paskalya (Easter)',
                'slug'            => 'easter',
                'scope'           => 'international',
                'date_type'       => 'fixed',
                'month'           => 4, 'day' => 5, // 2026 için
                'default_prompt'  => '"Mutlu Paskalyalar! Happy Easter!" temalı, renkli ve taze Instagram story. Paskalya yumurtaları, tavşanlar, bahar çiçekleri, pastel renkler, neşeli tasarım.',
                'default_hashtags'=> '#Paskalya #Easter #HappyEaster #Bahar',
                'icon'            => '🐰',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Anneler Günü',
                'slug'            => 'mothers_day',
                'scope'           => 'international',
                'date_type'       => 'relative',
                'month'           => 5, 'week_of_month' => 2, 'day_of_week' => 0,
                'default_prompt'  => '"Anneler Günün Kutlu Olsun" temalı, sıcak ve duygusal Instagram story. Çiçekler, kalpler, pembe-beyaz renk paleti, anne-çocuk silueti, zarif ve sevgi dolu tasarım.',
                'default_hashtags'=> '#AnnelerGünü #MothersDay #Annem #Sevgi',
                'icon'            => '🌸',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Babalar Günü',
                'slug'            => 'fathers_day',
                'scope'           => 'international',
                'date_type'       => 'relative',
                'month'           => 6, 'week_of_month' => 3, 'day_of_week' => 0,
                'default_prompt'  => '"Babalar Günün Kutlu Olsun" temalı, sıcak ve erkeksi Instagram story. Mavi-lacivert renk paleti, baba-çocuk silueti, kravat veya şapka motifi, güçlü ve sevgi dolu tasarım.',
                'default_hashtags'=> '#BabalarGünü #FathersDay #Babam #Sevgi',
                'icon'            => '👔',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Cadılar Bayramı (Halloween)',
                'slug'            => 'halloween',
                'scope'           => 'international',
                'date_type'       => 'fixed',
                'month'           => 10, 'day' => 31,
                'default_prompt'  => '"Happy Halloween!" temalı, eğlenceli ve hafif ürkütücü Instagram story. Bal kabakları, yarasalar, turuncu-siyah renk paleti, gotik ve modern tasarım.',
                'default_hashtags'=> '#Halloween #CadılarBayramı #TrickOrTreat #Eğlence',
                'icon'            => '🎃',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Öğretmenler Günü',
                'slug'            => 'teachers_day',
                'scope'           => 'national',
                'date_type'       => 'fixed',
                'month'           => 11, 'day' => 24,
                'default_prompt'  => '"24 Kasım Öğretmenler Günü Kutlu Olsun" temalı Instagram story. Kitap, kalem, elma motifleri, sarı-mavi renk paleti, eğitim teması, sıcak ve teşekkür dolu tasarım.',
                'default_hashtags'=> '#ÖğretmenlerGünü #TeachersDay #Öğretmenim',
                'icon'            => '📚',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Noel (Christmas)',
                'slug'            => 'christmas',
                'scope'           => 'international',
                'date_type'       => 'fixed',
                'month'           => 12, 'day' => 25,
                'default_prompt'  => '"Mutlu Noeller! Merry Christmas!" temalı, sıcak ve ışıltılı Instagram story. Çam ağacı, kar taneleri, kırmızı-yeşil-altın renk paleti, şık ve huzurlu tasarım.',
                'default_hashtags'=> '#Noel #Christmas #MerryChristmas #MutluYıllar',
                'icon'            => '🎄',
                'default_post_type' => 'story',
            ],

            // ─── ŞEHİR KURTULUŞ GÜNLERİ ────────────────────────────────────────
            [
                'name'            => 'İzmir\'in Kurtuluşu',
                'slug'            => 'izmir_liberation',
                'scope'           => 'regional',
                'date_type'       => 'fixed',
                'month'           => 9, 'day' => 9,
                'region'          => 'izmir', 'region_type' => 'city',
                'default_prompt'  => '"9 Eylül İzmir\'in Kurtuluşu Kutlu Olsun" temalı Instagram story. İzmir körfezi, Saat Kulesi, Türk bayrağı, mavi-beyaz renk paleti, deniz teması.',
                'default_hashtags'=> '#9Eylül #İzmir #Kurtuluş',
                'icon'            => '🏙️',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Ankara\'nın Başkent Oluşu',
                'slug'            => 'ankara_capital',
                'scope'           => 'regional',
                'date_type'       => 'fixed',
                'month'           => 10, 'day' => 13,
                'region'          => 'ankara', 'region_type' => 'city',
                'default_prompt'  => '"13 Ekim Ankara\'nın Başkent Oluşu Kutlu Olsun" temalı Instagram story. Anıtkabir, başkent teması, Türk bayrağı.',
                'default_hashtags'=> '#13Ekim #Ankara #Başkent',
                'icon'            => '🏛️',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'İstanbul\'un Kurtuluşu',
                'slug'            => 'istanbul_liberation',
                'scope'           => 'regional',
                'date_type'       => 'fixed',
                'month'           => 10, 'day' => 6,
                'region'          => 'istanbul', 'region_type' => 'city',
                'default_prompt'  => '"6 Ekim İstanbul\'un Kurtuluşu Kutlu Olsun" temalı Instagram story. Boğaz kıyısı, Kız Kulesi, Türk bayrağı.',
                'default_hashtags'=> '#6Ekim #İstanbul #Kurtuluş',
                'icon'            => '🌉',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Antalya\'nın Kurtuluşu',
                'slug'            => 'antalya_liberation',
                'scope'           => 'regional',
                'date_type'       => 'fixed',
                'month'           => 7, 'day' => 5,
                'region'          => 'antalya', 'region_type' => 'city',
                'default_prompt'  => '"5 Temmuz Antalya\'nın Kurtuluşu Kutlu Olsun" temalı Instagram story. Deniz, güneş ve Türk bayrağı.',
                'default_hashtags'=> '#5Temmuz #Antalya #Kurtuluş',
                'icon'            => '🌊',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Ödemiş\'in Kurtuluşu',
                'slug'            => 'odemis_liberation',
                'scope'           => 'regional',
                'date_type'       => 'fixed',
                'month'           => 9, 'day' => 3, // Fixed from 4th to 3rd
                'region'          => 'ödemiş', 'region_type' => 'district',
                'default_prompt'  => '"3 Eylül Ödemiş\'in Kurtuluşu Kutlu Olsun" temalı Instagram story. İzmir-Ödemiş yerel teması ve Türk bayrağı.',
                'default_hashtags'=> '#3Eylül #Ödemiş #Kurtuluş',
                'icon'            => '🏡',
                'default_post_type' => 'story',
            ],
            [
                'name'            => 'Bergama\'nın Kurtuluşu',
                'slug'            => 'bergama_liberation',
                'scope'           => 'regional',
                'date_type'       => 'fixed',
                'month'           => 9, 'day' => 14,
                'region'          => 'bergama', 'region_type' => 'district',
                'default_prompt'  => '"14 Eylül Bergama\'nın Kurtuluşu Kutlu Olsun" temalı Instagram story. Antik kenti ve Türk bayrağı.',
                'default_hashtags'=> '#14Eylül #Bergama #Kurtuluş',
                'icon'            => '🏛️',
                'default_post_type' => 'story',
            ],
        ];

        foreach ($days as $day) {
            SpecialDay::updateOrCreate(['slug' => $day['slug']], $day);
        }

        $this->command->info('✅ ' . count($days) . ' özel gün güncellendi/eklendi.');
    }
}
