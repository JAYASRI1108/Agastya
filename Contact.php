<?php
declare(strict_types=1);

$formError = '';
$formSuccess = '';
$formValues = [
    'name' => '',
    'phone' => '',
    'email' => '',
    'location' => '',
    'service' => 'Nadi Services',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formValues = [
        'name' => trim((string) ($_POST['name'] ?? '')),
        'phone' => trim((string) ($_POST['phone'] ?? '')),
        'email' => trim((string) ($_POST['email'] ?? '')),
        'location' => trim((string) ($_POST['location'] ?? '')),
        'service' => trim((string) ($_POST['service'] ?? 'Nadi Services')),
        'message' => trim((string) ($_POST['message'] ?? '')),
    ];

    if ($formValues['name'] === '' || $formValues['phone'] === '') {
        $formError = 'Please enter your name and phone number.';
    } elseif ($formValues['email'] !== '' && !filter_var($formValues['email'], FILTER_VALIDATE_EMAIL)) {
        $formError = 'Please enter a valid email address.';
    } elseif (!in_array($formValues['service'], ['Nadi Services', 'Homam'], true)) {
        $formError = 'Please choose a valid service.';
    } else {
        try {
            require __DIR__ . '/admin/includes/db.php';

            $pdo = db();
            $pdo->beginTransaction();

            $messageParts = [];

            if ($formValues['location'] !== '') {
                $messageParts[] = 'Location: ' . $formValues['location'];
            }

            if ($formValues['message'] !== '') {
                $messageParts[] = 'Message: ' . $formValues['message'];
            }

            $storedMessage = implode("\n\n", $messageParts);

            $enquiry = $pdo->prepare(
                'INSERT INTO enquiries (name, phone, email, service_interest, message, status)
                 VALUES (:name, :phone, :email, :service_interest, :message, :status)'
            );
            $enquiry->execute([
                'name' => $formValues['name'],
                'phone' => $formValues['phone'],
                'email' => $formValues['email'] !== '' ? $formValues['email'] : null,
                'service_interest' => $formValues['service'],
                'message' => $storedMessage !== '' ? $storedMessage : null,
                'status' => 'new',
            ]);

            $enquiryId = (int) $pdo->lastInsertId();
            $appointment = $pdo->prepare(
                'INSERT INTO appointments (enquiry_id, customer_name, phone, email, service_name, mode, status, notes)
                 VALUES (:enquiry_id, :customer_name, :phone, :email, :service_name, :mode, :status, :notes)'
            );
            $appointment->execute([
                'enquiry_id' => $enquiryId,
                'customer_name' => $formValues['name'],
                'phone' => $formValues['phone'],
                'email' => $formValues['email'] !== '' ? $formValues['email'] : null,
                'service_name' => $formValues['service'],
                'mode' => 'in_person',
                'status' => 'pending',
                'notes' => $storedMessage !== '' ? $storedMessage : null,
            ]);

            $pdo->commit();

            $formSuccess = 'Thank you. Your appointment request has been received.';
            $formValues = [
                'name' => '',
                'phone' => '',
                'email' => '',
                'location' => '',
                'service' => 'Nadi Services',
                'message' => '',
            ];
        } catch (Throwable $exception) {
            if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $formError = 'Unable to submit your request right now. Please call us directly.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact | Shri Agastya Saptarishi Nadi Jothidam</title>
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

  <main class="contact-page">
    <section class="service-hero contact-hero">
      <span class="mandala-decor mandala-decor-left" aria-hidden="true"></span>
      <span class="mandala-decor mandala-decor-right" aria-hidden="true"></span>
      <div class="service-hero-copy" data-reveal>
        <p class="section-kicker">Contact</p>
        <h1>Connect With Shri Agastya Saptarishi Nadi Jothidam</h1>
        <p>
          Visit our head office at Vaitheeswaran Kovil or contact us for Nadi
          readings, remedies, Homam services, and online consultations.
        </p>
      </div>
    </section>

    <section class="contact-section" id="contact">
      <div class="service-container">
        <div class="contact-grid">
          <article class="contact-card contact-head-office" data-reveal>
            <p class="section-kicker">Head Office</p>
            <h2>Natesa Nayanar</h2>
            <address>
              First Main Road,<br>
              Vaitheeswaran Kovil,<br>
              Mayiladuthurai District,<br>
              Tamilnadu 609117
            </address>
            <div class="contact-actions">
              <a class="hero-primary" href="tel:+919384734359">9384734359</a>
              <a class="hero-secondary" href="mailto:agasthiyasaptarishi100@gmail.com">Email Us</a>
            </div>
          </article>

          <article class="contact-card" data-reveal>
            <p class="section-kicker">Direct Contact</p>
            <h2>Appointment Support</h2>
            <dl class="contact-list">
              <div>
                <dt>Phone</dt>
                <dd><a href="tel:+919384734359">+91 93847 34359</a></dd>
              </div>
              <div>
                <dt>Email</dt>
                <dd><a href="mailto:agasthiyasaptarishi100@gmail.com">agasthiyasaptarishi100@gmail.com</a></dd>
              </div>
            </dl>
          </article>
        </div>

        <div class="contact-location-grid">
          <article class="contact-card" data-reveal>
            <p class="section-kicker">Branches</p>
            <h2>Available In India</h2>
            <div class="contact-chip-grid" aria-label="Branch locations">
              <span>Chennai</span>
              <span>Haryana</span>
              <span>Karnataka</span>
              <span>Pune</span>
              <span>Hyderabad</span>
              <span>Andhra Pradesh</span>
              <span>Delhi</span>
            </div>
          </article>

          <article class="contact-card" data-reveal>
            <p class="section-kicker">Other Countries</p>
            <h2>International Guidance</h2>
            <div class="contact-chip-grid" aria-label="International locations">
              <span>Malaysia</span>
              <span>Singapore</span>
              <span>Canada</span>
              <span>London</span>
            </div>
          </article>
        </div>

        <section class="appointment-panel" id="appointment" data-reveal>
          <div class="appointment-copy">
            <p class="section-kicker">Book Appointment</p>
            <h2>Share Your Details</h2>
            <p>
              Our team will contact you for consultation timing, reading mode,
              and service details.
            </p>
          </div>

          <div class="appointment-form-wrap">
            <?php if ($formError !== ''): ?>
              <div class="contact-form-alert is-error" role="alert"><?php echo htmlspecialchars($formError, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if ($formSuccess !== ''): ?>
              <div class="contact-form-alert is-success" role="status"><?php echo htmlspecialchars($formSuccess, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form class="appointment-form" action="Contact.php#appointment" method="post">
              <div class="appointment-form-grid">
                <label>
                  <span>Name</span>
                  <input type="text" name="name" value="<?php echo htmlspecialchars($formValues['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </label>
                <label>
                  <span>Phone</span>
                  <input type="tel" name="phone" value="<?php echo htmlspecialchars($formValues['phone'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </label>
                <label>
                  <span>Email</span>
                  <input type="email" name="email" value="<?php echo htmlspecialchars($formValues['email'], ENT_QUOTES, 'UTF-8'); ?>">
                </label>
                <label>
                  <span>Location</span>
                  <input type="text" name="location" value="<?php echo htmlspecialchars($formValues['location'], ENT_QUOTES, 'UTF-8'); ?>">
                </label>
                <label>
                  <span>Service</span>
                  <select name="service">
                    <option value="Nadi Services" <?php echo $formValues['service'] === 'Nadi Services' ? 'selected' : ''; ?>>Nadi Services</option>
                    <option value="Homam" <?php echo $formValues['service'] === 'Homam' ? 'selected' : ''; ?>>Homam</option>
                  </select>
                </label>
              </div>
              <label>
                <span>Message</span>
                <textarea name="message" rows="5"><?php echo htmlspecialchars($formValues['message'], ENT_QUOTES, 'UTF-8'); ?></textarea>
              </label>
              <button type="submit">Send Appointment Request</button>
            </form>
          </div>
        </section>

        <section class="contact-map-panel" aria-label="Head office location map" data-reveal>
          <div class="contact-map-copy">
            <p class="section-kicker">Location Map</p>
            <h2>Vaitheeswaran Kovil Head Office</h2>
          </div>
          <iframe
            src="https://www.google.com/maps?q=Vaitheeswaran%20Kovil%2C%20Mayiladuthurai%20District%2C%20Tamilnadu%20609117&output=embed"
            title="Shri Agastya head office map"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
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
