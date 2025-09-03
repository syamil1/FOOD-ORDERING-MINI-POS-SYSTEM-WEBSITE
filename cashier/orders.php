<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once('../tcpdf/tcpdf.php');
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pesanan Masuk</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script>
        function confirmDelete(id) {
            if (confirm("Yakin ingin menghapus pesanan ini?")) {
                window.location.href = "delete_order.php?id=" + id;
            }
        }
    </script>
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


<div class="container mt-4">
    <h2>Daftar Pesanan</h2>
    <?php while ($order = $orders->fetch_assoc()): ?>
        <div class="card my-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    Meja #<?= $order['table_id'] ?> - <?= ucfirst($order['status']) ?: 'Pending' ?> - <?= $order['created_at'] ?>
                </div>
                <button onclick="confirmDelete(<?= $order['id'] ?>)" class="btn btn-sm btn-danger">Hapus</button>
            </div>
            <div class="card-body">
                <ul>
                    <?php
                    $order_id = $order['id'];
                    $items = $conn->query("SELECT m.name, oi.quantity FROM order_items oi JOIN menu m ON oi.menu_id = m.id WHERE oi.order_id = $order_id");
                    while ($item = $items->fetch_assoc()):
                    ?>
                        <li><?= $item['name'] ?> x<?= $item['quantity'] ?></li>
                    <?php endwhile; ?>
                </ul>

                <?php if (empty($order['status']) || strtolower($order['status']) === 'pending'): ?>
                    <a href="complete_order.php?id=<?= $order['id'] ?>" class="btn btn-success">Tandai Selesai</a>
                <?php else: ?>
                    <span class="badge badge-success">Selesai</span>
                <?php endif; ?>

                <a href="generate_pdf.php?id=<?= $order['id'] ?>" class="btn btn-primary ml-2" target="_blank">Cetak PDF</a>
            </div>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>
