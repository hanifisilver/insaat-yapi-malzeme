<?php
$activeMenu = 'contact';
$pageTitle = 'Şirket Bilgileri';
$pageHeading = 'Şirket Bilgileri';
$pageSubtitle = 'İletişim bilgilerini ve form ayarlarını buradan yönetin.';

require_once dirname(__DIR__) . '/includes/data.php';

$message = '';
$messageType = '';
$company = get_company_info() ?: [];
$socialRows = get_social_media(false);
$socialMap = [];
foreach ($socialRows as $row) {
    $key = strtolower((string) row_get($row, 'Platform'));
    if ($key === 'twitter') {
        $key = 'x';
    }
    if ((int) row_get($row, 'IsActive', 1) === 1) {
        $socialMap[$key] = row_get($row, 'Url', '');
    }
}

$platformMeta = [
    'x' => ['icon' => 'fab fa-twitter', 'sort' => 1],
    'facebook' => ['icon' => 'fab fa-facebook-f', 'sort' => 2],
    'linkedin' => ['icon' => 'fab fa-linkedin-in', 'sort' => 3],
    'instagram' => ['icon' => 'fab fa-instagram', 'sort' => 4],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $companyId = save_company_info([
        'Title' => trim($_POST['Title'] ?? 'İletişime Geçin'),
        'Phone' => trim($_POST['Phone'] ?? ''),
        'Phone2' => trim($_POST['Phone2'] ?? ''),
        'Phone3' => trim($_POST['Phone3'] ?? ''),
        'Email' => trim($_POST['Email'] ?? ''),
        'Hours' => trim($_POST['Hours'] ?? ''),
        'City' => trim($_POST['City'] ?? ''),
        'District' => trim($_POST['District'] ?? ''),
        'Address' => trim($_POST['Address'] ?? ''),
        'Note' => trim($_POST['Note'] ?? ''),
    ]);

    foreach ($platformMeta as $platform => $meta) {
        $url = trim($_POST['social_' . $platform] ?? '');
        if ($url !== '') {
            upsert_social_media($companyId, $platform, $url, $meta['icon'], $meta['sort']);
        } else {
            $stmt = db()->prepare('UPDATE SocialMedia SET IsActive = 0 WHERE LOWER(Platform) = ?');
            $stmt->execute([$platform]);
        }
    }

    header('Location: contact.php?ok=1');
    exit;
}

if (isset($_GET['ok'])) {
    $message = 'Şirket bilgileri kaydedildi.';
    $messageType = 'success';
    $company = get_company_info() ?: [];
    $socialRows = get_social_media(false);
    $socialMap = [];
    foreach ($socialRows as $row) {
        $key = strtolower((string) row_get($row, 'Platform'));
        if ($key === 'twitter') {
            $key = 'x';
        }
        if ((int) row_get($row, 'IsActive', 1) === 1) {
            $socialMap[$key] = row_get($row, 'Url', '');
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<?php if ($message !== ''): ?>
    <div class="admin-alert <?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
        <?php echo e($message); ?>
    </div>
<?php endif; ?>

<div class="panel" style="margin-bottom:18px;">
    <div class="panel-head">
        <h2>Şirket Bilgileri</h2>
        <a class="btn btn-accent btn-sm" href="../contact.php" target="_blank">Önizle</a>
    </div>
    <p class="page-note">Bu bilgiler iletişim sayfası, menü ve footer alanlarında kullanılır.</p>
    <form action="" method="post">
        <div class="form-grid">
            <div class="form-group">
                <label for="Title">Başlık</label>
                <input type="text" id="Title" name="Title" value="<?php echo e(row_get($company, 'Title', 'İletişime Geçin')); ?>">
            </div>
            <div class="form-group">
                <label for="Phone">Birincil Telefon</label>
                <input type="text" id="Phone" name="Phone" value="<?php echo e(row_get($company, 'Phone', '')); ?>" placeholder="+90 5xx xxx xx xx">
            </div>
            <div class="form-group">
                <label for="Phone2">Telefon 1</label>
                <input type="text" id="Phone2" name="Phone2" value="<?php echo e(row_get($company, 'Phone2', '')); ?>" placeholder="+90 5xx xxx xx xx">
            </div>
            <div class="form-group">
                <label for="Phone3">Telefon 2</label>
                <input type="text" id="Phone3" name="Phone3" value="<?php echo e(row_get($company, 'Phone3', '')); ?>" placeholder="+90 5xx xxx xx xx">
            </div>
            <div class="form-group">
                <label for="Email">E-posta</label>
                <input type="email" id="Email" name="Email" value="<?php echo e(row_get($company, 'Email', '')); ?>">
            </div>
            <div class="form-group">
                <label for="Hours">Çalışma Saatleri</label>
                <input type="text" id="Hours" name="Hours" value="<?php echo e(row_get($company, 'Hours', '')); ?>">
            </div>
            <div class="form-group">
                <label for="City">Şehir / Ülke</label>
                <input type="text" id="City" name="City" value="<?php echo e(row_get($company, 'City', '')); ?>">
            </div>
            <div class="form-group">
                <label for="District">İlçe / Adres Satırı</label>
                <input type="text" id="District" name="District" value="<?php echo e(row_get($company, 'District', '')); ?>">
            </div>
            <div class="form-group full">
                <label for="Address">Tam Adres</label>
                <textarea id="Address" name="Address"><?php echo e(row_get($company, 'Address', '')); ?></textarea>
            </div>
            <div class="form-group full">
                <label for="Note">Not / Mesaj</label>
                <input type="text" id="Note" name="Note" value="<?php echo e(row_get($company, 'Note', '')); ?>">
            </div>
            <div class="form-group full">
                <label style="font-size:15px;color:var(--ink);">Sosyal Medya Hesapları</label>
            </div>
            <div class="form-group">
                <label for="social_x"><i class="fa-brands fa-x-twitter"></i> X (Twitter)</label>
                <input type="url" id="social_x" name="social_x" placeholder="https://x.com/esasgrup"
                       value="<?php echo e($socialMap['x'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="social_facebook"><i class="fa-brands fa-facebook-f"></i> Facebook</label>
                <input type="url" id="social_facebook" name="social_facebook" placeholder="https://facebook.com/esasgrup"
                       value="<?php echo e($socialMap['facebook'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="social_linkedin"><i class="fa-brands fa-linkedin-in"></i> LinkedIn</label>
                <input type="url" id="social_linkedin" name="social_linkedin" placeholder="https://linkedin.com/company/esasgrup"
                       value="<?php echo e($socialMap['linkedin'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="social_instagram"><i class="fa-brands fa-instagram"></i> Instagram</label>
                <input type="url" id="social_instagram" name="social_instagram" placeholder="https://instagram.com/esasgrup"
                       value="<?php echo e($socialMap['instagram'] ?? ''); ?>">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-accent">Kaydet</button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
