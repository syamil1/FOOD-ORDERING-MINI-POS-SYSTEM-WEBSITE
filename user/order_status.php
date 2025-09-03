<?php
ini_set('session.cookie_path', '/');
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Ambil semua pesanan milik user
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pesanan Anda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Dawn & Dine</a>
    <div class="collapse navbar-collapse d-flex">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="menu.php">Pesan</a></li>
      </ul>
      <div class="d-flex align-items-center ms-auto">
        <span class="navbar-text text-light me-3"><?= htmlspecialchars($username) ?></span>
        <a href="../logout.php" class="btn btn-outline-light">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container py-4">
    <h2>Pesanan Anda</h2>
    <hr>

    <?php if ($orders->num_rows > 0): ?>
        <?php while ($order = $orders->fetch_assoc()): ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Pesanan #<?= $order['id'] ?> (Meja <?= $order['table_id'] ?>)</h5>
                    <p class="mb-1">
                        Status: 
                        <span class="badge bg-<?= $order['status'] === 'selesai' ? 'success' : 'warning' ?>">
                            <?= ucfirst(!empty($order['status']) ? $order['status'] : 'pending') ?>
                        </span>
                    </p>
                    <p class="text-muted">Dipesan pada: <?= date('d M Y, H:i', strtotime($order['created_at'])) ?></p>

                    <ul class="list-group">
                        <?php
                            $order_id = $order['id'];
                            $items = $conn->query("
                                SELECT m.name, oi.quantity
                                FROM order_items oi
                                JOIN menu m ON oi.menu_id = m.id
                                WHERE oi.order_id = $order_id
                            ");
                            while ($item = $items->fetch_assoc()):
                        ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= $item['name'] ?>
                            <span class="badge bg-secondary rounded-pill">x<?= $item['quantity'] ?></span>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">Anda belum memiliki pesanan.</div>
    <?php endif; ?>

    <a href="../index.php" class="btn btn-secondary">⬅ Kembali ke Home</a>
</div>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
