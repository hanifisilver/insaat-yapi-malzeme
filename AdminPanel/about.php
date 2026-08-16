<?php
$activeMenu = 'about';
$pageTitle = 'Biz Kimiz';
$pageHeading = 'Biz Kimiz';
$pageSubtitle = 'Ana sayfadaki hakkımızda bölümünü buradan yönetin.';

require_once dirname(__DIR__) . '/includes/data.php';

$message = '';
$messageType = '';
$about = get_about() ?: [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['Title'] ?? '');
    if ($title === '') {
        $message = 'Başlık zorunludur.';
        $messageType = 'error';
    } else {
        save_about([
            'Title' => $title,
            'BackText' => trim($_POST['BackText'] ?? ''),
            'YearValue' => trim($_POST['YearValue'] ?? ''),
            'YearLabel' => trim($_POST['YearLabel'] ?? ''),
            'ShortDescription' => trim($_POST['ShortDescription'] ?? ''),
            'LongDescription' => trim($_POST['LongDescription'] ?? ''),
            'ImagePath' => trim($_POST['ImagePath'] ?? 'assets/img/gallery/safe_in.png'),
            'ButtonText' => trim($_POST['ButtonText'] ?? 'devamını oku'),
            'ButtonLink' => trim($_POST['ButtonLink'] ?? 'about.php'),
            'IsActive' => 1,
        ]);
        header('Location: about.php?ok=1');
        exit;
    }
}

if (isset($_GET['ok'])) {
    $message = 'Biz Kimiz içeriği kaydedildi.';
    $messageType = 'success';
    $about = get_about() ?: [];
}

require __DIR__ . '/includes/header.php';
?>

<?php if ($message !== ''): ?>
    <div class="admin-alert <?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
        <?php echo e($message); ?>
    </div>
<?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <h2>Biz Kimiz İçeriği</h2>
        <a class="btn btn-accent btn-sm" href="../about.php" target="_blank">Önizle</a>
    </div>
    <p class="page-note">Başlık, kuruluş yılı ve açıklama metinleri veritabanına kaydedilir.</p>
    <form action="" method="post">
        <div class="form-grid">
            <div class="form-group">
                <label for="Title">Başlık</label>
                <input type="text" id="Title" name="Title" required
                       value="<?php echo e(row_get($about, 'Title', 'Biz kimiz')); ?>">
            </div>
            <div class="form-group">
                <label for="BackText">Arka Yazı</label>
                <input type="text" id="BackText" name="BackText"
                       value="<?php echo e(row_get($about, 'BackText', 'Hakkımızda')); ?>">
            </div>
            <div class="form-group">
                <label for="YearValue">Kuruluş Yılı</label>
                <input type="text" id="YearValue" name="YearValue"
                       value="<?php echo e(row_get($about, 'YearValue', '1994')); ?>">
            </div>
            <div class="form-group">
                <label for="YearLabel">Yıl Etiketi</label>
                <input type="text" id="YearLabel" name="YearLabel"
                       value="<?php echo e(row_get($about, 'YearLabel', 'Kuruluş')); ?>">
            </div>
            <div class="form-group full">
                <label for="ShortDescription">Kısa Açıklama</label>
                <textarea id="ShortDescription" name="ShortDescription"><?php echo e(row_get($about, 'ShortDescription', '')); ?></textarea>
            </div>
            <div class="form-group full">
                <label for="LongDescription">Detaylı Açıklama</label>
                <textarea id="LongDescription" name="LongDescription"><?php echo e(row_get($about, 'LongDescription', '')); ?></textarea>
            </div>
            <div class="form-group">
                <label for="ImagePath">Görsel Yolu</label>
                <input type="text" id="ImagePath" name="ImagePath"
                       value="<?php echo e(row_get($about, 'ImagePath', 'assets/img/gallery/safe_in.png')); ?>">
            </div>
            <div class="form-group">
                <label for="ButtonText">Buton Metni</label>
                <input type="text" id="ButtonText" name="ButtonText"
                       value="<?php echo e(row_get($about, 'ButtonText', 'devamını oku')); ?>">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-accent">Kaydet</button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
