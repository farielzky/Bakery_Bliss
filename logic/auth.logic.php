<?php
session_start();
include "../config/koneksi.php";


// LOGIN
// Logika login disini
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $koneksi->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if (!$data) {
        header("Location: ../login.php?status=user_tidak_ditemukan");
        exit();
    }

    // Cek username & password
    if (password_verify($password, $data['password'])) {
        $_SESSION['username'] = $data['username'];
        header("Location: ../index.php");
        exit();
    } else {
        // Password salah
        header("Location: ../login.php?status=password_salah");
        exit();
    }

}

// REGISTER
// Logika register disini

elseif (isset($_POST['register'])) {
    //ambil dan trim input
    $username   = trim($_POST['username']) ?? '';
    $password   = $_POST['password'] ?? '';
    $repassword = $_POST['repassword'] ?? '';

    // Validasi input kosong
    if (empty($username) || empty($password) || empty($repassword)) {
        header("Location: ../register.php?status=input_kosong");
        exit();
    }

    // Cek username sudah ada atau belum
    $stmt = $koneksi->prepare("SELECT username FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        header("Location: ../register.php?status=duplicate_usn");
        exit();
    }
    
    // Cek kecocokan password
    if ($password !== $repassword) {
        header("Location: ../register.php?status=repassword_wrong");
        exit();
    }

    // Hash password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert ke database
    $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ss", $username, $hash);

    if ($stmt->execute()) {
        // Berhasil - redirect ke login dengan pesan sukses
        header("Location: ../login.php?status=berhasil_register");
        exit();
    } else {
        // Gagal - kembali ke register
        header("Location: ../register.php?status=register_gagal");
        exit();
    }
}

elseif (isset($_GET['action']) && $_GET['action'] == 'logout') {
    // Hapus semua session
    session_unset();
    session_destroy();
    
    // Redirect ke halaman login
    header("Location: ../login.php?status=logout_berhasil");
    exit();
}

// JIKA TIDAK ADA POST/GET YANG VALID
else {
    header("Location: ../login.php");
    exit();
}

// LOGOUT
// Logika Logout disini


mysqli_close($koneksi);
