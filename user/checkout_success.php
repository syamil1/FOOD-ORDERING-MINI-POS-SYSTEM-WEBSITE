<?php
ini_set('session.cookie_path', '/');
session_start();
require_once('../tcpdf/tcpdf.php');
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];


$table_id = isset($_GET['table']) ? intval($_GET['table']) : 0;

$order_result = $conn->query("SELECT * FROM orders WHERE table_id = $table_id ORDER BY id DESC LIMIT 1");
$order = $order_result->fetch_assoc();
if (!$order) die("Pesanan tidak ditemukan.");
$order_id = $order['id'];

$items = $conn->query("
    SELECT m.name, m.price, oi.quantity
    FROM order_items oi
    JOIN menu m ON oi.menu_id = m.id
    WHERE oi.order_id = $order_id
");

$username = $order['customer_name'] ?? 'Pelanggan';

// Jika tombol cetak ditekan
if (isset($_GET['print'])) {
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', '', 12);

    $html = "<h2>Struk Pembelian</h2>";
    $html .= "<p><strong>Meja:</strong> #$table_id</p>";
    $html .= "<p><strong>Pelanggan:</strong> " . htmlspecialchars($username) . "</p>";
    $html .= "<p><strong>ID Pesanan:</strong> $order_id</p><hr>";
    $html .= "<table border=\"1\" cellpadding=\"5\" cellspacing=\"0\">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>";

    $total = 0;
    while ($item = $items->fetch_assoc()) {
        $subtotal = $item['price'] * $item['quantity'];
        $total += $subtotal;
        $html .= "<tr>
                    <td>{$item['name']}</td>
                    <td align=\"center\">{$item['quantity']}x</td>
                    <td align=\"right\">Rp " . number_format($subtotal, 0, ',', '.') . "</td>
                  </tr>";
    }

    $html .= "</tbody></table><hr><h3>Total: Rp " . number_format($total, 0, ',', '.') . "</h3>";
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output("struk_pesanan_{$order_id}.pdf", 'I');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pesanan Berhasil</title>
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
        <li class="nav-item"><a class="nav-link" href="order_status.php?order_id=<?= $order_id ?>">Lihat Order</a></li>
        <?php endif; ?>
      </ul>

      <div class="d-flex ml-auto align-items-center">
        <span class="navbar-text text-light mr-3"><?= $_SESSION['username'] ?></span>
        <a href="../logout.phpp" class="btn btn-outline-light">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container text-center mt-5">
    <h2 class="text-success">✅ Pesanan Anda Berhasil Dikonfirmasi!</h2>
    <p><strong>Pelanggan:</strong> <?= htmlspecialchars($username) ?></p>
    <p><strong>Meja #<?= $table_id ?></strong> - Silakan tunggu pesanan Anda diantar.</p>
    <a href="checkout_success.php?table=<?= $table_id ?>&print=1" class="btn btn-info mt-3">🖨 Cetak Struk PDF</a><br>
    <a href="menu.php?table=<?= $table_id ?>" class="btn btn-primary mt-2">⬅ Kembali ke Menu</a>
</div>
</body>
</html>
