<?php
require_once 'auth.php';
require_once 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $total_price = $_POST['total_price'] ?? 0;
    $status = $_POST['status'] ?? 'Đang xử lý';

    $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address, total_price, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssds", $customer_name, $phone, $address, $total_price, $status);
    $stmt->execute();
    
    header('Location: orders.php');
    exit;
}
?>
