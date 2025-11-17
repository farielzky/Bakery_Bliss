<?php
include "../config/koneksi.php";

// LOGIKA KAMU

$nama_roti = $_POST['nama_roti'];
$jenis_roti = $_POST['jenis_roti'];
$harga = $_POST['harga'];
$gambar_url = $_POST['gambar_url'];

$sql = "INSERT INTO roti (nama_roti, jenis_roti, harga, gambar_url) VALUES (?, ?, ?, ?)";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("ssis", $nama_roti, $jenis_roti, $harga, $gambar_url);

if($stmt->execute()){
    header("Location: ../index.php");
} else {
    echo "Error: " . $stmt->error;
}

mysqli_close($koneksi,$stmt);
