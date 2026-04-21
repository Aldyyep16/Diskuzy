<?php
include 'koneksi.php';

if (isset($_POST['register_btn'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Validasi: Apakah password dan konfirmasi cocok?
    if ($password !== $confirm_password) {
        echo "<script>
                alert('Konfirmasi password tidak cocok!');
                window.location.href = 'register.php';
              </script>";
        exit();
    }

    // 2. Cek apakah username sudah ada di database
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>
                alert('Username sudah digunakan! Silakan pilih nama lain.');
                window.location.href = 'register.php';
              </script>";
    } else {
        // 3. Masukkan data ke tabel users
        // Menggunakan data sesuai struktur db_diskuzy.sql yang kamu punya
        $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>
                    alert('Registrasi Berhasil! Silakan Login.');
                    window.location.href = 'login.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Terjadi kesalahan: " . mysqli_error($conn) . "');
                    window.location.href = 'register.php';
                  </script>";
        }
    }
} else {
    // Jika mencoba akses file ini tanpa submit form, tendang balik ke register
    header("Location: register.php");
}
?>