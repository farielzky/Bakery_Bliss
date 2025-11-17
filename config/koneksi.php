<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "latres";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
// Fungsi head dan footer
function head($judul)
{
  return "
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>$judul</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
  ";
}

function footer()
{
  return "
    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js'></script>
  ";
}

// Fungsi tambahan (misal untuk alert)
function listAlert($status)
{
  if (!empty($status)) {
    switch($status){
      //Status Login
      case 'user_tidak_ditemukan': 
        echo "<div class='alert alert-danger text-center'>Error : Akun Username tidak ditemukan!</div>";
        break;
      case 'password_salah': 
        echo "<div class='alert alert-danger text-center'>Error : Password salah!</div>";
        break;
      case 'gagal': 
        echo "<div class='alert alert-danger text-center'>Error : Login gagal!</div>";
        break;
      //Status Register
      case 'duplicate_usn':
        echo "<div class='alert alert-danger text-center'>Error : Username sudah terdaftar</div>";
        break;
      case 'repassword_wrong':
        echo "<div class='alert alert-danger text-center'>Error : Konfirmasi Password tidak sama</div>";
        break;
      case 'berhasil_register': 
        echo "<div class='alert alert-success text-center'>Registrasi berhasil! Silakan login.</div>";
        break;
      //Status Logout
      case 'logout_berhasil': 
        echo "<div class='alert alert-success text-center'>Anda berhasil logout!</div>";
        break;
      default:
        echo "<div class='alert alert-warning text-center'>$status</div>";
        break;
    }
  }
}

function navbar()
{
  echo '
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <strong>🍞 Bakery Bliss</strong>
            </a>

            <div class="ms-auto">
                <a href="logic/auth.logic.php?action=logout" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>
    ';
}

?>


