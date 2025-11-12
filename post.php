<?php
require_once 'config/database.php';
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ? AND status = 'published'");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    die("Post not found!");
}

// زيادة المشاهدات
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post_id]);

// التعامل مع التعليقات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    if ($name && $email && $comment) {
        $pdo->prepare("INSERT INTO comments (post_id, name, email, comment) VALUES (?, ?, ?, ?)")
            ->execute([$post_id, $name, $email, $comment]);
        header("Location: post.php?id=" . $post_id);
        exit;
    }
}

// جلب التعليقات
$comments_stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC");
$comments_stmt->execute([$post_id]);
$comments = $comments_stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($post['title']); ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f4ec;
      font-family: 'Georgia', serif;
      color: #333;
    }
    nav.navbar {
      background-color: #3e3a36;
    }
    nav .navbar-brand {
      font-weight: bold;
      letter-spacing: 1px;
    }
    h1 {
      color: #2e2a26;
      border-bottom: 2px solid #c1a36e;
      padding-bottom: 10px;
    }
    .post-content {
      background-color: #fff;
      border-radius: 10px;
      padding: 25px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      font-size: 1.05rem;
      line-height: 1.7;
    }
    .post-image {
      display: block;
      margin: 0 auto 20px auto;
      border-radius: 10px;
      width: 200px;
      height: auto;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .post-meta {
      font-size: 0.9rem;
      color: #6c757d;
      margin-bottom: 15px;
    }
    .comment-box {
      background: #fff;
      border-left: 4px solid #c1a36e;
      border-radius: 6px;
      padding: 10px 15px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .btn-primary {
      background-color: #c1a36e;
      border: none;
    }
    .btn-primary:hover {
      background-color: #b08d58;
    }
    footer {
      background-color: #3e3a36;
      color: #f8f4ec;
      padding: 15px 0;
      font-size: 0.9rem;
      margin-top: 40px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">My Blog</a>
    <a href="index.php" class="btn btn-outline-light btn-sm">Home</a>
  </div>
</nav>

<!-- Post -->
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <article>
        <h1 class="mb-3 text-center"><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="post-meta text-center mb-4">
          📅 <?php echo date('F j, Y', strtotime($post['created_at'])); ?> &nbsp;|&nbsp; 👁️ <?php echo $post['views']; ?> Views
        </div>

        <?php if (!empty($post['image'])): ?>
          <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="post-image">
        <?php endif; ?>

        <div class="post-content"><?php echo nl2br(htmlspecialchars($post['content'])); ?></div>
      </article>

      <!-- Comments -->
      <section class="mt-5">
        <h3 class="mb-4 text-center">💬 Leave a Comment</h3>
        <form method="POST" class="mb-4">
          <div class="row">
            <div class="col-md-6 mb-2"><input type="text" name="name" class="form-control" placeholder="Your Name" required></div>
            <div class="col-md-6 mb-2"><input type="email" name="email" class="form-control" placeholder="Your Email" required></div>
          </div>
          <textarea name="comment" class="form-control mb-3" rows="4" placeholder="Write your comment..." required></textarea>
          <div class="text-center">
            <button type="submit" class="btn btn-primary px-4">Post Comment</button>
          </div>
        </form>

        <h4 class="mb-3">🕮 Recent Comments</h4>
        <?php if ($comments): ?>
          <?php foreach ($comments as $comment): ?>
            <div class="comment-box mb-3">
              <strong><?php echo htmlspecialchars($comment['name']); ?></strong>
              <small class="text-muted"> | <?php echo $comment['created_at']; ?></small>
              <p class="mb-0"><?php echo htmlspecialchars($comment['comment']); ?></p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted">No comments yet. Be the first to comment!</p>
        <?php endif; ?>
      </section>
    </div>
  </div>
</div>

<footer class="text-center">
  &copy; <?php echo date('Y'); ?> My Classic Blog. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
