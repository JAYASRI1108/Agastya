<?php
declare(strict_types=1);

$blogPosts = [];

try {
    require __DIR__ . '/admin/includes/db.php';
    $statement = db()->query(
        "SELECT title, slug, excerpt, featured_image, published_at, created_at
         FROM blog_posts
         WHERE status = 'published'
         ORDER BY COALESCE(published_at, created_at) DESC"
    );
    $blogPosts = $statement->fetchAll();
} catch (Throwable $exception) {
    $blogPosts = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nadi Astrology Blog | Shri Agastya Saptarishi Nadi Jothidam</title>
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

  <main class="blog-page">
    <section class="service-hero blog-hero">
      <span class="mandala-decor mandala-decor-left" aria-hidden="true"></span>
      <span class="mandala-decor mandala-decor-right" aria-hidden="true"></span>
      <div class="service-hero-copy" data-reveal>
        <p class="section-kicker">Blog</p>
        <h1>Nadi Astrology Blog</h1>
        <p class="blog-breadcrumb"><a href="index.php">Home</a> <span>Blog</span></p>
      </div>
    </section>

    <section class="blog-intro-section">
      <div class="service-container">
        <div class="blog-intro-grid">
          <article class="blog-intro-copy" data-reveal>
            <p class="section-kicker">Online and Offline Jothidam</p>
            <h2>Nadi Astrology Blog - Unlocking Ancient Secrets</h2>
            <p>
              Welcome to our Nadi Astrology Blog, a space created to explore
              the sacred wisdom of Agasthiyar Nadi Josiyam and the divine
              science of palm leaf astrology.
            </p>
            <p>
              Here, we share spiritual insights, real-life experiences,
              remedies for karmic healing, and traditional knowledge that can
              guide your soul's journey with clarity and devotion.
            </p>
            <p>
              Through this blog, you can learn more about online Nadi reading,
              understand thumb impression astrology, and discover how ancient
              Nadi guidance continues to transform lives across the world.
            </p>
            <a class="hero-primary" href="Contact.php#appointment">Start Your Spiritual Journey</a>
          </article>

          <aside class="blog-highlight-card" data-reveal>
            <span>Agasthiyar Nadi Josiyam</span>
            <h3>Ancient guidance for modern seekers</h3>
            <p>
              Read about palm leaf matching, remedies, spiritual growth, and the
              traditional process followed in Nadi astrology.
            </p>
          </aside>
        </div>

        <div class="blog-topic-panel" data-reveal>
          <div class="service-section-heading">
            <p class="section-kicker">What You'll Find in Our Blog</p>
            <h2>Knowledge, Remedies, and Real Experiences</h2>
          </div>

          <div class="blog-topic-grid">
            <article>
              <h3>Deep Insights into Nadi Astrology</h3>
              <p>Learn the origin, history, and divine connection behind Vaitheeswaran Koil Nadi Josiyam.</p>
            </article>
            <article>
              <h3>Online Nadi Reading Process</h3>
              <p>Understand how thumb impression-based matching helps identify your unique palm leaf.</p>
            </article>
            <article>
              <h3>Real Life Success Stories</h3>
              <p>Explore inspiring seeker journeys after Nadi consultation and remedy completion.</p>
            </article>
            <article>
              <h3>Importance of Remedies</h3>
              <p>Discover how ancient parikaram guidance is used for karmic healing and life balance.</p>
            </article>
            <article>
              <h3>Frequently Asked Questions</h3>
              <p>Clear doubts about accuracy, online consultation, palm leaf matching, and reading methods.</p>
            </article>
            <article>
              <h3>Spiritual Awakening</h3>
              <p>See how Nadi readings can connect seekers with higher purpose and inner direction.</p>
            </article>
          </div>
        </div>

        <section class="blog-posts-section" aria-label="Latest blog articles" data-reveal>
          <p class="section-kicker">Latest Articles</p>
          <h2>Start Your Spiritual Journey Here</h2>

          <?php if (!$blogPosts): ?>
            <p class="blog-empty-text">No blog posts added yet.</p>
          <?php else: ?>
            <div class="blog-card-grid">
              <?php foreach ($blogPosts as $post): ?>
                <?php
                  $image = (string) ($post['featured_image'] ?: 'assets/img8.jpeg');
                  $dateValue = (string) ($post['published_at'] ?: $post['created_at']);
                  $dateLabel = date('Y-m-d', strtotime($dateValue));
                ?>
                <article class="blog-card">
                  <figure>
                    <img src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8'); ?>">
                    <time datetime="<?php echo htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8'); ?></time>
                  </figure>
                  <div class="blog-card-body">
                    <h3><?php echo htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?php echo htmlspecialchars((string) $post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <a href="blog-detail.php?slug=<?php echo urlencode((string) $post['slug']); ?>">Read More</a>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>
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
