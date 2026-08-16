<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/logger.php';

if (function_exists('app_debug') && app_debug()) {
    @ini_set('display_errors', '1');
    @ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
}
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function row_get(array $row, string $key, $default = null)
{
    if (array_key_exists($key, $row)) {
        return $row[$key];
    }
    $lower = strtolower($key);
    foreach ($row as $k => $v) {
        if (strtolower($k) === $lower) {
            return $v;
        }
    }
    return $default;
}

/** @return array<int, array<string, mixed>> */
/** @return array<int, array<string, mixed>> */
function get_services(bool $onlyActive = true, ?int $limit = null, bool $latestFirst = false): array
{
    $sql = 'SELECT * FROM Services';
    if ($onlyActive) {
        $sql .= ' WHERE IsActive = 1';
    }

    if ($latestFirst) {
        $sql .= ' ORDER BY CreatedAt DESC, ServicesID DESC';
    } else {
        $sql .= ' ORDER BY SortOrder ASC, ServicesID ASC';
    }

    if ($limit !== null && $limit > 0) {
        $sql .= ' LIMIT ' . (int) $limit;
    }

    return db()->query($sql)->fetchAll();
}

function get_service(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM Services WHERE ServicesID = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function save_service(array $data, ?int $id = null): int
{
    $fields = [
        $data['Title'],
        $data['Description'] ?? '',
        $data['ImagePath'] ?? '',
        $data['DetailImagePath'] ?? ($data['ImagePath'] ?? null),
        $data['IconPath'] ?? 'assets/img/icon/services_icon1.png',
        $data['DetailLink'] ?? 'services_details.php',
        $data['IntroTextExtra'] ?? '',
        $data['HelpTitle'] ?? 'Size nasıl yardımcı olabiliriz?',
        $data['HelpText'] ?? '',
        $data['HelpTextExtra'] ?? '',
        (int) ($data['SortOrder'] ?? 0),
        (int) ($data['IsActive'] ?? 1),
    ];

    if ($id) {
        $stmt = db()->prepare(
            'UPDATE Services
             SET Title = ?, Description = ?, ImagePath = ?, DetailImagePath = ?, IconPath = ?, DetailLink = ?,
                 IntroTextExtra = ?, HelpTitle = ?, HelpText = ?, HelpTextExtra = ?, SortOrder = ?, IsActive = ?
             WHERE ServicesID = ?'
        );
        $stmt->execute([...$fields, $id]);
        $link = trim((string) ($data['DetailLink'] ?? ''));
        if ($link === '' || $link === 'services_details.php' || strpos($link, 'services_details.php') === 0) {
            db()->prepare('UPDATE Services SET DetailLink = ? WHERE ServicesID = ?')
                ->execute(['services_details.php?id=' . $id, $id]);
        }
        log_activity('update', 'Services', 'Hizmet güncellendi: ' . ($data['Title'] ?? ''), ['ServicesID' => $id]);
        return $id;
    }

    $stmt = db()->prepare(
        'INSERT INTO Services
         (Title, Description, ImagePath, DetailImagePath, IconPath, DetailLink,
          IntroTextExtra, HelpTitle, HelpText, HelpTextExtra, SortOrder, IsActive)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute($fields);
    $newId = (int) db()->lastInsertId();
    db()->prepare('UPDATE Services SET DetailLink = ? WHERE ServicesID = ?')
        ->execute(['services_details.php?id=' . $newId, $newId]);
    log_activity('create', 'Services', 'Hizmet eklendi: ' . ($data['Title'] ?? ''), ['ServicesID' => $newId]);
    return $newId;
}

function delete_service(int $id): void
{
    $row = get_service($id);
    $stmt = db()->prepare('DELETE FROM Services WHERE ServicesID = ?');
    $stmt->execute([$id]);
    log_activity('delete', 'Services', 'Hizmet silindi: ' . row_get($row ?? [], 'Title', '#' . $id), ['ServicesID' => $id]);
}

/** @return array<int, array<string, mixed>> */
function get_counters(bool $onlyActive = true): array
{
    $sql = 'SELECT * FROM Counters';
    if ($onlyActive) {
        $sql .= ' WHERE IsActive = 1';
    }
    $sql .= ' ORDER BY SortOrder ASC, CountersID ASC';
    return db()->query($sql)->fetchAll();
}

function get_counter(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM Counters WHERE CountersID = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function save_counter(array $data, ?int $id = null): int
{
    if ($id) {
        $stmt = db()->prepare(
            'UPDATE Counters
             SET ValueText = ?, LabelTop = ?, LabelBottom = ?, SortOrder = ?, IsActive = ?
             WHERE CountersID = ?'
        );
        $stmt->execute([
            $data['ValueText'],
            $data['LabelTop'],
            $data['LabelBottom'],
            (int) $data['SortOrder'],
            (int) $data['IsActive'],
            $id,
        ]);
        log_activity('update', 'Counters', 'Sayaç güncellendi: ' . ($data['ValueText'] ?? ''), ['CountersID' => $id]);
        return $id;
    }

    $stmt = db()->prepare(
        'INSERT INTO Counters (ValueText, LabelTop, LabelBottom, SortOrder, IsActive)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $data['ValueText'],
        $data['LabelTop'],
        $data['LabelBottom'],
        (int) $data['SortOrder'],
        (int) $data['IsActive'],
    ]);
    $newId = (int) db()->lastInsertId();
    log_activity('create', 'Counters', 'Sayaç eklendi: ' . ($data['ValueText'] ?? ''), ['CountersID' => $newId]);
    return $newId;
}

function delete_counter(int $id): void
{
    $row = get_counter($id);
    $stmt = db()->prepare('DELETE FROM Counters WHERE CountersID = ?');
    $stmt->execute([$id]);
    log_activity('delete', 'Counters', 'Sayaç silindi: ' . row_get($row ?? [], 'ValueText', '#' . $id), ['CountersID' => $id]);
}

function get_about(): ?array
{
    $row = db()->query('SELECT * FROM About ORDER BY AboutID ASC LIMIT 1')->fetch();
    return $row ?: null;
}

function save_about(array $data): void
{
    $existing = get_about();
    if ($existing) {
        $stmt = db()->prepare(
            'UPDATE About
             SET Title = ?, BackText = ?, YearValue = ?, YearLabel = ?, ShortDescription = ?, LongDescription = ?,
                 ImagePath = ?, ButtonText = ?, ButtonLink = ?, IsActive = ?
             WHERE AboutID = ?'
        );
        $stmt->execute([
            $data['Title'],
            $data['BackText'],
            $data['YearValue'],
            $data['YearLabel'],
            $data['ShortDescription'],
            $data['LongDescription'],
            $data['ImagePath'],
            $data['ButtonText'] ?? 'devamını oku',
            $data['ButtonLink'] ?? 'about.php',
            (int) ($data['IsActive'] ?? 1),
            (int) row_get($existing, 'AboutID'),
        ]);
        log_activity('update', 'About', 'Biz Kimiz içeriği güncellendi', ['AboutID' => (int) row_get($existing, 'AboutID')]);
        return;
    }

    $stmt = db()->prepare(
        'INSERT INTO About
         (Title, BackText, YearValue, YearLabel, ShortDescription, LongDescription, ImagePath, ButtonText, ButtonLink, IsActive)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $data['Title'],
        $data['BackText'],
        $data['YearValue'],
        $data['YearLabel'],
        $data['ShortDescription'],
        $data['LongDescription'],
        $data['ImagePath'],
        $data['ButtonText'] ?? 'devamını oku',
        $data['ButtonLink'] ?? 'about.php',
        (int) ($data['IsActive'] ?? 1),
    ]);
    log_activity('create', 'About', 'Biz Kimiz içeriği oluşturuldu');
}

/** @return array<int, array<string, mixed>> */
function get_project_categories(bool $onlyActive = true): array
{
    $sql = 'SELECT * FROM ProjectCategories';
    if ($onlyActive) {
        $sql .= ' WHERE IsActive = 1';
    }
    $sql .= ' ORDER BY SortOrder ASC, ProjectCategoriesID ASC';
    return db()->query($sql)->fetchAll();
}

/** @return array<int, array<string, mixed>> */
function get_projects(bool $onlyActive = true, ?int $categoryId = null, ?int $limit = null, bool $latestFirst = false): array
{
    $sql = 'SELECT p.*, c.Name AS CategoryName, c.Slug AS CategorySlug
            FROM Projects p
            LEFT JOIN ProjectCategories c ON c.ProjectCategoriesID = p.ProjectCategoriesID';
    $where = [];
    $params = [];

    if ($onlyActive) {
        $where[] = 'p.IsActive = 1';
    }
    if ($categoryId) {
        $where[] = 'p.ProjectCategoriesID = ?';
        $params[] = $categoryId;
    }
    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }

    if ($latestFirst) {
        $sql .= ' ORDER BY p.CreatedAt DESC, p.ProjectsID DESC';
    } else {
        $sql .= ' ORDER BY p.SortOrder ASC, p.ProjectsID ASC';
    }

    if ($limit !== null && $limit > 0) {
        $sql .= ' LIMIT ' . (int) $limit;
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function get_project(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT p.*, c.Name AS CategoryName
         FROM Projects p
         LEFT JOIN ProjectCategories c ON c.ProjectCategoriesID = p.ProjectCategoriesID
         WHERE p.ProjectsID = ? LIMIT 1'
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function save_project(array $data, ?int $id = null): int
{
    $fields = [
        $data['ProjectCategoriesID'] ?: null,
        $data['Title'],
        $data['Subtitle'],
        $data['ImagePath'],
        $data['DetailImagePath'] ?? ($data['ImagePath'] ?? null),
        $data['DetailLink'] ?? 'project_details.php',
        $data['IntroText'] ?? '',
        $data['IntroTextExtra'] ?? '',
        $data['GoalTitle'] ?? 'Ana hedefimiz',
        $data['GoalText'] ?? '',
        $data['ChallengesTitle'] ?? 'Zorluklarımıza bir göz atın',
        $data['ChallengesText'] ?? '',
        (int) $data['SortOrder'],
        (int) $data['IsActive'],
    ];

    if ($id) {
        $stmt = db()->prepare(
            'UPDATE Projects
             SET ProjectCategoriesID = ?, Title = ?, Subtitle = ?, ImagePath = ?, DetailImagePath = ?,
                 DetailLink = ?, IntroText = ?, IntroTextExtra = ?, GoalTitle = ?, GoalText = ?,
                 ChallengesTitle = ?, ChallengesText = ?, SortOrder = ?, IsActive = ?
             WHERE ProjectsID = ?'
        );
        $stmt->execute([...$fields, $id]);
        // Detay linkini id ile senkron tut
        $link = trim((string) ($data['DetailLink'] ?? ''));
        if ($link === '' || $link === 'project_details.php' || strpos($link, 'project_details.php') === 0) {
            db()->prepare('UPDATE Projects SET DetailLink = ? WHERE ProjectsID = ?')
                ->execute(['project_details.php?id=' . $id, $id]);
        }
        log_activity('update', 'Projects', 'Proje güncellendi: ' . ($data['Title'] ?? ''), ['ProjectsID' => $id]);
        return $id;
    }

    $stmt = db()->prepare(
        'INSERT INTO Projects
         (ProjectCategoriesID, Title, Subtitle, ImagePath, DetailImagePath, DetailLink,
          IntroText, IntroTextExtra, GoalTitle, GoalText, ChallengesTitle, ChallengesText, SortOrder, IsActive)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute($fields);
    $newId = (int) db()->lastInsertId();
    db()->prepare('UPDATE Projects SET DetailLink = ? WHERE ProjectsID = ?')
        ->execute(['project_details.php?id=' . $newId, $newId]);
    log_activity('create', 'Projects', 'Proje eklendi: ' . ($data['Title'] ?? ''), ['ProjectsID' => $newId]);
    return $newId;
}

function delete_project(int $id): void
{
    $row = get_project($id);
    $stmt = db()->prepare('DELETE FROM Projects WHERE ProjectsID = ?');
    $stmt->execute([$id]);
    log_activity('delete', 'Projects', 'Proje silindi: ' . row_get($row ?? [], 'Title', '#' . $id), ['ProjectsID' => $id]);
}

function ensure_company_phone_columns(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    try {
        $cols = db()->query('SHOW COLUMNS FROM CompanyInfo')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('Phone2', $cols, true)) {
            db()->exec('ALTER TABLE CompanyInfo ADD COLUMN `Phone2` VARCHAR(50) NULL AFTER `Phone`');
        }
        if (!in_array('Phone3', $cols, true)) {
            db()->exec('ALTER TABLE CompanyInfo ADD COLUMN `Phone3` VARCHAR(50) NULL AFTER `Phone2`');
        }
    } catch (Throwable $e) {
        @error_log('[EsasGrup] ensure_company_phone_columns: ' . $e->getMessage());
    }
}

function get_company_info(): ?array
{
    ensure_company_phone_columns();
    $row = db()->query('SELECT * FROM CompanyInfo ORDER BY CompanyInfoID ASC LIMIT 1')->fetch();
    return $row ?: null;
}

/**
 * Birincil + ek telefonlar (boş olanlar hariç)
 * @return array<int, string>
 */
function company_phones(?array $company = null): array
{
    if ($company === null) {
        $company = get_company_info() ?: [];
    }
    $phones = [];
    foreach (['Phone', 'Phone2', 'Phone3'] as $key) {
        $val = trim((string) row_get($company, $key, ''));
        if ($val !== '') {
            $phones[] = $val;
        }
    }
    return $phones;
}

function company_phone_href(string $phone): string
{
    return (string) preg_replace('/\s+/', '', $phone);
}

function save_company_info(array $data): int
{
    ensure_company_phone_columns();
    $existing = get_company_info();
    if ($existing) {
        $id = (int) row_get($existing, 'CompanyInfoID');
        $stmt = db()->prepare(
            'UPDATE CompanyInfo
             SET Title = ?, Phone = ?, Phone2 = ?, Phone3 = ?, Email = ?, Hours = ?, City = ?, District = ?, Address = ?, Note = ?, IsActive = 1
             WHERE CompanyInfoID = ?'
        );
        $stmt->execute([
            $data['Title'],
            $data['Phone'] ?? '',
            $data['Phone2'] ?? '',
            $data['Phone3'] ?? '',
            $data['Email'],
            $data['Hours'],
            $data['City'],
            $data['District'],
            $data['Address'],
            $data['Note'],
            $id,
        ]);
        log_activity('update', 'CompanyInfo', 'Şirket bilgileri güncellendi', ['CompanyInfoID' => $id]);
        return $id;
    }

    $stmt = db()->prepare(
        'INSERT INTO CompanyInfo (Title, Phone, Phone2, Phone3, Email, Hours, City, District, Address, Note, IsActive)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)'
    );
    $stmt->execute([
        $data['Title'],
        $data['Phone'] ?? '',
        $data['Phone2'] ?? '',
        $data['Phone3'] ?? '',
        $data['Email'],
        $data['Hours'],
        $data['City'],
        $data['District'],
        $data['Address'],
        $data['Note'],
    ]);
    $newId = (int) db()->lastInsertId();
    log_activity('create', 'CompanyInfo', 'Şirket bilgileri oluşturuldu', ['CompanyInfoID' => $newId]);
    return $newId;
}

/** @return array<int, array<string, mixed>> */
function get_social_media(bool $onlyActive = true): array
{
    $sql = 'SELECT * FROM SocialMedia';
    if ($onlyActive) {
        $sql .= ' WHERE IsActive = 1';
    }
    $sql .= ' ORDER BY SortOrder ASC, SocialMediaID ASC';
    return db()->query($sql)->fetchAll();
}

function social_icon_class(string $platform, ?string $stored = null): string
{
    $key = strtolower(trim($platform));
    $map = [
        'x' => 'fab fa-twitter',
        'twitter' => 'fab fa-twitter',
        'facebook' => 'fab fa-facebook-f',
        'linkedin' => 'fab fa-linkedin-in',
        'instagram' => 'fab fa-instagram',
    ];

    if (isset($map[$key])) {
        return $map[$key];
    }

    $stored = trim((string) $stored);
    // Site Font Awesome 5 kullanıyor; FA6 sınıflarını dönüştür
    $stored = str_replace(['fa-brands ', 'fa-x-twitter'], ['fab ', 'fa-twitter'], $stored);
    if ($stored !== '' && strpos($stored, 'fab ') === 0) {
        return $stored;
    }

    return 'fab fa-link';
}

function upsert_social_media(int $companyInfoId, string $platform, string $url, string $iconClass, int $sortOrder): void
{
    $platform = strtolower(trim($platform));
    $iconClass = social_icon_class($platform, $iconClass);

    $stmt = db()->prepare('SELECT SocialMediaID FROM SocialMedia WHERE LOWER(Platform) = ? LIMIT 1');
    $stmt->execute([$platform]);
    $existing = $stmt->fetch();

    if ($existing) {
        $upd = db()->prepare(
            'UPDATE SocialMedia
             SET CompanyInfoID = ?, Platform = ?, Url = ?, IconClass = ?, SortOrder = ?, IsActive = 1
             WHERE SocialMediaID = ?'
        );
        $upd->execute([
            $companyInfoId,
            $platform,
            $url,
            $iconClass,
            $sortOrder,
            (int) row_get($existing, 'SocialMediaID'),
        ]);
        log_activity('update', 'SocialMedia', 'Sosyal medya güncellendi: ' . $platform, ['Url' => $url]);
        return;
    }

    $ins = db()->prepare(
        'INSERT INTO SocialMedia (CompanyInfoID, Platform, Url, IconClass, SortOrder, IsActive)
         VALUES (?, ?, ?, ?, ?, 1)'
    );
    $ins->execute([$companyInfoId, $platform, $url, $iconClass, $sortOrder]);
    log_activity('create', 'SocialMedia', 'Sosyal medya eklendi: ' . $platform, ['Url' => $url]);
}

function save_contact_message(array $data): void
{
    $stmt = db()->prepare(
        'INSERT INTO ContactMessages (Name, Email, Phone, Subject, Message, Status)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $data['Name'],
        $data['Email'],
        $data['Phone'] ?? null,
        $data['Subject'],
        $data['Message'],
        $data['Status'] ?? 'Yeni',
    ]);
    $id = (int) db()->lastInsertId();
    log_activity('create', 'ContactMessages', 'İletişim formu mesajı alındı: ' . ($data['Name'] ?? ''), [
        'ContactMessagesID' => $id,
        'Email' => $data['Email'] ?? '',
        'Phone' => $data['Phone'] ?? '',
        'Subject' => $data['Subject'] ?? '',
    ]);
}

/** @return array<int, array<string, mixed>> */
function get_contact_messages(?string $status = null, int $limit = 200, int $offset = 0): array
{
    $sql = 'SELECT * FROM ContactMessages WHERE 1=1';
    $params = [];
    if ($status !== null && $status !== '' && $status !== 'all') {
        $sql .= ' AND Status = ?';
        $params[] = $status;
    }
    $sql .= ' ORDER BY ContactMessagesID DESC LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset;
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function count_contact_messages(?string $status = null): int
{
    $sql = 'SELECT COUNT(*) FROM ContactMessages WHERE 1=1';
    $params = [];
    if ($status !== null && $status !== '' && $status !== 'all') {
        $sql .= ' AND Status = ?';
        $params[] = $status;
    }
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

function get_contact_message(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM ContactMessages WHERE ContactMessagesID = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function update_contact_message_status(int $id, string $status): void
{
    $stmt = db()->prepare('UPDATE ContactMessages SET Status = ? WHERE ContactMessagesID = ?');
    $stmt->execute([$status, $id]);
    log_activity('update', 'ContactMessages', 'Mesaj durumu güncellendi: ' . $status, [
        'ContactMessagesID' => $id,
        'Status' => $status,
    ]);
}

function delete_contact_message(int $id): void
{
    $row = get_contact_message($id);
    $stmt = db()->prepare('DELETE FROM ContactMessages WHERE ContactMessagesID = ?');
    $stmt->execute([$id]);
    log_activity('delete', 'ContactMessages', 'İletişim mesajı silindi: ' . row_get($row ?? [], 'Name', '#' . $id), [
        'ContactMessagesID' => $id,
        'Email' => row_get($row ?? [], 'Email', ''),
        'Phone' => row_get($row ?? [], 'Phone', ''),
    ]);
}

/** @return array<int, array<string, mixed>> */
function get_users(bool $onlyActive = false): array
{
    $sql = 'SELECT * FROM Users';
    if ($onlyActive) {
        $sql .= ' WHERE IsActive = 1';
    }
    $sql .= ' ORDER BY UsersID ASC';
    return db()->query($sql)->fetchAll();
}

function get_user(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM Users WHERE UsersID = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function find_user_by_phone(string $phone): ?array
{
    $stmt = db()->prepare('SELECT * FROM Users WHERE Phone = ? AND IsActive = 1 LIMIT 1');
    $stmt->execute([$phone]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function find_user_by_username(string $username): ?array
{
    $stmt = db()->prepare('SELECT * FROM Users WHERE Username = ? AND IsActive = 1 LIMIT 1');
    $stmt->execute([$username]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function find_user_by_email(string $email): ?array
{
    $stmt = db()->prepare('SELECT * FROM Users WHERE LOWER(Email) = LOWER(?) AND IsActive = 1 LIMIT 1');
    $stmt->execute([trim($email)]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function user_email_taken(string $email, ?int $exceptId = null): bool
{
    $sql = 'SELECT UsersID FROM Users WHERE LOWER(Email) = LOWER(?)';
    $params = [trim($email)];
    if ($exceptId !== null) {
        $sql .= ' AND UsersID <> ?';
        $params[] = $exceptId;
    }
    $sql .= ' LIMIT 1';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (bool) $stmt->fetch();
}

function user_phone_taken(string $phone, ?int $exceptId = null): bool
{
    $sql = 'SELECT UsersID FROM Users WHERE Phone = ?';
    $params = [$phone];
    if ($exceptId !== null) {
        $sql .= ' AND UsersID <> ?';
        $params[] = $exceptId;
    }
    $sql .= ' LIMIT 1';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (bool) $stmt->fetch();
}

function user_username_taken(string $username, ?int $exceptId = null): bool
{
    $sql = 'SELECT UsersID FROM Users WHERE Username = ?';
    $params = [$username];
    if ($exceptId !== null) {
        $sql .= ' AND UsersID <> ?';
        $params[] = $exceptId;
    }
    $sql .= ' LIMIT 1';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (bool) $stmt->fetch();
}

/**
 * Giriş kuralları:
 * - admin: sadece kullanıcı adı ile
 * - diğer kullanıcılar: sadece e-posta veya telefon ile
 */
function find_user_for_login(string $identifier): ?array
{
    $identifier = trim($identifier);
    if ($identifier === '') {
        return null;
    }

    // Admin yalnızca kullanıcı adı ile giriş yapar
    if (strcasecmp($identifier, 'admin') === 0) {
        $admin = find_user_by_username('admin');
        return $admin ?: null;
    }

    $user = null;
    if (strpos($identifier, '@') !== false) {
        $user = find_user_by_email($identifier);
    } else {
        $phone = preg_replace('/\D+/', '', $identifier) ?? '';
        if (strpos($phone, '90') === 0 && strlen($phone) === 12) {
            $phone = '0' . substr($phone, 2);
        }
        if ($phone !== '' && strlen($phone) >= 10) {
            $user = find_user_by_phone($phone);
        }
    }

    if (!$user) {
        return null;
    }

    // Admin hesabına e-posta/telefon ile girişe izin verme
    $username = (string) row_get($user, 'Username', '');
    if (strcasecmp($username, 'admin') === 0) {
        return null;
    }

    return $user;
}

function hash_user_password(string $password): string
{
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_user_password(string $password, string $hash): bool
{
    return $hash !== '' && password_verify($password, $hash);
}

/**
 * @param array{Username:string,Name:string,Email:string,Phone:string,Password:string,Role:string} $data
 */
function create_user(array $data): int
{
    $username = trim((string) ($data['Username'] ?? ''));
    $name = trim((string) ($data['Name'] ?? ''));
    $email = mb_strtolower(trim((string) ($data['Email'] ?? '')));
    $phone = trim((string) ($data['Phone'] ?? ''));
    $role = trim((string) ($data['Role'] ?? 'Editör'));
    $password = (string) ($data['Password'] ?? '');

    if ($username === '' || $name === '' || $email === '' || $phone === '' || $password === '') {
        throw new InvalidArgumentException('Kullanıcı adı, ad soyad, e-posta, telefon ve şifre zorunludur.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Geçerli bir e-posta adresi girin.');
    }
    if (strlen($phone) < 10) {
        throw new InvalidArgumentException('Geçerli bir telefon numarası girin.');
    }
    if (user_username_taken($username)) {
        throw new RuntimeException('Bu kullanıcı adı zaten kayıtlı.');
    }
    if (user_email_taken($email)) {
        throw new RuntimeException('Bu e-posta adresi zaten kayıtlı.');
    }
    if (user_phone_taken($phone)) {
        throw new RuntimeException('Bu telefon numarası zaten kayıtlı.');
    }

    $stmt = db()->prepare(
        'INSERT INTO Users (Username, Name, Email, Phone, PasswordHash, Role, IsActive)
         VALUES (?, ?, ?, ?, ?, ?, 1)'
    );
    $stmt->execute([
        $username,
        $name,
        $email,
        $phone,
        hash_user_password($password),
        $role !== '' ? $role : 'Editör',
    ]);
    $id = (int) db()->lastInsertId();
    log_activity('create', 'Users', 'Kullanıcı eklendi: ' . $name, [
        'UsersID' => $id,
        'Username' => $username,
        'Email' => $email,
        'Phone' => $phone,
        'Role' => $role,
    ]);
    return $id;
}

/**
 * @param array{Username:string,Name:string,Email:string,Phone:string,Password?:string,Role:string} $data
 */
function update_user(int $id, array $data): void
{
    $existing = get_user($id);
    if (!$existing) {
        throw new RuntimeException('Kullanıcı bulunamadı.');
    }

    $username = trim((string) ($data['Username'] ?? ''));
    $name = trim((string) ($data['Name'] ?? ''));
    $email = mb_strtolower(trim((string) ($data['Email'] ?? '')));
    $phone = trim((string) ($data['Phone'] ?? ''));
    $role = trim((string) ($data['Role'] ?? 'Editör'));
    $password = (string) ($data['Password'] ?? '');

    if ($username === '' || $name === '' || $email === '' || $phone === '') {
        throw new InvalidArgumentException('Kullanıcı adı, ad soyad, e-posta ve telefon zorunludur.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Geçerli bir e-posta adresi girin.');
    }
    if (strlen($phone) < 10) {
        throw new InvalidArgumentException('Geçerli bir telefon numarası girin.');
    }

    if (user_username_taken($username, $id)) {
        throw new RuntimeException('Bu kullanıcı adı zaten kayıtlı.');
    }
    if (user_email_taken($email, $id)) {
        throw new RuntimeException('Bu e-posta adresi zaten kayıtlı.');
    }
    if (user_phone_taken($phone, $id)) {
        throw new RuntimeException('Bu telefon numarası zaten kayıtlı.');
    }

    if ($password !== '') {
        $stmt = db()->prepare(
            'UPDATE Users
             SET Username = ?, Name = ?, Email = ?, Phone = ?, PasswordHash = ?, Role = ?, IsActive = 1
             WHERE UsersID = ?'
        );
        $stmt->execute([
            $username,
            $name,
            $email,
            $phone,
            hash_user_password($password),
            $role !== '' ? $role : 'Editör',
            $id,
        ]);
    } else {
        $stmt = db()->prepare(
            'UPDATE Users
             SET Username = ?, Name = ?, Email = ?, Phone = ?, Role = ?, IsActive = 1
             WHERE UsersID = ?'
        );
        $stmt->execute([
            $username,
            $name,
            $email,
            $phone,
            $role !== '' ? $role : 'Editör',
            $id,
        ]);
    }

    log_activity('update', 'Users', 'Kullanıcı güncellendi: ' . $name, [
        'UsersID' => $id,
        'Username' => $username,
        'Email' => $email,
        'Phone' => $phone,
        'Role' => $role,
        'PasswordChanged' => $password !== '' ? 1 : 0,
    ]);
}

function delete_user(int $id): void
{
    $count = (int) db()->query('SELECT COUNT(*) FROM Users')->fetchColumn();
    if ($count <= 1) {
        throw new RuntimeException('En az bir kullanıcı sistemde kalmalıdır.');
    }
    $stmtFind = db()->prepare('SELECT Name, Username, Phone, Email FROM Users WHERE UsersID = ? LIMIT 1');
    $stmtFind->execute([$id]);
    $row = $stmtFind->fetch() ?: [];
    $stmt = db()->prepare('DELETE FROM Users WHERE UsersID = ?');
    $stmt->execute([$id]);
    log_activity('delete', 'Users', 'Kullanıcı silindi: ' . row_get($row, 'Name', '#' . $id), [
        'UsersID' => $id,
        'Username' => row_get($row, 'Username', ''),
        'Phone' => row_get($row, 'Phone', ''),
        'Email' => row_get($row, 'Email', ''),
    ]);
}
