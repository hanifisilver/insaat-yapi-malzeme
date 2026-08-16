<?php
$activeMenu = 'services';
$pageTitle = 'Hizmetlerimiz';
$pageHeading = 'Hizmetlerimiz';
$pageSubtitle = 'Ana sayfadaki hizmet kartlarını ve detay sayfalarını buradan yönetin.';

require_once dirname(__DIR__) . '/includes/data.php';
require_once dirname(__DIR__) . '/includes/upload.php';

$message = '';
$messageType = '';
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editItem = $editId ? get_service($editId) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save';

    if ($action === 'save') {
        $id = (int) ($_POST['ServicesID'] ?? 0);
        $title = trim($_POST['Title'] ?? '');
        $existing = $id > 0 ? get_service($id) : null;

        if ($title === '') {
            $message = 'Başlık zorunludur.';
            $messageType = 'error';
        } else {
            try {
                $imagePath = row_get($existing ?? [], 'ImagePath', '');
                $detailImagePath = row_get($existing ?? [], 'DetailImagePath', '');

                if (!empty($_FILES['CardImage']['name'])) {
                    $newCard = upload_and_resize_image(
                        $_FILES['CardImage'],
                        'assets/img/uploads/services/cards',
                        370,
                        268,
                        'svc'
                    );
                    if ($newCard !== '') {
                        delete_uploaded_image($imagePath);
                        $imagePath = $newCard;
                    }
                }

                if (!empty($_FILES['DetailImage']['name'])) {
                    $newDetail = upload_and_resize_image(
                        $_FILES['DetailImage'],
                        'assets/img/uploads/services/details',
                        1170,
                        544,
                        'svc_detail'
                    );
                    if ($newDetail !== '') {
                        delete_uploaded_image($detailImagePath);
                        $detailImagePath = $newDetail;
                    }
                }

                if ($imagePath === '' && empty($_FILES['CardImage']['name'])) {
                    throw new RuntimeException('Kart görseli zorunludur.');
                }

                $sortOrder = $existing
                    ? (int) row_get($existing, 'SortOrder', 0)
                    : ((int) db()->query('SELECT COALESCE(MAX(SortOrder), 0) FROM Services')->fetchColumn() + 1);

                save_service([
                    'Title' => $title,
                    'Description' => trim($_POST['Description'] ?? ''),
                    'ImagePath' => $imagePath,
                    'DetailImagePath' => $detailImagePath !== '' ? $detailImagePath : $imagePath,
                    'IconPath' => row_get($existing ?? [], 'IconPath', 'assets/img/icon/services_icon1.png'),
                    'DetailLink' => '',
                    'IntroTextExtra' => trim($_POST['IntroTextExtra'] ?? ''),
                    'HelpTitle' => trim($_POST['HelpTitle'] ?? 'Size nasıl yardımcı olabiliriz?'),
                    'HelpText' => trim($_POST['HelpText'] ?? ''),
                    'HelpTextExtra' => trim($_POST['HelpTextExtra'] ?? ''),
                    'SortOrder' => $sortOrder,
                    'IsActive' => (int) ($_POST['IsActive'] ?? 1) === 1 ? 1 : 0,
                ], $id > 0 ? $id : null);

                header('Location: services.php?ok=1');
                exit;
            } catch (Throwable $e) {
                log_error_event(
                    $e->getMessage(),
                    $e->getFile(),
                    $e->getLine(),
                    ['class' => get_class($e), 'ServicesID' => $id],
                    'error',
                    (string) $e->getCode(),
                    'exception'
                );
                $message = $e->getMessage();
                $messageType = 'error';
                $editItem = [
                    'ServicesID' => $id,
                    'Title' => $title,
                    'Description' => trim($_POST['Description'] ?? ''),
                    'IntroTextExtra' => trim($_POST['IntroTextExtra'] ?? ''),
                    'HelpTitle' => trim($_POST['HelpTitle'] ?? ''),
                    'HelpText' => trim($_POST['HelpText'] ?? ''),
                    'HelpTextExtra' => trim($_POST['HelpTextExtra'] ?? ''),
                    'IsActive' => (int) ($_POST['IsActive'] ?? 1),
                    'ImagePath' => row_get($existing ?? [], 'ImagePath', ''),
                    'DetailImagePath' => row_get($existing ?? [], 'DetailImagePath', ''),
                ];
            }
        }
    }

    if ($action === 'delete') {
        $delId = (int) ($_POST['ServicesID'] ?? 0);
        $delItem = $delId ? get_service($delId) : null;
        if ($delItem) {
            delete_uploaded_image(row_get($delItem, 'ImagePath'));
            delete_uploaded_image(row_get($delItem, 'DetailImagePath'));
        }
        delete_service($delId);
        header('Location: services.php?deleted=1');
        exit;
    }
}

if (isset($_GET['ok'])) {
    $message = 'Hizmet kaydedildi.';
    $messageType = 'success';
}
if (isset($_GET['deleted'])) {
    $message = 'Hizmet silindi.';
    $messageType = 'success';
}

$services = get_services(false, null, true);
require __DIR__ . '/includes/header.php';
?>

<?php if ($message !== ''): ?>
    <div class="admin-alert <?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
        <?php echo e($message); ?>
    </div>
<?php endif; ?>

<div class="panel accordion-panel is-open" style="margin-bottom:18px;">
    <div class="panel-head accordion-toggle" role="button" tabindex="0" aria-expanded="true">
        <h2><?php echo $editItem ? 'Hizmet Güncelle' : 'Hizmet Ekle'; ?></h2>
        <div class="panel-head-right">
            <span class="accordion-arrow" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
        </div>
    </div>
    <div class="accordion-content">
        <p class="page-note">Görseller yüklenince otomatik boyutlanır. Lütfen <strong>yatay (manzara)</strong> fotoğraf yükleyin; dikey fotoğraflar kırpılır.</p>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="ServicesID" value="<?php echo (int) row_get($editItem ?? [], 'ServicesID', 0); ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label for="Title">Hizmet Başlığı</label>
                    <input type="text" id="Title" name="Title" required
                           value="<?php echo e(row_get($editItem ?? [], 'Title', '')); ?>"
                           placeholder="Örn: Mühendislik teknikleri ve uygulama">
                </div>
                <div class="form-group">
                    <label for="IsActive">Durum</label>
                    <select id="IsActive" name="IsActive">
                        <option value="1" <?php echo ((int) row_get($editItem ?? [], 'IsActive', 1) === 1) ? 'selected' : ''; ?>>Aktif</option>
                        <option value="0" <?php echo ((int) row_get($editItem ?? [], 'IsActive', 1) === 0) ? 'selected' : ''; ?>>Pasif</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="CardImage">Kart Görseli <?php echo $editItem ? '(değiştirmek için seçin)' : ''; ?></label>
                    <input type="file" id="CardImage" name="CardImage" accept="image/jpeg,image/png,image/webp,image/gif"
                           <?php echo $editItem ? '' : 'required'; ?>
                           data-preview="cardPreview">
                    <p class="upload-hint">
                        <span class="upload-hint-icon" aria-hidden="true"></span>
                        <span><strong>Yatay foto</strong> yükleyin. Dikey fotoğraflar kırpılır.</span>
                    </p>
                    <div class="upload-preview">
                        <?php $cardSrc = row_get($editItem ?? [], 'ImagePath', ''); ?>
                        <?php if ($cardSrc !== ''): ?>
                            <img id="cardPreview" src="../<?php echo e($cardSrc); ?>" alt="Kart önizleme">
                        <?php else: ?>
                            <img id="cardPreview" src="" alt="" hidden>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="form-group">
                    <label for="DetailImage">Detay Sayfası Görseli</label>
                    <input type="file" id="DetailImage" name="DetailImage" accept="image/jpeg,image/png,image/webp,image/gif"
                           data-preview="detailPreview">
                    <p class="upload-hint">
                        <span class="upload-hint-icon" aria-hidden="true"></span>
                        <span><strong>Yatay / geniş</strong> foto tercih edin. En iyi sonuç için manzara formatı.</span>
                    </p>
                    <div class="upload-preview">
                        <?php $detailSrc = row_get($editItem ?? [], 'DetailImagePath', '') ?: row_get($editItem ?? [], 'ImagePath', ''); ?>
                        <?php if ($detailSrc !== ''): ?>
                            <img id="detailPreview" src="../<?php echo e($detailSrc); ?>" alt="Detay önizleme">
                        <?php else: ?>
                            <img id="detailPreview" src="" alt="" hidden>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group full">
                    <label style="font-size:15px;color:var(--ink);">Hizmet Detay İçeriği</label>
                </div>
                <div class="form-group full">
                    <label for="Description">Giriş Metni 1</label>
                    <textarea id="Description" name="Description" rows="3"><?php echo e(row_get($editItem ?? [], 'Description', '')); ?></textarea>
                </div>
                <div class="form-group full">
                    <label for="IntroTextExtra">Giriş Metni 2</label>
                    <textarea id="IntroTextExtra" name="IntroTextExtra" rows="3"><?php echo e(row_get($editItem ?? [], 'IntroTextExtra', '')); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="HelpTitle">Yardım Başlığı</label>
                    <input type="text" id="HelpTitle" name="HelpTitle"
                           value="<?php echo e(row_get($editItem ?? [], 'HelpTitle', 'Size nasıl yardımcı olabiliriz?')); ?>">
                </div>
                <div class="form-group full">
                    <label for="HelpText">Yardım Metni 1</label>
                    <textarea id="HelpText" name="HelpText" rows="3"><?php echo e(row_get($editItem ?? [], 'HelpText', '')); ?></textarea>
                </div>
                <div class="form-group full">
                    <label for="HelpTextExtra">Yardım Metni 2</label>
                    <textarea id="HelpTextExtra" name="HelpTextExtra" rows="3"><?php echo e(row_get($editItem ?? [], 'HelpTextExtra', '')); ?></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-accent">Kaydet</button>
                <?php if ($editItem): ?>
                    <a class="btn btn-ghost" href="../services_details.php?id=<?php echo (int) row_get($editItem, 'ServicesID'); ?>" target="_blank">Detayı Önizle</a>
                    <a class="btn btn-ghost" href="services.php">Yeni Kayıt</a>
                <?php else: ?>
                    <button type="reset" class="btn btn-ghost">Temizle</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="panel accordion-panel is-open">
    <div class="panel-head accordion-toggle" role="button" tabindex="0" aria-expanded="true">
        <h2>Mevcut Hizmetler</h2>
        <div class="panel-head-right">
            <a class="btn btn-accent btn-sm" href="../services.php" target="_blank">Önizle</a>
            <span class="accordion-arrow" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
        </div>
    </div>
    <div class="accordion-content">
        <div class="panel-body">
            <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Görsel</th>
                        <th>Başlık</th>
                        <th>Durum</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                        <tr>
                            <td><?php echo (int) row_get($service, 'ServicesID'); ?></td>
                            <td>
                                <?php $thumb = row_get($service, 'ImagePath', ''); ?>
                                <?php if ($thumb !== ''): ?>
                                    <img src="../<?php echo e($thumb); ?>" alt="" class="thumb-sm">
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td><?php echo e(row_get($service, 'Title')); ?></td>
                            <td>
                                <span class="badge <?php echo ((int) row_get($service, 'IsActive') === 1) ? 'badge-ok' : 'badge-warn'; ?>">
                                    <?php echo ((int) row_get($service, 'IsActive') === 1) ? 'Aktif' : 'Pasif'; ?>
                                </span>
                            </td>
                            <td class="cell-actions">
                                <a class="btn btn-ghost btn-sm" href="services.php?edit=<?php echo (int) row_get($service, 'ServicesID'); ?>">Düzenle</a>
                                <a class="btn btn-ghost btn-sm" href="../services_details.php?id=<?php echo (int) row_get($service, 'ServicesID'); ?>" target="_blank">Detay</a>
                                <form method="post" onsubmit="return confirm('Silinsin mi?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="ServicesID" value="<?php echo (int) row_get($service, 'ServicesID'); ?>">
                                    <button type="submit" class="btn btn-ghost btn-sm">Sil</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
        var img = document.getElementById(input.getAttribute('data-preview'));
        if (!img || !input.files || !input.files[0]) return;
        img.src = URL.createObjectURL(input.files[0]);
        img.hidden = false;
    });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
