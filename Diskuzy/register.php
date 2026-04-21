<?php
session_start();
include 'koneksi.php';

if (isset($_POST['register_btn'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Cek apakah password sama
    if ($password !== $confirm_password) {
        echo "<script>alert('Konfirmasi password tidak cocok!'); window.location.href='register.php';</script>";
        exit;
    }

    // 2. Cek apakah username sudah dipakai
    $check_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check_user) > 0) {
        echo "<script>alert('Username sudah digunakan, cari yang lain!'); window.location.href='register.php';</script>";
        exit;
    }

    // 3. Simpan ke database (Plain text sesuai sistem login kamu)
    $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Pendaftaran berhasil! Silakan login.');
                window.location.href = 'login.php'; 
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register - Diskuzy</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="./css/style.css?v=1.2" />
    <link rel="stylesheet" href="./css/login.css" />
  </head>

  <body style="background-color: #2C3947;">
    <div class="container-fluid px-1 px-md-5 px-lg-1 px-xl-5 py-5 mx-auto">
      <div class="card card0 border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
        <div class="row d-flex">
          
          <div class="col-lg-6 d-none d-lg-block">
            <div class="card1 h-100">
              <img src="asset/bg-diskusi.jpg" class="img-fluid w-100 h-100" style="object-fit: cover" alt="Register Illustration" />
            </div>
          </div>

          <div class="col-lg-6">
            <form action="" method="POST">
              <div class="card2 card border-0 px-4 py-5">
                <div class="header-brand text-center mb-4">
                  <h2 class="fw-bold mb-1" style="color: #2C3947;">Daftar Akun</h2>
                  <p class="text-muted font-italic small">Bergabunglah dengan komunitas Diskuzy.</p>
                </div>

                <div class="row px-3">
                  <label class="mb-1"><h6 class="mb-0 text-sm fw-bold">Username</h6></label>
                  <input class="mb-4 form-control" type="text" name="username" placeholder="Pilih username unik" style="border-radius: 8px; border: 1px solid #E8EDF2;" required />
                </div>

                <div class="row px-3">
                  <label class="mb-1"><h6 class="mb-0 text-sm fw-bold">Password</h6></label>
                  <input class="mb-4 form-control" type="password" name="password" placeholder="Buat password" style="border-radius: 8px; border: 1px solid #E8EDF2;" required />
                </div>

                <div class="row px-3">
                  <label class="mb-1"><h6 class="mb-0 text-sm fw-bold">Konfirmasi Password</h6></label>
                  <input class="mb-4 form-control" type="password" name="confirm_password" placeholder="Ulangi password" style="border-radius: 8px; border: 1px solid #E8EDF2;" required />
                </div>

                <div class="row mb-3 px-3">
                  <button type="submit" name="register_btn" class="btn btn-block text-center shadow-sm py-2" style="background-color: #2C3947; color: white; border-radius: 8px; font-weight: 600;">
                    Daftar Sekarang
                  </button>
                </div>

                <div class="row mb-4 px-3 text-center d-block">
                  <small class="font-weight-bold">
                    Sudah punya akun? <a href="login.php" style="color: #547A95;">Login di sini</a>
                  </small>
                </div>
              </div>
            </form>
          </div>
        </div>

        <div class="py-4" style="background-color: #0d1012; color: white;">
          <div class="row px-3 align-items-center">
            <div class="col-md-6 text-center text-md-left">
              <small class="ml-md-5">Copyright &copy; 2026. Diskuzy Team.</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>