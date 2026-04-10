<?php
require_once 'auth.php';
require_once 'db.php';

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Lấy danh sách sản phẩm để đưa vào POS
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM products WHERE name LIKE ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$searchParam = "%" . $search . "%";
$stmt->bind_param("s", $searchParam);
$stmt->execute();
$products = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bán hàng (POS)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .product-card { cursor: pointer; transition: 0.2s; }
        .product-card:hover { transform: translateY(-3px); box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-color: #0d6efd; }
        .pos-layout { height: calc(100vh - 150px); overflow-y: auto; }
        .cart-item { border-bottom: 1px dashed #ccc; padding-bottom: 10px; margin-bottom: 10px; }
        .img-pos { height: 80px; object-fit: contain; width: 100%; border-radius: 8px; margin-bottom: 10px; background: #fff;}
    </style>
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-white fw-bold" href="products.php" style="background:none;-webkit-text-fill-color:white;">Admin Panel</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="products.php">Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link active text-warning fw-bold border-bottom border-warning" href="sale.php">Bán hàng (POS)</a></li>
                    <li class="nav-item"><a class="nav-link" href="orders.php">Đơn hàng</a></li>
                    <li class="nav-item"><a class="nav-link" href="articles.php">Bài viết</a></li>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <span class="me-3 small">Xin chào, <b><?= htmlspecialchars($_SESSION['username']) ?></b></span>
                    <a href="logout.php" class="btn btn-sm btn-danger">Đăng xuất</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 pb-5">
        <div class="row">
            <!-- Khu vực chọn Sản phẩm -->
            <div class="col-md-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold mb-0">Danh mục sản phẩm</h4>
                    <form method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Tìm sản phẩm..." value="<?= htmlspecialchars($search) ?>">
                        <button type="submit" class="btn btn-sm btn-secondary">Tìm</button>
                    </form>
                </div>
                
                <div class="row row-cols-1 row-cols-md-4 g-3 pos-layout pe-2">
                    <?php while($p = $products->fetch_assoc()): ?>
                        <div class="col">
                            <div class="card h-100 product-card p-2" onclick="addToCart(<?= $p['id'] ?>)">
                                <?php $img = !empty($p['image']) ? "uploads/".$p['image'] : 'https://via.placeholder.com/150?text=No+Image'; ?>
                                <img src="<?= htmlspecialchars($img) ?>" class="img-pos" onerror="this.src='https://via.placeholder.com/150?text=No+Image'">
                                <div class="card-body p-0 text-center">
                                    <div class="fw-bold small text-truncate" title="<?= htmlspecialchars($p['name']) ?>"><?= htmlspecialchars($p['name']) ?></div>
                                    <div class="text-danger fw-bold"><?= number_format($p['price']) ?> $</div>
                                    <div class="text-muted small">Kho: <?= $p['quantity'] ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Khu vực Giỏ hàng / Đơn hàng -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-primary text-white fw-bold">Giỏ hàng hiện tại</div>
                    <div class="card-body d-flex flex-column" id="cart_content">
                        <!-- Giỏ hàng sẽ được load bằng AJAX -->
                        <div class="text-center text-muted my-5">Đang tải giỏ hàng...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts AJAX -->
    <script>
        function loadCart() {
            fetch('cart_action.php?action=view')
            .then(res => res.text())
            .then(html => {
                document.getElementById('cart_content').innerHTML = html;
            });
        }
        
        function addToCart(id) {
            fetch('cart_action.php?action=add&id=' + id)
            .then(res => res.text())
            .then(res => {
                if(res === 'out_of_stock') alert('Sản phẩm đã hết hàng!');
                loadCart();
            });
        }

        function updateCart(id, qty) {
            if(qty < 1) qty = 1;
            fetch('cart_action.php?action=update&id=' + id + '&qty=' + qty)
            .then(res => res.text())
            .then(res => {
                if(res === 'out_of_stock') alert('Vượt quá số lượng tồn kho!');
                loadCart();
            });
        }

        function removeFromCart(id) {
            fetch('cart_action.php?action=remove&id=' + id)
            .then(() => loadCart());
        }

        // Tải giỏ hàng khi trang vừa load xong
        document.addEventListener('DOMContentLoaded', loadCart);
    </script>
</body>
</html>
