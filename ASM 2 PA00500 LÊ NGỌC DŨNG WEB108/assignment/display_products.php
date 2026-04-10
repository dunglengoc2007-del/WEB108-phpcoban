<?php
// Tránh truy cập trực tiếp file phần khung này
if(basename($_SERVER['PHP_SELF']) == 'display_products.php') {
    die("File này không được truy cập trực tiếp!");
}

require_once 'db.php';

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
$types = "";

if(!empty($search)){
    $sql .= " AND name LIKE ?";
    $params[] = "%".$search."%";
    $types .= "s";
}
if(!empty($category)){
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY id DESC"; // Mới xếp lên đầu
$stmt = $conn->prepare($sql);

if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo "<p class='text-muted text-center py-4'>Không tìm thấy dữ liệu.</p>";
} else {
    echo "<div class='table-responsive'>";
    echo "<table class='table table-hover align-middle mb-0'>";
    echo "<thead><tr>
            <th>ID</th>
            <th>Hình ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Danh mục</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th class='text-end'>Hành động</th>
          </tr></thead>";
    echo "<tbody>";
    while($p = $result->fetch_assoc()){
        $pName = htmlspecialchars($p['name']);
        $pCat = htmlspecialchars($p['category']);
        $pPrice = number_format($p['price']);
        
        $imgFile = !empty($p['image']) ? "uploads/".htmlspecialchars($p['image']) : '';
        $imgHtml = file_exists($imgFile) && !empty($p['image']) ? 
            "<img src='$imgFile' class='thumbnail-img'>" : 
            "<div class='no-image'>Trống</div>";
        
        echo "<tr>";
        echo "<td>{$p['id']}</td>";
        echo "<td>$imgHtml</td>";
        echo "<td><div class='fw-bold text-dark'>$pName</div>
              <small class='text-muted'>".htmlspecialchars($p['description'])."</small></td>";
        echo "<td><span class='badge bg-info text-dark'>$pCat</span></td>";
        echo "<td>$pPrice $</td>";
        echo "<td>{$p['quantity']}</td>";
        echo "<td class='text-end'>
                <a href='edit_product_form.php?id={$p['id']}' class='btn btn-sm btn-outline-primary'>Sửa</a>
                <a href='delete_product.php?id={$p['id']}' class='btn btn-sm btn-outline-danger ms-1' onclick='return confirm(\"Bạn có chắc chắn muốn xóa sản phẩm này không?\")'>Xóa</a>
              </td>";
        echo "</tr>";
    }
    echo "</tbody></table></div>";
}
?>
