<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

$email = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = trim((string) ($_POST['password'] ?? ''));
    $confirmPassword = trim((string) ($_POST['confirm_password'] ?? ''));

    try {
        if ($email === '' || $password === '' || $confirmPassword === '') {
            $error = 'Please fill all fields.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } elseif (admin_update_password_by_email($email, $password)) {
            $message = 'Password updated successfully. You can login now.';
        } else {
            $error = 'Email not found or account is inactive.';
        }
    } catch (PDOException $exception) {
        $error = 'Database connection failed. Please check database settings.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password | Shri Agastya</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-auth-page">
  <main class="admin-login-shell">
    <section class="admin-login-panel" aria-labelledby="forgot-password-title">
      <div class="admin-login-copy">
        <p>Password Help</p>
        <h1 id="forgot-password-title">Forgot Password</h1>
      </div>

      <?php if ($error !== ''): ?>
        <div class="admin-alert" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <?php if ($message !== ''): ?>
        <div class="admin-success" role="status"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <form class="admin-login-form" method="post" action="forgot-password.php" novalidate>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required autofocus>

        <label for="password">New Password</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required>

        <label for="confirm_password">Confirm Password</label>
        <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required>

        <button type="submit">Update Password</button>
      </form>

      <p class="admin-login-link"><a href="login.php">Back to login</a></p>
    </section>
  </main>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
