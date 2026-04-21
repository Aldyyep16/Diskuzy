<?php
session_start();
include "koneksi.php";

$is_logged_in = isset($_SESSION['status']) && $_SESSION['status'] == "login";

$query = mysqli_query($conn, "
    SELECT posts.*, users.username, users.id AS user_id 
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    ORDER BY posts.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Diskuzy - Beranda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="./css/style.css?v=1.2">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark border-bottom sticky-top">
  <div class="container content-wrapper">
    <a class="navbar-brand fw-bold" href="index.php" style="color: #2F2FE4;">Diskuzy</a>
    
    <div class="collapse navbar-collapse" id="navbarDiskuzy">
      <form method="GET" action="search.php" class="d-flex mx-auto w-50">
        <input type="text" name="keyword" class="form-control me-2 text-light border-0 search-input" placeholder="Cari diskusi...">
        <button class="btn btn-outline-light" type="submit">Search</button>
      </form>

      <ul class="navbar-nav ms-auto align-items-center">
     
        <?php if($is_logged_in): ?>
          <li class="nav-item ms-2"><a href="profile.php" class="btn btn-outline-custom btn-sm">Profil Saya</a></li>
         <li class="nav-item ms-2">
  <a href="post.php" class="btn btn-outline-custom btn-sm">
    <i class="fa-solid fa-pen-to-square"></i> post
  </a>
</li>
          <li class="nav-item ms-2"><a href="logout.php" class="btn-custom btn-sm" style="text-decoration: none;">Keluar</a></li>
        <?php else: ?>
          <li class="nav-item"><a href="login.php" class="btn btn-outline-primary btn-sm ms-2">Login</a></li>
          <li class="nav-item"><a href="register.php" class="btn btn-primary btn-sm ms-2">Daftar</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <div class="row">
    <div class="col-md-8 mx-auto">
      <h4 class="fw-bold mb-4" style="color: #2C3947;">Beranda Terkini</h4>
      
    <?php while($row = mysqli_fetch_assoc($query)): ?>
  <div class="card-post shadow-sm">
    <div class="card-body">
      <h5 class="fw-bold mb-1" style="color: #3852B4;"><?= htmlspecialchars($row['title']); ?></h5>
      <p style="color: #2C3947; opacity: 0.9;"><?= nl2br(htmlspecialchars($row['content'])); ?></p>
      
      <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-3" style="border-color: #547A95 !important;">
        
        <small class="meta">
          Oleh: <a href="user_profile.php?id=<?= $row['user_id']; ?>" class="fw-bold text-decoration-none" style="color: #547A95;">
            @<?= htmlspecialchars($row['username']); ?>
          </a>
        </small>
        
        <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-sm text-light" style="background-color: #3852B4;">Detail</a>
      </div>
    </div>
  </div>
<?php endwhile; ?>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>