<?php
session_start();
include 'koneksi.php'; // Pastikan file koneksi.php isinya benar

if (isset($_POST['login_btn'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Verifikasi Password (Plain Text sesuai database kamu)
        if ($password === $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['status'] = "login";

            echo "<script>
                    alert('Login Berhasil! Selamat Datang, " . $row['username'] . "');
                    window.location.href = 'index.php'; 
                  </script>";
            exit;
        } else {
            echo "<script>alert('Password salah!'); window.location.href = 'login.php';</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!'); window.location.href = 'login.php';</script>";
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Diskuzy</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="./css/style.css?v=1.1" /> 
    <link rel="stylesheet" href="./css/login.css?v=1.0" />
  </head>

  <body style="background-color: #2C3947;">
    <div class="container-fluid px-1 px-md-5 px-lg-1 px-xl-5 py-5 mx-auto">
      <div class="card card0 border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
        <div class="row d-flex">
          <div class="col-lg-6 d-none d-lg-block">
            <div class="card1 h-100">
              <img
                src="./asset/Diskuzy.png"
                width="100%"
                height="100%"
                style="object-fit: cover"
                alt="Login Illustration"
              />
            </div>
          </div>

          <div class="col-lg-6">
            <form action="" method="POST">
              <div class="card2 card border-0 px-4 py-5">
                <div class="header-brand text-center mb-4">
                  <h2 class="navbar-brand fw-bold mb-2" style="color: #3852B4;" style="font-size: 20px;">Diskuzy</h2>
                  <p class="text-muted font-italic small">
                    “Satu Forum, Banyak Perspektif.”
                  </p>
                </div>

                <div class="row px-3">
                  <label class="mb-1">
                    <h6 class="mb-0 text-sm fw-bold">Username</h6>
                  </label>
                  <input
                    class="mb-4 form-control"
                    type="text"
                    name="username"
                    placeholder="Masukkan username anda"
                    style="border-radius: 8px; border: 1px solid #E8EDF2;"
                    required
                  />
                </div>

                <div class="row px-3">
                  <label class="mb-1">
                    <h6 class="mb-0 text-sm fw-bold">Password</h6>
                  </label>
                  <input
                    class="form-control"
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    style="border-radius: 8px; border: 1px solid #E8EDF2;"
                    required
                  />
                </div>

                <div class="row px-3 mb-4 mt-3">
                  <div class="custom-control custom-checkbox custom-control-inline">
                    <input id="chk1" type="checkbox" name="remember" class="custom-control-input" />
                    <label for="chk1" class="custom-control-label text-sm text-muted">Ingat saya</label>
                  </div>
                  <a href="#" class="ml-auto mb-0 text-sm" style="color: #547A95;">Lupa Password?</a>
                </div>

                <div class="row mb-3 px-3">
                  <button
                    type="submit"
                    name="login_btn"
                    class="btn btn-block text-center shadow-sm py-2"
                    style="background-color: #2C3947; color: white; border-radius: 8px; font-weight: 600;"
                  >Masuk Sekarang</button>
                </div>

              <div class="d-flex align-items-center mb-4 mt-3 px-3">
    <div style="flex: 1; height: 1px; background-color: #eee;"></div>
    
    <small class="text-muted fw-bold mx-3" style="white-space: nowrap;">Atau</small>
    
    <div style="flex: 1; height: 1px; background-color: #eee;"></div>
</div>

                <div class="row mb-4 px-3 text-center d-block">
                  <small class="font-weight-bold">
                    Belum punya akun?
                    <a href="register.php" style="color: #547A95;">Daftar di sini</a>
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
            <div class="col-md-6 text-center text-md-right">
              <div class="social-contact mr-md-5 mt-2 mt-md-0">
                <span class="fa fa-facebook mr-4 text-sm cursor-pointer"></span>
                <span class="fa fa-google-plus mr-4 text-sm cursor-pointer"></span>
                <span class="fa fa-linkedin mr-4 text-sm cursor-pointer"></span>
                <span class="fa fa-twitter text-sm cursor-pointer"></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
  </body>
</html>