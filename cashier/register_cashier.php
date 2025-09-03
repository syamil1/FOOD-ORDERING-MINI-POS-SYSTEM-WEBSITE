<?php
session_start();
include '../db.php';

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if ($password !== $password_confirm) {
        $error = "Password dan konfirmasi password tidak sama.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM cashiers WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username sudah digunakan, coba yang lain.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO cashiers (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $password_hash);

            if ($stmt->execute()) {
                $success = "Akun kasir berhasil dibuat. <a href='login.php'>Login sekarang</a>";
            } else {
                $error = "Gagal membuat akun baru.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Kasir</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .gradient-custom {
            background: rgb(98, 205, 114);
            background: linear-gradient(to right, rgb(153, 255, 109), rgb(74, 206, 85));
        }
    </style>
</head>
<body>
<section class="vh-100 gradient-custom">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card bg-dark text-white" style="border-radius: 1rem;">
          <div class="card-body p-5 text-center">
            <div class="mb-md-5 mt-md-4 pb-5">
              <h2 class="fw-bold mb-2 text-uppercase">Registrasi Kasir</h2>
              <p class="text-white-50 mb-4">Buat akun untuk kasir baru</p>

              <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <?= $error ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              <?php endif; ?>

              <?php if (isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <?= $success ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              <?php endif; ?>

              <form method="post" autocomplete="off">
                <div class="form-outline form-white mb-4 text-start">
                  <label class="form-label">Username</label>
                  <input type="text" name="username" class="form-control form-control-lg" required minlength="3" maxlength="50" />
                </div>
                <div class="form-outline form-white mb-4 text-start">
                  <label class="form-label">Password</label>
                  <input type="password" name="password" class="form-control form-control-lg" required minlength="6" />
                </div>
                <div class="form-outline form-white mb-4 text-start">
                  <label class="form-label">Konfirmasi Password</label>
                  <input type="password" name="password_confirm" class="form-control form-control-lg" required minlength="6" />
                </div>
                <button type="submit" name="register" class="btn btn-outline-light btn-lg px-5">Daftar</button>
              </form>
            </div>

            <div>
              <p class="mb-0">Sudah punya akun? <a href="login.php" class="text-white-50 fw-bold">Login di sini</a></p>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr
