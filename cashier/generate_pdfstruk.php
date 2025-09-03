<?php
require_once('../tcpdf/tcpdf.php');
include '../db.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_GET['id'])) {
    die("ID pesanan tidak ditemukan.");
}

$order_id = intval($_GET['id']);

// Ambil data pesanan
$orderQuery = $conn->query("SELECT * FROM orders WHERE id = $order_id");
$order = $orderQuery->fetch_assoc();

if (!$order) {
    die("Pesanan tidak ditemukan.");
}

// Ambil item pesanan
$itemQuery = $conn->query("
    SELECT m.name, oi.quantity, m.price 
    FROM order_items oi 
    JOIN menu m ON oi.menu_id = m.id 
    WHERE oi.order_id = $order_id
");

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);

// Header
$html = "<h2>Struk Pemesanan</h2>";
$html .= "<strong>Tanggal:</strong> {$order['created_at']}<br></p>";

$html .= "<table border='1' cellpadding='5'>
<tr>
    <th>Menu</th>
    <th>Jumlah</th>
    <th>Harga</th>
    <th>Total</th>
</tr>";

$total = 0;
while ($item = $itemQuery->fetch_assoc()) {
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
    $html .= "<tr>
        <td>{$item['name']}</td>
        <td>{$item['quantity']}</td>
        <td>Rp " . number_format($item['price'], 0, ',', '.') . "</td>
        <td>Rp " . number_format($subtotal, 0, ',', '.') . "</td>
    </tr>";
}

$html .= "<tr>
    <td colspan='3'><strong>Total</strong></td>
    <td><strong>Rp " . number_format($total, 0, ',', '.') . "</strong></td>
</tr>";
$html .= "</table>";

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output("struk_pesanan_{$order_id}.pdf", 'I');
?>
