<?php
session_start();
include "koneksi.php";

if (isset($_POST['submit_comment'])) {
    // 1. Ambil data dari form
    // Pastikan 'comment_text' di sini sama dengan 'name' di textarea detail.php
    $isi_komentar = isset($_POST['comment_text']) ? $_POST['comment_text'] : '';
    $post_id = isset($_POST['post_id']) ? $_POST['post_id'] : '';
    
    // 2. Ambil user_id dari session
    $user_id = $_SESSION['id'] ?? $_SESSION['user_id'] ?? null;

    // Debugging singkat (Hapus/Komentari bagian ini jika sudah jalan)
    // var_dump($_POST); die(); 

    if (!empty(trim($isi_komentar))) {
        if (!$user_id) {
            die("Error: Session tidak ditemukan. Silakan login ulang.");
        }

        $post_id = mysqli_real_escape_string($conn, $post_id);
        $user_id = mysqli_real_escape_string($conn, $user_id);
        $isi_komentar = mysqli_real_escape_string($conn, $isi_komentar);

        // SESUAI GAMBAR: nama kolom adalah 'content'
        $query = "INSERT INTO comments (post_id, user_id, content) 
                  VALUES ('$post_id', '$user_id', '$isi_komentar')";
        
        if (mysqli_query($conn, $query)) {
            header("Location: detail.php?id=$post_id");
            exit();
        } else {
            die("Gagal simpan ke database: " . mysqli_error($conn));
        }
    } else {
        // Pesan yang muncul di kamu sekarang
        echo "<script>alert('Komentar tidak boleh kosong!'); window.history.back();</script>";
    }
} else {
    header("Location: index.php");
}