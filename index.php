<?php
declare(strict_types=1);

$homeTestimonials = [];

try {
    require_once __DIR__ . '/admin/includes/db.php';
    $statement = db()->query(
        "SELECT customer_name, customer_place, review_text, rating
         FROM customer_reviews
         WHERE status = 'published'
         ORDER BY sort_order ASC, created_at DESC
         LIMIT 3"
    );
    $homeTestimonials = $statement->fetchAll();
} catch (Throwable $exception) {
    $homeTestimonials = [];
}

function home_review_stars(int $rating): string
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
  <title>Shri Agastya Saptarishi Nadi Jothidam</title>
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
        <a class="nav-link" href="#home">Home</a>
        <div class="nav-dropdown">
          <a class="nav-link nav-dropdown-trigger" href="#about">About</a>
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

  <main>
    <section class="hero" id="home" aria-label="Agastya introduction">
      <div class="hero-carousel hero-image-scene">
        <video class="hero-video-bg" autoplay muted loop playsinline preload="auto" aria-hidden="true">
          <source src="assets/Videos/output_720x1280%20(1).mp4" type="video/mp4">
        </video>
        <div class="hero-overlay"></div>

        <div class="hero-content">
          <p class="hero-kicker">Ancient Wisdom for Modern Lives</p>
          <h1>Shri Agastya Saptarishi Nadi Jothidam</h1>
          <p class="hero-text">
            Discover life guidance through the sacred tradition of Nadi astrology,
            rooted in the blessings of Agastya Maharishi and the Saptarishi lineage.
          </p>
          <div class="hero-actions">
            <a class="hero-primary" href="Contact.php#appointment">Book Appointment</a>
            <a class="hero-secondary" href="#services">Explore Services</a>
          </div>
        </div>
      </div>
    </section>

    <section class="history-section" id="about">
      <div class="history-wrap">
        <div class="history-image">
          <img
            src="assets/img8.jpeg"
            alt="Ancient palm leaf manuscript"
          >
        </div>

        <div class="history-content">
          <p class="section-kicker">History of Nadi Jothidam</p>
          <h2>The Ancient Palm Leaf Tradition</h2>
          <p>
            Nadi Jothidam is an ancient spiritual astrology tradition believed to
            preserve the wisdom of great sages who recorded life guidance on palm
            leaves for seekers across generations.
          </p>
          <p>
            In this tradition, the seeker is guided through thumb impression,
            birth details, and sacred readings to identify the matching leaf. The
            reading is said to reveal insights about family, career, health,
            spiritual path, and remedies for a balanced life.
          </p>
          <p>
            Agastya Maharishi is one of the revered sages connected with Nadi
            astrology. His teachings are remembered for combining devotion,
            discipline, and practical guidance for human life.
          </p>
        </div>
      </div>
    </section>

    <section class="about-section">
      <div class="about-wrap">
        <p class="section-kicker">About</p>
        <h2>About Shri Agastya Saptarishi Nadi Jothidam</h2>
        <div class="about-content">
          <p>
            At Shri Agastya Saptarishi Nadi Jothidam, we are proud to carry
            forward the original hereditary lineage of Nadi astrologers from the
            sacred town of Vaitheeswaran Koil, Tamil Nadu. Through generations of
            devotion, our family has preserved this ancient spiritual science
            with care and responsibility.
          </p>
          <p>
            Nadi Astrology, also known as Nadi Josiyam, is believed to have been
            written thousands of years ago by great sages such as Agasthiyar,
            Bogar, and Vashishta. These divine palm leaf manuscripts continue to
            guide seekers by revealing life paths, important events, remedies, and
            spiritual direction.
          </p>
          <p>
            With authentic thumb impression-based readings, we help each seeker
            connect with their unique palm leaf. Whether through direct
            consultation or online Nadi reading, our approach respects the
            traditional process while making the guidance accessible to people
            across the world.
          </p>
          <p>
            Our family's experience ensures authenticity, purity, and precision
            in every reading. This commitment has made us a trusted name in Shri
            Agastya Saptarishi Nadi Jothidam and online Nadi Astrology services
            for seekers who wish to understand their destiny with faith and
            clarity.
          </p>
        </div>
        <div class="about-actions">
          <a class="about-learn-more" href="Nadi-astro.php">Learn More</a>
        </div>
      </div>
    </section>

    <section class="home-predictions-section" id="services">
      <div class="home-predictions-overlay"></div>
      <div class="home-predictions-wrap">
        <div class="home-predictions-heading" data-reveal>
          <p class="section-kicker">Life Predictions</p>
          <h2>Powerful Nadi Predictions to Unlock Your Destiny</h2>
          <p>
            We provide detailed life predictions through Agasthiyar Nadi Josiyam
            for 8 key life areas. Discover the guidance you need for a balanced
            life.
          </p>
        </div>

        <div class="home-predictions-grid">
          <article class="home-prediction-card" data-reveal>
            <img src="assets/careerprofession.png" alt="Career and profession guidance">
            <div>
              <h3>Career &amp; Profession</h3>
              <p>Get insights into your career path, job changes, and professional growth. Understand the right career choices and opportunities according to your life purpose.</p>
            </div>
          </article>

          <article class="home-prediction-card" data-reveal>
            <img src="assets/marriage.png" alt="Marriage and relationship guidance">
            <div>
              <h3>Marriage &amp; Relationships</h3>
              <p>Receive personalized marriage predictions, compatibility analysis, and relationship guidance. Find out the best time for marriage and how to resolve conflicts with your partner.</p>
            </div>
          </article>

          <article class="home-prediction-card" data-reveal>
            <img src="assets/health.png" alt="Health and well-being guidance">
            <div>
              <h3>Health &amp; Well-being</h3>
              <p>Know your health risks, potential ailments, and remedies for better well-being. Get advice on how to maintain good health and prevent future health issues through Nadi astrology remedies.</p>
            </div>
          </article>

          <article class="home-prediction-card" data-reveal>
            <img src="assets/fiance.png" alt="Finance and wealth guidance">
            <div>
              <h3>Finance &amp; Wealth</h3>
              <p>Understand your financial future and the right investments to make. Our Nadi predictions will guide you on money flow, wealth accumulation, and key financial decisions.</p>
            </div>
          </article>

          <article class="home-prediction-card" data-reveal>
            <img src="assets/family.png" alt="Family and children guidance">
            <div>
              <h3>Family &amp; Children</h3>
              <p>Receive predictions about family life, childbirth, and family dynamics. Understand the emotional well-being of your family members and specific guidance for your children.</p>
            </div>
          </article>

          <article class="home-prediction-card" data-reveal>
            <img src="assets/spiritual.png" alt="Spiritual growth and karma guidance">
            <div>
              <h3>Spiritual Growth &amp; Karma</h3>
              <p>Gain clarity on your spiritual journey and past karmas. Our Nadi remedies help you clear karmic blocks, enabling a deeper connection with your soul's purpose.</p>
            </div>
          </article>

          <article class="home-prediction-card" data-reveal>
            <img src="assets/travel.png" alt="Travel and foreign settling guidance">
            <div>
              <h3>Travel &amp; Foreign Settling</h3>
              <p>Get guidance on foreign travel opportunities, settling abroad, and the impact of long-term relocation. Learn how such transitions align with your life's destiny.</p>
            </div>
          </article>

          <article class="home-prediction-card" data-reveal>
            <img src="assets/education.png" alt="Education and learning guidance">
            <div>
              <h3>Education &amp; Learning</h3>
              <p>Receive predictions about your educational path, potential for higher studies, and career advancements in education. Get advice on overcoming obstacles in learning.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="home-testimonials-section" id="testimonials">
      <div class="home-testimonials-wrap">
        <div class="home-testimonials-heading" data-reveal>
          <p class="section-kicker">Testimonials</p>
          <h2>Trusted by Seekers Across the World</h2>
          <p>
            Hear from customers who experienced Nadi readings, spiritual
            guidance, and remedies with faith and clarity.
          </p>
        </div>

        <?php if (!$homeTestimonials): ?>
          <p class="reviews-empty-text" data-reveal>No testimonials added yet.</p>
        <?php else: ?>
          <div class="home-testimonials-grid" aria-label="Customer testimonials">
            <?php foreach ($homeTestimonials as $testimonial): ?>
              <?php $rating = (int) ($testimonial['rating'] ?? 5); ?>
              <article class="home-testimonial-card" data-reveal>
                <div class="review-rating" aria-label="<?php echo htmlspecialchars((string) $rating, ENT_QUOTES, 'UTF-8'); ?> out of 5 stars"><?php echo home_review_stars($rating); ?></div>
                <p><?php echo htmlspecialchars((string) $testimonial['review_text'], ENT_QUOTES, 'UTF-8'); ?></p>
                <span><?php echo htmlspecialchars((string) $testimonial['customer_name'], ENT_QUOTES, 'UTF-8'); ?>, <?php echo htmlspecialchars((string) $testimonial['customer_place'], ENT_QUOTES, 'UTF-8'); ?></span>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="home-testimonials-actions" data-reveal>
          <a class="hero-secondary" href="Reviews.php">Read More Reviews</a>
        </div>
      </div>
    </section>

    <section class="home-vaitheeswaran-section" aria-label="Vaitheeswaran Kovil">
      <div class="home-vaitheeswaran-wrap">
        <figure class="home-vaitheeswaran-image" data-reveal>
          <img src="assets/vaitheeswarankovil.png" alt="Vaitheeswaran Kovil temple">
        </figure>
      </div>
    </section>

    <section class="home-faq-section" id="faq">
      <div class="home-faq-wrap">
        <div class="home-faq-heading" data-reveal>
          <p class="section-kicker">FAQ</p>
          <h2>Frequently Asked Questions</h2>
          <p>
            Clear answers for seekers planning a Nadi reading, online
            consultation, or temple-based remedy.
          </p>
        </div>

        <div class="home-faq-list" aria-label="Frequently asked questions">
          <details class="home-faq-item" data-reveal open>
            <summary>What is Nadi astrology?</summary>
            <p>
              Nadi astrology is a traditional palm leaf reading system connected
              with ancient sages. It is used to offer guidance about life path,
              family, career, health, spiritual growth, and remedies.
            </p>
          </details>

          <details class="home-faq-item" data-reveal>
            <summary>How is my palm leaf identified?</summary>
            <p>
              The process usually begins with your thumb impression and basic
              details. The reader then verifies matching statements until the
              correct leaf is identified.
            </p>
          </details>

          <details class="home-faq-item" data-reveal>
            <summary>What details are needed before the reading?</summary>
            <p>
              Your thumb impression, name, birth details, and contact
              information help begin the search and prepare for the verification
              process.
            </p>
          </details>

          <details class="home-faq-item" data-reveal>
            <summary>How long does a Nadi reading take?</summary>
            <p>
              The timing can vary depending on leaf identification and the
              chapter selected. Booking ahead helps us plan the consultation
              without unnecessary waiting.
            </p>
          </details>

          <details class="home-faq-item" data-reveal>
            <summary>Can remedies be performed through the temple?</summary>
            <p>
              Yes. When remedies are advised, guidance can be given for suitable
              poojas, homam, or temple-based offerings according to the reading.
            </p>
          </details>
        </div>
      </div>
    </section>

    <section class="home-enquiry-section" id="enquire">
      <div class="home-enquiry-wrap" data-reveal>
        <p class="section-kicker">Enquire Now</p>
        <h2>Begin Your Nadi Reading Journey</h2>
        <p>
          Share your details with us and our team will guide you through the
          appointment, reading process, and available consultation options.
        </p>
        <div class="home-enquiry-actions">
          <a class="hero-primary" href="Contact.php#appointment">Book Appointment</a>
          <a class="hero-secondary" href="Contact.php">Contact Us</a>
        </div>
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
