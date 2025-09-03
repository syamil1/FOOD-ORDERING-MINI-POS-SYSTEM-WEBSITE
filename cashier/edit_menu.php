<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil data menu berdasarkan ID
if (!isset($_GET['id'])) {
    header("Location: menu_crud.php");
    exit;
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM menu WHERE id = $id");

if ($result->num_rows == 0) {
    header("Location: menu_crud.php");
    exit;
}

$menu = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $image = $menu['image']; // default image lama

    if ($_FILES['image']['name']) {
        $target_dir = "../uploads/";
        $uploaded = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $uploaded;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image = "../uploads/" . $uploaded;
    }

    $stmt = $conn->prepare("UPDATE menu SET name=?, description=?, price=?, image=? WHERE id=?");
    $stmt->bind_param("ssdsi", $name, $desc, $price, $image, $id);
    $stmt->execute();

    header("Location: menu_crud.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Menu</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" name="name" class="form-control" value="<?= $menu['name'] ?>" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <input type="text" name="description" class="form-control" value="<?= $menu['description'] ?>">
        </div>
        <div class="form-group">
            <label>Harga</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= $menu['price'] ?>" required>
        </div>
        <div class="form-group">
            <label>Gambar Saat Ini</label><br>
            <img src="<?= $menu['image'] ?>" width="100"><br><br>
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="menu_crud.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
