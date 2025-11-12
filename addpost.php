<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$message = '';


if (isset($_POST['add_category'])) {
    $new_category = trim($_POST['new_category'] ?? '');
    if ($new_category !== '') {
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->execute([$new_category]);
        $message = "✅ Category '$new_category' added successfully!";
    } else {
        $message = "⚠️ Please enter a category name.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 1);
    $status = $_POST['status'] ?? 'draft';
    $image = '';

   
    if (!empty($_FILES['image']['name'])) {
        $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '', basename($_FILES['image']['name']));
        $uploadDir = '../uploads/';
        $uploadPath = $uploadDir . $fileName;

      
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                $message = "⚠️ Failed to create uploads directory!";
            }
        }

      
        if (empty($message) && move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            $image = $fileName;
        } elseif (empty($message)) {
            $message = "⚠️ Failed to upload image!";
        }
    }

   
    $stmt = $pdo->prepare("INSERT INTO posts (title, content, image, category_id, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $content, $image, $category_id, $status]);

    if (empty($message)) {
        $message = "✅ Post '$title' created successfully!";
    }
}


$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
      <h1 class="h2"><i class="bi bi-file-text"></i> Add New Post</h1>
      <a href="posts.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to Posts</a>
    </div>

    <?php if ($message): ?>
      <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

  
    <div class="card mb-4">
      <div class="card-header"><h5 class="card-title mb-0"><i class="bi bi-plus-circle"></i> Create New Blog Post</h5></div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data" id="postForm">
          <div class="mb-3">
            <label class="form-label">Post Title</label>
            <input type="text" class="form-control" name="title" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea class="form-control" name="content" rows="6" required></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Category</label>
            <select class="form-select" name="category_id" required>
              <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <option value="draft">Draft</option>
              <option value="published">Published</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Featured Image</label>
            <input type="file" class="form-control" name="image" id="imageInput">
            <div class="mt-2">
              <img id="previewImage" src="#" alt="Preview" style="display:none; max-width:150px;" class="rounded">
            </div>
          </div>

          <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Create Post</button>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header bg-light"><h5 class="card-title mb-0"><i class="bi bi-tags"></i> Add New Category</h5></div>
      <div class="card-body">
        <form method="POST">
          <div class="input-group">
            <input type="text" class="form-control" name="new_category" placeholder="Enter new category name">
            <button type="submit" name="add_category" class="btn btn-success"><i class="bi bi-plus-circle"></i> Add Category</button>
          </div>
        </form>
      </div>
    </div>

  </div>
</main>

<script>

document.getElementById('imageInput').addEventListener('change', function(event){
    const [file] = event.target.files;
    if (file) {
        const preview = document.getElementById('previewImage');
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    }
});
</script>

<?php include 'includes/footer.php'; ?>
