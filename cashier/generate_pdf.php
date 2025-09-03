<?php
require_once('../tcpdf/tcpdf.php'); // Pastikan path sesuai
include '../db.php';

if (!isset($_GET['id'])) {
    die('ID pesanan tidak ditemukan.');
}

$order_id = intval($_GET['id']);

// Ambil data pesanan
$order = $conn->query("SELECT * FROM orders WHERE id = $order_id")->fetch_assoc();
$items = $conn->query("SELECT m.name, oi.quantity FROM order_items oi JOIN menu m ON oi.menu_id = m.id WHERE oi.order_id = $order_id");

// Buat objek PDF
$pdf = new TCPDF();
$pdf->AddPage();

// Judul
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Detail Pesanan', 0, 1, 'C');

// Informasi pesanan
$pdf->SetFont('helvetica', '', 12);
$pdf->Ln(5);
$pdf->Cell(0, 10, 'Meja: ' . $order['table_id'], 0, 1);
$pdf->Cell(0, 10, 'Status: ' . ucfirst($order['status']), 0, 1);
$pdf->Cell(0, 10, 'Waktu: ' . $order['created_at'], 0, 1);

$pdf->Ln(5);
$pdf->Cell(0, 10, 'Item:', 0, 1);

// List item
while ($item = $items->fetch_assoc()) {
    $pdf->Cell(0, 10, $item['name'] . ' x' . $item['quantity'], 0, 1);
}

// Output PDF
$pdf->Output('pesanan_' . $order_id . '.pdf', 'I');
