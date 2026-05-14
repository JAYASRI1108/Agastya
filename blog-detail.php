<?php
declare(strict_types=1);

$post = null;
$slug = trim((string) ($_GET['slug'] ?? ''));

try {
    require __DIR__ . '/admin/includes/db.php';
    $statement = db()->prepare(
        "SELECT title, excerpt, content, featured_image, published_at, created_at
         FROM blog_posts
         WHERE slug = :slug AND status = 'published'
         LIMIT 1"
    );
    $statement->execute(['slug' => $slug]);
    $post = $statement->fetch() ?: null;
} catch (Throwable $exception) {
    $post = null;
}

$title = $post ? (string) $post['title'] : 'Blog Not Found';
$image = $post && !empty($post['featured_image']) ? (string) $post['featured_image'] : 'assets/img8.jpeg';
$dateValue = $post ? (string) ($post['published_at'] ?: $post['created_at']) : date('Y-m-d');
$dateLabel = date('Y-m-d', strtotime($dateValue));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?> | Shri Agastya Blog</title>
  <link rel="icon" type="image/jpeg" href="assets/Logo.jpeg">
  <link rel="shortcut icon" type="image/jpeg" href="assets/Logo.jpeg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <nav class="navbar" aria-label="Primary navigation">
      <a class="brand" href="index.php" aria-label="Agastya home">
        <img class="brand-logo" src="assets/Logo.jpeg" alt="Agastya logo">
        <span class="brand-copy">
          <span class="brand-name">Shri Agastya</span>
          <span class="brand-tagline">Saptarishi Nadi Jothidam</span>
        </span>
      </a>

      <div class="nav-links">
        <a class="nav-link" href="index.php#home">Home</a>
        <a class="nav-link" href="Blog.php">Blog</a>
        <a class="nav-link" href="Services.php">Services</a>
        <a class="nav-link" href="gallery.php">Gallery</a>
        <a class="nav-link" href="Reviews.php">Reviews</a>
        <a class="nav-link" href="Contact.php">Contact</a>
        <a class="nav-cta" href="Contact.php#appointment">Book Appointment</a>
      </div>
    </nav>
  </header>

  <main class="blog-page">
    <section class="blog-detail-section">
      <article class="blog-detail-wrap">
        <?php if (!$post): ?>
          <p class="section-kicker">Blog</p>
          <h1>Blog Not Found</h1>
          <p>The blog post may have been removed or unpublished.</p>
          <a class="hero-primary" href="Blog.php">Back to Blog</a>
        <?php else: ?>
          <figure class="blog-detail-image">
            <img src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
            <time datetime="<?php echo htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8'); ?></time>
          </figure>
          <div class="blog-detail-content">
            <p class="section-kicker">Nadi Astrology Blog</p>
            <h1><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1>
            <p class="blog-detail-excerpt"><?php echo htmlspecialchars((string) $post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
            <div class="blog-detail-body">
              <?php echo nl2br(htmlspecialchars((string) $post['content'], ENT_QUOTES, 'UTF-8')); ?>
            </div>
          </div>
        <?php endif; ?>
      </article>
    </section>
  </main>

  <?php require __DIR__ . '/includes/site-footer.php'; ?>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
