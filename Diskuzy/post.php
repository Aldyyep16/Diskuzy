<?php
session_start();
include "koneksi.php";

// 1. CEK SESSION
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login") {
    header("location:login.php"); 
    exit;
}

// 2. PROSES SIMPAN DATA
if (isset($_POST['submit_post'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO posts (user_id, title, content) VALUES ('$user_id', '$title', '$content')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Berhasil posting!');
                window.location.href = 'index.php';
              </script>";
        exit;
    } else {
        echo "Gagal memposting: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Postingan Baru - Diskuzy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css?v=1.9">
</head>
<body>

<nav class="navbar navbar-expand-lg border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php" style="color: #2C3947;">Diskuzy</a>
    <div class="ms-auto">
        <a href="index.php" class="btn btn-outline-custom btn-sm">Batal</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card border-0 shadow-sm p-4" style="border: 1px solid #E8EDF2 !important; border-radius: 15px;">
                <h4 class="fw-bold mb-4" style="color: #2C3947;">Apa yang Anda pikirkan?</h4>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #547A95;">Judul Diskusi</label>
                        <input type="text" name="title" class="form-control" placeholder="Masukkan judul yang menarik..." style="border-color: #E8EDF2;" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="color: #547A95;">Isi Diskusi</label>
                        <textarea name="content" class="form-control" rows="6" placeholder="Tuliskan pendapat atau pertanyaanmu..." style="border-color: #E8EDF2;" required></textarea>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="submit_post" class="btn-custom py-2">Posting Sekarang</button>
                        <a href="index.php" class="btn text-muted btn-sm mt-2 text-decoration-none">Kembali ke Beranda</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>