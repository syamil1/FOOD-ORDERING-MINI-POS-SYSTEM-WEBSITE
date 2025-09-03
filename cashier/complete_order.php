<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$id = intval($_GET['id']);
$conn->query("UPDATE orders SET status = 'completed' WHERE id = $id");
header("Location: orders.php");
exit;
