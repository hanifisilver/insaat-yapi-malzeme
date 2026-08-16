<?php
$activeMenu = 'logs';
$pageTitle = 'Loglar';
$pageHeading = 'Loglar';
$pageSubtitle = 'Sistem aktiviteleri ve hata kayıtları.';

require_once dirname(__DIR__) . '/includes/data.php';

$type = $_GET['type'] ?? 'all';
$search = trim($_GET['q'] ?? '');
$batchSize = 100;
$limit = max($batchSize, (int) ($_GET['limit'] ?? $batchSize));
// Güvenlik: aşırı yüklemeyi sınırla
$limit = min($limit, 5000);

$total = count_logs($type, $search !== '' ? $search : null);
$logs = get_logs($type, $limit, 0, $search !== '' ? $search : null);
$shown = count($logs);
$hasMore = $shown < $total;
$nextLimit = $limit + $batchSize;

$queryBase = 'type=' . urlencode($type) . '&q=' . urlencode($search);

require __DIR__ . '/includes/header.php';

$levelClass = static function (string $level): string {
    $level = strtolower($level);
    if (in_array($level, ['error', 'critical', 'warning'], true)) {
        return 'badge-warn';
    }
    return 'badge-ok';
};
?>

<div class="panel" style="margin-bottom:18px;">
    <div class="panel-head">
        <h2>Filtre</h2>
    </div>
    <form method="get" class="form-grid" style="padding:0 20px 20px;">
        <input type="hidden" name="limit" value="<?php echo (int) $batchSize; ?>">
        <div class="form-group">
            <label for="type">Tür</label>
            <select id="type" name="type">
                <option value="all" <?php echo $type === 'all' ? 'selected' : ''; ?>>Tümü</option>
                <option value="activity" <?php echo $type === 'activity' ? 'selected' : ''; ?>>Aktivite</option>
                <option value="error" <?php echo $type === 'error' ? 'selected' : ''; ?>>Hata</option>
            </select>
        </div>
        <div class="form-group">
            <label for="q">Ara</label>
            <input type="text" id="q" name="q" value="<?php echo e($search); ?>" placeholder="Mesaj, kullanıcı, işlem...">
        </div>
        <div class="form-group" style="align-self:end;">
            <button type="submit" class="btn btn-accent">Filtrele</button>
            <a class="btn btn-ghost" href="logs.php">Temizle</a>
        </div>
    </form>
</div>

<div class="panel accordion-panel is-open">
    <div class="panel-head accordion-toggle" role="button" tabindex="0" aria-expanded="true">
        <h2>Kayıtlar (gösterilen <?php echo (int) $shown; ?> / <?php echo (int) $total; ?>)</h2>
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
                        <th>Zaman</th>
                        <th>Tür</th>
                        <th>Seviye</th>
                        <th>İşlem</th>
                        <th>Modül</th>
                        <th>Mesaj</th>
                        <th>Kullanıcı</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$logs): ?>
                        <tr>
                            <td colspan="9">Henüz log kaydı yok.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($logs as $log): ?>
                        <?php
                        $created = row_get($log, 'CreatedAt', '');
                        $userName = row_get($log, 'UserName', '');
                        $userPhone = row_get($log, 'UserPhone', '');
                        $usersId = row_get($log, 'UsersID');
                        $context = row_get($log, 'ContextJson', '');
                        ?>
                        <tr>
                            <td><?php echo (int) row_get($log, 'LoggerID'); ?></td>
                            <td style="white-space:nowrap;"><?php echo e($created); ?></td>
                            <td><?php echo e(row_get($log, 'LogType')); ?></td>
                            <td>
                                <span class="badge <?php echo e($levelClass((string) row_get($log, 'Level', 'info'))); ?>">
                                    <?php echo e(row_get($log, 'Level')); ?>
                                </span>
                            </td>
                            <td><?php echo e(row_get($log, 'Action', '-')); ?></td>
                            <td><?php echo e(row_get($log, 'Module', '-')); ?></td>
                            <td style="max-width:360px;">
                                <?php echo e(row_get($log, 'Message')); ?>
                                <?php if ($context): ?>
                                    <details style="margin-top:6px;">
                                        <summary style="cursor:pointer;color:var(--muted);font-size:12px;">Detay</summary>
                                        <pre style="white-space:pre-wrap;font-size:11px;margin:6px 0 0;"><?php echo e($context); ?></pre>
                                    </details>
                                <?php endif; ?>
                            </td>
                            <td style="font-size:12px;">
                                <?php if ($userName || $userPhone || $usersId): ?>
                                    <?php echo e($userName ?: '-'); ?><br>
                                    <?php echo e($userPhone ?: ''); ?>
                                    <?php if ($usersId): ?>
                                        <br>ID: <?php echo (int) $usersId; ?>
                                    <?php endif; ?>
                                <?php else: ?>
                                    Sistem / Misafir
                                <?php endif; ?>
                            </td>
                            <td><?php echo e(row_get($log, 'IpAddress', '-')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
        <?php if ($hasMore): ?>
            <div style="display:flex;justify-content:center;padding:0 20px 20px;">
                <a class="btn btn-accent" href="logs.php?<?php echo e($queryBase); ?>&limit=<?php echo (int) $nextLimit; ?>">
                    Daha fazla (+<?php echo (int) $batchSize; ?>)
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
