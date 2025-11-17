<?php

require "config/koneksi.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head("Tambah");  ?>
</head>

<body>
  <?php navbar() ?>

  <main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Tambah Data Menu Roti Baru</h2>
    </div>

    <div class="card p-4 shadow-sm">
      <form action="logic/add.logic.php" method="post">
        <div class="mb-3">
          <label for="nama" class="form-label fw-bold">Nama Roti</label>
          <input name="nama_roti" type="text" class="form-control" id="nama" placeholder="Contoh: Croissant" required>
        </div>
        <div class="mb-3">
          <label for="jenis" class="form-label fw-bold">Jenis Roti</label>
          <select name="jenis_roti" id="jenis" class="form-select" aria-label="Default select example" required>
            <option selected disabled>Pilih jenis roti</option>
            <option>Roti Manis</option>
            <option>Roti Tawar</option>
            <option>Roti Sobek</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="harga" class="form-label fw-bold">Harga Roti</label>
          <input name="harga" type="number" class="form-control" id="harga" placeholder="Harga Roti, Contoh: 8000" min="0" required>
        </div>
        <div class="mb-4">
          <label for="gambar" class="form-label fw-bold">Link Gambar (Link URL)</label>
          <input name="gambar_url" type="text" class="form-control" id="gambar" placeholder="Link Gambar Roti (Unsplash disarankan)">
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary w-75 shadow-sm">Simpan Data</button>
          <button type="reset" class="btn btn-outline-primary w-25">Reset Form</button>
        </div>
      </form>
    </div>
  </main>

  <?php footer() ?>
</body>

</html>