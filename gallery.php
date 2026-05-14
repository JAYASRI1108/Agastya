<?php
declare(strict_types=1);

$galleryPhotos = [];

try {
    require __DIR__ . '/admin/includes/db.php';
    $statement = db()->query(
        "SELECT file_path, title, alt_text, image_width, image_height
         FROM media_files
         WHERE module = 'gallery'
           AND file_type = 'image'
           AND status = 'published'
         ORDER BY sort_order ASC, created_at DESC"
    );
    $galleryPhotos = $statement->fetchAll();
} catch (Throwable $exception) {
    $galleryPhotos = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gallery | Shri Agastya Saptarishi Nadi Jothidam</title>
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

  <main class="gallery-page">
    <section class="gallery-hero">
      <span class="mandala-decor mandala-decor-left" aria-hidden="true"></span>
      <span class="mandala-decor mandala-decor-right" aria-hidden="true"></span>
      <div class="gallery-hero-copy" data-reveal>
        <p class="section-kicker">Photo Gallery</p>
        <h1>Gallery</h1>
        <p>
          A visual collection from Shri Agastya Saptarishi Nadi Jothidam,
          arranged with each photo's original shape preserved.
        </p>
      </div>
    </section>

    <section class="gallery-section">
      <div class="gallery-container">
        <?php if (!$galleryPhotos): ?>
          <p class="gallery-empty-text">No gallery photos uploaded yet.</p>
        <?php else: ?>
          <div class="gallery-masonry" aria-label="Agastya photo gallery">
            <?php foreach ($galleryPhotos as $index => $photo): ?>
              <?php
                $photoPath = (string) $photo['file_path'];
                $photoTitle = (string) ($photo['title'] ?: 'Gallery Photo ' . ($index + 1));
                $photoAlt = (string) ($photo['alt_text'] ?: $photoTitle);
                $photoWidth = (int) ($photo['image_width'] ?? 0);
                $photoHeight = (int) ($photo['image_height'] ?? 0);
              ?>
              <figure class="gallery-photo" data-reveal data-preview-card data-preview-image="<?php echo htmlspecialchars($photoPath, ENT_QUOTES, 'UTF-8'); ?>" data-preview-title="<?php echo htmlspecialchars($photoTitle, ENT_QUOTES, 'UTF-8'); ?>" tabindex="0" role="button" aria-label="Preview <?php echo htmlspecialchars($photoTitle, ENT_QUOTES, 'UTF-8'); ?>">
                <img src="<?php echo htmlspecialchars($photoPath, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $photoWidth > 0 ? 'width="' . htmlspecialchars((string) $photoWidth, ENT_QUOTES, 'UTF-8') . '"' : ''; ?> <?php echo $photoHeight > 0 ? 'height="' . htmlspecialchars((string) $photoHeight, ENT_QUOTES, 'UTF-8') . '"' : ''; ?> alt="<?php echo htmlspecialchars($photoAlt, ENT_QUOTES, 'UTF-8'); ?>">
              </figure>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <div class="image-preview-modal" data-preview-modal aria-hidden="true">
      <div class="image-preview-backdrop" data-preview-close></div>
      <div class="image-preview-dialog" role="dialog" aria-modal="true" aria-label="Gallery image preview">
        <button class="image-preview-close" type="button" data-preview-close aria-label="Close preview">&times;</button>
        <p class="image-preview-title" data-preview-title></p>
        <button class="image-preview-arrow image-preview-prev" type="button" data-preview-prev aria-label="Previous image">&#8249;</button>
        <img src="" alt="" data-preview-img>
        <button class="image-preview-arrow image-preview-next" type="button" data-preview-next aria-label="Next image">&#8250;</button>
      </div>
    </div>
  </main>

  <?php require __DIR__ . '/includes/site-footer.php'; ?>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
