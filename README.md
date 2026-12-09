# Laravel Design Patterns

Bu eğitim amaçlı sipariş uygulaması Strategy, Repository ve Observer yaklaşımlarını Laravel içinde gösterir. Ödeme sağlayıcıları **simüle edilir**; gerçek tahsilat yapılmaz. E-posta `log` kanalına yazılır.

## Gereksinimler

- PHP 8.2+
- Composer 2+
- SQLite PDO eklentisi

## Kurulum (PowerShell)

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File
php artisan migrate
php artisan serve
```

Sonra `http://127.0.0.1:8000` adresini açın. Sipariş formunu gönderince kayıt SQLite'a eklenir; Observer e-posta içeriğini `storage/logs/laravel.log` dosyasına yazar. `database/database.sqlite` ve `.env` Git tarafından dışarıda bırakılır.

## Desenlerin konumu

- **Strategy:** `app/Contracts/PaymentStrategy.php` ve `app/Services/Payment/*`; ödeme yöntemi anahtarı uygun sınıfa yönlendirilir.
- **Repository:** `OrderRepositoryInterface` ve `EloquentOrderRepository`; servis veritabanı detayını bilmez.
- **Observer:** `OrderObserver`; sipariş oluşturulunca e-posta bildirimi üretir.
- **Dependency Injection:** `AppServiceProvider` arayüzü somut repository'ye bağlar ve ödeme stratejilerini container üzerinden sağlar.

## Demo sınırları

Ödeme sınıfları örnek referans üretir; kart/PayPal API'sine bağlanmaz. Gerçek kimlik bilgileri bu depoya eklenmemelidir. Uygulama eğitim amaçlıdır.

## Rapor

Rapor.pdf proje klasörüyle birlikte araştırma raporunu ve uygulama ekini içerir. Teslimden önce kapak bilgilerini ve raporda belirtilen uygulama ekran görüntülerini tamamlayın.
