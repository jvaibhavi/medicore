<?php
$action  = $_GET['action'] ?? 'list';
$success = $error = '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = sanitize($conn, $_POST['name']);
    $cat   = sanitize($conn, $_POST['category']);
    $unit  = sanitize($conn, $_POST['unit']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock_qty'];
    $min   = (int)$_POST['min_stock'];
    $conn->query("INSERT INTO medicines (name,category,unit,price,stock_qty,min_stock) VALUES ('$name','$cat','$unit',$price,$stock,$min)");
    $success = "Medicine added.";
}

if ($action === 'restock' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id  = (int)$_POST['id'];
    $qty = (int)$_POST['qty'];
    $conn->query("UPDATE medicines SET stock_qty=stock_qty+$qty WHERE id=$id");
    $success = "Stock updated.";
}

if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("DELETE FROM medicines WHERE id=$id");
    header("Location: index.php?page=pharmacy");
    exit;
}

$medicines  = $conn->query("SELECT * FROM medicines ORDER BY name");
$low_stock  = $conn->query("SELECT * FROM medicines WHERE stock_qty <= min_stock ORDER BY stock_qty ASC");

require_once 'views/admin/pharmacy.php';
