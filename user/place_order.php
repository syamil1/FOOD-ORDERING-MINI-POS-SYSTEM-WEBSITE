<?php
ini_set('session.cookie_path', '/');
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $menu_id = $_POST['menu_id'] ?? null;
    $quantity = $_POST['quantity'] ?? 1;
    $table_id = $_POST['table_id'] ?? 1;
    $total_price = $_POST['total_price'] ?? 0;


    if (!$menu_id || !$quantity || !$table_id) {
        die("Data tidak lengkap.");
    }

    $checkOrder = $conn->query("SELECT id FROM orders WHERE table_id = $table_id AND status = 'pending' LIMIT 1") or die($conn->error);

    

if ($checkOrder->num_rows > 0) {
  $order = $checkOrder->fetch_assoc();
    $order_id = $order['id']; // Tetapkan ID dulu
    $conn->query("UPDATE orders SET total_price = $total_price WHERE id = $order_id");
} else {
    if ($user_id !== null) {
        $query = "INSERT INTO orders (table_id, user_id, status, created_at, total_price) 
                  VALUES ($table_id, $user_id, 'pending', NOW(), $total_price)";
    } else {
        $query = "INSERT INTO orders (table_id, status, created_at, total_price) 
                  VALUES ($table_id, 'pending', NOW(), $total_price)";
    }
    $conn->query($query) or die($conn->error);
    $order_id = $conn->insert_id;
}

    $stmt = $conn->prepare("INSERT INTO order_items (order_id, menu_id, quantity) VALUES (?, ?, ?)") or die($conn->error);
    $stmt->bind_param("iii", $order_id, $menu_id, $quantity);
    $stmt->execute();

    // Redirect kembali ke menu
    header("Location: menu.php?table=$table_id&success=1");
    exit;
} else {
    die("Invalid request method.");
}
