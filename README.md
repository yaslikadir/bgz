
O standart, herkesin projesinde duran sıkıcı Laravel README'sini çöpe atıyoruz! Senin projene yakışır, "Ben devasa bir laboratuvar ve kalite yönetim ERP sistemiyim" diye bağıran, okuyanın saygı duyacağı afilli bir README hazırladım.

Bunu doğrudan kopyalayıp reponun içindeki README.md dosyasına yapıştırabilirsin. 😎

🌍 Proje Hakkında (Boğaziçi / Akademi Çevre LIMS & ERP)



🌍 Proje Hakkında (LIMS & ERP)

Bu proje; endüstriyel atık yönetimi, kalite yönetim sistemleri (QMS) ve kapsamlı laboratuvar süreçlerini (LIMS) tek bir çatı altında toplayan, özel geliştirilmiş bir otomasyon sistemidir. Manuel ve hataya açık operasyonları ortadan kaldırarak; numune takibinden cihaz bakımına, yetkilendirme katmanlarından bakanlık entegrasyonlarına kadar tüm süreçleri dijitalleştirir.

Sistem, personelin günlük iş yükünü hafifletmek için tasarlanmış arka plan işçileri (queue/worker) ve güçlü zamanlanmış görevlerle (cron) donatılmıştır.

✨ Temel Özellikler
🧪 Kapsamlı Laboratuvar Yönetimi: Barkodlu numune takibi, "Dijital Ayak İzi" ile teslim alan/eden logları. (FR-10-02 ve F-16/01 standartlarına uygun dinamik form çıktıları ve e-imza entegrasyonu).

⚙️ Kalite Yönetim Sistemi (QMS): Süresi dolan belgelerin takibi, otomatik personel eğitim hatırlatmaları ve evrak saklama süresi kontrolleri.

🛡️ Dinamik ve Gelişmiş Yetkilendirme: Kullanıcıların aktif rollerine (active_role_id) göre anlık değişen, modül ve menü bazlı yetki kontrol mekanizması.

🤖 Otonom Botlar ve Scraper: Çevre ve Şehircilik Bakanlığı (ÇŞB) sistemlerini saatlik olarak tarayan entegre web scraper.

📦 Akıllı ve Otonom Yedekleme: Spatie altyapısı ile çalışan, her gece 00:00'da projenin/veritabanının yedeğini alan ve diskin dolmasını engellemek için 10 günden eski arşivleri 23:30'da otomatik temizleyen zamanlanmış mekanizma.

<<<<<<< HEAD
🚀 Kurulum
Sistemi lokal ortamınızda veya yeni bir sunucuda ayağa kaldırmak için aşağıdaki adımları izleyin:

1. Repoyu Klonlayın:

Bash
git clone https://github.com/yaslikadir/bgz.git
cd bgz
2. Bağımlılıkları Yükleyin:

Bash
composer install
npm install && npm run build
3. Çevre Değişkenlerini Ayarlayın:
.env.example dosyasını kopyalayarak .env dosyası oluşturun ve veritabanı bilgilerinizi girin.

Bash
cp .env.example .env
php artisan key:generate
4. Veritabanını ve İzinleri Hazırlayın:

Bash
php artisan migrate --seed
5. Depolama (Storage) Köprüsünü Kurun:
İmza, personel fotoğrafları ve yüklü evrakların dışarıya açılması için bu adım kritik öneme sahiptir.

Bash
php artisan storage:link
⏰ Zamanlanmış Görevler (Cron & Scheduler)
Sistemin tam kapasiteyle çalışması için sunucu tarafında cron'un ayarlanmış olması gerekir. Sunucunuzda crontab -e komutunu çalıştırarak aşağıdaki satırı ekleyin:

Bash
* * * * * cd /proje/yolu && php artisan schedule:run >> /dev/null 2>&1
Aktif Arka Plan Görevleri:

00:00 - Tam sistem yedeklemesi

23:30 - 10 günden eski yedeklerin imhası

03:00 - QMS saklama sürelerinin kontrolü

08:30 - Belge/İşlem geçerlilik sürelerinin kontrolü

09:00 - Personele eğitim hatırlatma maillerinin gönderimi

0 * * * * (Saatlik) - ÇŞB scraper botunun çalıştırılması

🔒 Lisans & Güvenlik
Bu yazılım kapalı kaynak kodlu ve özel bir projedir (Proprietary). İzinsiz kopyalanması, dağıtılması veya ticari amaçla kullanılması kesinlikle yasaktır.

Güvenlik açıkları veya operasyonel hatalar için sistem yöneticisi ile iletişime geçin.

Developed with ☕ and robust background workers.
=======
🔒 Lisans & Güvenlik
Bu yazılım kapalı kaynak kodlu ve özel bir projedir (Proprietary). İzinsiz kopyalanması, dağıtılması veya ticari amaçla kullanılması kesinlikle yasaktır.

Güvenlik açıkları veya operasyonel hatalar için sistem yöneticisi ile iletişime geçin.

Developed with ☕ and robust background workers.
>>>>>>> c44b0c3cf14a9a6a1964d45be693b49562c3ad44
