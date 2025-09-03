<?php
ini_set('session.cookie_path', '/');
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$table_id = $_GET['table'] ?? null;
if (!$table_id) {
    die("ID meja tidak ditemukan.");
}

$order_result = $conn->query("SELECT * FROM orders WHERE table_id = $table_id ORDER BY id DESC LIMIT 1");
$order = $order_result->fetch_assoc();
if (!$order) header("Location: menu.php?table=" . $table_id);
$order_id = $order['id'];
$is_confirmed = $order['status'] === 'confirmed';

// Hapus item jika diminta
if (isset($_GET['delete_item'])) {
    $item_id = intval($_GET['delete_item']);
    $conn->query("DELETE FROM order_items WHERE id = $item_id");

    // Hapus order jika kosong
    $check = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id");
    if ($check->num_rows === 0) {
        $conn->query("DELETE FROM orders WHERE id = $order_id");
        header("Location: menu.php?table=" . $table_id);
        exit;
    }

    header("Location: cart.php?table=" . $table_id);
    exit;
}

// Proses update jumlah item
if (isset($_POST['update_qty'])) {
    foreach ($_POST['quantities'] as $item_id => $qty) {
        $qty = intval($qty);
        $item_id = intval($item_id);
        if ($qty > 0) {
            $conn->query("UPDATE order_items SET quantity = $qty WHERE id = $item_id");
        }
    }
    header("Location: cart.php?table=" . $table_id);
    exit;
}

// Proses checkout
if (isset($_POST['checkout']) && !$is_confirmed) {
    $customer_name = $_SESSION['username'] ?? 'Pelanggan';
    $conn->query("UPDATE orders SET status = 'confirmed', customer_name = '" . $conn->real_escape_string($customer_name) . "' WHERE id = $order_id");
    header("Location: checkout_success.php?table=" . $table_id);
    exit;
}

// Ambil item pesanan
$items = $conn->query("
    SELECT oi.id as item_id, m.name, oi.quantity, m.price
    FROM order_items oi
    JOIN menu m ON oi.menu_id = m.id
    WHERE oi.order_id = $order_id
");
?>
<!DOCTYPE html>
<html> 
<head>
    <title>Keranjang</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Dawn & Dine</a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item"><a class="nav-link" href="menu.php">Pesan</a></li>
        <?php if (isset($order_id)): ?>
        <li class="nav-item"><a class="nav-link" href="order_status.php?order_id=<?= htmlspecialchars($order_id) ?>">Lihat Order</a></li>
        <?php endif; ?>
      </ul>

      <div class="d-flex ml-auto align-items-center">
        <span class="navbar-text text-light mr-3"><?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="../logout.php" class="btn btn-outline-light">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2>Keranjang Anda (Meja #<?= htmlspecialchars($table_id) ?>)</h2>

    <?php if ($items->num_rows === 0): ?>
        <div class="alert alert-info">
            Keranjang Anda kosong.
        </div>
        <button class="btn btn-warning" disabled>Update Jumlah</button>
        <button class="btn btn-success ml-2" disabled>Konfirmasi Checkout</button>
    <?php else: ?>
        <form method="post">
            <ul class="list-group">
                <?php
                $total = 0;
                while ($item = $items->fetch_assoc()):
                    $subtotal = $item['quantity'] * $item['price'];
                    $total += $subtotal;
                ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <strong><?= htmlspecialchars($item['name']) ?></strong><br>
                            <input type="number" name="quantities[<?= (int)$item['item_id'] ?>]" value="<?= (int)$item['quantity'] ?>" min="1" class="form-control w-50 d-inline-block mt-1">
                            <span class="ml-3">Subtotal: Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                        </div>
                        <a href="cart.php?table=<?= htmlspecialchars($table_id) ?>&delete_item=<?= (int)$item['item_id'] ?>" class="btn btn-sm btn-danger">Hapus</a>
                    </li>
                <?php endwhile; ?>
            </ul>

            <h4 class="mt-3">Total: Rp <?= number_format($total, 0, ',', '.') ?></h4>

            <div class="mt-3">
                <button type="submit" name="update_qty" class="btn btn-warning">Update Jumlah</button>
                <?php if (!$is_confirmed): ?>
                    <input type="hidden" name="total_price" value="<?= $subtotal ?>">
                    <button type="submit" name="checkout" class="btn btn-success ml-2">Konfirmasi Checkout</button>
                <?php else: ?>
                    <a href="checkout_success.php?table=<?= htmlspecialchars($table_id) ?>" class="btn btn-info ml-2">Lihat Struk</a>
                <?php endif; ?>
            </div>
        </form>
    <?php endif; ?>

    <div class="mt-4">
        <a href="menu.php?table=<?= htmlspecialchars($table_id) ?>" class="btn btn-secondary">⬅ Kembali ke Menu</a>
    </div>
</div>
</body>
</html>
