# Junior layihəsi: Şəxsi sayt, blog və admin panel

## 1. Layihənin məqsədi

Artıq kompüterinizdə qurulmuş Apiato example layihəsinin üzərində öz şəxsi saytınızı hazırlayın. Sayt sizin məlumatlarınızı, bacarıqlarınızı, təcrübələrinizi, layihələrinizi və blog yazılarınızı təqdim etməlidir. Məzmun admin paneldən idarə olunmalıdır.

Layihəni hər tələbə özü hazırlayır. Hər layihə bir nəfərin şəxsi saytıdır; bir sayt sahibi/admin nəzərdə tutulur. Ziyarətçilər üçün qeydiyyat tələb olunmur.

**Texnologiyalar:** Laravel 12.x, Apiato 13.x, MySQL, Blade, HTML/CSS və Pure JavaScript (Vanilla JavaScript).

**Əsas yanaşma:**

- Səhifələr WEB route-lar vasitəsilə Blade view kimi açılmalıdır.
- Admin panelin məlumat əməliyyatları API üzərindən `fetch()` ilə aparılmalıdır.
- Blogun public hissəsində də yazıların siyahısı, detalları, axtarış, kateqoriya filtri və pagination API vasitəsilə işləməlidir.
- Admin API autentifikasiyasında Laravel Passport **Password Grant** istifadə edilməlidir.
- AJAX dedikdə səhifə yenilənmədən JavaScript ilə göndərilən sorğular nəzərdə tutulur. Sorğular native JavaScript imkanları ilə — məsələn, `fetch()` və ya `XMLHttpRequest` vasitəsilə göndərilməlidir. Bu sənəddə nümunə vasitə olaraq `fetch()` göstərilir.
- **JavaScript hissəsi Pure JavaScript ilə yazılmalıdır. jQuery, `$.ajax()`, Axios və digər JavaScript kitabxanaları/framework-ləri istifadə edilməyəcək.** DOM, event, form və AJAX əməliyyatlarını native JavaScript ilə yazın.

## 2. Public sayt üzrə task-lar 

| Səhifə | Route | Göstəriləcək məlumatlar |
| --- | --- | --- |
| Ana səhifə | `/` | Ad, peşə, qısa təqdimat, profil şəkli, seçilmiş layihələr, son blog yazıları və sosial keçidlər |
| Haqqımda | `/about` | Ətraflı bioqrafiya, bacarıqlar və iş/təcrübə məlumatları |
| Layihələr | `/projects` | Yayımlanmış layihələrin siyahısı |
| Layihə detalları | `/projects/{slug}` | Başlıq, şəkil, təsvir, texnologiyalar, GitHub və demo keçidləri |
| Blog | `/blog` | Yazı siyahısı, axtarış, kateqoriya filtri və pagination |
| Blog yazısı | `/blog/{slug}` | Yazının başlığı, şəkli, mətni, kateqoriyası, müəllifi və yayımlanma tarixi |
| Əlaqə | `/contact` | Əlaqə məlumatları və mesaj göndərmə forması |

- [x] Ortaq layout, header, menyu və footer hazırlayın.
- [x] Mobil və desktop ekranlara uyğun görünüş hazırlayın.
- [x] Saytın əsas məlumatlarını database-dən gətirin.
- [x] Yalnız yayımlanmış layihələri və blog yazılarını göstərin.
- [x] Ana səhifədə son 3 yayımlanmış blog yazısını public API-dən `fetch()` ilə alın.
- [x] Məlumat olmayan bölmələrdə uyğun boş vəziyyət göstərin.
- [x] Səhifələr üçün uyğun `title` və meta description təyin edin.
- [x] GitHub, LinkedIn və demo keçidlərini işlək edin.
- [x] Mövcud olmayan və yayımlanmamış layihə üçün `404` qaytarın.

Profil, haqqımda və layihə səhifələrinin məlumatları WEB Controller → Action → Task vasitəsilə alınaraq Blade-ə ötürülə bilər. Blog üçün aşağıda göstərilən API yanaşması məcburidir.

Hazır HTML/CSS şablonu, Bootstrap-in CSS hissəsi və ya Tailwind istifadə etmək olar. Şablonla gələn jQuery və digər hazır JavaScript plugin-lərindən istifadə etməyin; interaktiv hissələri Pure JavaScript ilə yazın. Backend, API və JavaScript inteqrasiyasını özünüz yazmalısınız. İstifadə etdiyiniz şablonun mənbəyini README-də göstərin.

## 3. Admin panel üzrə task-lar

| Bölmə | Funksiyalar |
| --- | --- |
| Dashboard | Layihə sayı, yayımlanmış layihə sayı, yayımlanmış blog yazısı sayı və oxunmamış mesaj sayı |
| Profil | Şəxsi məlumatları, sosial keçidləri və profil şəklini yeniləmək |
| Layihələr | Siyahı, yaratmaq, redaktə etmək, silmək, yayımlamaq/gizlətmək və seçilmiş kimi işarələmək |
| Bacarıqlar | Siyahı, yaratmaq, redaktə etmək və silmək |
| Təcrübələr | Siyahı, yaratmaq, redaktə etmək və silmək |
| Blog yazıları | Siyahı, yaratmaq, redaktə etmək, silmək, draft/yayımlanmış vəziyyətini idarə etmək |
| Blog kateqoriyaları | Siyahı, yaratmaq, redaktə etmək və silmək |
| Mesajlar | Siyahı, mesajı oxumaq, oxunmuş işarələmək və silmək |

- [x] Admin layout və menyu hazırlayın.
- [x] Login və logout funksiyalarını işlədin.
- [x] Admin səhifələrinə giriş qaydalarını tətbiq edin.
- [x] Dashboard göstəricilərini qorunan API endpoint-dən alın.
- [x] Siyahıları və redaktə ediləcək qeydin məlumatlarını API-dən alın.
- [x] Yaratma, yeniləmə və silməni `fetch()` vasitəsilə həyata keçirin.
- [x] Validation xətalarını aid olduğu form sahəsinin yanında göstərin.
- [x] Sorğu zamanı loading göstərin və təkrar submit-i məhdudlaşdırın.
- [x] Uğurlu əməliyyatdan sonra bildiriş göstərin.
- [x] Silmədən əvvəl təsdiq istəyin.
- [x] Boş siyahı və API xətası üçün uyğun görünüş hazırlayın.

Admin paneldəki dəyişiklik public saytda əks olunmalıdır. Məsələn, admin layihəni gizlətdikdə həmin layihə public siyahıdan çıxmalı və public detail route-dan da açılmamalıdır.

## 4. Blog modulu — API istifadəsi məcburidir

### 4.1. Public blog

`GET /blog` və `GET /blog/{slug}` WEB route-ları Blade səhifəsini açmalıdır. Yazı məlumatları JavaScript ilə API-dən alınmalıdır.

- [x] Blog siyahısını API-dən alın.
- [x] Kateqoriyaları API-dən alıb filtrdə göstərin.
- [x] Yazıların başlıq və qısa məzmununda axtarış hazırlayın.
- [x] Kateqoriyaya görə filtr hazırlayın.
- [x] Pagination tətbiq edin; ilkin səhifə ölçüsü 6 yazı olsun.
- [x] Siyahını yayımlanma tarixinə görə yenidən köhnəyə sıralayın.
- [x] Yazının detallarını slug ilə API-dən alın.
- [x] Axtarış, filtr və pagination zamanı səhifəni yeniləməyin.
- [x] Axtarış və ya kateqoriya dəyişəndə səhifə nömrəsini 1-ə qaytarın.
- [x] Loading, boş nəticə və xəta vəziyyətlərini göstərin.
- [x] Tapılmayan və draft yazının detail API-si `404` qaytarsın; səhifədə uyğun mesaj göstərin.

Public endpoint-lər:

| Method | Endpoint | Məqsəd |
| --- | --- | --- |
| GET | `/v1/blog/posts` | Yayımlanmış yazılar, axtarış, filtr və pagination |
| GET | `/v1/blog/posts/{slug}` | Yayımlanmış bir yazının detalları |
| GET | `/v1/blog/categories` | Public kateqoriya siyahısı |

Sorğu nümunəsi:

```text
/v1/blog/posts?search=laravel&category=backend&page=1&limit=6
```

`category` kateqoriyanın slug dəyəridir. `limit` üçün serverdə maksimum 20 limiti tətbiq edin. Query parametrlərini də Request daxilində yoxlayın.

**Filtrləmə və pagination serverdə aparılmalıdır.** Bütün yazıları brauzerə yükləyib JavaScript ilə gizlətmək qəbul edilmir. Public sorğular üçün Bearer token tələb olunmur.

Draft yoxlaması list, detail, axtarış və ana səhifənin son yazılar sorğusuna eyni qaydada tətbiq edilməlidir. Public istifadəçi query parametri göndərməklə draft yazıları görə bilməməlidir. Pagination sayı da yalnız public nəticələrə əsaslanmalıdır.

List cavabında kart üçün lazım olan məlumatlar qaytarılsın; tam mətn detail cavabında verilsin. Mövcud Apiato response və pagination formatından istifadə edin.

### 4.2. Admin blog

- [x] Yazı yaratma və redaktə formalarını WEB route ilə açın.
- [x] Kateqoriya seçimlərini API-dən alın.
- [x] Formları `fetch()` ilə API-yə göndərin.
- [x] Yazıya bir kateqoriya təyin edin.
- [x] Yeni yazını ilkin olaraq draft yaradın.
- [x] Yazını yayımlamaq və yenidən draft etmək mümkün olsun.
- [x] İlk yayımlama zamanı `published_at` serverdə təyin edilsin.
- [x] Yazının müəllifini autentifikasiya olunmuş istifadəçidən təyin edin; `author_id` request-dən qəbul edilməsin.
- [x] Admin siyahısında status və kateqoriya filtri, axtarış və pagination hazırlayın.
- [x] Əlaqəli yazıları olan kateqoriyanın silinməsini bloklayıb aydın xəta qaytarın.

| Method | Endpoint | Məqsəd |
| --- | --- | --- |
| GET | `/v1/admin/posts` | Draft və yayımlanmış yazıların admin siyahısı |
| GET | `/v1/admin/posts/{id}` | Redaktə üçün yazı məlumatları |
| POST | `/v1/admin/posts` | Yazı yaratmaq |
| PATCH | `/v1/admin/posts/{id}` | Yazını yeniləmək, yayımlamaq və ya draft etmək |
| DELETE | `/v1/admin/posts/{id}` | Yazını silmək |
| GET | `/v1/admin/categories` | Kateqoriyaları siyahılamaq |
| GET | `/v1/admin/categories/{id}` | Bir kateqoriya |
| POST | `/v1/admin/categories` | Kateqoriya yaratmaq |
| PATCH | `/v1/admin/categories/{id}` | Kateqoriyanı yeniləmək |
| DELETE | `/v1/admin/categories/{id}` | Kateqoriyanı silmək |

Əsas həcmdə blog mətni üçün adi textarea kifayətdir. Mətn HTML kimi icra edilmədən göstərilməlidir. Rich text editor bonusdur; əlavə edilərsə məzmun serverdə uyğun sanitization-dan keçməlidir.

## 5. Database planı

Bütün aşağıdakı cədvəllərdə `id`, `created_at` və `updated_at` olmalıdır.

| Cədvəl | Əsas sahələr |
| --- | --- |
| `profiles` | `full_name`, `profession`, `short_bio`, `about`, `email`, `phone`, `location`, `avatar`, `github_url`, `linkedin_url` |
| `projects` | `title`, `slug`, `summary`, `description`, `cover_image`, `technologies`, `github_url`, `demo_url`, `is_published`, `is_featured`, `sort_order` |
| `skills` | `name`, `category`, `sort_order` |
| `experiences` | `company`, `position`, `description`, `started_at`, `ended_at`, `is_current`, `sort_order` |
| `categories` | `name`, `slug` |
| `posts` | `author_id`, `category_id`, `title`, `slug`, `excerpt`, `content`, `cover_image`, `is_published`, `published_at` |
| `contact_messages` | `name`, `email`, `subject`, `message`, `is_read` |

Qaydalar:

- [x] Bir profil qeydi yaradın; admin həmin qeydi yeniləsin.
- [x] Project, Post və Category slug-ları öz cədvəllərində unikal olsun; database-də unique index də olsun.
- [x] Project və Post ilkin olaraq `is_published=false` yaradılsın.
- [x] `is_featured` olan layihə yalnız yayımlanmışdırsa ana səhifədə göstərilsin.
- [x] `author_id` mövcud users cədvəlinə, `category_id` categories cədvəlinə foreign key ilə bağlansın.
- [x] User–Post və Category–Post əlaqələrini modellərdə təyin edin.
- [x] Boolean, tarix və JSON sahələri üçün uyğun cast-lar yazın.
- [x] `technologies` üçün JSON array istifadə etmək olar.
- [x] Cari iş üçün `ended_at` nullable olsun; digər hallarda bitmə tarixi başlanğıcdan əvvəl olmasın.
- [x] `sort_order` sahəsi olan bölmələrdə sıralamanı həmin sahəyə görə tətbiq edin.
- [x] Şəkillərin özünü storage-də, yolunu database-də saxlayın. Şəkil olmadıqda uyğun görünüş göstərin.

## 6. WEB və admin API route-ları

### WEB route nümunələri

| Method | Route | Məqsəd |
| --- | --- | --- |
| GET | `/admin/login` | Login səhifəsi |
| POST | `/admin/login` | Login formasını qəbul etmək |
| POST | `/admin/logout` | Çıxış |
| GET | `/admin` | Dashboard səhifəsi |
| GET | `/admin/profile` | Profil forması |
| GET | `/admin/projects` | Layihə siyahısının səhifəsi |
| GET | `/admin/projects/create` | Yeni layihə forması |
| GET | `/admin/projects/{id}/edit` | Layihəni redaktə forması |
| GET | `/admin/posts` | Blog yazılarının siyahı səhifəsi |
| GET | `/admin/posts/create` | Yeni blog yazısı forması |
| GET | `/admin/posts/{id}/edit` | Blog yazısını redaktə forması |
| GET | `/admin/messages` | Mesaj siyahısının səhifəsi |
| GET | `/admin/messages/{id}` | Mesajın detail səhifəsi |

Bacarıq, təcrübə və kateqoriya üçün də uyğun list, create və edit səhifələrini hazırlayın. Mövcud login route-larını bu plana uyğunlaşdırmaq olar; eyni işi görən təkrar login axınları yaratmayın.

### Digər admin API endpoint-ləri

| Method | Endpoint | Məqsəd |
| --- | --- | --- |
| GET | `/v1/admin/dashboard` | Statistikalar |
| GET | `/v1/admin/profile` | Profil məlumatları |
| PATCH | `/v1/admin/profile` | Profili yeniləmək |
| GET | `/v1/admin/projects` | Bütün layihələr |
| GET | `/v1/admin/projects/{id}` | Bir layihə |
| POST | `/v1/admin/projects` | Layihə yaratmaq |
| PATCH | `/v1/admin/projects/{id}` | Layihəni yeniləmək |
| DELETE | `/v1/admin/projects/{id}` | Layihəni silmək |
| GET | `/v1/admin/messages` | Mesaj siyahısı |
| GET | `/v1/admin/messages/{id}` | Bir mesaj |
| PATCH | `/v1/admin/messages/{id}` | Oxunmuş vəziyyətini yeniləmək |
| DELETE | `/v1/admin/messages/{id}` | Mesajı silmək |

`skills` və `experiences` resursları üçün də projects ilə eyni CRUD strukturu tətbiq edin. Mesajın oxunmuş vəziyyətini GET sorğusu ilə dəyişməyin; bunun üçün PATCH istifadə edin.

Admin redaktə səhifəsinin axını:

```text
WEB route → Blade forması
           → fetch ilə API-yə GET sorğusu göndərib qeydi almaq
           → formaya yerləşdirmək
           → fetch ilə API-yə PATCH sorğusu göndərib qeydi yeniləmək
           → nəticəni səhifədə göstərmək
```

### `fetch()` və HTTP metodu arasındakı fərq

`fetch()` JavaScript-də HTTP sorğusu göndərmək üçün istifadə olunan native funksiyadır. `GET`, `POST`, `PATCH`, `PUT` və `DELETE` isə sorğunun HTTP metodlarıdır. `fetch()` daxilində `method` seçimi ilə uyğun HTTP metodu göstərilir. Metod göstərilmədikdə `GET` istifadə olunur.

| Əməliyyat | Bu layihədə HTTP metodu | JavaScript vasitəsi |
| --- | --- | --- |
| Siyahını və ya bir qeydi almaq | `GET` | `fetch()` |
| Yeni qeyd yaratmaq | `POST` | `fetch()` |
| Mövcud qeydin sahələrini yeniləmək | `PATCH` | `fetch()` |
| Qeydi silmək | `DELETE` | `fetch()` |

Məsələn, mövcud layihənin başlığını yeniləmək:

```javascript
const response = await fetch(`/v1/admin/projects/${projectId}`, {
  method: 'PATCH',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'Authorization': `Bearer ${accessToken}`,
  },
  body: JSON.stringify({ title: 'Yenilənmiş layihə adı' }),
});
```

Burada `fetch()` sorğunu göndərir, `PATCH` isə yeniləmə əməliyyatının HTTP metodudur. Yeni layihə yaradılarkən `fetch()` ilə `/v1/admin/projects` ünvanına `method: 'POST'` göndərilir. `PUT` resursun tam əvəzlənməsi üçün istifadə oluna bilər; bu tapşırıqda yeniləmə route-ları `PATCH` kimi müəyyən edilib. Cavab və xəta vəziyyətlərinin emalını JavaScript kodunuzda ayrıca yazın.

## 7. Passport Password Grant və icazələr

- [x] Mövcud Authentication, Authorization və User Container-lərindən istifadə edin.
- [x] Seeder ilə admin və admin icazəsi olmayan test istifadəçisi yaradın.
- [x] WEB login zamanı sessiya yaradın və server tərəfdə Password Grant vasitəsilə Passport tokenlərini alın.
- [x] Mövcud Password Grant Action-larından istifadə edin; OAuth serverini sıfırdan yazmayın.
- [x] Admin WEB səhifələrini `auth:web` və admin icazə yoxlaması ilə qoruyun.
- [x] Login səhifəsində uyğun olaraq `guest:web` istifadə edin.
- [x] Admin API endpoint-lərini `auth:api` və admin icazə yoxlaması ilə qoruyun.
- [x] Tokenləri server sessiyasında saxlayın; qorunan Blade səhifəsinə yalnız lazım olan access token-i ötürün.
- [x] `fetch()` sorğularında `Accept: application/json` və `Authorization: Bearer <access_token>` göndərin.
- [x] Client secret və refresh token-i JavaScript-ə ötürməyin.
- [x] Refresh token ilə yeni access token alınmasını ən azı Postman-da nümayiş etdirin.
- [x] Brauzerdə access token vaxtı bitdikdə aydın davranış təmin edin; əsas həcmdə yenidən loginə yönləndirmə kifayətdir.
- [x] Logout zamanı cari access token-i və ona bağlı refresh token-i ləğv edin, WEB sessiyasını bağlayın.
- [x] WEB formalarında CSRF qorunmasını aktiv saxlayın.

**WEB sessiyası və Passport API token-i ayrı mexanizmlərdir.** WEB login-in mövcud olması avtomatik API token-i yaratmır; bu əlaqəni qurmalısınız. Password Grant əvəzinə `createToken()` ilə personal access token vermək bu tapşırığı ödəmir.

**Authentication admin icazəsi demək deyil.** Tokensiz admin API sorğusu `401`, admin icazəsi olmayan istifadəçinin API sorğusu `403` qaytarmalıdır. Public blog endpoint-ləri isə autentifikasiyasız açıqdır.

Public və admin API metodları eyni Controller-də yerləşsə də, middleware və authorization qaydaları hər route üçün düzgün tətbiq edilməlidir.

## 8. Əlaqə forması

Əlaqə forması adi WEB POST sorğusu ilə işləməlidir.

- [x] `POST /contact` route-u hazırlayın.
- [x] CSRF qorunması və rate limit tətbiq edin.
- [x] Ad, email, mövzu və mesaj üçün validation yazın.
- [x] Mesajı database-də ilkin olaraq `is_read=false` saxlayın.
- [x] Uğurlu göndərmədən sonra redirect və bildiriş göstərin.
- [x] Validation xətasında istifadəçinin form məlumatlarını qoruyun.
- [x] Mesajları yalnız adminin oxuya bilməsini təmin edin.

Email göndərilməsi bonusdur. Əsas tələb mesajın database-də saxlanması və admin paneldə görünməsidir.

## 9. Apiato strukturu və kod qaydaları

### 9.1. Container bölgüsü

Bütün yeni Container-lər `app/Containers/AppSection` altında yerləşdirilməlidir.

| Container | Məsuliyyət |
| --- | --- |
| `Profile` | Profil məlumatları, ana səhifə və haqqımda səhifəsinin hazırlanması |
| `Project` | Portfolio layihələri |
| `Resume` | Bacarıqlar və təcrübələr |
| `Blog` | Blog yazıları və kateqoriyalar |
| `Contact` | Əlaqə səhifəsi və mesajlar |

Dashboard üçün yeni database cədvəli tələb olunmur. Dashboard əməliyyatı uyğun modulların statistikalarını toplayan Action vasitəsilə hazırlana bilər.

### 9.2. Generator command-ları

**Apiato-nun generate/generator command-larından istifadə edə bilərsiniz. Apiato generate command-larının istifadəsini dərsimizdə sizə izah etmişdim.** Container, Controller, Action, Task, Request və digər komponentləri generatorlarla yaratmaq olar.

Mövcud command-ları və istifadə formasını yoxlamaq üçün:

```bash
php artisan list apiato
php artisan help apiato:make:container
php artisan help apiato:make:controller
php artisan help apiato:make:action
```

Nümunə generator command-ları:

```bash
php artisan apiato:make:container
php artisan apiato:make:controller
php artisan apiato:make:action
php artisan apiato:make:task
php artisan apiato:make:request
php artisan apiato:make:transformer
```

Generatorun yaratdığı faylları oxuyun, namespace, parent sinif, metod və route-ları yoxlayın. Generator nəticəsini aşağıdakı Controller və Action qaydalarına uyğunlaşdırın. Generatorun yaratdığı hər faylı dəyişmədən saxlamaq məcburi deyil.

### 9.3. Controller-lər: WEB və API ayrı, metodlar birlikdə

**Eyni entity-nin uyğun əməliyyatları əsasən bir Controller faylının metodlarında toplanmalıdır. WEB Controller və API Controller ayrı olmalıdır.**

Məsələn, Project üçün:

```text
Project/
  UI/
    API/
      Controllers/
        ProjectController.php
    WEB/
      Controllers/
        ProjectController.php
```

- API `ProjectController`: `index`, `show`, `store`, `update`, `destroy` metodları.
- WEB `ProjectController`: `publicIndex`, `publicShow`, `adminIndex`, `create`, `edit` kimi səhifə metodları.
- Blog API `PostController`: admin üçün `index`, `show`, `store`, `update`, `destroy`; public üçün `publicIndex`, `publicShow` metodları.
- Blog WEB `PostController`: blog səhifəsini, yazı səhifəsini və uyğun admin səhifələrini açan metodlar.
- Category, Skill və Experience ayrı entity-lərdir; hər birinin öz uyğun Controller-i ola bilər.

**Hər CRUD əməliyyatı üçün ayrıca Controller yaratmaq tələb olunmur.** Məsələn, `CreateProjectController`, `UpdateProjectController`, `DeleteProjectController` əvəzinə uyğun metodları `ProjectController` daxilində yazın. Bütün modulları da bir böyük Controller-də toplamayın.

Route-ları Controller-in uyğun metoduna bağlayın. WEB Controller view/redirect, API Controller JSON cavabı qaytarmalıdır.

### 9.4. Action-lar: əsasən hər əməliyyat üçün ayrıca

**Action-lar əsasən tək-tək, konkret əməliyyat üçün ayrıca fayllarda yazılmalıdır.** Controller-in bir neçə metodu olması bütün biznes məntiqini bir Action-a toplamaq demək deyil.

Project üçün nümunələr:

- `ListProjectsAction`
- `FindProjectAction`
- `CreateProjectAction`
- `UpdateProjectAction`
- `DeleteProjectAction`
- `ListPublishedProjectsAction`

Blog üçün nümunələr:

- `ListPublicPostsAction`
- `FindPublishedPostBySlugAction`
- `ListAdminPostsAction`
- `CreatePostAction`
- `UpdatePostAction`
- `DeletePostAction`

Hər Controller metodu uyğun Action çağırmalıdır. Bir Action-a `type=create/update/delete` göndərərək bütün CRUD-u həmin Action-da idarə etməyin.

### 9.5. Digər məcburi qaydalar

1. Route-lar Container-in `UI/WEB/Routes` və `UI/API/Routes` qovluqlarında saxlanmalıdır. Hər yeni route ayrıca faylda olmalıdır.
2. Route faylında biznes məntiqi və database sorğusu yazılmamalıdır.
3. Controller yalnız Request-dən uyğun məlumatları almalı, Action çağırmalı və cavabı hazırlamalıdır. Controller-də database sorğusu və biznes məntiqi yazılmamalıdır.
4. Action bir use-case-i idarə etməli, lazım olan Task-ları çağırmalıdır.
5. Task konkret əməliyyatı yerinə yetirməlidir. Bu layihədə database əməliyyatları Task vasitəsilə uyğun Repository-yə ötürülsün.
6. Validation və query parametrlərinin yoxlanması Request siniflərində yazılmalıdır. Hər əməliyyat üçün uyğun Request hazırlayın.
7. Authorization Request və Policy/permission mexanizmi ilə təşkil edilməli; frontend-də düyməni gizlətməklə kifayətlənilməməlidir.
8. API-də model məlumatları Transformer ilə qaytarılmalıdır. Public cavablarda yalnız ziyarətçiyə lazım olan sahələr göstərilməlidir.
9. Modellərdə əlaqələr və cast-lar təyin edilməlidir. Blade daxilində database sorğusu yazılmamalıdır.
10. Asılılıqlar Dependency Injection ilə verilməlidir. Mövcud `App\Ship\Parents` sinifləri və layihənin namespace qaydaları izlənməlidir.
11. Eyni biznes məntiqi WEB və API üçün təkrarlanmamalıdır. Uyğun Action və Task-lardan təkrar istifadə edin.
12. Konkret modulun məntiqi öz Container-ində saxlanmalıdır. `Ship` yalnız ortaq komponentlər üçün istifadə edilməlidir.
13. `vendor` faylları dəyişdirilməməlidir.
14. `.private.php` adı təkbaşına autentifikasiya etmir. Middleware və authorization ayrıca tətbiq edilməlidir.
15. Generator istifadə etmək bu qaydaları ləğv etmir; yaranmış kodu layihənin tələb olunan strukturuna uyğunlaşdırın.

## 10. Validation, fayllar və API cavabları

- [x] Yalnız validation-dan keçmiş və icazə verilmiş sahələri database-ə ötürün.
- [x] Başlıq və qısa məzmun sahələrinə uyğun maksimum uzunluq limiti verin.
- [x] Slug-lar üçün create və update zamanı unique yoxlamasını düzgün tətbiq edin.
- [x] Email və URL sahələri üçün uyğun qaydalar yazın.
- [x] Şəkil üçün JPEG, PNG və WebP formatlarını qəbul edin; maksimum ölçü 2 MB olsun.
- [x] Fayllara serverin yaratdığı adları verin.
- [x] Yeni şəkil uğurla saxlandıqdan sonra əvvəlki şəkli idarə edin; istifadə edilən faylları səhvən silməyin.
- [x] Blade-də istifadəçi mətnlərini escape edin. JavaScript-də sadə mətnləri təhlükəsiz DOM metodları ilə göstərin; yoxlanılmamış məzmunu HTML kimi yerləşdirməyin.
- [x] List sorğularında əlaqəli məlumatlar üçün lazımsız təkrar database sorğularından qaçın; uyğun eager loading istifadə edin.
- [x] `.env`, client secret, token və Passport private key-lərini Git-ə əlavə etməyin.

| Status | İstifadəsi |
| --- | --- |
| `200` | Uğurlu oxuma və yeniləmə |
| `201` | Uğurlu yaratma |
| `204` | Cavab body-si olmayan uğurlu silmə |
| `401` | API autentifikasiyası yoxdur və ya token etibarsızdır |
| `403` | İstifadəçinin icazəsi yoxdur |
| `404` | Resurs tapılmır; public API-də draft yazı da bura daxildir |
| `422` | Validation xətası |
| `429` | Rate limit aşılmışdır |

## 11. İşlərin görülmə ardıcıllığı

| Mərhələ | Görüləcək iş | Yoxlanılacaq nəticə |
| --- | --- | --- |
| 1 | Səhifələrin sadə eskizi, Container və database planı | Səhifələr, modullar və məlumat əlaqələri məlumdur |
| 2 | Migration, model, əlaqələr və Seeder | Database və demo məlumatlar hazırdır |
| 3 | Admin WEB login, Password Grant və icazələr | Admin daxil olur, icazəsiz giriş bloklanır |
| 4 | Project modulunu tamamlamaq | Admin layihə yaradır, yayımlayır, public saytda nəticə görünür |
| 5 | Blog və kateqoriyalar | Admin CRUD və public API ilə list/detail/search/filter/pagination işləyir |
| 6 | Profil, bacarıqlar və təcrübələr | Saytın şəxsi məlumatları paneldən dəyişir |
| 7 | Əlaqə forması, mesajlar və dashboard | Mesaj admin panelə düşür, göstəricilər işləyir |
| 8 | Responsive görünüş, testlər və sənədləşmə | Layihə təhvilə hazırdır |

**Əvvəl Project modulunu database-dən public səhifəyə qədər tam bitirin. Sonra eyni yanaşmanı digər modullara tətbiq edin.** Bütün səhifələri hazırlayıb backend inteqrasiyasını sona saxlamayın.

## 12. Əlavə araşdırılacaq mövzular

Bu mövzuları internetdən, rəsmi sənədlərdən və ya YouTube-dan araşdırın. Hər mövzu qrupu üçün README-də öz sözlərinizlə qısa izah, layihədən bir nümunə və istifadə etdiyiniz mənbənin linkini yazın.

| Mövzu | Cavablandıra bilməli olduğunuz sual |
| --- | --- |
| Apiato və Porto | Section, Container, Ship, Action, Task və Transformer hansı məsuliyyətləri daşıyır? |
| Controller və Action bölgüsü | Niyə CRUD metodları bir Controller-də ola bilər, amma Action-lar ayrıca yazılır? |
| WEB və API | Blade response ilə JSON response fərqi nədir? |
| HTTP və REST | Method, header, body, query parametri və status code nə üçündür? |
| Session, cookie və CSRF | WEB login necə saxlanılır və WEB formalarında CSRF nə üçün lazımdır? |
| OAuth və Passport | Password Grant, client secret, access token, refresh token və revocation nədir? |
| Authentication və authorization | Login olan istifadəçi niyə avtomatik admin deyil? |
| Pure JavaScript və AJAX | `fetch()`, Promise, `async/await` və `response.ok` necə işləyir? `fetch()` ilə HTTP metodu arasında fərq nədir? |
| Public API və pagination | Niyə draft filtri, axtarış və pagination serverdə aparılmalıdır? |
| Database | Foreign key, `hasMany`, `belongsTo`, migration, Seeder və cast nə üçündür? |

WEB və API fərqli subdomain-lərdə işləyirsə CORS və Same-Origin Policy mövzularını da araşdırın.

Başlamaq üçün mənbələr:

- [Apiato əsas komponentlər](https://apiato.io/docs/components/main-components/)
- [Apiato route qaydaları](https://apiato.io/docs/components/main-components/routes/)
- [Apiato Actions](https://apiato.io/docs/components/main-components/actions/)
- [Apiato Tasks](https://apiato.io/docs/components/main-components/tasks/)
- [Apiato Authentication](https://apiato.io/docs/security/authentication/)
- [Laravel 12 Passport](https://laravel.com/docs/12.x/passport)
- [Laravel 12 CSRF](https://laravel.com/docs/12.x/csrf)
- [MDN Fetch API](https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch)

README-də ən azı bu iki axını öz sinif və metod adlarınızla izah edin:

1. Adminin yeni blog yazısı yaratması: WEB səhifəsi → JavaScript → API Route → Request → Controller metodu → Action → Task → Repository/Model → Transformer → JSON.
2. Ziyarətçinin blogda axtarış etməsi: JavaScript → public API → serverdə public filtr və axtarış → pagination → JSON → səhifənin yenilənməsi.

## 13. Təhvil və qəbul meyarları

### Təhvil veriləcək materiallar

- [x] Git repository və ya branch.
- [x] Quraşdırma, migration, seeding, storage və Passport client sazlaması üçün README.
- [x] Secretsiz `.env.example`.
- [x] Public və admin API endpoint-ləri daxil olan Postman collection və secretsiz environment nümunəsi.
- [x] Bir admin və bir adi test istifadəçisi yaradan Seeder.
- [x] Profil, ən azı 3 layihə, 5 bacarıq, 2 təcrübə və 3 blog kateqoriyası üçün nümunə məlumatlar.
- [x] Ən azı 10 blog yazısı: 8 yayımlanmış, 2 draft. Bu say pagination-ı yoxlamaq üçündür.
- [x] Aşağıdakı əsas ssenarilər üçün feature/functional testlər.

### Yoxlanılacaq əsas ssenarilər

1. Login olmayan istifadəçi admin WEB səhifəsindən loginə yönləndirilir.
2. Tokensiz admin API sorğusu `401` qaytarır.
3. Admin olmayan istifadəçinin admin API sorğusu `403` qaytarır.
4. Yanlış məlumatla yazı yaratmaq `422` qaytarır və qeyd yaranmır.
5. Admin layihə yaradır və yayımlayır; public saytda görünür. Gizlədildikdə public detail də açılmır.
6. Admin blog yazısı yaradır və yayımlayır; yazı public API-də və saytda görünür.
7. Draft blog yazısı public list, search və detail API-lərindən əldə edilə bilmir.
8. Blog axtarışı, kateqoriya filtri və pagination birlikdə işləyir; draft məlumatları və sayları sızmır.
9. Əlaqə forması mesajı database-də saxlayır; mesaj admin paneldə görünür.
10. Refresh ilə yeni access token alınır; logout-dan sonra cari access token və ona bağlı refresh token istifadə edilə bilmir.

Ən azı 2, 3, 4, 7, 8 və 9-cu ssenarilər üçün avtomatlaşdırılmış test yazılmalıdır. Digər ssenariləri demo və Postman vasitəsilə də göstərin.

Demo zamanı bir blog yazısını admin paneldən yaradın, yayımlayın, public blogda axtarışla tapın, sonra draft vəziyyətinə keçirib public API-dən artıq açılmadığını göstərin. Brauzerin Network bölməsində blog əməliyyatlarının API sorğularını nümayiş etdirin.

## 14. Bonus task-lar

Əsas tələblər tamamlandıqdan sonra:

- Tag-lər və tag filtri.
- Moderasiyalı blog şərhləri.
- Oxşar blog yazıları.
- Rich text editor və təhlükəsiz məzmun emalı.
- Brauzerdə avtomatik token yenilənməsi.
- Çoxdillilik.
- CV yükləmə.
- Dark mode.
- Yeni əlaqə mesajı üçün email bildirişi.
- Sitemap və blog üçün əlavə SEO təkmilləşdirmələri.

**Blog əsas tapşırıqdır, bonus deyil. Əsas məqsəd işləyən şəxsi saytla yanaşı Apiato qatlarını, WEB/API bölgüsünü və Passport autentifikasiyasını düzgün tətbiq etməkdir.**
