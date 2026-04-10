<?php
require_once 'auth.php';
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order = null;

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0) {
    $order = $result->fetch_assoc();
}

if(!$order){
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
    echo "<div class='container mt-5 alert alert-danger'>Đơn hàng không tồn tại! <a href='orders.php'>Quay lại</a></div>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật Đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="products.php" style="background:none;-webkit-text-fill-color:white;">Admin Panel</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="products.php">Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="orders.php">Đơn hàng</a></li>
                    <li class="nav-item"><a class="nav-link" href="articles.php">Bài viết</a></li>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <span class="me-3 small">Xin chào, <b><?= htmlspecialchars($_SESSION['username']) ?></b></span>
                    <a href="logout.php" class="btn btn-sm btn-danger">Đăng xuất</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="card card-premium mx-auto" style="max-width: 600px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Cập nhật Đơn hàng #<?= $order['id'] ?></h4>
                    <a href="orders.php" class="btn btn-outline-secondary btn-sm">Quay lại danh sách</a>
                </div>
                
                <form action="edit_order.php" method="POST">
                    <input type="hidden" name="id" value="<?= $order['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Tên Khách Hàng *</label>
                        <input type="text" name="customer_name" class="form-control" required value="<?= htmlspecialchars($order['customer_name']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Số điện thoại *</label>
                        <input type="text" name="phone" class="form-control" required value="<?= htmlspecialchars($order['phone']) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Địa chỉ</label>
                        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($order['address'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Tổng tiền ($) *</label>
                        <input type="number" name="total_price" class="form-control" required min="0" step="0.01" value="<?= $order['total_price'] ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="Đang xử lý" <?= $order['status'] == 'Đang xử lý' ? 'selected' : '' ?>>Đang xử lý</option>
                            <option value="Đã hoàn thành" <?= $order['status'] == 'Đã hoàn thành' ? 'selected' : '' ?>>Đã hoàn thành</option>
                            <option value="Đã hủy" <?= $order['status'] == 'Đã hủy' ? 'selected' : '' ?>>Đã hủy</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-warning w-100 py-2 fw-bold text-dark">Lưu Các Thay Đổi</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
