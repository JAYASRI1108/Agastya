<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/listing.php';

admin_require_login();

$error = '';
$success = '';
$editingPost = null;
$search = admin_search_term();
$page = admin_page_number();
$perPage = 10;
$totalRows = 0;
$totalPages = 1;

function blog_slug(string $title): string
{
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?: '';
    $slug = trim($slug, '-');

    return $slug !== '' ? $slug : 'blog-post';
}

function blog_unique_slug(PDO $pdo, string $title): string
{
    $base = blog_slug($title);
    $slug = $base;
    $counter = 2;

    while (true) {
        $statement = $pdo->prepare('SELECT id FROM blog_posts WHERE slug = :slug LIMIT 1');
        $statement->execute(['slug' => $slug]);

        if (!$statement->fetch()) {
            return $slug;
        }

        $slug = $base . '-' . $counter;
        $counter++;
    }
}

function blog_upload_image(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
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

    $fileName = 'blog-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowedTypes[$mimeType];
    $relativePath = 'assets/uploads/blog/' . $fileName;
    $targetPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

    if (!move_uploaded_file((string) $file['tmp_name'], $targetPath)) {
        throw new RuntimeException('Unable to save uploaded image.');
    }

    return $relativePath;
}

try {
    if (isset($_GET['delete'])) {
        $deleteId = (int) $_GET['delete'];
        $statement = db()->prepare('SELECT featured_image FROM blog_posts WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $deleteId]);
        $postToDelete = $statement->fetch();

        if ($postToDelete) {
            $delete = db()->prepare('DELETE FROM blog_posts WHERE id = :id');
            $delete->execute(['id' => $deleteId]);

            if (!empty($postToDelete['featured_image'])) {
                $imagePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, (string) $postToDelete['featured_image']);

                if (is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            $success = 'Blog post deleted successfully.';
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $postId = (int) ($_POST['post_id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        $excerpt = trim((string) ($_POST['excerpt'] ?? ''));
        $content = trim((string) ($_POST['content'] ?? ''));
        $publishedAt = trim((string) ($_POST['published_at'] ?? ''));
        $status = (string) ($_POST['status'] ?? 'published');

        if ($title === '' || $excerpt === '' || $content === '' || $publishedAt === '') {
            $error = 'Please fill title, date, excerpt, and content.';
        } elseif ($postId === 0 && (($_FILES['featured_image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE)) {
            $error = 'Please upload a blog image.';
        } else {
            $imagePath = blog_upload_image($_FILES['featured_image'] ?? []);
            $status = in_array($status, ['draft', 'published'], true) ? $status : 'published';

            if ($postId > 0) {
                $current = db()->prepare('SELECT featured_image FROM blog_posts WHERE id = :id LIMIT 1');
                $current->execute(['id' => $postId]);
                $currentPost = $current->fetch();

                if (!$currentPost) {
                    $error = 'Blog post not found.';
                } else {
                    if ($imagePath !== null && !empty($currentPost['featured_image'])) {
                        $oldImagePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, (string) $currentPost['featured_image']);

                        if (is_file($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }

                    $statement = db()->prepare(
                        'UPDATE blog_posts
                         SET title = :title,
                             excerpt = :excerpt,
                             content = :content,
                             featured_image = COALESCE(:featured_image, featured_image),
                             status = :status,
                             published_at = :published_at,
                             updated_by = :updated_by
                         WHERE id = :id'
                    );
                    $statement->execute([
                        'title' => $title,
                        'excerpt' => $excerpt,
                        'content' => $content,
                        'featured_image' => $imagePath,
                        'status' => $status,
                        'published_at' => $publishedAt,
                        'updated_by' => $_SESSION['agastya_admin_id'] ?? null,
                        'id' => $postId,
                    ]);
                    $success = 'Blog post updated successfully.';
                }
            } else {
                $slug = blog_unique_slug(db(), $title);
                $statement = db()->prepare(
                    'INSERT INTO blog_posts
                     (title, slug, excerpt, content, featured_image, status, published_at, created_by, updated_by)
                     VALUES
                     (:title, :slug, :excerpt, :content, :featured_image, :status, :published_at, :created_by, :updated_by)'
                );
                $statement->execute([
                    'title' => $title,
                    'slug' => $slug,
                    'excerpt' => $excerpt,
                    'content' => $content,
                    'featured_image' => $imagePath,
                    'status' => $status,
                    'published_at' => $publishedAt,
                    'created_by' => $_SESSION['agastya_admin_id'] ?? null,
                    'updated_by' => $_SESSION['agastya_admin_id'] ?? null,
                ]);
                $success = 'Blog post added successfully.';
            }
        }
    }

    if (isset($_GET['edit'])) {
        $editId = (int) $_GET['edit'];
        $statement = db()->prepare('SELECT * FROM blog_posts WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $editId]);
        $editingPost = $statement->fetch() ?: null;
    }

    $where = '';
    $params = [];

    if ($search !== '') {
        $where = 'WHERE title LIKE :search OR excerpt LIKE :search OR content LIKE :search OR status LIKE :search';
        $params['search'] = '%' . $search . '%';
    }

    $count = db()->prepare("SELECT COUNT(*) FROM blog_posts {$where}");
    $count->execute($params);
    $totalRows = (int) $count->fetchColumn();
    $totalPages = admin_total_pages($totalRows, $perPage);
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $statement = db()->prepare(
        "SELECT id, title, slug, featured_image, status, published_at, created_at
         FROM blog_posts
         {$where}
         ORDER BY COALESCE(published_at, created_at) DESC
         LIMIT {$perPage} OFFSET {$offset}"
    );
    $statement->execute($params);
    $posts = $statement->fetchAll();
} catch (Throwable $exception) {
    $posts = [];
    $error = $error !== '' ? $error : 'Unable to load blog posts. Please check database settings.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog Posts | Shri Agastya Admin</title>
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
        <a class="is-active" href="blog-posts.php">Blog Posts</a>
        <a href="reviews.php">Reviews</a>
        <a href="gallery.php">Photos</a>
        <a href="enquiries.php">Enquiries</a>
      </nav>

      <div class="admin-sidebar-actions">
        <a href="../Blog.php" target="_blank" rel="noopener">View Blog</a>
        <a href="logout.php">Logout</a>
      </div>
    </aside>

    <main class="admin-dashboard">
      <section class="admin-dashboard-hero">
        <p>Content Manager</p>
        <h1>Blog Posts</h1>
        <span>Add blog cards with image, date, heading, excerpt, and full content.</span>
      </section>

      <?php if ($error !== ''): ?>
        <div class="admin-alert" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <?php if ($success !== ''): ?>
        <div class="admin-success" role="status"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <section class="admin-form-panel">
        <h2><?php echo $editingPost ? 'Edit Blog' : 'Add New Blog'; ?></h2>
        <form class="admin-content-form" method="post" action="blog-posts.php" enctype="multipart/form-data">
          <input type="hidden" name="post_id" value="<?php echo htmlspecialchars((string) ($editingPost['id'] ?? 0), ENT_QUOTES, 'UTF-8'); ?>">

          <div class="admin-form-grid">
            <label>
              <span>Title / Heading</span>
              <input name="title" type="text" value="<?php echo htmlspecialchars((string) ($editingPost['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
            </label>

            <label>
              <span>Date</span>
              <input name="published_at" type="date" value="<?php echo htmlspecialchars((string) (isset($editingPost['published_at']) ? date('Y-m-d', strtotime((string) $editingPost['published_at'])) : ''), ENT_QUOTES, 'UTF-8'); ?>" required>
            </label>

            <label>
              <span>Status</span>
              <select name="status">
                <option value="published" <?php echo (($editingPost['status'] ?? 'published') === 'published') ? 'selected' : ''; ?>>Published</option>
                <option value="draft" <?php echo (($editingPost['status'] ?? '') === 'draft') ? 'selected' : ''; ?>>Draft</option>
              </select>
            </label>

            <label>
              <span>Upload Image</span>
              <input name="featured_image" type="file" accept="image/jpeg,image/png,image/webp" <?php echo $editingPost ? '' : 'required'; ?>>
            </label>
          </div>

          <?php if ($editingPost && !empty($editingPost['featured_image'])): ?>
            <div class="admin-current-image">
              <span>Current Image</span>
              <img src="../<?php echo htmlspecialchars((string) $editingPost['featured_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
            </div>
          <?php endif; ?>

          <label>
            <span>Short Content / Card Text</span>
            <textarea name="excerpt" rows="4" required><?php echo htmlspecialchars((string) ($editingPost['excerpt'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
          </label>

          <label>
            <span>Detailed Content</span>
            <textarea name="content" rows="10" required><?php echo htmlspecialchars((string) ($editingPost['content'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
          </label>

          <div class="admin-form-actions">
            <button type="submit"><?php echo $editingPost ? 'Update Blog' : 'Add Blog'; ?></button>
            <?php if ($editingPost): ?>
              <a href="blog-posts.php">Cancel Edit</a>
            <?php endif; ?>
          </div>
        </form>
      </section>

      <section class="admin-table-panel">
        <h2>Existing Blogs</h2>
        <div class="admin-list-tools">
          <form class="admin-search-form" method="get" action="blog-posts.php">
            <label>
              <span>Search blogs</span>
              <input name="search" type="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Title, content, status">
            </label>
            <button type="submit">Search</button>
            <?php if ($search !== ''): ?>
              <a href="blog-posts.php">Clear</a>
            <?php endif; ?>
          </form>
        </div>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Image</th>
                <th>Title</th>
                  <th>Date</th>
                  <th>Status</th>
                  <th>Frontend</th>
                  <th>Actions</th>
                </tr>
              </thead>
            <tbody>
              <?php if (!$posts): ?>
                <tr>
                  <td colspan="6">No blog posts added yet.</td>
                </tr>
              <?php endif; ?>

              <?php foreach ($posts as $post): ?>
                <tr>
                  <td>
                    <?php if (!empty($post['featured_image'])): ?>
                      <img class="admin-table-thumb" src="../<?php echo htmlspecialchars((string) $post['featured_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
                    <?php else: ?>
                      -
                    <?php endif; ?>
                  </td>
                  <td><?php echo htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string) date('Y-m-d', strtotime((string) $post['published_at'])), ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars((string) $post['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><a href="../blog-detail.php?slug=<?php echo urlencode((string) $post['slug']); ?>" target="_blank" rel="noopener">Open</a></td>
                  <td>
                    <div class="admin-table-actions">
                      <a href="blog-posts.php?edit=<?php echo (int) $post['id']; ?>">Edit</a>
                      <a class="is-danger" href="blog-posts.php?delete=<?php echo (int) $post['id']; ?>" onclick="return confirm('Delete this blog post?');">Delete</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php if ($totalPages > 1): ?>
          <nav class="admin-pagination" aria-label="Blog pagination">
            <a class="<?php echo $page <= 1 ? 'is-disabled' : ''; ?>" href="<?php echo htmlspecialchars(admin_page_url('blog-posts.php', $page - 1, $search), ENT_QUOTES, 'UTF-8'); ?>">Previous</a>
            <span>Page <?php echo (int) $page; ?> of <?php echo (int) $totalPages; ?></span>
            <a class="<?php echo $page >= $totalPages ? 'is-disabled' : ''; ?>" href="<?php echo htmlspecialchars(admin_page_url('blog-posts.php', $page + 1, $search), ENT_QUOTES, 'UTF-8'); ?>">Next</a>
          </nav>
        <?php endif; ?>
      </section>
    </main>
  </div>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
