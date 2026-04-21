<?php
session_start();
include "koneksi.php";

$is_logged_in = isset($_SESSION['status']) && $_SESSION['status'] == "login";

// 1. Ambil ID postingan
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$post_id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Ambil data postingan dan penulisnya
$post_query = mysqli_query($conn, "
    SELECT posts.*, users.username, users.id AS user_id 
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    WHERE posts.id = '$post_id'
");
$post = mysqli_fetch_assoc($post_query);

if (!$post) {
    echo "<script>alert('Postingan tidak ditemukan!'); window.location.href='index.php';</script>";
    exit();
}

// 3. Ambil komentar untuk postingan ini
$comments_query = mysqli_query($conn, "
    SELECT comments.*, users.username 
    FROM comments 
    JOIN users ON comments.user_id = users.id 
    WHERE post_id = '$post_id' 
    ORDER BY id ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?> - Diskuzy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="./css/style.css?v=1.6">
</head>
<body>

<nav class="navbar navbar-expand-lg border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Diskuzy</a>
    <div class="ms-auto">
        <a href="index.php" class="btn btn-outline-custom btn-sm">Kembali</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            
            <div class="card-post shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($post['username']) ?>&background=547A95&color=fff&size=45" class="rounded-circle me-3">
                        <div>
                            <small class="text-muted d-block" style="font-size: 0.8rem;">Ditulis oleh:</small>
                            <a href="user_profile.php?id=<?= $post['user_id'] ?>" class="fw-bold text-decoration-none" style="color: #2C3947; font-size: 1rem;">
                                @<?= htmlspecialchars($post['username']) ?>
                            </a>
                        </div>
                    </div>

                    <h2 class="fw-bold mb-3" style="color: #3852B4;"><?= htmlspecialchars($post['title']) ?></h2>
                    <p class="mb-4" style="color: #2C3947; font-size: 1.05rem; line-height: 1.7; opacity: 0.9;">
                        <?= nl2br(htmlspecialchars($post['content'])) ?>
                    </p>
                    
                    <div class="border-top pt-2" style="border-color: #f1f5f9 !important;"></div>
                </div>
            </div>

            <h5 class="fw-bold mb-3 mt-5" style="color: #2C3947;">
                <i class="fa fa-comments me-2"></i>Komentar (<?= mysqli_num_rows($comments_query) ?>)
            </h5>
            
            <div class="comment-section">
                <?php if(mysqli_num_rows($comments_query) > 0): ?>
                  <?php while($comment = mysqli_fetch_assoc($comments_query)): ?>
    <div class="comment-card shadow-sm mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($comment['username']) ?>&background=E8EDF2&color=547A95&size=30" class="rounded-circle me-2">
                <span class="fw-bold" style="color: #2C3947; font-size: 0.9rem;">@<?= htmlspecialchars($comment['username']) ?></span>
            </div>
            <small class="text-muted" style="font-size: 0.75rem;"><?= date('d M Y', strtotime($comment['created_at'])) ?></small>
        </div>
        <p class="mb-0" style="color: #2C3947; padding-left: 38px;">
            <?= nl2br(htmlspecialchars($comment['content'] ?? '')) ?>
        </p>
    </div>
<?php endwhile; ?>
                <?php else: ?>
                    <p class="text-muted ps-3 italic">Belum ada komentar.</p>
                <?php endif; ?>
            </div>

            <?php if($is_logged_in): ?>
                <div class="card border-0 shadow-sm mt-4 mb-5" style="border-radius: 12px; background: #f8f9fa;">
                    <div class="card-body">
                        <form action="comment.php" method="POST">
                            <input type="hidden" name="post_id" value="<?= $post_id ?>">
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Tulis Komentar</label>
                                <textarea name="comment_text" class="form-control border-0 shadow-sm" rows="3" placeholder="Apa pendapatmu?" style="border-radius: 10px;" required></textarea>
                            </div>
                            <button type="submit" name="submit_comment" class="btn btn-custom w-100 py-2">Kirim Komentar</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-light border text-center mt-4 mb-5 shadow-sm" style="border-radius: 12px;">
                    Silakan <a href="login.php" class="fw-bold" style="color: #3852B4;">Login</a> untuk ikut berdiskusi.
                </div>
            <?php endif; ?>

        </div> </div> </div> <?php include "footer.php"; ?>

</body>
</html>