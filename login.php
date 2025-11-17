<?php

require "config/koneksi.php";

$status = isset($_GET['status']) ? $_GET['status'] : '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
<?= head("Login"); ?>
</head>

<body class="d-flex justify-content-center align-items-center mt-5">
  <section class="w-50 shadow-lg mt-5 p-4 rounded">
    <h1 class="text-center">Login Admin</h1>

    <?php
    // ALERT STATUS TAMPIl
    listAlert($status);
    ?>

    <div class="card-body">
      <form action="logic/auth.logic.php" method="post">
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100" name="login" value="login">Login</button>
      </form>
      <a href="register.php"><button type="submit" class="btn btn-outline-primary w-100 mt-3">Menuju ke Register</button></a>
    </div>

  </section>


  <?php footer() ?>
</body>

</html>