<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand text-white" href="products.php" style="background:none;-webkit-text-fill-color:white;">Admin Panel</a>
            <div class="d-flex align-items-center text-white">
                <span class="me-3 small">Xin chào, <b><?= htmlspecialchars($_SESSION['username']) ?></b></span>
                <a href="logout.php" class="btn btn-sm btn-danger">Đăng xuất</a>
            </div>
        </div>
    </nav>
    <div class="container pb-5">
        <div class="card card-premium mx-auto" style="max-width: 650px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Thêm Sản phẩm Mới</h4>
                    <a href="products.php" class="btn btn-outline-secondary btn-sm">Quay lại danh sách</a>
                </div>
                
                <form action="add_product.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Tên sản phẩm *</label>
                        <input type="text" name="name" class="form-control" required placeholder="Nhập tên sản phẩm...">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Giá ($) *</label>
                            <input type="number" name="price" class="form-control" required min="1" placeholder="Ví dụ: 500">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Số lượng *</label>
                            <input type="number" name="quantity" class="form-control" required min="1" placeholder="Ví dụ: 10">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Danh mục *</label>
                        <select name="category" class="form-select" required>
                            <option value="Laptop">Laptop</option>
                            <option value="Mobile">Mobile</option>
                            <option value="Phụ kiện">Phụ kiện</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Mô tả ngắn</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Mô tả về sản phẩm..."></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Hình ảnh sản phẩm (Tùy chọn)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="form-text">Nhận các tệp: .jpg, .png, .jpeg, .gif</div>
                    </div>
                    <button type="submit" class="btn btn-gradient w-100 py-2 fw-bold">Lưu Sản Phẩm</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
