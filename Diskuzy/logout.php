<?php
// Memulai session agar PHP tahu session mana yang akan dihapus
session_start();

// Menghapus semua variabel session
$_SESSION = array();

// Menghancurkan session secara total
session_destroy();

// Mengarahkan user kembali ke halaman login atau index
echo "<script>
        alert('Anda telah berhasil logout.');
        window.location.href = 'login.php';
      </script>";
exit();
?>