<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/listing.php';

admin_require_login();

$error = '';
$success = '';
$search = admin_search_term();
$page = admin_page_number();
$perPage = 10;
$totalRows = 0;
$totalPages = 1;

if (isset($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];

    if ($deleteId > 0) {
        try {
            $delete = db()->prepare('DELETE FROM enquiries WHERE id = :id');
            $delete->execute(['id' => $deleteId]);
            $success = 'Enquiry deleted successfully.';
        } catch (Throwable $exception) {
            $error = 'Unable to delete enquiry. Please try again.';
        }
    }
}

function enquiry_location(?string $message): string
{
    $message = trim((string) $message);

    if ($message === '') {
        return '';
    }

    foreach (preg_split('/\R/', $message) ?: [] as $line) {
        $line = trim($line);

        if (stripos($line, 'Location:') === 0) {
            return trim(substr($line, strlen('Location:')));
        }
    }

    return '';
}

function enquiry_message_without_location(?string $message): string
{
    $message = trim((string) $message);

    if ($message === '') {
        return '';
    }

    $lines = [];

    foreach (preg_split('/\R/', $message) ?: [] as $line) {
        $trimmedLine = trim($line);

        if ($trimmedLine === '' || stripos($trimmedLine, 'Location:') === 0) {
            continue;
        }

        if (stripos($trimmedLine, 'Message:') === 0) {
            $trimmedLine = trim(substr($trimmedLine, strlen('Message:')));
        }

        $lines[] = $trimmedLine;
    }

    return implode("\n", $lines);
}

try {
    $where = '';
    $params = [];

    if ($search !== '') {
        $where = 'WHERE e.name LIKE :search
                  OR e.phone LIKE :search
                  OR e.email LIKE :search
                  OR e.service_interest LIKE :search
                  OR e.message LIKE :search';
        $params['search'] = '%' . $search . '%';
    }

    $count = db()->prepare("SELECT COUNT(*) FROM enquiries e {$where}");
    $count->execute($params);
    $totalRows = (int) $count->fetchColumn();
    $totalPages = admin_total_pages($totalRows, $perPage);
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $statement = db()->prepare(
        "SELECT e.id,
                e.name,
                e.phone,
                e.email,
                e.service_interest,
                e.message,
                e.status AS enquiry_status,
                e.admin_notes,
                e.created_at
         FROM enquiries e
         {$where}
         ORDER BY e.created_at DESC
         LIMIT {$perPage} OFFSET {$offset}"
    );
    $statement->execute($params);
    $enquiries = $statement->fetchAll();
} catch (Throwable $exception) {
    $enquiries = [];
    $error = $error !== '' ? $error : 'Unable to load enquiries. Please check database settings.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Enquiries | Shri Agastya Admin</title>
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
        <a href="reviews.php">Reviews</a>
        <a href="gallery.php">Photos</a>
        <a class="is-active" href="enquiries.php">Enquiries</a>
      </nav>

      <div class="admin-sidebar-actions">
        <a href="logout.php">Logout</a>
      </div>
    </aside>

    <main class="admin-dashboard">
      <section class="admin-dashboard-hero">
        <p>Contact Manager</p>
        <h1>Enquiries</h1>
        <span>View appointment requests submitted from the contact page.</span>
      </section>

      <?php if ($error !== ''): ?>
        <div class="admin-alert" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <?php if ($success !== ''): ?>
        <div class="admin-success" role="status"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <section class="admin-table-panel">
        <h2>Contact Requests</h2>
        <div class="admin-list-tools">
          <form class="admin-search-form" method="get" action="enquiries.php">
            <label>
              <span>Search enquiries</span>
              <input name="search" type="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Name, phone, location, service">
            </label>
            <button type="submit">Search</button>
            <?php if ($search !== ''): ?>
              <a href="enquiries.php">Clear</a>
            <?php endif; ?>
          </form>
        </div>
        <div class="admin-table-wrap">
          <table class="admin-table admin-enquiry-table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Phone Number</th>
                <th>Location</th>
                <th>Service</th>
                <th>Message</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$enquiries): ?>
                <tr>
                  <td colspan="6">No enquiries submitted yet.</td>
                </tr>
              <?php endif; ?>

              <?php foreach ($enquiries as $enquiry): ?>
                <tr>
                  <td>
                    <strong><?php echo htmlspecialchars((string) $enquiry['name'], ENT_QUOTES, 'UTF-8'); ?></strong><br>
                    <?php echo htmlspecialchars((string) ($enquiry['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?><br>
                    <small><?php echo htmlspecialchars((string) date('Y-m-d H:i', strtotime((string) $enquiry['created_at'])), ENT_QUOTES, 'UTF-8'); ?></small>
                  </td>
                  <td><?php echo htmlspecialchars((string) $enquiry['phone'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars(enquiry_location($enquiry['message'] ?? null), ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string) ($enquiry['service_interest'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo nl2br(htmlspecialchars(enquiry_message_without_location($enquiry['message'] ?? null), ENT_QUOTES, 'UTF-8')); ?></td>
                  <td>
                    <div class="admin-table-actions">
                      <a class="is-danger" href="enquiries.php?delete=<?php echo (int) $enquiry['id']; ?>" onclick="return confirm('Delete this enquiry?');">Delete</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php if ($totalPages > 1): ?>
          <nav class="admin-pagination" aria-label="Enquiries pagination">
            <a class="<?php echo $page <= 1 ? 'is-disabled' : ''; ?>" href="<?php echo htmlspecialchars(admin_page_url('enquiries.php', $page - 1, $search), ENT_QUOTES, 'UTF-8'); ?>">Previous</a>
            <span>Page <?php echo (int) $page; ?> of <?php echo (int) $totalPages; ?></span>
            <a class="<?php echo $page >= $totalPages ? 'is-disabled' : ''; ?>" href="<?php echo htmlspecialchars(admin_page_url('enquiries.php', $page + 1, $search), ENT_QUOTES, 'UTF-8'); ?>">Next</a>
          </nav>
        <?php endif; ?>
      </section>
    </main>
  </div>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
