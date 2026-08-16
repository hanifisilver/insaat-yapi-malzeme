<?php
/**
 * Admin oturum / giriş yardımcıları
 * Kullanıcı adı + şifre
 */

const ADMIN_IDLE_TIMEOUT = 1200; // 20 dakika
const ADMIN_REMEMBER_DAYS = 30;

function admin_session_cookie_params(bool $remember): array
{
    $lifetime = $remember ? (ADMIN_REMEMBER_DAYS * 24 * 60 * 60) : 0;
    return [
        'lifetime' => $lifetime,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ];
}

function admin_boot_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $remember = isset($_COOKIE['admin_remember']) && $_COOKIE['admin_remember'] === '1';
    $params = admin_session_cookie_params($remember);
    session_set_cookie_params($params);

    $gc = max(ADMIN_IDLE_TIMEOUT, (int) $params['lifetime']);
    if ($gc > 0) {
        @ini_set('session.gc_maxlifetime', (string) $gc);
    }

    session_start();
}

admin_boot_session();

require_once dirname(__DIR__, 2) . '/includes/data.php';

function admin_normalize_phone($phone)
{
    $phone = preg_replace('/\D+/', '', (string) $phone);
    if (strpos($phone, '90') === 0 && strlen($phone) === 12) {
        $phone = '0' . substr($phone, 2);
    }
    return $phone;
}

function admin_map_user(array $user): array
{
    return [
        'id' => (int) row_get($user, 'UsersID'),
        'UsersID' => (int) row_get($user, 'UsersID'),
        'username' => row_get($user, 'Username', ''),
        'name' => row_get($user, 'Name'),
        'email' => row_get($user, 'Email', ''),
        'phone' => row_get($user, 'Phone', ''),
        'role' => row_get($user, 'Role'),
        'created_at' => row_get($user, 'CreatedAt'),
        'IsActive' => (int) row_get($user, 'IsActive', 1),
        'PasswordHash' => row_get($user, 'PasswordHash', ''),
    ];
}

function admin_load_users()
{
    $users = [];
    foreach (get_users(false) as $user) {
        $users[] = admin_map_user($user);
    }
    return $users;
}

function admin_find_user_by_username(string $username): ?array
{
    $user = find_user_by_username(trim($username));
    return $user ? admin_map_user($user) : null;
}

function admin_find_user_by_phone($phone)
{
    $phone = admin_normalize_phone($phone);
    $user = find_user_by_phone($phone);
    return $user ? admin_map_user($user) : null;
}

function admin_set_remember_cookie(bool $remember): void
{
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $expires = $remember ? (time() + (ADMIN_REMEMBER_DAYS * 24 * 60 * 60)) : (time() - 3600);
    setcookie('admin_remember', $remember ? '1' : '0', [
        'expires' => $expires,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    $params = admin_session_cookie_params($remember);
    $sessionExpires = $remember ? (time() + (int) $params['lifetime']) : 0;
    setcookie(session_name(), session_id(), [
        'expires' => $sessionExpires,
        'path' => $params['path'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'],
    ]);
}

function admin_clear_auth_cookies(): void
{
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    setcookie('admin_remember', '0', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function admin_is_logged_in()
{
    if (empty($_SESSION['admin_logged_in'])) {
        return false;
    }

    $now = time();
    $last = (int) ($_SESSION['admin_last_activity'] ?? 0);
    if ($last > 0 && ($now - $last) > ADMIN_IDLE_TIMEOUT) {
        admin_logout(true);
        return false;
    }

    $_SESSION['admin_last_activity'] = $now;
    return true;
}

function admin_current_user()
{
    if (!admin_is_logged_in()) {
        return null;
    }
    return [
        'id' => (int) ($_SESSION['admin_user_id'] ?? 0),
        'username' => $_SESSION['admin_username'] ?? '',
        'name' => $_SESSION['admin_name'] ?? 'Admin',
        'email' => $_SESSION['admin_email'] ?? '',
        'phone' => $_SESSION['admin_phone'] ?? '',
        'role' => $_SESSION['admin_role'] ?? '',
    ];
}

function admin_require_login()
{
    if (!admin_is_logged_in()) {
        $q = !empty($_SESSION['admin_timeout']) ? '?timeout=1' : '';
        unset($_SESSION['admin_timeout']);
        header('Location: login.php' . $q);
        exit;
    }
}

function admin_attempt_login(string $identifier, string $password, bool $remember = false): bool
{
    $raw = find_user_for_login($identifier);
    $user = $raw ? admin_map_user($raw) : null;
    if (!$user) {
        log_activity('login_failed', 'Auth', 'Bilinmeyen giriş bilgisi ile deneme', [
            'Identifier' => $identifier,
        ]);
        return false;
    }

    $hash = (string) ($user['PasswordHash'] ?? '');
    if (!verify_user_password($password, $hash)) {
        log_activity('login_failed', 'Auth', 'Hatalı şifre ile giriş denemesi', [
            'Identifier' => $identifier,
            'UsersID' => $user['id'],
            'Email' => $user['email'] ?? '',
            'Phone' => $user['phone'] ?? '',
        ]);
        return false;
    }

    admin_login_user($user, $remember);
    return true;
}

function admin_login_user(array $user, bool $remember = false)
{
    $id = (int) ($user['id'] ?? $user['UsersID'] ?? 0);
    $username = $user['username'] ?? ($user['Username'] ?? '');
    $name = $user['name'] ?? ($user['Name'] ?? 'Admin');
    $email = $user['email'] ?? ($user['Email'] ?? '');
    $phone = admin_normalize_phone($user['phone'] ?? ($user['Phone'] ?? ''));
    $role = $user['role'] ?? ($user['Role'] ?? '');

    session_regenerate_id(true);

    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_user_id'] = $id;
    $_SESSION['admin_username'] = $username;
    $_SESSION['admin_name'] = $name;
    $_SESSION['admin_email'] = $email;
    $_SESSION['admin_phone'] = $phone;
    $_SESSION['admin_role'] = $role;
    $_SESSION['admin_remember'] = $remember;
    $_SESSION['admin_last_activity'] = time();
    unset($_SESSION['admin_timeout']);

    admin_set_remember_cookie($remember);

    log_activity('login', 'Auth', 'Yönetim paneline giriş yapıldı', [
        'UsersID' => $id,
        'Username' => $username,
        'Name' => $name,
        'Email' => $email,
        'Remember' => $remember ? 1 : 0,
    ]);
}

function admin_logout(bool $dueToTimeout = false)
{
    if (!empty($_SESSION['admin_logged_in'])) {
        log_activity(
            $dueToTimeout ? 'session_timeout' : 'logout',
            'Auth',
            $dueToTimeout
                ? 'Oturum süre aşımı (20 dk hareketsizlik)'
                : 'Yönetim panelinden çıkış yapıldı',
            [
                'UsersID' => (int) ($_SESSION['admin_user_id'] ?? 0),
                'Username' => $_SESSION['admin_username'] ?? '',
                'Name' => $_SESSION['admin_name'] ?? '',
            ]
        );
    }

    if ($dueToTimeout) {
        $_SESSION['admin_timeout'] = 1;
    }

    unset(
        $_SESSION['admin_logged_in'],
        $_SESSION['admin_user_id'],
        $_SESSION['admin_username'],
        $_SESSION['admin_name'],
        $_SESSION['admin_email'],
        $_SESSION['admin_phone'],
        $_SESSION['admin_role'],
        $_SESSION['admin_remember'],
        $_SESSION['admin_last_activity']
    );

    admin_clear_auth_cookies();
}
