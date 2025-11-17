<?php

require "config/koneksi.php";

$id_roti = $_GET['id_roti']; 

$stmt = $koneksi->prepare("SELECT * FROM roti WHERE id_roti = ?");
$stmt->bind_param("i", $id_roti);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head("Detail");  ?>
</head>

<body>
  <?php navbar() ?>

  <main class="container my-5">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none" style="color: #4B774B;">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= $data['nama_roti'] ?></li>
      </ol>
    </nav>

    <h1 class="mb-4">Detail Data Roti</h1>

    <div class="card p-4 shadow-lg">
      <div class="d-flex flex-wrap gap-5 align-items-center">
        <?php 
            // Jika gambar_url kosong, gunakan gambar default
            $gambar = !empty($data['gambar_url']) ? $data['gambar_url'] : 'https://placehold.co/600x400?text=Foto+Kosong';
        ?>
        <img src="<?= $gambar ?>" alt="gambar_url" class="rounded detail-image object-cover w-50 h-auto">

        <div>
          <h2 class="display-5 mb-3" style="color: #4B774B;"><?= $data['nama_roti'] ?></h2>

          <div class="mb-3">
            <p class="fs-5 m-0"><span class="fw-bold"><strong>Jenis Roti: </strong><?= $data['jenis_roti'] ?></p>
            <p class="fs-5 m-0"><span class="fw-bold"><strong>Harga: </strong>Rp<?= number_format($data['harga'], 0, ',', '.') ?></p>
            <p class="fs-5 m-0"><span class="fw-bold"><strong>Status: </strong></span>
              <span class="fw-bold text-success">
                <?= $data['status'] ?>
              </span>
            </p>
          </div>

           <?php if ($data['status'] == "Tersedia") : ?>
            <form action="logic/status.logic.php?id_roti=<?= $data['id_roti'] ?>" method="post" class="mt-4">
              <input type="hidden" name="ubah_status" value="Habis">
              <button type="submit" name="update_status" class="btn btn-primary btn-lg shadow">
                Update Status
              </button>
            </form>
          <?php endif ?>

          <div class="mt-4 d-flex gap-2">
            <a href="update.php?id_roti=<?= $data['id_roti'] ?>" class="btn btn-warning btn-sm">Edit Data</a>
            <a href="logic/delete.logic.php?id_roti=<?= $data['id_roti'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Delete Data</a>
          </div>
        </div>
      </div>
    </div>
  </main>
  <?php footer() ?>
</body>

</html>