<?php
require __DIR__ . '/includes/auth.php';

if (admin_is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
$loginValue = '';
$rememberChecked = !empty($_COOKIE['admin_remember']) && $_COOKIE['admin_remember'] === '1';

if (isset($_GET['timeout']) || !empty($_SESSION['admin_timeout'])) {
    $error = 'Oturumunuz 20 dakika hareketsizlik nedeniyle sonlandı. Lütfen tekrar giriş yapın.';
    unset($_SESSION['admin_timeout']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginValue = trim($_POST['login'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $rememberChecked = !empty($_POST['remember']);

    if ($loginValue === '' || $password === '') {
        $error = 'Giriş bilgisi ve şifre zorunludur.';
    } elseif (!admin_attempt_login($loginValue, $password, $rememberChecked)) {
        $error = 'Giriş bilgisi veya şifre hatalı.';
    } else {
        header('Location: index.php');
        exit;
    }
}

$siteName = 'Esaş Grup';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap | <?php echo htmlspecialchars($siteName); ?></title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="login-body">
    <div class="login-shell">
        <div class="login-card">
            <div class="login-brand">
                <img src="../assets/img/logo/EsasGrupLogo.png" alt="<?php echo htmlspecialchars($siteName); ?>">
                <div>
                    <h1>Yönetim Paneli</h1>
                    <p>Admin: kullanıcı adı · Diğerleri: e-posta/telefon</p>
                </div>
            </div>

            <?php if ($error !== ''): ?>
                <div class="login-alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" class="login-form" autocomplete="on">
                <label for="login">Kullanıcı adı / E-posta / Telefon</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-id-badge"></i>
                    <input type="text" id="login" name="login" placeholder="admin veya e-posta / telefon" value="<?php echo htmlspecialchars($loginValue); ?>" autocomplete="username" required>
                </div>
                <label for="password">Şifre</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Şifreniz" autocomplete="current-password" required>
                </div>
                <label class="remember-row">
                    <input type="checkbox" name="remember" value="1" <?php echo $rememberChecked ? 'checked' : ''; ?>>
                    <span>Beni hatırla</span>
                </label>
                <button type="submit" class="btn btn-accent login-btn">Giriş Yap</button>
            </form>

            <div class="login-foot">
                <p>20 dk hareketsizlikte oturum kapanır.</p>
                <a href="../index.php">← Siteye Dön</a>
            </div>
        </div>
    </div>
</body>
</html>
