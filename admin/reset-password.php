<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

$token = trim((string) ($_GET['token'] ?? $_POST['token'] ?? ''));
$error = '';
$message = '';
$reset = null;

try {
    $reset = admin_get_password_reset($token);
} catch (PDOException $exception) {
    $error = 'Database connection failed. Please check database settings.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error === '') {
    $password = trim((string) ($_POST['password'] ?? ''));
    $confirmPassword = trim((string) ($_POST['confirm_password'] ?? ''));

    if ($password === '' || $confirmPassword === '') {
        $error = 'Please enter and confirm the new password.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (!$reset) {
        $error = 'Reset link is invalid or expired.';
    } elseif (admin_reset_password($token, $password)) {
        $message = 'Password updated successfully. You can login now.';
        $reset = null;
    } else {
        $error = 'Unable to update password. Please request a new reset link.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password | Shri Agastya</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-auth-page">
  <main class="admin-login-shell">
    <section class="admin-login-panel" aria-labelledby="reset-password-title">
      <div class="admin-login-copy">
        <p>New Password</p>
        <h1 id="reset-password-title">Reset Password</h1>
      </div>

      <?php if ($error !== ''): ?>
        <div class="admin-alert" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <?php if ($message !== ''): ?>
        <div class="admin-success" role="status"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <?php if ($reset): ?>
        <form class="admin-login-form" method="post" action="reset-password.php" novalidate>
          <input type="hidden" name="token" value="<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>">

          <label for="password">New Password</label>
          <input id="password" name="password" type="password" autocomplete="new-password" required autofocus>

          <label for="confirm_password">Confirm Password</label>
          <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required>

          <button type="submit">Update Password</button>
        </form>
      <?php elseif ($message === ''): ?>
        <p class="admin-login-hint">This reset link is invalid or expired.</p>
      <?php endif; ?>

      <p class="admin-login-link"><a href="login.php">Back to login</a></p>
    </section>
  </main>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
