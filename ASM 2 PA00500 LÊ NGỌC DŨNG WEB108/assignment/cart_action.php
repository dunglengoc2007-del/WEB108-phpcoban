<?php
require_once 'auth.php';
require_once 'db.php';

$action = $_GET['action'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($action === 'add') {
    // Kiểm tra hàng tồn kho
    $stmt = $conn->prepare("SELECT name, price, quantity, image FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($res->num_rows > 0) {
        $product = $res->fetch_assoc();
        
        if (isset($_SESSION['cart'][$id])) {
            if ($_SESSION['cart'][$id]['qty'] < $product['quantity']) {
                $_SESSION['cart'][$id]['qty']++;
                echo 'ok';
            } else {
                echo 'out_of_stock';
            }
        } else {
            if ($product['quantity'] > 0) {
                $_SESSION['cart'][$id] = [
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'qty' => 1,
                    'max_qty' => $product['quantity']
                ];
                echo 'ok';
            } else {
                echo 'out_of_stock';
            }
        }
    }
    exit;
}

if ($action === 'update') {
    $qty = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;
    if (isset($_SESSION['cart'][$id])) {
        if ($qty <= $_SESSION['cart'][$id]['max_qty']) {
            $_SESSION['cart'][$id]['qty'] = $qty;
            echo 'ok';
        } else {
            $_SESSION['cart'][$id]['qty'] = $_SESSION['cart'][$id]['max_qty']; // set max
            echo 'out_of_stock';
        }
    }
    exit;
}

if ($action === 'remove') {
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    echo 'ok';
    exit;
}

if ($action === 'view') {
    if (empty($_SESSION['cart'])) {
        echo '<div class="text-center text-muted my-5">Chưa có sản phẩm nào trong giỏ.<br>Hãy bấm vào sản phẩm bên trái đê thêm.</div>';
    } else {
        $total = 0;
        echo '<div class="flex-grow-1" style="overflow-y: auto;">';
        foreach ($_SESSION['cart'] as $pid => $item) {
            $subtotal = $item['price'] * $item['qty'];
            $total += $subtotal;
            echo '
            <div class="cart-item">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <div class="fw-bold small" style="max-width: 200px;">'.htmlspecialchars($item['name']).'</div>
                    <button class="btn btn-sm btn-link text-danger p-0" onclick="removeFromCart('.$pid.')">Xóa</button>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-danger small">'.number_format($item['price']).' $</div>
                    <div class="d-flex align-items-center">
                        <input type="number" class="form-control form-control-sm text-center" 
                               style="width: 60px;" 
                               value="'.$item['qty'].'" 
                               onchange="updateCart('.$pid.', this.value)" 
                               min="1" max="'.$item['max_qty'].'">
                    </div>
                </div>
            </div>';
        }
        echo '</div>';
        
        echo '
        <div class="mt-3 pt-3 border-top">
            <div class="d-flex justify-content-between fw-bold mb-3">
                <span class="fs-5">Tổng tiền:</span>
                <span class="fs-5 text-danger">'.number_format($total).' $</span>
            </div>
            
            <form action="checkout.php" method="POST">
                <div class="mb-2">
                    <input type="text" name="customer_name" class="form-control form-control-sm" required placeholder="Tên khách hàng (*)">
                </div>
                <div class="mb-2">
                    <input type="text" name="phone" class="form-control form-control-sm" required placeholder="Số điện thoại (*)">
                </div>
                <div class="mb-3">
                    <input type="text" name="address" class="form-control form-control-sm" placeholder="Địa chỉ giao hàng">
                </div>
                <button type="submit" class="btn btn-success w-100 fw-bold py-2">THANH TOÁN TẠO ĐƠN</button>
            </form>
        </div>';
    }
    exit;
}
?>
