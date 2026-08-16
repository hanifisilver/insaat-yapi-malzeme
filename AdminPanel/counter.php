<?php
$activeMenu = 'counter';
$pageTitle = 'Sayaç';
$pageHeading = 'Sayaç';
$pageSubtitle = 'Ana sayfadaki sayısal göstergeleri buradan yönetin.';

require_once dirname(__DIR__) . '/includes/data.php';

$message = '';
$messageType = '';
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editItem = $editId ? get_counter($editId) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save';

    if ($action === 'save') {
        $id = (int) ($_POST['CountersID'] ?? 0);
        $value = trim($_POST['ValueText'] ?? '');
        if ($value === '') {
            $message = 'Değer zorunludur.';
            $messageType = 'error';
        } else {
            save_counter([
                'ValueText' => $value,
                'LabelTop' => trim($_POST['LabelTop'] ?? ''),
                'LabelBottom' => trim($_POST['LabelBottom'] ?? ''),
                'SortOrder' => (int) ($_POST['SortOrder'] ?? 0),
                'IsActive' => (int) ($_POST['IsActive'] ?? 1) === 1 ? 1 : 0,
            ], $id > 0 ? $id : null);
            header('Location: counter.php?ok=1');
            exit;
        }
    }

    if ($action === 'delete') {
        delete_counter((int) ($_POST['CountersID'] ?? 0));
        header('Location: counter.php?deleted=1');
        exit;
    }
}

if (isset($_GET['ok'])) {
    $message = 'Sayaç kaydedildi.';
    $messageType = 'success';
}
if (isset($_GET['deleted'])) {
    $message = 'Sayaç silindi.';
    $messageType = 'success';
}

$counters = get_counters(false);
require __DIR__ . '/includes/header.php';
?>

<?php if ($message !== ''): ?>
    <div class="admin-alert <?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
        <?php echo e($message); ?>
    </div>
<?php endif; ?>

<div class="panel accordion-panel is-open" style="margin-bottom:18px;">
    <div class="panel-head accordion-toggle" role="button" tabindex="0" aria-expanded="true">
        <h2><?php echo $editItem ? 'Sayaç Güncelle' : 'Sayaç Ekle'; ?></h2>
        <div class="panel-head-right">
            <span class="accordion-arrow" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
        </div>
    </div>
    <div class="accordion-content">
        <form action="" method="post">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="CountersID" value="<?php echo (int) row_get($editItem ?? [], 'CountersID', 0); ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label for="ValueText">Sayısal Değer</label>
                    <input type="text" id="ValueText" name="ValueText" required
                           value="<?php echo e(row_get($editItem ?? [], 'ValueText', '')); ?>" placeholder="34">
                </div>
                <div class="form-group">
                    <label for="SortOrder">Sıra</label>
                    <input type="number" id="SortOrder" name="SortOrder"
                           value="<?php echo e(row_get($editItem ?? [], 'SortOrder', 0)); ?>">
                </div>
                <div class="form-group">
                    <label for="LabelTop">Üst Metin</label>
                    <input type="text" id="LabelTop" name="LabelTop"
                           value="<?php echo e(row_get($editItem ?? [], 'LabelTop', '')); ?>" placeholder="Makine">
                </div>
                <div class="form-group">
                    <label for="LabelBottom">Alt Metin</label>
                    <input type="text" id="LabelBottom" name="LabelBottom"
                           value="<?php echo e(row_get($editItem ?? [], 'LabelBottom', '')); ?>" placeholder="Ekipman">
                </div>
                <div class="form-group">
                    <label for="IsActive">Durum</label>
                    <select id="IsActive" name="IsActive">
                        <option value="1" <?php echo ((int) row_get($editItem ?? [], 'IsActive', 1) === 1) ? 'selected' : ''; ?>>Aktif</option>
                        <option value="0" <?php echo ((int) row_get($editItem ?? [], 'IsActive', 1) === 0) ? 'selected' : ''; ?>>Pasif</option>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-accent">Kaydet</button>
                <?php if ($editItem): ?>
                    <a class="btn btn-ghost" href="counter.php">Yeni Kayıt</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="panel accordion-panel is-open">
    <div class="panel-head accordion-toggle" role="button" tabindex="0" aria-expanded="true">
        <h2>Mevcut Sayaçlar</h2>
        <div class="panel-head-right">
            <a class="btn btn-accent btn-sm" href="../index.php" target="_blank">Önizle</a>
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
                        <th>Değer</th>
                        <th>Üst</th>
                        <th>Alt</th>
                        <th>Durum</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($counters as $counter): ?>
                        <tr>
                            <td><?php echo (int) row_get($counter, 'CountersID'); ?></td>
                            <td><?php echo e(row_get($counter, 'ValueText')); ?></td>
                            <td><?php echo e(row_get($counter, 'LabelTop')); ?></td>
                            <td><?php echo e(row_get($counter, 'LabelBottom')); ?></td>
                            <td><?php echo ((int) row_get($counter, 'IsActive') === 1) ? 'Aktif' : 'Pasif'; ?></td>
                            <td class="cell-actions">
                                <a class="btn btn-ghost btn-sm" href="counter.php?edit=<?php echo (int) row_get($counter, 'CountersID'); ?>">Düzenle</a>
                                <form method="post" onsubmit="return confirm('Silinsin mi?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="CountersID" value="<?php echo (int) row_get($counter, 'CountersID'); ?>">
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

<?php require __DIR__ . '/includes/footer.php'; ?>
