<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php?status=harus_login");
    exit();
}

require "config/koneksi.php";

$username = $_SESSION['username'];
$status = isset($_GET['status']);

$sql = "SELECT * FROM roti";
$result = mysqli_query($koneksi, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
<?= head("Dashboard");  ?>
</head>

<body>
  <?php navbar() ?>

  <main class="container">
    <div class="d-flex justify-content-between align-items-center mb-4 mt-5">
      <h2>Selamat Datang, <?= $_SESSION['username'] ?></h2>
      <a href="tambah.php"><button type="button" class="btn btn-primary shadow-sm">Tambah menu roti</button></a>
    </div>

    <section class="d-flex flex-wrap gap-4 mt-4 justify-content-start">
      <?php if(mysqli_num_rows($result) > 0) : ?>
        <?php while($data = mysqli_fetch_assoc($result)) : ?>
          <?php 
            // Jika gambar_url kosong, gunakan gambar default
            $gambar = !empty($data['gambar_url']) ? $data['gambar_url'] : 'https://placehold.co/600x400?text=Foto+Kosong';
          ?>
          <div class="card" style="width: 18rem;">
            <img class="card-img-top"width="18rem" height="200px" src="<?= $gambar ?>" alt="Gambar Roti">
            <div class="card-body">
              <h5 class="card-title mb-2"><?= $data['nama_roti'] ?></h5>
              <p class="card-text mb-3">Harga: Rp<?= number_format($data['harga'], 0, ',', '.') ?></p>
              
              <div class="d-flex gap-2 mb-2">
                <a href="update.php?id_roti=<?= $data['id_roti'] ?>" class="btn btn-warning w-50 btn-sm">Edit</a>
                <a href="logic/delete.logic.php?id_roti=<?= $data['id_roti'] ?>" class="btn btn-danger w-50 btn-sm">Delete</a>
              </div>
              
              <a href="detail.php?id_roti=<?= $data['id_roti'] ?>" class="btn btn-primary w-100 btn-sm">Lihat Detail</a>
            </div>
          </div>
        <?php endwhile ?>
      <?php else : ?>
          <th>
            <td>Data Menu Roti Tidak Ditemukan</td>
          </th>
      <?php endif ?>
    </section>
  </main>

  <?php footer() ?>
</body>

</html>