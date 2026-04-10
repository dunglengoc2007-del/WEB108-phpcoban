<?php
require_once 'auth.php';
require_once 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = (int)$_POST['id'];
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    
    $currentImage = $_POST['current_image'] ?? '';
    $imageName = $currentImage;

    // Xem xét upload ảnh mới và ghi đè
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "uploads/";
        $fileName = time() . "_article_" . preg_replace("/[^a-zA-Z0-9.]/", "", basename($_FILES["image"]["name"]));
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

    $stmt = $conn->prepare("UPDATE articles SET title=?, content=?, image=? WHERE id=?");
    $stmt->bind_param("sssi", $title, $content, $imageName, $id);
    $stmt->execute();
    
    header('Location: articles.php');
    exit;
}
?>
