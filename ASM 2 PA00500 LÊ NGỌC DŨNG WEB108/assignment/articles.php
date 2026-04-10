<?php
require_once 'auth.php';
$search = $_GET['search'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Bài viết</title>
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
                        <a class="nav-link" href="orders.php">Quản lý Đơn hàng</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active fw-bold border-bottom" href="articles.php">Quản lý Bài viết</a>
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
            <h2 class="h4 mb-0 fw-bold">Danh sách Bài viết</h2>
            <a href="add_article_form.php" class="btn btn-primary shadow-sm">+ Thêm bài viết mới</a>
        </div>

        <!-- Form Tìm Kiếm -->
        <div class="card card-premium mb-4">
            <div class="card-body py-3">
                <form method="GET" action="articles.php" class="row gx-3 py-1 align-items-center">
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="search" placeholder="Nhập tiêu đề tìm kiếm..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-outline-secondary">Tìm bài</button>
                        <a href="articles.php" class="btn btn-link text-muted text-decoration-none">Bỏ lọc</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Danh sách -->
        <div class="table-container">
            <?php include 'display_articles.php'; ?>
        </div>
    </div>
</body>
</html>
