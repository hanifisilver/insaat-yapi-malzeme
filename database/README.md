# Esas Grup Veritabanı Mimarisi

## Genel Kurallar
- Veritabanı adı: `EsasGrup`
- Tablo adları: PascalCase (`Users`, `Services`, `Projects`)
- Her tablonun ilk kolonu: `TabloAdıID` (`UsersID`, `ServicesID`)
- Diğer kolonlar: PascalCase (`Title`, `CreatedAt`, `IsActive`)
- Engine: InnoDB
- Charset: utf8mb4 / turkish_ci

## Tablo – Admin/Site Eşlemesi

| Tablo | Kullanım |
|---|---|
| `Users` | Admin giriş kullanıcıları (kullanıcı adı + şifre, e-posta, telefon) |
| `Services` | Hizmetlerimiz + detay sayfası (`Description`, `HelpText` vb.) |
| `Counters` | Sayaç |
| `About` | Biz Kimiz |
| `ProjectCategories` | Proje filtre kategorileri |
| `Projects` | Projelerimiz + detay sayfası metinleri (`IntroText`, `GoalText` vb.) |
| `CompanyInfo` | Şirket Bilgileri (`Phone`, `Phone2`, `Phone3`) |
| `SocialMedia` | X / Facebook / LinkedIn / Instagram |
| `ContactMessages` | İletişim formu mesajları (ad, e-posta, telefon, konu, mesaj) |
| `Logger` | Aktivite + hata logları |

## İlişkiler
- `Projects.ProjectCategoriesID` → `ProjectCategories.ProjectCategoriesID`
- `SocialMedia.CompanyInfoID` → `CompanyInfo.CompanyInfoID`

## Kurulum
1. XAMPP'te Apache + MySQL açık olsun
2. phpMyAdmin veya terminal ile `database/EsasGrup.sql` dosyasını import et
3. PHP tarafında bağlantı: `includes/db.php`

## Yönetici Kullanıcılar
Giriş kuralları:
- **admin** → sadece kullanıcı adı (`admin`) + şifre
- **diğer kullanıcılar** → e-posta veya telefon + şifre

| Kullanıcı | E-posta | Telefon | Şifre | Rol | Giriş |
|---|---|---|---|---|---|
| admin | `admin@esasgrup.com` | `05000000000` | `132456` | Yönetici | kullanıcı adı |
| mehmet | `mehmet@esasgrup.com` | `05345111341` | `215805` | Editör | e-posta / telefon |

## Oturum
- 20 dakika hareketsizlikte otomatik çıkış
- “Beni hatırla”: tarayıcı kapansa bile oturum çerezi 30 gün (idle süresi yine 20 dk)

## Canlıya taşıma
1. Hosting panelinden MySQL veritabanı oluşturun ve `database/EsasGrup.sql` dosyasını import edin.
2. `includes/config.php` dosyasındaki `db` ayarlarını hosting bilgilerinizle güncelleyin (`host`, `name`, `user`, `pass`).
3. İlk kurulumda hatayı görmek için geçici olarak `'debug' => true` yapın; düzelince tekrar `false` yapın.
4. Linux hostingde veritabanı/tablo adları büyük-küçük harfe duyarlı olabilir; SQL'deki `EsasGrup` adını aynen kullanın veya config'te gerçek adı yazın.