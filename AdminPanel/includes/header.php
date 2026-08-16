<?php
require_once __DIR__ . '/auth.php';
admin_require_login();

$currentUser = admin_current_user();
$siteName = 'Esaş Grup';
$adminName = $currentUser['name'] ?? 'Admin';
$today = date('d.m.Y');
$adminInitials = mb_strtoupper(mb_substr($adminName, 0, 2, 'UTF-8'), 'UTF-8');

$adminMenu = [
    [
        'key' => 'dashboard',
        'label' => 'Dashboard',
        'href' => 'index.php',
        'icon' => 'fa-gauge-high',
    ],
    [
        'key' => 'services',
        'label' => 'Hizmetlerimiz',
        'href' => 'services.php',
        'icon' => 'fa-screwdriver-wrench',
    ],
    [
        'key' => 'counter',
        'label' => 'Sayaç',
        'href' => 'counter.php',
        'icon' => 'fa-chart-simple',
    ],
    [
        'key' => 'projects',
        'label' => 'Projelerimiz',
        'href' => 'projects.php',
        'icon' => 'fa-building',
    ],
    [
        'key' => 'about',
        'label' => 'Biz Kimiz',
        'href' => 'about.php',
        'icon' => 'fa-users',
    ],
    [
        'key' => 'contact',
        'label' => 'Şirket Bilgileri',
        'href' => 'contact.php',
        'icon' => 'fa-building',
    ],
    [
        'key' => 'messages',
        'label' => 'Mesajlar',
        'href' => 'messages.php',
        'icon' => 'fa-inbox',
    ],
    [
        'key' => 'logs',
        'label' => 'Loglar',
        'href' => 'logs.php',
        'icon' => 'fa-clipboard-list',
    ],
];

if (!isset($activeMenu)) {
    $activeMenu = 'dashboard';
}

if (!isset($pageTitle)) {
    $pageTitle = 'Yönetim Paneli';
}

if (!isset($pageHeading)) {
    $pageHeading = 'Dashboard';
}

if (!isset($pageSubtitle)) {
    $pageSubtitle = $today . ' — Hoş geldiniz, ' . $adminName . '.';
}

$unreadMessageCount = 0;
try {
    $unreadMessageCount = count_contact_messages('Yeni');
} catch (Throwable $e) {
    $unreadMessageCount = 0;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle . ' | ' . $siteName); ?></title>
    <link rel="stylesheet" href="assets/css/admin.css?v=20260813e">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="admin-page-<?php echo htmlspecialchars($activeMenu); ?>">
    <div class="admin-shell">
        <aside class="sidebar" id="sidebar">
            <div class="brand">
                <a href="index.php">
                    <img src="../assets/img/logo/EsasGrupLogo.png" alt="<?php echo htmlspecialchars($siteName); ?>">
                </a>
                <div class="brand-text">
                    <strong><?php echo htmlspecialchars($siteName); ?></strong>
                    <span>Yönetim Paneli</span>
                </div>
            </div>

            <ul class="nav-list">
                <?php foreach ($adminMenu as $item): ?>
                    <li>
                        <a class="<?php echo $activeMenu === $item['key'] ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($item['href']); ?>">
                            <span class="icon"><i class="fa-solid <?php echo htmlspecialchars($item['icon']); ?>"></i></span>
                            <span class="nav-label"><?php echo htmlspecialchars($item['label']); ?></span>
                            <?php if ($item['key'] === 'messages' && $unreadMessageCount > 0): ?>
                                <span class="nav-badge" title="Okunmamış mesaj"><?php echo (int) $unreadMessageCount; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="sidebar-foot">
                <p>Site içeriğini buradan yönetebilirsiniz.</p>
                <a class="btn btn-accent" href="../index.php" target="_blank" style="width:100%;">Siteye Git</a>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div>
                    <button class="mobile-toggle" id="menuToggle" type="button" aria-label="Menüyü aç">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h1><?php echo htmlspecialchars($pageHeading); ?></h1>
                    <p><?php echo htmlspecialchars($pageSubtitle); ?></p>
                </div>
                <div class="topbar-actions">
                    <label class="search">
                        <i class="fa-solid fa-magnifying-glass" style="color:#8a857c;"></i>
                        <input type="search" placeholder="Ara...">
                    </label>
                    <div class="admin-dropdown">
                        <button type="button" class="user-chip admin-dropdown-toggle" aria-expanded="false">
                            <div class="avatar"><?php echo htmlspecialchars($adminInitials); ?></div>
                            <strong><?php echo htmlspecialchars($adminName); ?></strong>
                            <i class="fa-solid fa-chevron-down dropdown-caret"></i>
                        </button>
                        <div class="admin-dropdown-menu">
                            <a href="users.php"><i class="fa-solid fa-user-plus"></i> Kullanıcılar</a>
                            <a href="logs.php"><i class="fa-solid fa-clipboard-list"></i> Loglar</a>
                            <a href="logout.php" class="danger"><i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap</a>
                        </div>
                    </div>
                </div>
            </div>
