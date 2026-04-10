<?php
require_once 'auth.php';
require_once 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(empty($_SESSION['cart'])) {
        header('Location: sale.php');
        exit;
    }

    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $status = 'Đã hoàn thành'; // Đơn bán tại quầy POS mặc định Hoàn thành
    
    // Tính tổng tiền
    $total_price = 0;
    foreach($_SESSION['cart'] as $item) {
        $total_price += $item['price'] * $item['qty'];
    }

    $conn->begin_transaction();
    try {
        // B1: Insert vào bảng orders
        $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address, total_price, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $customer_name, $phone, $address, $total_price, $status);
        $stmt->execute();
        $order_id = $conn->insert_id;

        // B2: Insert vào order_items & Trừ Số lượng tồn kho
        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt_stock = $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");

        foreach($_SESSION['cart'] as $p_id => $item) {
            $qty = $item['qty'];
            $price = $item['price'];
            
            // Insert item
            $stmt_item->bind_param("iiid", $order_id, $p_id, $qty, $price);
            $stmt_item->execute();
            
            // Deduct stock
            $stmt_stock->bind_param("ii", $qty, $p_id);
            $stmt_stock->execute();
        }

        $conn->commit();
        
        // Clear cart
        unset($_SESSION['cart']);
        
        // Chuyển hướng đến trang chi tiết hóa đơn
        header('Location: order_details.php?id=' . $order_id);
        exit;
        
    } catch (Exception $e) {
        $conn->rollback();
        die("Lỗi khi tạo đơn hàng: " . $e->getMessage());
    }
}
?>
