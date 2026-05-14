<?php
declare(strict_types=1);

$reviews = [];

try {
    require __DIR__ . '/admin/includes/db.php';
    $statement = db()->query(
        "SELECT customer_name, customer_place, review_text, rating, service_type
         FROM customer_reviews
         WHERE status = 'published'
         ORDER BY sort_order ASC, created_at DESC"
    );
    $reviews = $statement->fetchAll();
} catch (Throwable $exception) {
    $reviews = [];
}

function review_stars(int $rating): string
{
    $rating = min(5, max(1, $rating));

    return str_repeat('&#9733;', $rating) . str_repeat('&#9734;', 5 - $rating);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Reviews | Shri Agastya Saptarishi Nadi Jothidam</title>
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
        <div class="nav-dropdown">
          <a class="nav-link nav-dropdown-trigger" href="index.php#about">About</a>
          <div class="nav-dropdown-menu" aria-label="About menu">
            <a href="Nadi-astro.php">Nadi Astrology</a>
            <a href="journey.php">Our Journey</a>
            <a href="history-of-nadi.php">History of Nadi</a>
            <a href="nadi-procedure.php">Nadi Procedures</a>
            <a href="Chapters-List.php">Chapters List</a>
          </div>
        </div>
        <div class="nav-dropdown">
          <a class="nav-link nav-dropdown-trigger" href="Services.php">Services</a>
          <div class="nav-dropdown-menu" aria-label="Services menu">
            <a href="nadi_services.php">Nadi Services</a>
            <a href="homam.php">Homam</a>
          </div>
        </div>
        <a class="nav-link" href="Blog.php">Blog</a>
        <div class="nav-dropdown">
          <a class="nav-link nav-dropdown-trigger" href="gallery.php">Gallery</a>
          <div class="nav-dropdown-menu" aria-label="Gallery menu">
            <a href="gallery.php">Photos</a>
            <a href="videos.php">Videos</a>
          </div>
        </div>
        <a class="nav-link" href="Reviews.php">Reviews</a>
        <a class="nav-link" href="Contact.php">Contact</a>
        <a class="nav-cta" href="Contact.php#appointment">Book Appointment</a>
      </div>
    </nav>
  </header>

  <main class="reviews-page">
    <section class="service-hero reviews-hero">
      <span class="mandala-decor mandala-decor-left" aria-hidden="true"></span>
      <span class="mandala-decor mandala-decor-right" aria-hidden="true"></span>
      <div class="service-hero-copy" data-reveal>
        <p class="section-kicker">Customer Reviews</p>
        <h1>Experiences Shared by Seekers</h1>
        <p>
          A collection of feedback from customers who visited for Nadi
          readings, spiritual guidance, and sacred remedies.
        </p>
      </div>
    </section>

    <section class="reviews-section">
      <div class="service-container">
        <?php if (!$reviews): ?>
          <p class="reviews-empty-text">No reviews added yet.</p>
        <?php else: ?>
          <div class="reviews-grid" aria-label="Customer reviews">
            <?php foreach ($reviews as $review): ?>
              <?php $rating = (int) ($review['rating'] ?? 5); ?>
              <article class="review-card" data-reveal>
                <div class="review-rating" aria-label="<?php echo htmlspecialchars((string) $rating, ENT_QUOTES, 'UTF-8'); ?> out of 5 stars"><?php echo review_stars($rating); ?></div>
                <p><?php echo htmlspecialchars((string) $review['review_text'], ENT_QUOTES, 'UTF-8'); ?></p>
                <span><?php echo htmlspecialchars((string) $review['customer_name'], ENT_QUOTES, 'UTF-8'); ?>, <?php echo htmlspecialchars((string) $review['customer_place'], ENT_QUOTES, 'UTF-8'); ?></span>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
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
