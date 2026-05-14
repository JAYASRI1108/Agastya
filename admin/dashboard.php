<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

admin_require_login();

$dashboardCounts = [
    'blogs' => 0,
    'reviews' => 0,
    'photos' => 0,
    'enquiries' => 0,
];
$dashboardError = '';

try {
    $dashboardCounts['blogs'] = (int) db()->query('SELECT COUNT(*) FROM blog_posts')->fetchColumn();
    $dashboardCounts['reviews'] = (int) db()->query('SELECT COUNT(*) FROM customer_reviews')->fetchColumn();
    $dashboardCounts['photos'] = (int) db()->query("SELECT COUNT(*) FROM media_files WHERE module = 'gallery' AND file_type = 'image'")->fetchColumn();
    $dashboardCounts['enquiries'] = (int) db()->query('SELECT COUNT(*) FROM enquiries')->fetchColumn();
} catch (Throwable $exception) {
    $dashboardError = 'Unable to load dashboard counts. Please check database settings.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Shri Agastya</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-page">
  <div class="admin-layout">
    <aside class="admin-sidebar" aria-label="Admin sidebar">
      <a class="admin-brand compact" href="dashboard.php">
        <img src="../assets/Logo.jpeg" alt="Agastya logo">
        <span>
          <strong>Shri Agastya</strong>
          <small>Admin Panel</small>
        </span>
      </a>

      <nav class="admin-sidebar-nav" aria-label="Admin navigation">
        <a class="is-active" href="dashboard.php">Dashboard</a>
        <a href="blog-posts.php">Blog Posts</a>
        <a href="reviews.php">Reviews</a>
        <a href="gallery.php">Photos</a>
        <a href="enquiries.php">Enquiries</a>
      </nav>

      <div class="admin-sidebar-actions">
        <a href="../index.php" target="_blank" rel="noopener">View Site</a>
        <a href="logout.php">Logout</a>
      </div>
    </aside>

    <main class="admin-dashboard">
      <section class="admin-dashboard-hero">
        <p>Welcome back</p>
        <h1>Dashboard</h1>
        <span>Quick overview of your website content and contact requests.</span>
      </section>

      <?php if ($dashboardError !== ''): ?>
        <div class="admin-alert" role="alert"><?php echo htmlspecialchars($dashboardError, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <section class="admin-card-grid" aria-label="Admin modules">
        <article class="admin-module-card">
          <span>Blog</span>
          <h2><?php echo (int) $dashboardCounts['blogs']; ?></h2>
          <p>Total blog posts added in the backend.</p>
          <a class="admin-card-link" href="blog-posts.php">Manage Blogs</a>
        </article>

        <article class="admin-module-card">
          <span>Reviews</span>
          <h2><?php echo (int) $dashboardCounts['reviews']; ?></h2>
          <p>Total customer reviews added for the reviews page.</p>
          <a class="admin-card-link" href="reviews.php">Manage Reviews</a>
        </article>

        <article class="admin-module-card">
          <span>Photos</span>
          <h2><?php echo (int) $dashboardCounts['photos']; ?></h2>
          <p>Total gallery photos available in the media manager.</p>
          <a class="admin-card-link" href="gallery.php">Manage Photos</a>
        </article>

        <article class="admin-module-card">
          <span>Enquiries</span>
          <h2><?php echo (int) $dashboardCounts['enquiries']; ?></h2>
          <p>Total contact form submissions received from visitors.</p>
          <a class="admin-card-link" href="enquiries.php">View Enquiries</a>
        </article>
      </section>
    </main>
  </div>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
