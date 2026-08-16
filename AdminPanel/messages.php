<?php
$activeMenu = 'messages';
$pageTitle = 'Mesajlar';
$pageHeading = 'Mesajlar';
$pageSubtitle = 'İletişim formundan gelen mesajları buradan görüntüleyin.';

require_once dirname(__DIR__) . '/includes/data.php';

$message = '';
$messageType = '';
$viewId = (int) ($_GET['view'] ?? 0);
$statusFilter = $_GET['status'] ?? 'all';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if ($action === 'delete' && $id > 0) {
            delete_contact_message($id);
            header('Location: messages.php?ok=deleted');
            exit;
        }
        if ($action === 'mark_read' && $id > 0) {
            update_contact_message_status($id, 'Okundu');
            header('Location: messages.php?view=' . $id . '&ok=read');
            exit;
        }
        if ($action === 'mark_new' && $id > 0) {
            update_contact_message_status($id, 'Yeni');
            header('Location: messages.php?view=' . $id . '&ok=new');
            exit;
        }
    } catch (Throwable $e) {
        log_error_event(
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            ['class' => get_class($e), 'ContactMessagesID' => $id],
            'error',
            (string) $e->getCode(),
            'exception'
        );
        $message = $e->getMessage();
        $messageType = 'error';
    }
}

if (isset($_GET['ok'])) {
    $map = [
        'deleted' => 'Mesaj silindi.',
        'read' => 'Mesaj okundu olarak işaretlendi.',
        'new' => 'Mesaj yeni olarak işaretlendi.',
    ];
    $message = $map[$_GET['ok']] ?? 'İşlem tamamlandı.';
    $messageType = 'success';
}

$viewItem = $viewId > 0 ? get_contact_message($viewId) : null;
// "Yeni İşaretle" sonrası otomatik okundu yapma (aksi halde hemen geri Okundu olur)
$skipAutoRead = isset($_GET['ok']) && $_GET['ok'] === 'new';
if (
    $viewItem
    && row_get($viewItem, 'Status') === 'Yeni'
    && $_SERVER['REQUEST_METHOD'] !== 'POST'
    && !$skipAutoRead
) {
    update_contact_message_status($viewId, 'Okundu');
    $viewItem = get_contact_message($viewId);
}

$messages = get_contact_messages($statusFilter === 'all' ? null : $statusFilter);
$newCount = count_contact_messages('Yeni');
$totalCount = count_contact_messages();

require __DIR__ . '/includes/header.php';
?>

<?php if ($message !== ''): ?>
    <div class="admin-alert <?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
        <?php echo e($message); ?>
    </div>
<?php endif; ?>

<div class="panel" style="margin-bottom:18px;">
    <div class="panel-head">
        <h2>Filtre</h2>
        <div class="panel-head-right">
            <span class="badge <?php echo $newCount > 0 ? 'badge-warn' : 'badge-ok'; ?>">
                Yeni: <?php echo (int) $newCount; ?> / Toplam: <?php echo (int) $totalCount; ?>
            </span>
        </div>
    </div>
    <form method="get" class="form-grid" style="padding:0 20px 20px;">
        <?php if ($viewId > 0): ?>
            <input type="hidden" name="view" value="<?php echo (int) $viewId; ?>">
        <?php endif; ?>
        <div class="form-group">
            <label for="status">Durum</label>
            <select id="status" name="status">
                <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>Tümü</option>
                <option value="Yeni" <?php echo $statusFilter === 'Yeni' ? 'selected' : ''; ?>>Yeni</option>
                <option value="Okundu" <?php echo $statusFilter === 'Okundu' ? 'selected' : ''; ?>>Okundu</option>
            </select>
        </div>
        <div class="form-group" style="align-self:end;">
            <button type="submit" class="btn btn-accent">Filtrele</button>
            <a class="btn btn-ghost" href="messages.php">Temizle</a>
        </div>
    </form>
</div>

<?php if ($viewItem): ?>
    <div class="panel accordion-panel is-open" style="margin-bottom:18px;">
        <div class="panel-head accordion-toggle" role="button" tabindex="0" aria-expanded="true">
            <h2>Mesaj Detayı #<?php echo (int) row_get($viewItem, 'ContactMessagesID'); ?></h2>
            <div class="panel-head-right">
                <span class="accordion-arrow" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
            </div>
        </div>
        <div class="accordion-content">
            <div class="panel-body">
                <div class="table-wrap">
<table class="admin-kv-table">\n                    <tbody>
                        <tr>
                            <th style="width:160px;">Tarih</th>
                            <td><?php echo e(row_get($viewItem, 'CreatedAt', '')); ?></td>
                        </tr>
                        <tr>
                            <th>Durum</th>
                            <td>
                                <?php $st = (string) row_get($viewItem, 'Status', ''); ?>
                                <span class="badge <?php echo $st === 'Yeni' ? 'badge-warn' : 'badge-ok'; ?>">
                                    <?php echo e($st); ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Ad Soyad</th>
                            <td><?php echo e(row_get($viewItem, 'Name', '')); ?></td>
                        </tr>
                        <tr>
                            <th>E-posta</th>
                            <td>
                                <a href="mailto:<?php echo e(row_get($viewItem, 'Email', '')); ?>">
                                    <?php echo e(row_get($viewItem, 'Email', '')); ?>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>Telefon</th>
                            <td>
                                <?php $p = (string) row_get($viewItem, 'Phone', ''); ?>
                                <?php if ($p !== ''): ?>
                                    <a href="tel:<?php echo e($p); ?>"><?php echo e($p); ?></a>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Konu</th>
                            <td><?php echo e(row_get($viewItem, 'Subject', '') ?: '—'); ?></td>
                        </tr>
                        <tr>
                            <th>Mesaj</th>
                            <td style="white-space:pre-wrap;"><?php echo e(row_get($viewItem, 'Message', '')); ?></td>
                        </tr>
                    </tbody>
                </table>
                </div>
                <div class="form-actions" style="margin-top:16px;display:flex;gap:8px;flex-wrap:wrap;">
                    <a class="btn btn-ghost" href="messages.php?status=<?php echo e(urlencode($statusFilter)); ?>">Listeye Dön</a>
                    <?php if (row_get($viewItem, 'Status') === 'Okundu'): ?>
                        <form method="post" style="margin:0;">
                            <input type="hidden" name="action" value="mark_new">
                            <input type="hidden" name="id" value="<?php echo (int) row_get($viewItem, 'ContactMessagesID'); ?>">
                            <button type="submit" class="btn btn-ghost">Yeni İşaretle</button>
                        </form>
                    <?php else: ?>
                        <form method="post" style="margin:0;">
                            <input type="hidden" name="action" value="mark_read">
                            <input type="hidden" name="id" value="<?php echo (int) row_get($viewItem, 'ContactMessagesID'); ?>">
                            <button type="submit" class="btn btn-ghost">Okundu İşaretle</button>
                        </form>
                    <?php endif; ?>
                    <form method="post" style="margin:0;" onsubmit="return confirm('Bu mesaj silinsin mi?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo (int) row_get($viewItem, 'ContactMessagesID'); ?>">
                        <button type="submit" class="btn btn-ghost">Sil</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="panel accordion-panel is-open">
    <div class="panel-head accordion-toggle" role="button" tabindex="0" aria-expanded="true">
        <h2>Gelen Mesajlar</h2>
        <div class="panel-head-right">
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
                        <th>Tarih</th>
                        <th>Ad Soyad</th>
                        <th>Telefon</th>
                        <th>E-posta</th>
                        <th>Konu</th>
                        <th>Durum</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$messages): ?>
                        <tr>
                            <td colspan="8">Henüz mesaj yok.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($messages as $row): ?>
                        <?php
                        $id = (int) row_get($row, 'ContactMessagesID');
                        $st = (string) row_get($row, 'Status', '');
                        ?>
                        <tr>
                            <td><?php echo $id; ?></td>
                            <td style="white-space:nowrap;"><?php echo e(row_get($row, 'CreatedAt', '')); ?></td>
                            <td><?php echo e(row_get($row, 'Name', '')); ?></td>
                            <td><?php echo e(row_get($row, 'Phone', '') ?: '—'); ?></td>
                            <td><?php echo e(row_get($row, 'Email', '')); ?></td>
                            <td><?php echo e(row_get($row, 'Subject', '') ?: '—'); ?></td>
                            <td>
                                <span class="badge <?php echo $st === 'Yeni' ? 'badge-warn' : 'badge-ok'; ?>">
                                    <?php echo e($st); ?>
                                </span>
                            </td>
                            <td>
                                <div class="cell-actions">
                                    <a class="btn btn-ghost btn-sm" href="messages.php?view=<?php echo $id; ?>&status=<?php echo e(urlencode($statusFilter)); ?>">Görüntüle</a>
                                    <form method="post" style="margin:0;" onsubmit="return confirm('Bu mesaj silinsin mi?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                        <button type="submit" class="btn btn-ghost btn-sm">Sil</button>
                                    </form>
                                </div>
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
