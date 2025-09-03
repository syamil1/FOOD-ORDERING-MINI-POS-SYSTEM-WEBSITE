<?php
ini_set('session.cookie_path', '/');
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
        }

        body {
            padding-top: 56px;
            overflow-x: hidden;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1030;
        }

        .section {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            box-sizing: border-box;
        }

        .image-wrapper {
            width: 100%;
            min-height: 100vh;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center center;
            display: flex;
            align-items: flex-start;
            justify-content: flex-start;
            padding: 40px;
            box-sizing: border-box;
        }
        .welcome-box {
            background-color: rgba(255, 255, 255, 0.85);
            padding: 1rem;
            border-radius: 20px;
            max-width: 500px;
        }
        
        .image-wrapper-3 {
            height: 70px !important;
            background-size: contain !important;
        } 

        @media (max-width: 768px) {
            .image-wrapper {
                width: 95%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Dawn & Dine</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="user/menu.php">Pesan</a></li>
        <li class="nav-item"><a class="nav-link" href="user/order_status.php">Lihat Order</a></li>
      </ul>
      <span class="navbar-text text-light me-3">
        <?= $_SESSION['username'] ?? 'User' ?>
      </span>
      <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>


<div class="section">
    <div class="image-wrapper" style="background-image: url('background.jpg');">
        <div class="welcome-box">
            <h3>Selamat datang, <?= $_SESSION['username'] ?? 'User' ?>!</h3>
        </div>
    </div>
</div>

<div class="section">
    <div class="image-wrapper" style="background-image: url('background2.jpg');">
    </div>
</div>

<div class="section">
    <div class="image-wrapper image-wrapper-3" style="background-image: url('background3.jpg');">
    </div>
</div>

</body>
</html>
