<?php 
require_once 'auth.php';
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0) {
    $product = $result->fetch_assoc();
}

if(!$product){
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
    echo "<div class='container mt-5 alert alert-danger'>Sản phẩm không tồn tại! <a href='products.php'>Quay lại</a></div>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Sản phẩm</title>
    <!-- Có sử dụng Bootstrap 5 theo đúng yêu cầu -->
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
                    <h4 class="fw-bold mb-0">Cập nhật Sản phẩm</h4>
                    <a href="products.php" class="btn btn-outline-secondary btn-sm">Quay lại danh sách</a>
                </div>
                
                <form action="edit_product.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="current_image" value="<?= htmlspecialchars($product['image'] ?? '') ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Tên sản phẩm *</label>
                        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($product['name']) ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Giá ($) *</label>
                            <input type="number" name="price" class="form-control" required min="1" step="0.01" value="<?= $product['price'] ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Số lượng *</label>
                            <input type="number" name="quantity" class="form-control" required min="1" value="<?= $product['quantity'] ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Danh mục *</label>
                        <select name="category" class="form-select" required>
                            <option value="Laptop" <?= $product['category'] == 'Laptop' ? 'selected' : '' ?>>Laptop</option>
                            <option value="Mobile" <?= $product['category'] == 'Mobile' ? 'selected' : '' ?>>Mobile</option>
                            <option value="Phụ kiện" <?= $product['category'] == 'Phụ kiện' ? 'selected' : '' ?>>Phụ kiện</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Mô tả ngắn</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Đổi hình ảnh (Bỏ qua nếu giữ nguyên)</label>
                        <?php if(!empty($product['image'])): ?>
                            <div class="mb-3 bg-light p-2 rounded text-center" style="border: 1px solid #dee2e6;">
                                <p class="small text-muted mb-1">Ảnh hiện hành tĩnh</p>
                                <img src="uploads/<?= htmlspecialchars($product['image']) ?>" alt="Ảnh hiện tại" style="height: 100px; border-radius: 8px; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-warning w-100 py-2 fw-bold text-dark">Lưu Thay Đổi</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
