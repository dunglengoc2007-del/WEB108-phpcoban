<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Bài viết</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <!-- Nhúng CKEditor 4 -->
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="products.php" style="background:none;-webkit-text-fill-color:white;">Admin Panel</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="products.php">Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="orders.php">Đơn hàng</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="articles.php">Bài viết</a></li>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <span class="me-3 small">Xin chào, <b><?= htmlspecialchars($_SESSION['username']) ?></b></span>
                    <a href="logout.php" class="btn btn-sm btn-danger">Đăng xuất</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="card card-premium mx-auto" style="max-width: 900px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Thêm Bài viết Mới</h4>
                    <a href="articles.php" class="btn btn-outline-secondary btn-sm">Quay lại danh sách</a>
                </div>
                
                <form action="add_article.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Tiêu đề (Title) *</label>
                        <input type="text" name="title" class="form-control" required placeholder="Nhập tiêu đề bài viết...">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nội dung (Content) *</label>
                        <textarea name="content" id="content_editor" rows="15" required placeholder="Nội dung bài viết..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Ảnh bìa (Tùy chọn)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="form-text">Nhận các tệp: .jpg, .png, .jpeg, .gif</div>
                    </div>
                    
                    <button type="submit" class="btn btn-gradient w-100 py-2 fw-bold">Đăng Bài Viết</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Khởi tạo CKEditor cho textarea có id="content_editor"
        CKEDITOR.replace('content_editor', {
            height: 400
        });
    </script>
</body>
</html>
