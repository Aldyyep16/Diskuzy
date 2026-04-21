<?php
session_start();
include "koneksi.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id_tujuan = mysqli_real_escape_string($conn, $_GET['id']);

// Jika ini ID saya sendiri, pindah ke profile.php agar bisa edit nama
if (isset($_SESSION['user_id']) && $id_tujuan == $_SESSION['user_id']) {
    header("Location: profile.php");
    exit();
}

$user_query = mysqli_query($conn, "SELECT username FROM users WHERE id = '$id_tujuan'");
$user = mysqli_fetch_assoc($user_query);

if (!$user) {
    echo "<script>alert('User tidak ditemukan!'); window.location.href='index.php';</script>";
    exit();
}

$post_query = mysqli_query($conn, "SELECT * FROM posts WHERE user_id = '$id_tujuan' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil @<?= htmlspecialchars($user['username']) ?> - Diskuzy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css?v=1.8">
</head>
<body>

<nav class="navbar navbar-expand-lg border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php" style="color: #2C3947;">Diskuzy</a>
    <div class="ms-auto">
        <a href="index.php" class="btn btn-outline-custom btn-sm">Kembali</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <div class="text-center mb-5 profile-header shadow-sm" style="background:#fff; padding:40px; border-radius:15px;">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['username']) ?>&background=547A95&color=fff&size=100" class="rounded-circle mb-3">
        <h2 class="fw-bold" style="color: #2C3947;"><?= htmlspecialchars($user['username']) ?></h2>
        <span class="badge rounded-pill" style="background-color: #547A95;">Member Diskuzy</span>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <h5 class="fw-bold mb-4 border-bottom pb-2">Diskusi oleh <?= htmlspecialchars($user['username']) ?></h5>
            
            <?php if(mysqli_num_rows($post_query) > 0): ?>
                <?php while($p = mysqli_fetch_assoc($post_query)): ?>
                    <div class="card-post shadow-sm mb-3">
                        <div class="card-body">
                            <h5 class="fw-bold" style="color: #547A95;"><?= htmlspecialchars($p['title']) ?></h5>
                            <p style="color: #2C3947;"><?= substr(htmlspecialchars($p['content']), 0, 150) ?>...</p>
                            <a href="detail.php?id=<?= $p['id'] ?>" class="btn-custom btn-sm" style="text-decoration:none;">Lihat Detail</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center text-muted">User ini belum memposting apa pun.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>