<?php
session_start();
include "koneksi.php";

// Definisikan status login agar navbar konsisten
$is_logged_in = isset($_SESSION['status']) && $_SESSION['status'] == "login";

// 1. Ambil keyword dan amankan dari SQL Injection
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';

// 2. Query pencarian (Ambil juga user_id untuk link profile)
$query = mysqli_query($conn, "
    SELECT posts.*, users.username, users.id AS user_id 
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    WHERE posts.title LIKE '%$keyword%' 
    OR posts.content LIKE '%$keyword%'
    ORDER BY posts.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Cari: <?= htmlspecialchars($keyword) ?> - Diskuzy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="./css/style.css?v=1.5">
</head>

<body>

<nav class="navbar navbar-expand-lg border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php" style="color: #2C3947;">Diskuzy</a>
        
        <form method="GET" action="search.php" class="d-flex mx-auto w-50 d-none d-lg-flex">
            <input type="text" name="keyword" class="form-control me-2" placeholder="Cari topik lain..." value="<?= htmlspecialchars($keyword) ?>" style="border-color: #E8EDF2;">
            <button class="btn-custom" type="submit">Cari</button>
        </form>

        <div class="ms-auto">
            <a href="index.php" class="btn btn-outline-custom btn-sm">Kembali</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <h4 class="fw-bold mb-4" style="color: #2C3947;">
                Hasil Pencarian: <span style="color: #547A95;">"<?= htmlspecialchars($keyword) ?>"</span>
            </h4>

            <?php 
            if(mysqli_num_rows($query) > 0) {
                while($row = mysqli_fetch_assoc($query)) { 
            ?>
                <div class="card-post shadow-sm">
                    <div class="card-body">
                        
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['username']) ?>&background=547A95&color=fff&size=35" class="rounded-circle me-2">
                            <a href="user_profile.php?id=<?= $row['user_id']; ?>" class="fw-bold text-decoration-none" style="color: #547A95; font-size: 0.9rem;">
                                @<?= htmlspecialchars($row['username']); ?>
                            </a>
                        </div>

                        <h5 class="fw-bold mb-1" style="color: #3852B4;"><?= htmlspecialchars($row['title']); ?></h5>
                        <p style="color: #2C3947; opacity: 0.9; line-height: 1.6;"><?= nl2br(htmlspecialchars($row['content'])); ?></p>
                        
                        <div class="d-flex justify-content-end align-items-center border-top pt-2 mt-3" style="border-color: #f1f5f9 !important;">
                            <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-sm text-light px-3" style="background-color: #3852B4; border-radius: 20px; text-decoration: none;">
                                Lihat Diskusi
                            </a>
                        </div>
                    </div>
                </div>
            <?php 
                } 
            } else {
                // Tampilan jika tidak ada hasil
                echo "
                <div class='text-center py-5'>
                    <h5 class='fw-bold' style='color: #2C3947;'>Maaf, hasil tidak ditemukan.</h5>
                    <p class='text-muted'>Coba gunakan kata kunci yang lebih umum atau periksa ejaanmu.</p>
                    <a href='index.php' class='btn btn-outline-custom mt-3 d-inline-block' style='text-decoration: none;'>Kembali ke Beranda</a>
                </div>";
            }
            ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>