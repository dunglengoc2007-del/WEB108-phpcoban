<?php 
require_once 'auth.php';
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = null;

$stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0) {
    $article = $result->fetch_assoc();
}

if(!$article){
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
    echo "<div class='container mt-5 alert alert-danger'>Bài viết không tồn tại! <a href='articles.php'>Quay lại</a></div>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Bài viết</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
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
                    <h4 class="fw-bold mb-0">Sửa Bài viết</h4>
                    <a href="articles.php" class="btn btn-outline-secondary btn-sm">Quay lại danh sách</a>
                </div>
                
                <form action="edit_article.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $article['id'] ?>">
                    <input type="hidden" name="current_image" value="<?= htmlspecialchars($article['image'] ?? '') ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Tiêu đề (Title) *</label>
                        <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($article['title']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nội dung (Content) *</label>
                        <textarea name="content" id="content_editor" rows="15" required><?= htmlspecialchars($article['content'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Thay ảnh bìa (Bỏ qua nếu giữ nguyên)</label>
                        <?php if(!empty($article['image'])): ?>
                            <div class="mb-3 bg-light p-2 rounded text-center" style="border: 1px solid #dee2e6;">
                                <p class="small text-muted mb-1">Ảnh bìa hiện hành</p>
                                <img src="uploads/<?= htmlspecialchars($article['image']) ?>" alt="Ảnh hiện tại" style="height: 120px; border-radius: 8px; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-2 fw-bold text-dark">Lưu Bài Viết</button>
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
