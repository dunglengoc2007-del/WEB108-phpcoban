<?php
if(basename($_SERVER['PHP_SELF']) == 'display_articles.php') {
    die("File này không được truy cập trực tiếp!");
}

require_once 'db.php';

$sql = "SELECT id, title, image, created_at FROM articles WHERE 1=1";
$params = [];
$types = "";

if(!empty($search)){
    $sql .= " AND title LIKE ?";
    $params[] = "%".$search."%";
    $types .= "s";
}

$sql .= " ORDER BY id DESC";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("<div class='alert alert-danger m-3'><strong>Lỗi CSDL:</strong> Bảng <code>articles</code> chưa tồn tại trong MySQL. Bạn vui lòng vào phpMyAdmin để Import lại file <code>database.sql</code> mới nhất nhé! Chi tiết lỗi: " . $conn->error . "</div>");
}

if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo "<p class='text-muted text-center py-4'>Không tìm thấy bài viết nào.</p>";
} else {
    echo "<div class='table-responsive'>";
    echo "<table class='table table-hover align-middle mb-0'>";
    echo "<thead><tr>
            <th width='5%'>ID</th>
            <th width='15%'>Ảnh bìa</th>
            <th width='40%'>Tiêu đề</th>
            <th width='20%'>Ngày tạo</th>
            <th class='text-end'>Hành động</th>
          </tr></thead>";
    echo "<tbody>";
    while($row = $result->fetch_assoc()){
        $title = htmlspecialchars($row['title']);
        $date = date('d/m/Y H:i', strtotime($row['created_at']));
        
        $imgFile = !empty($row['image']) ? "uploads/".htmlspecialchars($row['image']) : '';
        $imgHtml = file_exists($imgFile) && !empty($row['image']) ? 
            "<img src='$imgFile' class='thumbnail-img'>" : 
            "<div class='no-image'>Trống</div>";
        
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>$imgHtml</td>";
        echo "<td><div class='fw-bold text-dark'>$title</div></td>";
        echo "<td><small class='text-muted'>$date</small></td>";
        echo "<td class='text-end'>
                <a href='edit_article_form.php?id={$row['id']}' class='btn btn-sm btn-outline-primary'>Sửa</a>
                <a href='delete_article.php?id={$row['id']}' class='btn btn-sm btn-outline-danger ms-1' onclick='return confirm(\"Bạn có chắc chắn muốn xóa bài viết này không?\")'>Xóa</a>
              </td>";
        echo "</tr>";
    }
    echo "</tbody></table></div>";
}
?>
