<?php
require_once 'auth.php';
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand text-white" href="products.php" style="background:none;-webkit-text-fill-color:white;">Admin Panel</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Quản lý Sản phẩm</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-warning fw-bold" href="sale.php">Bán hàng (POS)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active fw-bold border-bottom" href="orders.php">Quản lý Đơn hàng</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="articles.php">Quản lý Bài viết</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <span class="me-3 small">Xin chào, <b><?= htmlspecialchars($_SESSION['username']) ?></b></span>
                    <a href="logout.php" class="btn btn-sm btn-danger">Đăng xuất</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <!-- Header & Thêm mới -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0 fw-bold">Danh sách Đơn hàng</h2>
            <a href="add_order_form.php" class="btn btn-primary shadow-sm">+ Thêm đơn hàng</a>
        </div>

        <!-- Form Tìm Kiếm -->
        <div class="card card-premium mb-4">
            <div class="card-body py-3">
                <form method="GET" action="orders.php" class="row gx-3 py-1 align-items-center">
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="search" placeholder="Nhập tên khách hàng, SĐT..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="col-sm-4">
                        <select class="form-select" name="status">
                            <option value="">-- Tất cả trạng thái --</option>
                            <option value="Đang xử lý" <?= $status === 'Đang xử lý' ? 'selected' : '' ?>>Đang xử lý</option>
                            <option value="Đã hoàn thành" <?= $status === 'Đã hoàn thành' ? 'selected' : '' ?>>Đã hoàn thành</option>
                            <option value="Đã hủy" <?= $status === 'Đã hủy' ? 'selected' : '' ?>>Đã hủy</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-outline-secondary">Lọc</button>
                        <a href="orders.php" class="btn btn-link text-muted text-decoration-none">Bỏ lọc</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Danh sách -->
        <div class="table-container">
            <?php include 'display_orders.php'; ?>
        </div>
    </div>
</body>
</html>
