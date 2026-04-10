<?php
require_once 'auth.php';
require_once 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'] ?? 0;
    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $total_price = $_POST['total_price'] ?? 0;
    $status = $_POST['status'] ?? 'Đang xử lý';

    $stmt = $conn->prepare("UPDATE orders SET customer_name = ?, phone = ?, address = ?, total_price = ?, status = ? WHERE id = ?");
    $stmt->bind_param("sssdsi", $customer_name, $phone, $address, $total_price, $status, $id);
    $stmt->execute();
    
    header('Location: orders.php');
    exit;
}
?>
