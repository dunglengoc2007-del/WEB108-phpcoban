<?php
require_once 'auth.php';
require_once 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = (int)$_POST['id'];
    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? 0;
    $quantity = $_POST['quantity'] ?? 0;
    $category = $_POST['category'] ?? '';
    $description = trim($_POST['description'] ?? '');
    
    $currentImage = $_POST['current_image'] ?? '';
    $imageName = $currentImage;

    // Xem xét upload ảnh mới và ghi đè
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "uploads/";
        $fileName = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", basename($_FILES["image"]["name"]));
        $targetFilePath = $targetDir . $fileName;
        
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = array('jpg','png','jpeg','gif');
        
        if(in_array($fileType, $allowedTypes)){
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)){
                $imageName = $fileName;
                
                // Xóa ảnh cũ
                if(!empty($currentImage) && file_exists('uploads/' . $currentImage)) {
                    unlink('uploads/' . $currentImage);
                }
            }
        }
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, category=?, price=?, quantity=?, description=?, image=? WHERE id=?");
    $stmt->bind_param("ssdissi", $name, $category, $price, $quantity, $description, $imageName, $id);
    $stmt->execute();
    
    header('Location: products.php');
    exit;
}
?>
