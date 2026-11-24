# Travelista — şəxsi sayt

Alex Example üçün portfolio, blog və admin panel. Səhifələr Blade ilə açılır. Görünüş HTML, saf CSS və Vanilla JavaScript ilə hazırlanıb. Admin panel və public blog məlumatı Apiato API-dən `fetch()` ilə alır. Məlumatlar MySQL-də, yüklənən şəkillər public storage-də saxlanır.

[Sayt](http://127.0.0.1:8000/) · [Blog](http://127.0.0.1:8000/blog) · [Admin girişi](http://127.0.0.1:8000/admin/login)

## Quraşdırma

PHP 8.5.13, Composer və MySQL 8.0 ilə yoxlanıb. PHP-də `pdo_mysql`, `openssl`, `mbstring` və şəkil yoxlaması üçün `fileinfo` aktiv olmalıdır. Testlər `pdo_sqlite` və `gd` istifadə edir.

Layihənin kökündən PowerShell-də:

~~~powershell
cd apiato
composer install
Copy-Item .env.example .env
php artisan key:generate
~~~

`Copy-Item` addımını yalnız `.env` faylı hələ yoxdursa işə sal. Laragon-da MySQL-i başlat və aşağıdakı SQL ilə boş baza yarat:

~~~sql
CREATE DATABASE IF NOT EXISTS apiato_personal_site
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
~~~

`.env`-də `DB_*` parametrlərini yerli MySQL hesabına uyğunlaşdır. `APP_URL` və `API_URL` üçün eyni ünvanı, məsələn, `http://127.0.0.1:8000` istifadə et.

~~~powershell
php artisan personal-site:setup --seed
php artisan serve
~~~

Setup əmri migration-ları işə salır, Passport açarlarını və məxfi Password Grant client-ini yaradır, `CLIENT_WEB_ID` və `CLIENT_WEB_SECRET` dəyərlərini yerli `.env`-yə yazır və `public/storage` bağlantısını qurur. `--seed` seçimi nümunə istifadəçiləri və məzmunu əlavə edir. Frontend üçün npm quraşdırması və build addımı tələb olunmur.

Yerli demo hesabları:

| Hesab | E-poçt | Demo parol |
|---|---|---|
| Admin | `admin@example.com` | `Admin12345!` |
| Adi istifadəçi | `user@example.com` | `User12345!` |

Bu hesablar lokal demo üçündür. İlk seed-dən əvvəl `.env`-də `DEMO_ADMIN_EMAIL`, `DEMO_ADMIN_PASSWORD`, `DEMO_USER_EMAIL` və `DEMO_USER_PASSWORD` ilə dəyərləri dəyişmək olar. Seed bir profil, 4 layihə, 6 bacarıq, 2 təcrübə, 3 kateqoriya və 10 yazı əlavə edir. Yazılardan 8-i yayımlanıb, 2-si draft-dır.

Şəkillər `storage/app/public` altına yazılır. Ayrı addımlarla işə salmaq üçün `php artisan migrate`, `php artisan db:seed --class='App\Ship\Seeders\PersonalWebsiteSeeder'`, `php artisan storage:link` və Passport client qurulması lazımdır. `personal-site:setup --seed` bu addımları birləşdirir. `.env`, Passport private key, client secret və tokenlər Git-ə daxil edilməməlidir.

**Versiya uyğunluğu.** Quraşdırılan Apiato `13.2.0`, `apiato/core 13.2.1` və Laravel `12.73.0`-dır. Tapşırıqda Laravel 13.x göstərilib. Rəsmi Apiato 13 core hazırda Laravel `^11.23|^12.0` tələb edir. Bu layihə rəsmi uyğun Laravel 12 versiyasında işləyir. [Apiato 13 core asılılıqları](https://github.com/apiato/core/blob/13.x/composer.json)

## Kodun yerləşməsi

| Yer | Nə edir |
|---|---|
| `app/Containers/AppSection/Profile` | Profil, ana səhifə və dashboard |
| `app/Containers/AppSection/Project` | Portfolio layihələri və onların yayımlanması |
| `app/Containers/AppSection/Resume` | Bacarıqlar və təcrübələr |
| `app/Containers/AppSection/Blog` | Yazılar, kateqoriyalar və public blog API-si |
| `app/Containers/AppSection/Contact` | Əlaqə forması və admin mesajları |
| `app/Containers/AppSection/Authentication` | WEB login sessiyası, Passport access və refresh tokenləri, logout |
| `app/Ship/Views` | Ortaq Blade layout-ları, admin səhifələri və formalar |
| `public/assets/js` | `website.js` ortaq `fetch()` funksiyası, `admin.js` admin əməliyyatları, `site.js` public blog |
| `public/assets/css` və `public/assets/images/travelista` | Travelista görünüşü və lokal şəkillər |
| `app/Ship/Seeders/PersonalWebsiteSeeder.php` | Tapşırıq üçün nümunə hesablar və məzmun |

Yollar `apiato/` qovluğuna görə göstərilib. Public görünüş Travelista-Django və Travelista-php layihələrindən, admin görünüşü Travelista-Django-nun Travelista Control üslubundan uyğunlaşdırılıb. [Colorlib şablon mənbəyi](https://colorlib.com/)

## Sorğu axınları

**Admin yeni yazı yaradır.** `GET /admin/posts/create` sorğusu WEB `PostController::create` vasitəsilə Blade formanı açır. `admin.js` kateqoriyaları API-dən alır və formanı `fetch()` ilə `POST /v1/admin/posts` ünvanına göndərir. Route `auth:api` və admin rolunu yoxlayır. `CreatePostRequest` sahələri yoxlayır, API `PostController::store` istifadəçinin ID-sini `CreatePostAction::run` metoduna ötürür. `CreatePostTask::run` məlumatı `PostRepository` vasitəsilə `Post` modelinə yazır. `AdminPostTransformer` nəticəni `201` JSON cavabına çevirir. Yazı draft yaranır. İlk publish zamanı tarix serverdə təyin edilir.

**Ziyarətçi blogda axtarır.** `site.js` sorğunu `GET /v1/blog/posts?search=database&category=databases&page=1&limit=6` ünvanına göndərir. `ListPublicPostsRequest` query parametrlərini yoxlayır. API `PostController::publicIndex` → `ListPublicPostsAction::run` → `ListPublicPostsTask::run` → `PostRepository::publicPage` axını işləyir. Repository əvvəlcə yalnız yayımlanmış yazıları seçir, sonra axtarışı, kateqoriyanı, tarix sırasını və səhifələməni MySQL-də tətbiq edir. `PostTransformer` kart üçün lazım olan sahələri qaytarır. JavaScript siyahını və səhifə düymələrini JSON cavabına əsasən yeniləyir.

## Yadda saxlamaq üçün

| Mövzu | Sadə izah və layihədən nümunə | Mənbə |
|---|---|---|
| Apiato və Porto | Section modulları qruplaşdırır. Container bir mövzunun kodunu saxlayır, məsələn `Blog`. Ship ortaq kod üçündür. Action bütöv əməliyyatı idarə edir, Task onun konkret addımını yerinə yetirir, Transformer API cavabının sahələrini seçir. | [Apiato komponentləri](https://apiato.io/docs/components/main-components/) |
| Controller və Action | Controller sorğunu qəbul edib cavab qaytarır. Bir Controller bir neçə əlaqəli endpoint-i idarə edə bilər. Hər Action isə bir əməliyyatı, məsələn yazı yaratmağı yerinə yetirir. | [Apiato Actions](https://apiato.io/docs/components/main-components/actions/) |
| WEB və API | WEB route brauzer üçün Blade-dən HTML qaytarır. API route JavaScript üçün JSON qaytarır. `/blog` səhifəni, `/v1/blog/posts` məlumatı açır. | [Apiato route-ları](https://apiato.io/docs/components/main-components/routes/) |
| HTTP və REST | Method nə etmək istədiyini bildirir. Header sorğu haqqında məlumat verir, body göndərilən məlumatdır, query filtr daşıyır. Status code nəticəni göstərir. Məsələn, `PATCH` postu dəyişir və uğurda `200` qaytarır. | [MDN HTTP](https://developer.mozilla.org/en-US/docs/Web/HTTP) |
| Session, cookie və CSRF | Session giriş vəziyyətini serverdə saxlayır. Cookie brauzeri həmin sessiya ilə əlaqələndirir. CSRF tokeni login və əlaqə formalarının həmin sessiyadan göndərildiyini yoxlamağa kömək edir. | [Laravel CSRF](https://laravel.com/docs/12.x/csrf) |
| OAuth və Passport | Password Grant istifadəçi məlumatları və client secret ilə token alır. Access token API sorğusunu təsdiqləyir, refresh token yeni access token almağa imkan verir. Logout cari access token-i və ona bağlı refresh token-i ləğv edir. | [Laravel Passport](https://laravel.com/docs/12.x/passport) |
| Authentication və authorization | Authentication «kimdir?», authorization «nə etməyə icazəsi var?» sualını cavablayır. Tokensiz admin sorğusu `401`, adi istifadəçinin tokeni ilə sorğu `403` qaytarır. | [Laravel Authorization](https://laravel.com/docs/12.x/authorization) |
| Vanilla JavaScript və AJAX | `fetch()` HTTP sorğusu göndərir və Promise qaytarır. `await` cavabı gözləyir. `response.ok` uğurlu statusu yoxlayır. Method isə sorğunun əməlidir, məsələn `DELETE`. | [MDN Fetch](https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch) |
| Public API və pagination | Server draft-ları əvvəlcədən çıxarır və yalnız cari səhifənin yazılarını göndərir. Beləliklə public nəticələrdə gizli yazılar və onların sayı görünmür. | [Laravel Pagination](https://laravel.com/docs/12.x/pagination) |
| Database | Migration cədvəl qurur, Seeder nümunə məlumat yaradır. Foreign key əlaqəni qoruyur. Bir kateqoriyanın çox yazısı var (`hasMany`), yazı bir kateqoriyaya aiddir (`belongsTo`). Cast, məsələn `is_published` dəyərini boolean kimi oxuyur. | [Laravel Eloquent əlaqələri](https://laravel.com/docs/12.x/eloquent-relationships) · [Migrations](https://laravel.com/docs/12.x/migrations) |

## Postman və demo

[Postman collection](apiato/postman/PersonalWebsite.postman_collection.json) və [environment nümunəsini](apiato/postman/PersonalWebsite.postman_environment.json) Postman-a import et. Environment seç və `client_id`, `client_secret` dəyərlərini yerli `.env`-dən, demo parolları yuxarıdakı cədvəldən yerli dəyərlər kimi daxil et. OAuth qovluğundakı Password Grant sorğusu access və refresh tokenləri həmin environment-də yazır. Refresh sorğusu hər ikisini yeniləyir. Şəkil yüklənən ayrıca nümunələrdə öz lokal faylını seç. Kontakt sorğusu üçün əvvəlcə GET-i işə sal ki, cookie və CSRF tokeni alınsın.

1. Login etmədən `/admin` ünvanını aç və `/admin/login` yönləndirməsini yoxla.
2. Admin daxil olub layihə və yazı yarat. Hər biri draft kimi yaranır. Publish et və public siyahı ilə detail səhifələrini aç.
3. Blog yazısını axtarışla tap. Kateqoriyanı dəyiş və səhifələməni yoxla. DevTools-un Network bölməsində `/v1/blog/posts` sorğusuna bax.
4. Layihəni və yazını yenidən draft vəziyyətinə keçir. Public siyahıdan çıxmalı, detail ünvanı `404` qaytarmalıdır.
5. Əlaqə formasından mesaj göndər və admin inbox-da onun oxunmamış göründüyünü yoxla.
6. Postman-da admin tokensiz sorğunu (`401`), adi istifadəçi tokenini (`403`), yanlış yazı məlumatını (`422`), refresh və logout ssenarilərini işə sal. Logout-dan sonra əvvəlki access və refresh tokenləri qəbul olunmur.

## Testlər

~~~powershell
cd apiato
php artisan passport:keys
php vendor/bin/phpunit --filter PersonalWebsiteTest
~~~

Passport açarları setup zamanı yaranıbsa, `passport:keys` addımını keç. Testlər yaddaşdaxili SQLite bazasında işləyir. `PersonalWebsiteTest` login yönləndirməsini, `401/403/422` cavablarını, public draft filtrini, axtarış və səhifələməni, CRUD, şəkil, kontakt, refresh və logout axınlarını əhatə edir. Apiato-nun tam upstream test dəstində PostgreSQL sütun tiplərini gözləyən migration yoxlamaları və ayrıca apidoc alətini tələb edən test də var.
