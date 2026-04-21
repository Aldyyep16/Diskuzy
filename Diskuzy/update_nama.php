<?php
session_start();
include "koneksi.php";

// Pastikan user sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit();
}

if (isset($_POST['update_name'])) {
    $user_id = $_SESSION['user_id'];
    $new_name = mysqli_real_escape_string($conn, $_POST['new_username']);

    // 1. Validasi: Jangan biarkan nama kosong
    if (empty(trim($new_name))) {
        echo "<script>alert('Nama tidak boleh kosong!'); window.location.href='profile.php';</script>";
        exit();
    }

    // 2. Jalankan Query Update berdasarkan ID user yang login (Sangat Penting!)
    $sql = "UPDATE users SET username = '$new_name' WHERE id = '$user_id'";

    if (mysqli_query($conn, $sql)) {
        // 3. Update Session agar nama di navbar juga langsung berubah
        $_SESSION['username'] = $new_name;

        echo "<script>
                alert('Nama berhasil diperbarui!');
                window.location.href = 'profile.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Jika akses file ini tanpa form, lempar balik ke profil
    header("Location: profile.php");
    exit();
}
?>