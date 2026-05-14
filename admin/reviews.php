<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/listing.php';

admin_require_login();

$error = '';
$success = '';
$editingReview = null;
$search = admin_search_term();
$page = admin_page_number();
$perPage = 10;
$totalRows = 0;
$totalPages = 1;

try {
    if (isset($_GET['delete'])) {
        $deleteId = (int) $_GET['delete'];
        $delete = db()->prepare('DELETE FROM customer_reviews WHERE id = :id');
        $delete->execute(['id' => $deleteId]);

        if ($delete->rowCount() > 0) {
            $success = 'Review deleted successfully.';
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $reviewId = (int) ($_POST['review_id'] ?? 0);
        $customerName = trim((string) ($_POST['customer_name'] ?? ''));
        $customerPlace = trim((string) ($_POST['customer_place'] ?? ''));
        $reviewText = trim((string) ($_POST['review_text'] ?? ''));
        $rating = (int) ($_POST['rating'] ?? 5);
        $serviceType = trim((string) ($_POST['service_type'] ?? ''));
        $status = (string) ($_POST['status'] ?? 'published');
        $sortOrder = max(0, (int) ($_POST['sort_order'] ?? 0));

        if ($customerName === '' || $customerPlace === '' || $reviewText === '') {
            $error = 'Please fill name, place, and review content.';
        } else {
            $rating = min(5, max(1, $rating));
            $status = in_array($status, ['draft', 'published', 'hidden'], true) ? $status : 'published';
            $serviceType = $serviceType !== '' ? $serviceType : null;

            if ($reviewId > 0) {
                $statement = db()->prepare(
                    'UPDATE customer_reviews
                     SET customer_name = :customer_name,
                         customer_place = :customer_place,
                         review_text = :review_text,
                         rating = :rating,
                         service_type = :service_type,
                         display_label = :display_label,
                         status = :status,
                         sort_order = :sort_order,
                         updated_by = :updated_by
                     WHERE id = :id'
                );
                $statement->execute([
                    'customer_name' => $customerName,
                    'customer_place' => $customerPlace,
                    'review_text' => $reviewText,
                    'rating' => $rating,
                    'service_type' => $serviceType,
                    'display_label' => $customerName,
                    'status' => $status,
                    'sort_order' => $sortOrder,
                    'updated_by' => $_SESSION['agastya_admin_id'] ?? null,
                    'id' => $reviewId,
                ]);
                $success = 'Review updated successfully.';
            } else {
                $statement = db()->prepare(
                    'INSERT INTO customer_reviews
                     (customer_name, customer_place, review_text, rating, service_type, display_label, status, sort_order, created_by, updated_by)
                     VALUES
                     (:customer_name, :customer_place, :review_text, :rating, :service_type, :display_label, :status, :sort_order, :created_by, :updated_by)'
                );
                $statement->execute([
                    'customer_name' => $customerName,
                    'customer_place' => $customerPlace,
                    'review_text' => $reviewText,
                    'rating' => $rating,
                    'service_type' => $serviceType,
                    'display_label' => $customerName,
                    'status' => $status,
                    'sort_order' => $sortOrder,
                    'created_by' => $_SESSION['agastya_admin_id'] ?? null,
                    'updated_by' => $_SESSION['agastya_admin_id'] ?? null,
                ]);
                $success = 'Review added successfully.';
            }
        }
    }

    if (isset($_GET['edit'])) {
        $editId = (int) $_GET['edit'];
        $statement = db()->prepare('SELECT * FROM customer_reviews WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $editId]);
        $editingReview = $statement->fetch() ?: null;
    }

    $where = '';
    $params = [];

    if ($search !== '') {
        $where = 'WHERE customer_name LIKE :search
                  OR customer_place LIKE :search
                  OR review_text LIKE :search
                  OR service_type LIKE :search
                  OR status LIKE :search';
        $params['search'] = '%' . $search . '%';
    }

    $count = db()->prepare("SELECT COUNT(*) FROM customer_reviews {$where}");
    $count->execute($params);
    $totalRows = (int) $count->fetchColumn();
    $totalPages = admin_total_pages($totalRows, $perPage);
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $statement = db()->prepare(
        "SELECT id, customer_name, customer_place, review_text, rating, service_type, status, sort_order, created_at
         FROM customer_reviews
         {$where}
         ORDER BY sort_order ASC, created_at DESC
         LIMIT {$perPage} OFFSET {$offset}"
    );
    $statement->execute($params);
    $reviews = $statement->fetchAll();
} catch (Throwable $exception) {
    $reviews = [];
    $error = $error !== '' ? $error : 'Unable to load reviews. Please run the latest database migration and check database settings.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reviews | Shri Agastya Admin</title>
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
        <a href="dashboard.php">Dashboard</a>
        <a href="blog-posts.php">Blog Posts</a>
        <a class="is-active" href="reviews.php">Reviews</a>
        <a href="gallery.php">Photos</a>
        <a href="enquiries.php">Enquiries</a>
      </nav>

      <div class="admin-sidebar-actions">
        <a href="../Reviews.php" target="_blank" rel="noopener">View Reviews</a>
        <a href="logout.php">Logout</a>
      </div>
    </aside>

    <main class="admin-dashboard">
      <section class="admin-dashboard-hero">
        <p>Content Manager</p>
        <h1>Reviews</h1>
        <span>Add customer reviews with name, place, rating, and display order.</span>
      </section>

      <?php if ($error !== ''): ?>
        <div class="admin-alert" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <?php if ($success !== ''): ?>
        <div class="admin-success" role="status"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <section class="admin-form-panel">
        <h2><?php echo $editingReview ? 'Edit Review' : 'Add New Review'; ?></h2>
        <form class="admin-content-form" method="post" action="reviews.php">
          <input type="hidden" name="review_id" value="<?php echo htmlspecialchars((string) ($editingReview['id'] ?? 0), ENT_QUOTES, 'UTF-8'); ?>">

          <div class="admin-form-grid">
            <label>
              <span>Customer Name</span>
              <input name="customer_name" type="text" value="<?php echo htmlspecialchars((string) ($editingReview['customer_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
            </label>

            <label>
              <span>Place</span>
              <input name="customer_place" type="text" value="<?php echo htmlspecialchars((string) ($editingReview['customer_place'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
            </label>

            <label>
              <span>Rating</span>
              <select name="rating">
                <?php for ($ratingOption = 5; $ratingOption >= 1; $ratingOption--): ?>
                  <option value="<?php echo $ratingOption; ?>" <?php echo ((int) ($editingReview['rating'] ?? 5) === $ratingOption) ? 'selected' : ''; ?>><?php echo $ratingOption; ?> Star<?php echo $ratingOption === 1 ? '' : 's'; ?></option>
                <?php endfor; ?>
              </select>
            </label>

            <label>
              <span>Status</span>
              <select name="status">
                <option value="published" <?php echo (($editingReview['status'] ?? 'published') === 'published') ? 'selected' : ''; ?>>Published</option>
                <option value="draft" <?php echo (($editingReview['status'] ?? '') === 'draft') ? 'selected' : ''; ?>>Draft</option>
                <option value="hidden" <?php echo (($editingReview['status'] ?? '') === 'hidden') ? 'selected' : ''; ?>>Hidden</option>
              </select>
            </label>

            <label>
              <span>Service Type</span>
              <input name="service_type" type="text" value="<?php echo htmlspecialchars((string) ($editingReview['service_type'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
            </label>

            <label>
              <span>Sort Order</span>
              <input name="sort_order" type="number" min="0" value="<?php echo htmlspecialchars((string) ($editingReview['sort_order'] ?? 0), ENT_QUOTES, 'UTF-8'); ?>">
            </label>
          </div>

          <label>
            <span>Review Content</span>
            <textarea name="review_text" rows="6" required><?php echo htmlspecialchars((string) ($editingReview['review_text'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
          </label>

          <div class="admin-form-actions">
            <button type="submit"><?php echo $editingReview ? 'Update Review' : 'Add Review'; ?></button>
            <?php if ($editingReview): ?>
              <a href="reviews.php">Cancel Edit</a>
            <?php endif; ?>
          </div>
        </form>
      </section>

      <section class="admin-table-panel">
        <h2>Existing Reviews</h2>
        <div class="admin-list-tools">
          <form class="admin-search-form" method="get" action="reviews.php">
            <label>
              <span>Search reviews</span>
              <input name="search" type="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Name, place, status">
            </label>
            <button type="submit">Search</button>
            <?php if ($search !== ''): ?>
              <a href="reviews.php">Clear</a>
            <?php endif; ?>
          </form>
        </div>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Place</th>
                <th>Rating</th>
                <th>Status</th>
                <th>Order</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$reviews): ?>
                <tr>
                  <td colspan="6">No reviews added yet.</td>
                </tr>
              <?php endif; ?>

              <?php foreach ($reviews as $review): ?>
                <tr>
                  <td><?php echo htmlspecialchars((string) $review['customer_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string) $review['customer_place'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string) $review['rating'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string) $review['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string) $review['sort_order'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>
                    <div class="admin-table-actions">
                      <a href="reviews.php?edit=<?php echo (int) $review['id']; ?>">Edit</a>
                      <a class="is-danger" href="reviews.php?delete=<?php echo (int) $review['id']; ?>" onclick="return confirm('Delete this review?');">Delete</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php if ($totalPages > 1): ?>
          <nav class="admin-pagination" aria-label="Reviews pagination">
            <a class="<?php echo $page <= 1 ? 'is-disabled' : ''; ?>" href="<?php echo htmlspecialchars(admin_page_url('reviews.php', $page - 1, $search), ENT_QUOTES, 'UTF-8'); ?>">Previous</a>
            <span>Page <?php echo (int) $page; ?> of <?php echo (int) $totalPages; ?></span>
            <a class="<?php echo $page >= $totalPages ? 'is-disabled' : ''; ?>" href="<?php echo htmlspecialchars(admin_page_url('reviews.php', $page + 1, $search), ENT_QUOTES, 'UTF-8'); ?>">Next</a>
          </nav>
        <?php endif; ?>
      </section>
    </main>
  </div>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
