<?php

require "config/koneksi.php";

$status = isset($_GET['status']) ? $_GET['status'] : '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head("Register");  ?>
</head>

<body class="d-flex justify-content-center align-items-center mt-5">
  <section class="w-50 shadow-lg mt-5 p-4 rounded">

    <h1 class="text-center">Register Admin</h1>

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
        <div class="mb-3">
          <label for="password" class="form-label">Re-Password</label>
          <input type="password" class="form-control" id="password" name="repassword" required>
        </div>
        <button type="submit" class="btn btn-primary w-100" name="register">Register</button>
      </form>
      <a href="login.php"><button type="submit" class="btn btn-outline-primary w-100 mt-3">Menuju ke Login</button></a>
    </div>

  </section>


  <?php footer() ?>
</body>

</html>