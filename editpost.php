<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

if (!isset($_GET['id'])) {
    header("Location: posts.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    echo "<div class='alert alert-danger m-4'>❌ Post not found.</div>";
    include 'includes/footer.php';
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 1);
    $status = $_POST['status'] ?? 'draft';
    $image = $post['image'];

    if (!empty($_FILES['image']['name'])) {
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $fileName);
        $image = $fileName;
    }

    
    $stmt = $pdo->prepare("
        UPDATE posts 
        SET title = ?, content = ?, image = ?, category_id = ?, status = ? 
        WHERE id = ?
    ");
    $stmt->execute([$title, $content, $image, $category_id, $status, $id]);


    header("Location: posts.php");
    exit;
}


$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
      <h1 class="h2"><i class="bi bi-pencil-square"></i> Edit Post</h1>
      <a href="posts.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to Posts</a>
    </div>

    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0"><i class="bi bi-pencil-square"></i> Edit Post Details</h5>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
         
          <div class="mb-3">
            <label class="form-label">Post Title</label>
            <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea class="form-control" name="content" rows="6" required><?php echo htmlspecialchars($post['content']); ?></textarea>
          </div>

         
          <div class="mb-3">
            <label class="form-label">Category</label>
            <select class="form-select" name="category_id" required>
              <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $post['category_id']) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($cat['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

         
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <option value="draft" <?php if ($post['status'] === 'draft') echo 'selected'; ?>>Draft</option>
              <option value="published" <?php if ($post['status'] === 'published') echo 'selected'; ?>>Published</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Featured Image</label><br>
            <?php if ($post['image']): ?>
                <img src="../uploads/<?php echo htmlspecialchars($post['image']); ?>" width="120" class="rounded mb-2">

            <?php endif; ?>
            <input type="file" class="form-control" name="image">
          </div>

         
          <button type="submit" class="btn btn-primary w-100 mb-2">
            <i class="bi bi-save"></i> Save Changes
          </button>
          <a href="../post.php?id=<?php echo $post['id']; ?>" target="_blank" class="btn btn-success w-100">
            <i class="bi bi-eye"></i> Preview Post
          </a>
        </form>
      </div>
    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
