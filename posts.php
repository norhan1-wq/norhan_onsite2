<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$message = '';
// Delete post
if (isset($_GET['del_id'])) {
    $del_id = (int)$_GET['del_id'];
    $pdo->prepare("DELETE FROM posts WHERE id = ?")->execute([$del_id]);
    header("Location: posts.php");
    exit;
}

$posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll();
?>

<style>
  body {
    background: #f0f2f5; /* لون خلفية هادئ */
    font-family: 'Poppins', sans-serif;
  }

  h1.h2 {
    color: #333;
    font-weight: 600;
  }

  /* البطاقات */
  .card {
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    margin-bottom: 25px;
    border: none;
    opacity: 0;
    transform: translateY(-20px);
    animation: fadeSlide 0.6s forwards;
  }

  .card-header {
    background: #ffffff;
    border-bottom: 1px solid #ddd;
    font-weight: 600;
    font-size: 1.1rem;
    color: #333;
  }

  .table thead th {
    background: #e6e6e6;
    color: #555;
  }

  .table tbody tr {
    transition: background 0.3s ease, transform 0.3s ease;
  }

  .table tbody tr:hover {
    background: #dbeafe;
    transform: translateX(5px);
  }

  .btn-primary {
    background: #4a90e2;
    border: none;
    transition: background 0.3s ease, transform 0.2s ease;
  }

  .btn-primary:hover {
    background: #357abd;
    transform: translateY(-2px);
  }

  .btn-danger {
    background: #e74c3c;
    border: none;
    transition: background 0.3s ease, transform 0.2s ease;
  }

  .btn-danger:hover {
    background: #c0392b;
    transform: translateY(-2px);
  }

  a.btn {
    font-size: 0.85rem;
    padding: 4px 10px;
  }

  /* Animation */
  @keyframes fadeSlide {
    0% { opacity: 0; transform: translateY(-20px); }
    100% { opacity: 1; transform: translateY(0); }
  }
</style>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
      <h1 class="h2"><i class="bi bi-file-text"></i> Posts Management</h1>
      <a href="addpost.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add New Post</a>
    </div>

    <div class="card" style="animation-delay: 0.1s;">
      <div class="card-header"><h5 class="card-title mb-0">All Posts</h5></div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle" style="animation-delay:0.2s; animation: fadeSlide 0.7s forwards;">
            <thead>
              <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Views</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($posts as $p): ?>
              <tr>
                <td><?php echo $p['id']; ?></td>
                <td><?php echo htmlspecialchars($p['title']); ?></td>
                <td><?php echo $p['category_id']; ?></td>
                <td>
                  <?php if($p['status'] == 'published'): ?>
                    <span style="color:green;font-weight:bold;">Published</span>
                  <?php else: ?>
                    <span style="color:orange;font-weight:bold;">Draft</span>
                  <?php endif; ?>
                </td>
                <td><?php echo $p['views']; ?></td>
                <td><?php echo date('M j, Y', strtotime($p['created_at'])); ?></td>
                <td>
                  <a href="editpost.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                  <a href="posts.php?del_id=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</main>

<?php include 'includes/footer.php'; ?>
