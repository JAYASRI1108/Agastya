<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/listing.php';

admin_require_login();

$error = '';
$success = '';
$editingPhoto = null;
$search = admin_search_term();
$page = admin_page_number();
$perPage = 10;
$totalRows = 0;
$totalPages = 1;

function gallery_upload_image(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        throw new RuntimeException('Please upload an image.');
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed.');
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $mimeType = mime_content_type((string) $file['tmp_name']);

    if (!isset($allowedTypes[$mimeType])) {
        throw new RuntimeException('Only JPG, PNG, and WEBP images are allowed.');
    }

    $imageSize = getimagesize((string) $file['tmp_name']);

    if ($imageSize === false) {
        throw new RuntimeException('Unable to read image size.');
    }

    $uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'gallery';

    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
        throw new RuntimeException('Unable to create gallery upload folder.');
    }

    $fileName = 'gallery-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowedTypes[$mimeType];
    $relativePath = 'assets/uploads/gallery/' . $fileName;
    $targetPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

    if (!move_uploaded_file((string) $file['tmp_name'], $targetPath)) {
        throw new RuntimeException('Unable to save uploaded image.');
    }

    return [
        'file_name' => $fileName,
        'file_path' => $relativePath,
        'mime_type' => $mimeType,
        'image_width' => (int) $imageSize[0],
        'image_height' => (int) $imageSize[1],
    ];
}

try {
    if (isset($_GET['delete'])) {
        $deleteId = (int) $_GET['delete'];
        $statement = db()->prepare("SELECT file_path FROM media_files WHERE id = :id AND module = 'gallery' LIMIT 1");
        $statement->execute(['id' => $deleteId]);
        $photoToDelete = $statement->fetch();

        if ($photoToDelete) {
            $delete = db()->prepare("DELETE FROM media_files WHERE id = :id AND module = 'gallery'");
            $delete->execute(['id' => $deleteId]);

            $imagePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, (string) $photoToDelete['file_path']);

            if (is_file($imagePath)) {
                unlink($imagePath);
            }

            $success = 'Photo deleted successfully.';
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $photoId = (int) ($_POST['photo_id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        $altText = trim((string) ($_POST['alt_text'] ?? ''));
        $status = (string) ($_POST['status'] ?? 'published');
        $sortOrder = max(0, (int) ($_POST['sort_order'] ?? 0));

        if ($title === '') {
            $error = 'Please fill photo title.';
        } else {
            $status = in_array($status, ['draft', 'published', 'hidden'], true) ? $status : 'published';
            $altText = $altText !== '' ? $altText : $title;

            if ($photoId > 0) {
                $statement = db()->prepare(
                    "UPDATE media_files
                     SET title = :title,
                         alt_text = :alt_text,
                         status = :status,
                         sort_order = :sort_order
                     WHERE id = :id AND module = 'gallery'"
                );
                $statement->execute([
                    'title' => $title,
                    'alt_text' => $altText,
                    'status' => $status,
                    'sort_order' => $sortOrder,
                    'id' => $photoId,
                ]);
                $success = 'Photo updated successfully.';
            } else {
                $uploaded = gallery_upload_image($_FILES['gallery_image'] ?? []);
                $statement = db()->prepare(
                    'INSERT INTO media_files
                     (file_name, file_path, file_type, mime_type, alt_text, title, module, status, sort_order, image_width, image_height, uploaded_by)
                     VALUES
                     (:file_name, :file_path, :file_type, :mime_type, :alt_text, :title, :module, :status, :sort_order, :image_width, :image_height, :uploaded_by)'
                );
                $statement->execute([
                    'file_name' => $uploaded['file_name'],
                    'file_path' => $uploaded['file_path'],
                    'file_type' => 'image',
                    'mime_type' => $uploaded['mime_type'],
                    'alt_text' => $altText,
                    'title' => $title,
                    'module' => 'gallery',
                    'status' => $status,
                    'sort_order' => $sortOrder,
                    'image_width' => $uploaded['image_width'],
                    'image_height' => $uploaded['image_height'],
                    'uploaded_by' => $_SESSION['agastya_admin_id'] ?? null,
                ]);
                $success = 'Photo uploaded successfully.';
            }
        }
    }

    if (isset($_GET['edit'])) {
        $editId = (int) $_GET['edit'];
        $statement = db()->prepare("SELECT * FROM media_files WHERE id = :id AND module = 'gallery' LIMIT 1");
        $statement->execute(['id' => $editId]);
        $editingPhoto = $statement->fetch() ?: null;
    }

    $where = "WHERE module = 'gallery' AND file_type = 'image'";
    $params = [];

    if ($search !== '') {
        $where .= ' AND (title LIKE :search OR alt_text LIKE :search OR status LIKE :search OR file_name LIKE :search)';
        $params['search'] = '%' . $search . '%';
    }

    $count = db()->prepare("SELECT COUNT(*) FROM media_files {$where}");
    $count->execute($params);
    $totalRows = (int) $count->fetchColumn();
    $totalPages = admin_total_pages($totalRows, $perPage);
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $statement = db()->prepare(
        "SELECT id, file_path, title, alt_text, status, sort_order, image_width, image_height, created_at
         FROM media_files
         {$where}
         ORDER BY sort_order ASC, created_at DESC
         LIMIT {$perPage} OFFSET {$offset}"
    );
    $statement->execute($params);
    $photos = $statement->fetchAll();
} catch (Throwable $exception) {
    $photos = [];
    $error = $error !== '' ? $error : 'Unable to load gallery photos. Please run the latest database migration and check database settings.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gallery Photos | Shri Agastya Admin</title>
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
        <a class="is-active" href="gallery.php">Photos</a>
        <a href="enquiries.php">Enquiries</a>
      </nav>

      <div class="admin-sidebar-actions">
        <a href="../gallery.php" target="_blank" rel="noopener">View Gallery</a>
        <a href="logout.php">Logout</a>
      </div>
    </aside>

    <main class="admin-dashboard">
      <section class="admin-dashboard-hero">
        <p>Media Manager</p>
        <h1>Gallery Photos</h1>
        <span>Upload photos for the public gallery. Each photo keeps its original shape.</span>
      </section>

      <?php if ($error !== ''): ?>
        <div class="admin-alert" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <?php if ($success !== ''): ?>
        <div class="admin-success" role="status"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <section class="admin-form-panel">
        <h2><?php echo $editingPhoto ? 'Edit Photo' : 'Upload Photo'; ?></h2>
        <form class="admin-content-form" method="post" action="gallery.php" enctype="multipart/form-data">
          <input type="hidden" name="photo_id" value="<?php echo htmlspecialchars((string) ($editingPhoto['id'] ?? 0), ENT_QUOTES, 'UTF-8'); ?>">

          <div class="admin-form-grid">
            <label>
              <span>Title</span>
              <input name="title" type="text" value="<?php echo htmlspecialchars((string) ($editingPhoto['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
            </label>

            <label>
              <span>Alt Text</span>
              <input name="alt_text" type="text" value="<?php echo htmlspecialchars((string) ($editingPhoto['alt_text'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
            </label>

            <label>
              <span>Status</span>
              <select name="status">
                <option value="published" <?php echo (($editingPhoto['status'] ?? 'published') === 'published') ? 'selected' : ''; ?>>Published</option>
                <option value="draft" <?php echo (($editingPhoto['status'] ?? '') === 'draft') ? 'selected' : ''; ?>>Draft</option>
                <option value="hidden" <?php echo (($editingPhoto['status'] ?? '') === 'hidden') ? 'selected' : ''; ?>>Hidden</option>
              </select>
            </label>

            <label>
              <span>Sort Order</span>
              <input name="sort_order" type="number" min="0" value="<?php echo htmlspecialchars((string) ($editingPhoto['sort_order'] ?? 0), ENT_QUOTES, 'UTF-8'); ?>">
            </label>

            <?php if (!$editingPhoto): ?>
              <label>
                <span>Upload Image</span>
                <input name="gallery_image" type="file" accept="image/jpeg,image/png,image/webp" required>
              </label>
            <?php endif; ?>
          </div>

          <?php if ($editingPhoto && !empty($editingPhoto['file_path'])): ?>
            <div class="admin-current-image">
              <span>Current Photo</span>
              <img src="../<?php echo htmlspecialchars((string) $editingPhoto['file_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
            </div>
          <?php endif; ?>

          <div class="admin-form-actions">
            <button type="submit"><?php echo $editingPhoto ? 'Update Photo' : 'Upload Photo'; ?></button>
            <?php if ($editingPhoto): ?>
              <a href="gallery.php">Cancel Edit</a>
            <?php endif; ?>
          </div>
        </form>
      </section>

      <section class="admin-table-panel">
        <h2>Existing Photos</h2>
        <div class="admin-list-tools">
          <form class="admin-search-form" method="get" action="gallery.php">
            <label>
              <span>Search photos</span>
              <input name="search" type="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Title, alt text, status">
            </label>
            <button type="submit">Search</button>
            <?php if ($search !== ''): ?>
              <a href="gallery.php">Clear</a>
            <?php endif; ?>
          </form>
        </div>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Photo</th>
                <th>Title</th>
                <th>Size</th>
                <th>Status</th>
                <th>Order</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$photos): ?>
                <tr>
                  <td colspan="6">No gallery photos uploaded yet.</td>
                </tr>
              <?php endif; ?>

              <?php foreach ($photos as $photo): ?>
                <tr>
                  <td><img class="admin-table-thumb" src="../<?php echo htmlspecialchars((string) $photo['file_path'], ENT_QUOTES, 'UTF-8'); ?>" alt=""></td>
                  <td><?php echo htmlspecialchars((string) $photo['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string) ($photo['image_width'] ?? ''), ENT_QUOTES, 'UTF-8'); ?> x <?php echo htmlspecialchars((string) ($photo['image_height'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string) $photo['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string) $photo['sort_order'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>
                    <div class="admin-table-actions">
                      <a href="gallery.php?edit=<?php echo (int) $photo['id']; ?>">Edit</a>
                      <a class="is-danger" href="gallery.php?delete=<?php echo (int) $photo['id']; ?>" onclick="return confirm('Delete this photo?');">Delete</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php if ($totalPages > 1): ?>
          <nav class="admin-pagination" aria-label="Photos pagination">
            <a class="<?php echo $page <= 1 ? 'is-disabled' : ''; ?>" href="<?php echo htmlspecialchars(admin_page_url('gallery.php', $page - 1, $search), ENT_QUOTES, 'UTF-8'); ?>">Previous</a>
            <span>Page <?php echo (int) $page; ?> of <?php echo (int) $totalPages; ?></span>
            <a class="<?php echo $page >= $totalPages ? 'is-disabled' : ''; ?>" href="<?php echo htmlspecialchars(admin_page_url('gallery.php', $page + 1, $search), ENT_QUOTES, 'UTF-8'); ?>">Next</a>
          </nav>
        <?php endif; ?>
      </section>
    </main>
  </div>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
