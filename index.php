<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<style>
  body {
    background: #12121e; /* داكن جداً */
    color: #f0f0f0;
    font-family: 'Poppins', sans-serif;
  }

  h1.h2 {
    color: #ff79c6; /* أرجواني مشرق */
    font-weight: 600;
    margin-bottom: 30px;
  }

  /* === البطاقات مع Animation === */
  .card {
    position: relative;
    background: #1e1b2e; /* بنفسجي غامق */
    border: 1px solid #3a2c50;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.4);
    text-align: center;
    padding: 30px 0;
    margin-bottom: 20px;
    opacity: 0;
    transform: translateY(-20px);
    animation: fadeSlide 0.6s forwards;
  }

  .card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 25px rgba(255,121,198,0.5);
  }

  .card h4 {
    font-size: 2.2rem;
    color: #ff79c6;
    margin-bottom: 5px;
  }

  .card p {
    color: #ccc;
    font-size: 1rem;
    margin-bottom: 0;
  }

  /* === Stickers / Badges === */
  .sticker {
    position: absolute;
    top: -10px;
    right: -10px;
    background: #50fa7b; /* أخضر زاهي */
    color: #1e1b2e;
    font-weight: bold;
    padding: 8px 12px;
    border-radius: 50px;
    font-size: 0.9rem;
    box-shadow: 0 4px 10px rgba(80,250,123,0.6);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  /* Sticker Hover */
  .card:hover .sticker {
    transform: scale(1.1) rotate(10deg);
    box-shadow: 0 6px 15px rgba(80,250,123,0.8);
  }

  .border-bottom {
    border-color: #444 !important;
  }

  i {
    color: #ff79c6;
  }

  /* Animation keyframes */
  @keyframes fadeSlide {
    0% {
      opacity: 0;
      transform: translateY(-20px);
    }
    100% {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <!-- العنوان -->
    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
      <h1 class="h2"><i class="bi bi-speedometer2"></i> Dashboard Overview</h1>
    </div>

    <!-- البطاقات العمودية مع Stickers -->
    <?php
      $posts_count = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
      $comments_count = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
      $categories_count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    ?>

    <div class="card" style="animation-delay: 0.1s;">
      <div class="sticker" style="background:#ffb86c; box-shadow:0 4px 10px rgba(255,184,108,0.6);">📝 Posts</div>
      <h4><?php echo $posts_count; ?></h4>
      <p>Total Posts</p>
    </div>

    <div class="card" style="animation-delay: 0.3s;">
      <div class="sticker" style="background:#8be9fd; color:#1e1b2e; box-shadow:0 4px 10px rgba(139,233,253,0.6);">💬 Comments</div>
      <h4><?php echo $comments_count; ?></h4>
      <p>Total Comments</p>
    </div>

    <div class="card" style="animation-delay: 0.5s;">
      <div class="sticker" style="background:#ff79c6; color:#1e1b2e; box-shadow:0 4px 10px rgba(255,121,198,0.6);">📂 Categories</div>
      <h4><?php echo $categories_count; ?></h4>
      <p>Total Categories</p>
    </div>

  </div>
</main>

<?php include 'includes/footer.php'; ?>
