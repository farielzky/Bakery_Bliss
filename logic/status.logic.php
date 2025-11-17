<?php
include "../config/koneksi.php";

// LOGIKA KAMU
if (isset($_POST['update_status']) && isset($_GET['id_roti'])) {
    $id_roti = $_GET['id_roti'];
    $status_baru = $_POST['ubah_status'];

    $stmt = $koneksi->prepare("UPDATE roti SET status = ? WHERE id_roti = ?");
    $stmt->bind_param("si", $status_baru, $id_roti);

    if ($stmt->execute()) {
        header("location: ../detail.php?id_roti=$id_roti");
        exit;
    } else {
        echo "Gagal mengubah status: " . $stmt->error;
    }
}

mysqli_close($koneksi);
