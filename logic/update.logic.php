<?php
include "../config/koneksi.php";

// Pastikan ID roti diberikan
if (isset($_GET['id_roti'])) {
    $id_roti = $_GET['id_roti'];

    // Ambil data roti
    $stmt = $koneksi->prepare("SELECT * FROM roti WHERE id_roti = ?");
    $stmt->bind_param("i", $id_roti);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if (!$data) {
        echo "Data roti tidak ditemukan.";
        exit;
    }
} else {
    echo "ID roti tidak diberikan.";
    exit;
}

// --- Proses update data (saat tombol submit ditekan)
if (isset($_POST['update'])) {
    $nama_roti   = $_POST['nama_roti'];
    $jenis_roti  = $_POST['jenis_roti'];
    $harga       = $_POST['harga'];
    $status      = $_POST['status'];
    $gambar_url  = $_POST['gambar_url'];

    // Query UPDATE dengan tambahan jenis_roti dan status
    $stmt = $koneksi->prepare("
        UPDATE roti 
        SET nama_roti = ?, jenis_roti = ?, harga = ?, status = ?, gambar_url = ? 
        WHERE id_roti = ?
    ");
    $stmt->bind_param("ssissi", $nama_roti, $jenis_roti, $harga, $status, $gambar_url, $id_roti);

    if ($stmt->execute()) {
        header("location: ../index.php");
        exit;
    } else {
        echo "Terjadi kesalahan saat update data: " . $stmt->error;
    }
}

mysqli_close($koneksi);
?>
