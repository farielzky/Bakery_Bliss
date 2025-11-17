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
  <?= head("Update");  ?>
</head>

<body>
  <?php navbar() ?>

  <main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Update Data Roti: <span class="fw-bold"><?= $data['nama_roti'] ?></span></h2>
    </div>

    <div class="card p-4 shadow-sm">
      <form action="logic/update.logic.php?id_roti=<?= $data['id_roti'] ?>" method="post">
        <input type="hidden" name="id_roti" value="<?= $data['id_roti'] ?>">
        <div class="mb-3">
          <label for="nama" class="form-label fw-bold">Nama Roti</label>
          <input name="nama_roti" type="text" class="form-control" id="nama" placeholder="Nama Roti" value="<?= $data['nama_roti'] ?>" required>
        </div>
       <div class="mb-3">
          <label for="jenis" class="form-label fw-bold">Jenis Roti</label>
          <select name="jenis_roti" id="jenis" class="form-select" aria-label="Default select example" required>
            <option disabled>Pilih jenis Roti</option>
            <option value="Roti Manis" <?= $data["jenis_roti"] == "Roti Manis" ? "selected" : "" ?>>Roti Manis</option>
            <option value="Roti Tawar" <?= $data["jenis_roti"] == "Roti Tawar" ? "selected" : "" ?>>Roti Tawar</option>
            <option value="Roti Sobek" <?= $data["jenis_roti"] == "Roti Sobek" ? "selected" : "" ?>>Roti Sobek</option>
          </select>
        </div>
         <div class="mb-3">
          <label for="harga" class="form-label fw-bold">Harga Roti</label>
          <input name="harga" type="number" class="form-control" id="harga" placeholder="Harga Roti, Contoh: 8000" min="0" value="<?= $data['harga'] ?>" required>
        </div>
        <div class="mb-3">
          <label for="status" class="form-label fw-bold">Status</label>
          <div class="d-flex gap-3">
            <div>
              <input id="tersedia" type="radio" name="status" value="Tersedia" ? <?= $data['status'] == "Tersedia" ? "checked" : "" ?>>
              <label for="tersedia">Tersedia</label>
            </div>
            <div>
              <input id="habis" type="radio" name="status" value="Habis" <?= $data['status'] == "Habis" ? "checked" : "" ?>>
              <label for="habis">Habis</label>
            </div>
          </div>
        </div>
        <div class="mb-4">
          <label for="gambar" class="form-label fw-bold">Gambar (Link URL)</label>
          <input name="gambar_url" type="text" class="form-control" id="gambar" placeholder="Link Gambar Roti (Unsplash disarankan)" value="<?= $data['gambar_url'] ?>" required>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary w-100 shadow-sm" name="update" value="update">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </main>

  <?php footer() ?>
</body>

</html>