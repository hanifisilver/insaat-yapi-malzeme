<?php
$activeMenu = 'users';
$pageTitle = 'Kullanıcılar';
$pageHeading = 'Kullanıcılar';
$pageSubtitle = 'Yönetim paneline giriş yapacak kullanıcıları buradan yönetin.';

require_once dirname(__DIR__) . '/includes/data.php';
require_once __DIR__ . '/includes/auth.php';

$message = '';
$messageType = '';
$editItem = null;

if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $found = $editId > 0 ? get_user($editId) : null;
    if ($found) {
        $editItem = admin_map_user($found);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';

    if ($action === 'add' || $action === 'update') {
        $id = (int) ($_POST['id'] ?? 0);
        $payload = [
            'Username' => trim($_POST['username'] ?? ''),
            'Name' => trim($_POST['name'] ?? ''),
            'Email' => trim($_POST['email'] ?? ''),
            'Phone' => admin_normalize_phone($_POST['phone'] ?? ''),
            'Password' => (string) ($_POST['password'] ?? ''),
            'Role' => trim($_POST['role'] ?? 'Editör'),
        ];

        try {
            if ($action === 'update') {
                if ($id <= 0) {
                    throw new RuntimeException('Geçersiz kullanıcı.');
                }
                update_user($id, $payload);
                $message = 'Kullanıcı güncellendi.';
                $messageType = 'success';
                header('Location: users.php?ok=1');
                exit;
            }

            create_user($payload);
            $message = 'Kullanıcı başarıyla eklendi.';
            $messageType = 'success';
        } catch (Throwable $e) {
            log_error_event(
                $e->getMessage(),
                $e->getFile(),
                $e->getLine(),
                ['class' => get_class($e), 'action' => $action, 'UsersID' => $id],
                'error',
                (string) $e->getCode(),
                'exception'
            );
            $message = $e->getMessage();
            $messageType = 'error';
            if ($action === 'update' && $id > 0) {
                $found = get_user($id);
                $editItem = $found ? admin_map_user($found) : [
                    'id' => $id,
                    'username' => $payload['Username'],
                    'name' => $payload['Name'],
                    'email' => $payload['Email'],
                    'phone' => $payload['Phone'],
                    'role' => $payload['Role'],
                ];
                $editItem['username'] = $payload['Username'];
                $editItem['name'] = $payload['Name'];
                $editItem['email'] = $payload['Email'];
                $editItem['phone'] = $payload['Phone'];
                $editItem['role'] = $payload['Role'];
            }
        }
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        try {
            delete_user($id);
            $message = 'Kullanıcı silindi.';
            $messageType = 'success';
        } catch (Throwable $e) {
            log_error_event(
                $e->getMessage(),
                $e->getFile(),
                $e->getLine(),
                ['class' => get_class($e), 'UsersID' => $id],
                'error',
                (string) $e->getCode(),
                'exception'
            );
            $message = $e->getMessage();
            $messageType = 'error';
        }
    }
}

if (isset($_GET['ok'])) {
    $message = 'Kullanıcı güncellendi.';
    $messageType = 'success';
}

$users = admin_load_users();
$isEdit = is_array($editItem);
require __DIR__ . '/includes/header.php';
?>

<?php if ($message !== ''): ?>
    <div class="admin-alert <?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
        <?php echo e($message); ?>
    </div>
<?php endif; ?>

<div class="panel accordion-panel is-open" style="margin-bottom:18px;">
    <div class="panel-head accordion-toggle" role="button" tabindex="0" aria-expanded="true">
        <h2><?php echo $isEdit ? 'Kullanıcı Düzenle' : 'Kullanıcı Ekle'; ?></h2>
        <div class="panel-head-right">
            <span class="accordion-arrow" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
        </div>
    </div>
    <div class="accordion-content">
        <p class="page-note">
            Giriş: <strong>admin</strong> kullanıcı adı ile; diğer kullanıcılar e-posta veya telefon + şifre ile.
            E-posta ve telefon zorunludur.
            <?php if ($isEdit): ?>Şifreyi değiştirmek istemiyorsanız şifre alanını boş bırakın.<?php endif; ?>
        </p>
        <form action="" method="post">
            <input type="hidden" name="action" value="<?php echo $isEdit ? 'update' : 'add'; ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?php echo (int) $editItem['id']; ?>">
            <?php endif; ?>
            <div class="form-grid">
                <div class="form-group">
                    <label for="username">Kullanıcı Adı</label>
                    <input type="text" id="username" name="username" value="<?php echo e($editItem['username'] ?? ''); ?>" placeholder="örn: admin" required>
                </div>
                <div class="form-group">
                    <label for="name">Ad Soyad</label>
                    <input type="text" id="name" name="name" value="<?php echo e($editItem['name'] ?? ''); ?>" placeholder="Örn: Mehmet Yılmaz" required>
                </div>
                <div class="form-group">
                    <label for="email">E-posta</label>
                    <input type="email" id="email" name="email" value="<?php echo e($editItem['email'] ?? ''); ?>" placeholder="ornek@mail.com" required>
                </div>
                <div class="form-group">
                    <label for="phone">Telefon</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo e($editItem['phone'] ?? ''); ?>" placeholder="05XX XXX XX XX" required>
                </div>
                <div class="form-group">
                    <label for="password">Şifre<?php echo $isEdit ? ' (opsiyonel)' : ''; ?></label>
                    <input type="password" id="password" name="password" placeholder="<?php echo $isEdit ? 'Boş bırakırsanız değişmez' : 'Şifre'; ?>" <?php echo $isEdit ? '' : 'required'; ?> autocomplete="new-password">
                </div>
                <div class="form-group">
                    <label for="role">Rol</label>
                    <select id="role" name="role">
                        <?php
                        $roleVal = $editItem['role'] ?? 'Editör';
                        ?>
                        <option value="Yönetici" <?php echo $roleVal === 'Yönetici' ? 'selected' : ''; ?>>Yönetici</option>
                        <option value="Editör" <?php echo $roleVal === 'Editör' ? 'selected' : ''; ?>>Editör</option>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-accent"><?php echo $isEdit ? 'Güncelle' : 'Ekle'; ?></button>
                <?php if ($isEdit): ?>
                    <a class="btn btn-ghost" href="users.php">İptal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="panel accordion-panel is-open">
    <div class="panel-head accordion-toggle" role="button" tabindex="0" aria-expanded="true">
        <h2>Kayıtlı Kullanıcılar</h2>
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
                        <th>Kullanıcı Adı</th>
                        <th>Ad</th>
                        <th>E-posta</th>
                        <th>Telefon</th>
                        <th>Rol</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo (int) $user['id']; ?></td>
                            <td><?php echo e($user['username']); ?></td>
                            <td><?php echo e($user['name']); ?></td>
                            <td><?php echo e($user['email']); ?></td>
                            <td><?php echo e($user['phone'] !== '' ? $user['phone'] : '—'); ?></td>
                            <td><?php echo e($user['role']); ?></td>
                            <td>
                                <div class="cell-actions">
                                    <a class="btn btn-ghost btn-sm" href="users.php?edit=<?php echo (int) $user['id']; ?>">Düzenle</a>
                                    <form method="post" onsubmit="return confirm('Silinsin mi?');" style="margin:0;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo (int) $user['id']; ?>">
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
