<?php
require_once 'auth.php';
require_once 'db.php';

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    
    // Lấy ảnh cũ để xóa file vật lý
    $stmt = $conn->prepare("SELECT image FROM articles WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if(!empty($row['image']) && file_exists('uploads/' . $row['image'])) {
            unlink('uploads/' . $row['image']);
        }
    }
    
    // Xóa record SQL
    $stmt = $conn->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header('Location: articles.php');
exit;
?>
