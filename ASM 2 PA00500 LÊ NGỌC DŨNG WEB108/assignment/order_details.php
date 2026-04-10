<?php
require_once 'auth.php';
require_once 'db.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Lấy thông tin đơn hàng
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Đơn hàng không tồn tại.");
}

// Lấy chi tiết đơn hàng
$stmt_items = $conn->prepare("SELECT oi.*, p.name as product_name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items = $stmt_items->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết hóa đơn #<?= $order_id ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            font-size: 16px;
            line-height: 24px;
            background: #fff;
        }
        @media print {
            .no-print { display: none; }
            .invoice-box { box-shadow: none; border: none; }
        }
    </style>
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="invoice-box">
            <div class="text-center mb-4">
                <h2 class="fw-bold">HÓA ĐƠN BÁN HÀNG</h2>
                <p class="text-muted">Mã đơn hàng: #<?= $order_id ?> | Ngày: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
            </div>

            <div class="row mb-4">
                <div class="col-sm-6">
                    <h6 class="fw-bold text-muted">Thông tin khách hàng:</h6>
                    <div><strong><?= htmlspecialchars($order['customer_name']) ?></strong></div>
                    <div>SĐT: <?= htmlspecialchars($order['phone']) ?></div>
                    <div>Địa chỉ: <?= htmlspecialchars($order['address']) ?></div>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <h6 class="fw-bold text-muted">Trạng thái:</h6>
                    <span class="badge bg-success"><?= $order['status'] ?></span>
                </div>
            </div>

            <table class="table table-bordered">
                <thead class="bg-light">
                    <tr>
                        <th>Sản phẩm</th>
                        <th class="text-center">Số lượng</th>
                        <th class="text-end">Đơn giá</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($item = $items->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td class="text-center"><?= $item['quantity'] ?></td>
                        <td class="text-end"><?= number_format($item['price']) ?> $</td>
                        <td class="text-end"><?= number_format($item['price'] * $item['quantity']) ?> $</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end text-uppercase">Tổng cộng:</th>
                        <th class="text-end text-danger fs-5"><?= number_format($order['total_price']) ?> $</th>
                    </tr>
                </tfoot>
            </table>

            <div class="text-center mt-5 no-print">
                <button onclick="window.print()" class="btn btn-primary me-2">In hóa đơn</button>
                <a href="sale.php" class="btn btn-outline-secondary">Tiếp tục bán hàng</a>
                <a href="orders.php" class="btn btn-link mt-2 d-block">Quản lý tất cả đơn hàng</a>
            </div>
        </div>
    </div>
</body>
</html>
