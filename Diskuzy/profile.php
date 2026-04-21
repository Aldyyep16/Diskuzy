<?php
session_start();
include "koneksi.php";

// Wajib login untuk akses halaman ini
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Ambil postingan milik sendiri
$posts_query = mysqli_query($conn, "SELECT * FROM posts WHERE user_id = '$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil Saya - Diskuzy</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="./css/style.css?v=1.7">
  <style>
    .profile-header { background: #ffffff; padding: 40px 20px; border-radius: 15px; border: 1px solid #E8EDF2; margin-top: 20px; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php" style="color: #2C3947;">Diskuzy</a>
    <div class="ms-auto">
        <a href="index.php" class="btn btn-outline-custom btn-sm">Beranda</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <div class="row">
    <div class="col-md-8 mx-auto">
      
      <div class="profile-header text-center shadow-sm mb-5">
    <img src="https://ui-avatars.com/api/?name=<?= urlencode($username) ?>&background=547A95&color=fff&size=100" class="rounded-circle mb-3">
    
    <div class="mx-auto" style="max-width: 400px;">
        <div id="nameDisplay">
            <h2 class="fw-bold" style="color: #2C3947;"><?= htmlspecialchars($username) ?></h2>
            <button class="btn btn-sm btn-outline-custom mt-2" onclick="showEditForm()">
                <i class="fa fa-edit"></i> Edit Nama
            </button>
        </div>

        <div id="editForm" style="display: none;">
            <form action="update_nama.php" method="POST">
                <label class="form-label small fw-bold text-muted">Ganti Nama Tampilan</label>
                <div class="input-group">
                    <input type="text" name="new_username" class="form-control" 
                           value="<?= htmlspecialchars($username) ?>" required>
                    <button class="btn btn-custom" type="submit" name="update_name">Simpan</button>
                    <button class="btn btn-light border" type="button" onclick="hideEditForm()">Batal</button>
                </div>
            </form>
        </div>
        
        <p class="text-muted mt-3">@<?= strtolower(str_replace(' ', '', $username)) ?></p>
    </div>

    <div class="mt-4">
        <span class="badge rounded-pill px-3 py-2" style="background-color: #547A95;">
            <?= mysqli_num_rows($posts_query) ?> Postingan Anda
        </span>
    </div>
</div>

<script>
function showEditForm() {
    document.getElementById('nameDisplay').style.display = 'none';
    document.getElementById('editForm').style.display = 'block';
}

function hideEditForm() {
    document.getElementById('nameDisplay').style.display = 'block';
    document.getElementById('editForm').style.display = 'none';
}
</script>

      <h5 class="fw-bold mb-4 border-bottom pb-2" style="color: #2C3947;">Diskusi Saya</h5>

      <?php if(mysqli_num_rows($posts_query) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($posts_query)): ?>
          <div class="card-post shadow-sm mb-3">
            <div class="card-body">
              <h5 class="fw-bold mb-2" style="color: #547A95;"><?= htmlspecialchars($row['title']); ?></h5>
              <p style="color: #2C3947; opacity: 0.9;"><?= substr(htmlspecialchars($row['content']), 0, 150); ?>...</p>
              <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-3">
                <small class="text-muted"><?= date('d M Y', strtotime($row['created_at'])); ?></small>
                <a href="detail.php?id=<?= $row['id']; ?>" class="btn-custom btn-sm" style="text-decoration: none;">Lihat</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-center text-muted">Anda belum membuat diskusi.</p>
      <?php endif; ?>

    </div>
  </div>
</div>

</body>
</html>