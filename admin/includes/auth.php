<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

const ADMIN_SESSION_KEY = 'agastya_admin_logged_in';

function admin_start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name('AGASTYA_ADMIN');
    $sessionPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'sessions';

    if (is_dir($sessionPath) && is_writable($sessionPath)) {
        session_save_path($sessionPath);
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function admin_is_logged_in(): bool
{
    admin_start_session();

    return isset($_SESSION[ADMIN_SESSION_KEY]) && $_SESSION[ADMIN_SESSION_KEY] === true;
}

function admin_login(string $email, string $password): bool
{
    admin_start_session();

    $email = trim($email);
    $password = trim($password);

    if ($email === '' || $password === '') {
        return false;
    }

    $statement = db()->prepare(
        'SELECT id, email, password, full_name, role
         FROM admin_users
         WHERE email = :email AND is_active = 1
         LIMIT 1'
    );
    $statement->execute(['email' => $email]);
    $admin = $statement->fetch();

    if (!$admin || $password !== (string) $admin['password']) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION[ADMIN_SESSION_KEY] = true;
    $_SESSION['agastya_admin_id'] = (int) $admin['id'];
    $_SESSION['agastya_admin_email'] = (string) $admin['email'];
    $_SESSION['agastya_admin_name'] = (string) ($admin['full_name'] ?? '');
    $_SESSION['agastya_admin_role'] = (string) $admin['role'];

    $update = db()->prepare('UPDATE admin_users SET last_login_at = NOW() WHERE id = :id');
    $update->execute(['id' => (int) $admin['id']]);

    return true;
}

function admin_create_password_reset(string $email): ?string
{
    $email = trim($email);

    if ($email === '') {
        return null;
    }

    $statement = db()->prepare(
        'SELECT id
         FROM admin_users
         WHERE email = :email AND is_active = 1
         LIMIT 1'
    );
    $statement->execute(['email' => $email]);
    $admin = $statement->fetch();

    if (!$admin) {
        return null;
    }

    $deleteOld = db()->prepare('DELETE FROM password_resets WHERE admin_user_id = :admin_user_id OR expires_at < NOW() OR used_at IS NOT NULL');
    $deleteOld->execute(['admin_user_id' => (int) $admin['id']]);

    $token = bin2hex(random_bytes(32));
    $insert = db()->prepare(
        'INSERT INTO password_resets (admin_user_id, token, expires_at)
         VALUES (:admin_user_id, :token, DATE_ADD(NOW(), INTERVAL 30 MINUTE))'
    );
    $insert->execute([
        'admin_user_id' => (int) $admin['id'],
        'token' => $token,
    ]);

    return $token;
}

function admin_get_password_reset(string $token): ?array
{
    $token = trim($token);

    if ($token === '') {
        return null;
    }

    $statement = db()->prepare(
        'SELECT pr.id, pr.admin_user_id, au.email
         FROM password_resets pr
         INNER JOIN admin_users au ON au.id = pr.admin_user_id
         WHERE pr.token = :token
           AND pr.used_at IS NULL
           AND pr.expires_at >= NOW()
           AND au.is_active = 1
         LIMIT 1'
    );
    $statement->execute(['token' => $token]);
    $reset = $statement->fetch();

    return $reset ?: null;
}

function admin_reset_password(string $token, string $password): bool
{
    $reset = admin_get_password_reset($token);

    if (!$reset || trim($password) === '') {
        return false;
    }

    $updateAdmin = db()->prepare('UPDATE admin_users SET password = :password WHERE id = :id');
    $updateAdmin->execute([
        'password' => trim($password),
        'id' => (int) $reset['admin_user_id'],
    ]);

    $updateReset = db()->prepare('UPDATE password_resets SET used_at = NOW() WHERE id = :id');
    $updateReset->execute(['id' => (int) $reset['id']]);

    return true;
}

function admin_update_password_by_email(string $email, string $password): bool
{
    $email = trim($email);
    $password = trim($password);

    if ($email === '' || $password === '') {
        return false;
    }

    $statement = db()->prepare(
        'UPDATE admin_users
         SET password = :password
         WHERE email = :email AND is_active = 1'
    );
    $statement->execute([
        'password' => $password,
        'email' => $email,
    ]);

    return $statement->rowCount() > 0;
}

function admin_logout(): void
{
    admin_start_session();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            (bool) $params['secure'],
            (bool) $params['httponly']
        );
    }

    session_destroy();
}

function admin_require_login(): void
{
    if (!admin_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
