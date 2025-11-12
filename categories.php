<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$message = '';
$message_type = '';

// Add category
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($name === '') {
        $message = "Category name is required!";
        $message_type = "danger";
    } else {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $description]);
        $message = "Category added successfully!";
        $message_type = "success";
    }
}

// Delete category
if (isset($_GET['del_id'])) {
    $del_id = (int)$_GET['del_id'];
    $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$del_id]);
    header("Location: categories.php");
    exit;
}

// Update category
if (isset($_POST['update_category']) && isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($name === '') {
        $message = "Category name is required!";
        $message_type = "danger";
    } else {
        $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?")->execute([$name, $description, $edit_id]);
        header("Location: categories.php");
        exit;
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC")->fetchAll();
?>

<!-- 🎨 STYLE -->
<style>
  :root {
    --bg-color: #101820;
    --text-color: #f0f0f0;
    --card-bg: rgba(255,255,255,0.05);
    --border-color: rgba(255,255,255,0.1);
    --highlight: #00e1ff;
  }

  body.light-mode {
    --bg-color: #f4f7fb;
    --text-color: #222;
    --card-bg: #ffffff;
    --border-color: #ddd;
    --highlight: #007bff;
  }

  body {
    background: var(--bg-color);
    color: var(--text-color);
    font-family: 'Poppins', sans-serif;
    transition: all 0.4s ease;
  }

  h1.h2 {
    font-weight: 600;
    color: var(--highlight);
  }

  .theme-toggle {
    background: var(--highlight);
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: 0.3s;
  }

  .theme-toggle:hover {
    transform: rotate(20deg) scale(1.1);
    box-shadow: 0 0 10px var(--highlight);
  }

  .card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    animation: fadeInUp 0.6s ease forwards;
  }

  .card-header {
    background: var(--card-bg);
    color: var(--highlight);
    font-weight: 500;
  }

  .form-control {
    background: rgba(255,255,255,0.08);
    color: var(--text-color);
    border: 1px solid var(--border-color);
  }

  .form-control:focus {
    border-color: var(--highlight);
    box-shadow: 0 0 5px var(--highlight);
  }

  .btn {
    border-radius: 8px;
    transition: 0.3s ease;
  }

  .btn-primary {
    background: linear-gradient(135deg, var(--highlight), #007bff);
    border: none;
  }

  .btn-primary:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 10px rgba(0,225,255,0.4);
  }

  .btn-danger:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 10px rgba(255,0,0,0.3);
  }

  table {
    color: var(--text-color);
  }

  thead {
    background: rgba(255,255,255,0.1);
  }

  tbody tr:hover {
    background: rgba(0, 225, 255, 0.08);
  }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>

<!-- 🌙 LIGHT/DARK TOGGLE SCRIPT -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const themeBtn = document.getElementById('theme-toggle');
    const currentTheme = localStorage.getItem('theme') || 'dark';
    document.body.classList.toggle('light-mode', currentTheme === 'light');

    themeBtn.addEventListener('click', () => {
      document.body.classList.toggle('light-mode');
      const newTheme = document.body.classList.contains('light-mode') ? 'light' : 'dark';
      localStorage.setItem('theme', newTheme);
      themeBtn.innerHTML = newTheme === 'light' ? '<i class="bi bi-moon"></i>' : '<i class="bi bi-sun"></i>';
    });

    themeBtn.innerHTML = currentTheme === 'light' ? '<i class="bi bi-moon"></i>' : '<i class="bi bi-sun"></i>';
  });
</script>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom border-light">
      <h1 class="h2"><i class="bi bi-terminal"></i> Categories Management</h1>
      <button id="theme-toggle" class="theme-toggle" title="Toggle Theme"></button>
    </div>

    <?php if ($message): ?>
      <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Add Form -->
    <div class="card mb-4">
      <div class="card-header"><h5 class="card-title mb-0">Add New Category</h5></div>
      <div class="card-body">
        <form method="POST" class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Category Name *</label>
            <input type="text" class="form-control" name="name">
          </div>
          <div class="col-md-6">
            <label class="form-label">Description</label>
            <input type="text" class="form-control" name="description">
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100" name="add_category">
              <i class="bi bi-plus-circle"></i> Add
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Table -->
    <div class="card">
      <div class="card-header"><h5 class="card-title mb-0">All Categories</h5></div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table align-middle table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Created At</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($categories as $c): ?>
                <tr>
                  <td><?php echo $c['id']; ?></td>
                  <td><?php echo htmlspecialchars($c['name']); ?></td>
                  <td><?php echo htmlspecialchars($c['description']); ?></td>
                  <td><?php echo $c['created_at']; ?></td>
                  <td>
                    <a href="categories.php?edit_id=<?php echo $c['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="categories.php?del_id=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Edit Form -->
    <?php if (isset($_GET['edit_id'])):
      $edit_id = (int)$_GET['edit_id'];
      $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
      $stmt->execute([$edit_id]);
      $cat = $stmt->fetch();
      if ($cat):
    ?>
    <div class="card mt-4">
      <div class="card-header"><h5 class="card-title mb-0">Edit Category</h5></div>
      <div class="card-body">
        <form method="POST" class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Category Name *</label>
            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($cat['name']); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Description</label>
            <input type="text" class="form-control" name="description" value="<?php echo htmlspecialchars($cat['description']); ?>">
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-warning w-100" name="update_category">
              <i class="bi bi-pencil-square"></i> Update
            </button>
          </div>
        </form>
      </div>
    </div>
    <?php endif; endif; ?>

  </div>
</main>

<?php include 'includes/footer.php'; ?>
