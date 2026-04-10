<?php
session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Gọi kết nối database
    require_once 'db.php';
    
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Dùng Prepared Statement để chống SQL Injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header('Location: products.php');
        exit;
    } else {
        $error = 'Sai tài khoản hoặc mật khẩu!';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Quản lý Sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="text-center mb-4">
                <h3 class="fw-bold mb-1">ĐĂNG NHẬP</h3>
                <p class="text-muted small">Hệ thống quản lý sản phẩm (MySQL Version)</p>
            </div>
            
            <?php if($error): ?>
                <div class="alert alert-danger small py-2"><?= htmlspecialchars($error) ?></div>
            <?php else: ?>
                <div class="alert alert-info small py-2">Tài khoản mặc định: <b>admin</b> / <b>123</b></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">Tài khoản</label>
                    <input type="text" name="username" class="form-control" required placeholder="Nhập username">
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold">Mật khẩu</label>
                    <input type="password" name="password" class="form-control" required placeholder="Nhập password">
                </div>
                <button type="submit" class="btn btn-gradient w-100 py-2 fw-bold">Đăng Nhập</button>
            </form>
        </div>
    </div>
</body>
</html>
