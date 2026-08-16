<?php
$activeMenu = 'projects';
$pageTitle = 'Projelerimiz';
$pageHeading = 'Projelerimiz';
$pageSubtitle = 'Ana sayfadaki proje galerisini ve detay sayfalarını buradan yönetin.';

require_once dirname(__DIR__) . '/includes/data.php';
require_once dirname(__DIR__) . '/includes/upload.php';

$message = '';
$messageType = '';
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editItem = $editId ? get_project($editId) : null;
$categories = get_project_categories(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save';

    if ($action === 'save') {
        $id = (int) ($_POST['ProjectsID'] ?? 0);
        $title = trim($_POST['Title'] ?? '');
        $existing = $id > 0 ? get_project($id) : null;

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
                        'assets/img/uploads/projects/cards',
                        370,
                        394,
                        'card'
                    );
                    if ($newCard !== '') {
                        delete_uploaded_image($imagePath);
                        $imagePath = $newCard;
                    }
                }

                if (!empty($_FILES['DetailImage']['name'])) {
                    $newDetail = upload_and_resize_image(
                        $_FILES['DetailImage'],
                        'assets/img/uploads/projects/details',
                        1170,
                        540,
                        'detail'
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
                    : ((int) db()->query('SELECT COALESCE(MAX(SortOrder), 0) FROM Projects')->fetchColumn() + 1);

                save_project([
                    'ProjectCategoriesID' => (int) ($_POST['ProjectCategoriesID'] ?? 0),
                    'Title' => $title,
                    'Subtitle' => trim($_POST['Subtitle'] ?? ''),
                    'ImagePath' => $imagePath,
                    'DetailImagePath' => $detailImagePath !== '' ? $detailImagePath : $imagePath,
                    'DetailLink' => '',
                    'IntroText' => trim($_POST['IntroText'] ?? ''),
                    'IntroTextExtra' => trim($_POST['IntroTextExtra'] ?? ''),
                    'GoalTitle' => trim($_POST['GoalTitle'] ?? 'Ana hedefimiz'),
                    'GoalText' => trim($_POST['GoalText'] ?? ''),
                    'ChallengesTitle' => trim($_POST['ChallengesTitle'] ?? 'Zorluklarımıza bir göz atın'),
                    'ChallengesText' => trim($_POST['ChallengesText'] ?? ''),
                    'SortOrder' => $sortOrder,
                    'IsActive' => (int) ($_POST['IsActive'] ?? 1) === 1 ? 1 : 0,
                ], $id > 0 ? $id : null);

                header('Location: projects.php?ok=1');
                exit;
            } catch (Throwable $e) {
                log_error_event(
                    $e->getMessage(),
                    $e->getFile(),
                    $e->getLine(),
                    ['class' => get_class($e), 'ProjectsID' => $id],
                    'error',
                    (string) $e->getCode(),
                    'exception'
                );
                $message = $e->getMessage();
                $messageType = 'error';
                $editItem = [
                    'ProjectsID' => $id,
                    'Title' => $title,
                    'Subtitle' => trim($_POST['Subtitle'] ?? ''),
                    'ProjectCategoriesID' => (int) ($_POST['ProjectCategoriesID'] ?? 0),
                    'IntroText' => trim($_POST['IntroText'] ?? ''),
                    'IntroTextExtra' => trim($_POST['IntroTextExtra'] ?? ''),
                    'GoalTitle' => trim($_POST['GoalTitle'] ?? ''),
                    'GoalText' => trim($_POST['GoalText'] ?? ''),
                    'ChallengesTitle' => trim($_POST['ChallengesTitle'] ?? ''),
                    'ChallengesText' => trim($_POST['ChallengesText'] ?? ''),
                    'IsActive' => (int) ($_POST['IsActive'] ?? 1) === 1 ? 1 : 0,
                    'ImagePath' => row_get($existing ?? [], 'ImagePath', ''),
                    'DetailImagePath' => row_get($existing ?? [], 'DetailImagePath', ''),
                ];
            }
        }
    }

    if ($action === 'delete') {
        $delId = (int) ($_POST['ProjectsID'] ?? 0);
        $delItem = $delId ? get_project($delId) : null;
        if ($delItem) {
            delete_uploaded_image(row_get($delItem, 'ImagePath'));
            delete_uploaded_image(row_get($delItem, 'DetailImagePath'));
        }
        delete_project($delId);
        header('Location: projects.php?deleted=1');
        exit;
    }
}

if (isset($_GET['ok'])) {
    $message = 'Proje kaydedildi.';
    $messageType = 'success';
}
if (isset($_GET['deleted'])) {
    $message = 'Proje silindi.';
    $messageType = 'success';
}

$projects = get_projects(false, null, null, true);
require __DIR__ . '/includes/header.php';
?>

<?php if ($message !== ''): ?>
    <div class="admin-alert <?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
        <?php echo e($message); ?>
    </div>
<?php endif; ?>

<div class="panel accordion-panel is-open" style="margin-bottom:18px;">
    <div class="panel-head accordion-toggle" role="button" tabindex="0" aria-expanded="true">
        <h2><?php echo $editItem ? 'Proje Güncelle' : 'Proje Ekle'; ?></h2>
        <div class="panel-head-right">
            <span class="accordion-arrow" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
        </div>
    </div>
    <div class="accordion-content">
        <p class="page-note">Görseller yüklenince siteye uygun boyuta otomatik kırpılır. Lütfen <strong>yatay (manzara)</strong> fotoğraf yükleyin; dikey fotoğraflar kırpılır.</p>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="ProjectsID" value="<?php echo (int) row_get($editItem ?? [], 'ProjectsID', 0); ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label for="Title">Proje Başlığı</label>
                    <input type="text" id="Title" name="Title" required
                           value="<?php echo e(row_get($editItem ?? [], 'Title', '')); ?>"
                           placeholder="Floride Kimya">
                </div>
                <div class="form-group">
                    <label for="ProjectCategoriesID">Kategori</label>
                    <select id="ProjectCategoriesID" name="ProjectCategoriesID">
                        <option value="0">Seçiniz</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo (int) row_get($cat, 'ProjectCategoriesID'); ?>"
                                <?php echo ((int) row_get($editItem ?? [], 'ProjectCategoriesID') === (int) row_get($cat, 'ProjectCategoriesID')) ? 'selected' : ''; ?>>
                                <?php echo e(row_get($cat, 'Name')); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="Subtitle">Alt Başlık</label>
                    <input type="text" id="Subtitle" name="Subtitle"
                           value="<?php echo e(row_get($editItem ?? [], 'Subtitle', '')); ?>">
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
                        <?php
                        $cardSrc = row_get($editItem ?? [], 'ImagePath', '');
                        if ($cardSrc !== ''):
                        ?>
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
                        <?php
                        $detailSrc = row_get($editItem ?? [], 'DetailImagePath', '') ?: row_get($editItem ?? [], 'ImagePath', '');
                        if ($detailSrc !== ''):
                        ?>
                            <img id="detailPreview" src="../<?php echo e($detailSrc); ?>" alt="Detay önizleme">
                        <?php else: ?>
                            <img id="detailPreview" src="" alt="" hidden>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group full">
                    <label style="font-size:15px;color:var(--ink);">Proje Detay İçeriği</label>
                </div>
                <div class="form-group full">
                    <label for="IntroText">Giriş Metni 1</label>
                    <textarea id="IntroText" name="IntroText" rows="3"><?php echo e(row_get($editItem ?? [], 'IntroText', '')); ?></textarea>
                </div>
                <div class="form-group full">
                    <label for="IntroTextExtra">Giriş Metni 2</label>
                    <textarea id="IntroTextExtra" name="IntroTextExtra" rows="3"><?php echo e(row_get($editItem ?? [], 'IntroTextExtra', '')); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="GoalTitle">Hedef Başlığı</label>
                    <input type="text" id="GoalTitle" name="GoalTitle"
                           value="<?php echo e(row_get($editItem ?? [], 'GoalTitle', 'Ana hedefimiz')); ?>">
                </div>
                <div class="form-group full">
                    <label for="GoalText">Hedef Açıklaması</label>
                    <textarea id="GoalText" name="GoalText" rows="3"><?php echo e(row_get($editItem ?? [], 'GoalText', '')); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="ChallengesTitle">Zorluklar Başlığı</label>
                    <input type="text" id="ChallengesTitle" name="ChallengesTitle"
                           value="<?php echo e(row_get($editItem ?? [], 'ChallengesTitle', 'Zorluklarımıza bir göz atın')); ?>">
                </div>
                <div class="form-group full">
                    <label for="ChallengesText">Zorluklar Açıklaması</label>
                    <textarea id="ChallengesText" name="ChallengesText" rows="3"><?php echo e(row_get($editItem ?? [], 'ChallengesText', '')); ?></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-accent">Kaydet</button>
                <?php if ($editItem): ?>
                    <a class="btn btn-ghost" href="../project_details.php?id=<?php echo (int) row_get($editItem, 'ProjectsID'); ?>" target="_blank">Detayı Önizle</a>
                    <a class="btn btn-ghost" href="projects.php">Yeni Kayıt</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="panel accordion-panel is-open">
    <div class="panel-head accordion-toggle" role="button" tabindex="0" aria-expanded="true">
        <h2>Mevcut Projeler</h2>
        <div class="panel-head-right">
            <a class="btn btn-accent btn-sm" href="../project.php" target="_blank">Önizle</a>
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
                        <th>Kategori</th>
                        <th>Durum</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td><?php echo (int) row_get($project, 'ProjectsID'); ?></td>
                            <td>
                                <?php $thumb = row_get($project, 'ImagePath', ''); ?>
                                <?php if ($thumb !== ''): ?>
                                    <img src="../<?php echo e($thumb); ?>" alt="" class="thumb-sm">
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td><?php echo e(row_get($project, 'Title')); ?></td>
                            <td><?php echo e(row_get($project, 'CategoryName', '-')); ?></td>
                            <td><?php echo ((int) row_get($project, 'IsActive') === 1) ? 'Aktif' : 'Pasif'; ?></td>
                            <td class="cell-actions">
                                <a class="btn btn-ghost btn-sm" href="projects.php?edit=<?php echo (int) row_get($project, 'ProjectsID'); ?>">Düzenle</a>
                                <a class="btn btn-ghost btn-sm" href="../project_details.php?id=<?php echo (int) row_get($project, 'ProjectsID'); ?>" target="_blank">Detay</a>
                                <form method="post" onsubmit="return confirm('Silinsin mi?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="ProjectsID" value="<?php echo (int) row_get($project, 'ProjectsID'); ?>">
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
        var url = URL.createObjectURL(input.files[0]);
        img.src = url;
        img.hidden = false;
    });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
