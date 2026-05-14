<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

admin_start_session();

if (admin_is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = trim((string) ($_POST['password'] ?? ''));

    try {
        if (admin_login($email, $password)) {
            header('Location: dashboard.php');
            exit;
        }

        $error = 'Invalid email or password.';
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
  <title>Admin Login | Shri Agastya</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-auth-page">
  <main class="admin-login-shell">
    <section class="admin-login-panel" aria-labelledby="admin-login-title">
      <div class="admin-login-copy">
        <p>Secure Login</p>
        <img class="admin-login-logo-large" src="../assets/Logo.jpeg" alt="Shri Agastya logo" id="admin-login-title">
      </div>

      <?php if ($error !== ''): ?>
        <div class="admin-alert" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <form class="admin-login-form" method="post" action="login.php" novalidate>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required autofocus>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>

        <button type="submit">Login</button>
      </form>

      <p class="admin-login-hint">Use the email and password saved in the admin_users table.</p>
      <p class="admin-login-link"><a href="forgot-password.php">Forgot password?</a></p>
    </section>
  </main>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
