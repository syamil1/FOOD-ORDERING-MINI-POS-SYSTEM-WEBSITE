<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();
include '../db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM menu WHERE id=$id");
    header("Location: menu_crud.php");
    exit;
}

// Handle add menu
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $image = '';

    if ($_FILES['image']['name']) {
        $target_dir = "../uploads/";
        $image = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image = "../uploads/" . $image;
    }

    $stmt = $conn->prepare("INSERT INTO menu (name, description, price, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $desc, $price, $image);
    $stmt->execute();
    header("Location: menu_crud.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Menu</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="#">Kasir</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="menu_crud.php">Kelola Menu</a></li>
            <li class="nav-item"><a class="nav-link" href="orders.php">Pesanan</a></li>
            <li class="nav-item"><a class="nav-link" href="order.php">Pesan</a></li>
        </ul>
        <a class="btn btn-outline-light" href="logout.php">Logout</a>
    </div>
</nav>

<div class="container mt-5">
    <form method="post" enctype="multipart/form-data" class="mb-4">
        <div class="form-row">
            <div class="col">
                <input type="text" name="name" class="form-control" placeholder="Nama Menu" required>
            </div>
            <div class="col">
                <input type="text" name="description" class="form-control" placeholder="Deskripsi">
            </div>
            <div class="col">
                <input type="number" name="price" step="0.01" class="form-control" placeholder="Harga" required>
            </div>
            <div class="col">
                <input type="file" name="image" class="form-control">
            </div>
            <div class="col">
                <button type="submit" name="add" class="btn btn-success btn-block">Tambah</button>
            </div>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $menus = $conn->query("SELECT * FROM menu");
        while ($row = $menus->fetch_assoc()): ?>
            <tr>
                <td>
                <img src="<?= $row['image'] ?>" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                </td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['description'] ?></td>
                <td>Rp <?= $row['price'] ?></td>
            <td>    
             <a href="edit_menu.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
             <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus menu?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>