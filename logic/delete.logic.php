<?php
include "../config/koneksi.php";

// LOGIKA KAMU
if (isset($_GET['id_roti'])) {
    $id_roti = $_GET['id_roti'];

    // --- Siapkan query hapus (prepared statement)
    $stmt = $koneksi->prepare("DELETE FROM roti WHERE id_roti = ?");
    $stmt->bind_param("i", $id_roti);

    if ($stmt->execute()) {
        echo "<script>
                alert('Data roti berhasil dihapus!');
                window.location.href='../index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data roti: " . $stmt->error . "');
                window.location.href='index.php';
              </script>";
    }
} else {
    echo "<script>
            alert('ID roti tidak ditemukan!');
            window.location.href='index.php';
          </script>";
}

mysqli_close($koneksi);
?>



