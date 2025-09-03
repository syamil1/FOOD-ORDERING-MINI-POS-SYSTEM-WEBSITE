<?php
session_start(); 
include '../db.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM cashiers WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $cashier = $result->fetch_assoc();
        if (password_verify($password, $cashier['password'])) {
            $_SESSION['user_id'] = $cashier['id'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Login gagal. Periksa username dan password.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Kasir</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .gradient-custom {
            background: rgb(98, 205, 114);
            background: -webkit-linear-gradient(to right, rgb(153, 255, 109), rgb(74, 206, 85));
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
              <h2 class="fw-bold mb-2 text-uppercase">Login Kasir</h2>
              <p class="text-white-50 mb-4">Silakan login menggunakan akun kasir Anda</p>

              <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <?= $error ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              <?php endif; ?>

              <form method="post">
                <div class="form-outline form-white mb-4 text-start">
                  <label class="form-label" for="username">Username</label>
                  <input type="text" id="username" name="username" class="form-control form-control-lg" required />
                </div>

                <div class="form-outline form-white mb-4 text-start">
                  <label class="form-label" for="password">Password</label>
                  <input type="password" id="password" name="password" class="form-control form-control-lg" required />
                </div>

                <button class="btn btn-outline-light btn-lg px-5" type="submit" name="login">Login</button>
              </form>
            </div>

            <div>
              <p class="mb-0">Bukan kasir? <a href="../login.php" class="text-white-50 fw-bold">Login sebagai pengguna</a></p>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
