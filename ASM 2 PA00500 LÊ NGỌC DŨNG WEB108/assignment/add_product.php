<?php
require_once 'auth.php';
require_once 'db.php'; // Sử dụng CSDL MySQL

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? 0;
    $quantity = $_POST['quantity'] ?? 0;
    $category = $_POST['category'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $imageName = '';

    // Xử lý upload ảnh
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "uploads/";
        $fileName = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", basename($_FILES["image"]["name"]));
        $targetFilePath = $targetDir . $fileName;
        
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = array('jpg','png','jpeg','gif');
        
        if(in_array($fileType, $allowedTypes)){
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)){
                $imageName = $fileName;
            }
        }
    }

    // Insert vào MySQL
    $stmt = $conn->prepare("INSERT INTO products (name, category, price, quantity, image, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdiss", $name, $category, $price, $quantity, $imageName, $description);
    $stmt->execute();
    
    header('Location: products.php');
    exit;
}
?>
