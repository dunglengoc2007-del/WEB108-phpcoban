<?php
if(basename($_SERVER['PHP_SELF']) == 'display_orders.php') {
    die("File này không được truy cập trực tiếp!");
}

require_once 'db.php';

$sql = "SELECT id, customer_name, phone, address, total_price, status, created_at FROM orders WHERE 1=1";
$params = [];
$types = "";

if(!empty($search)){
    $sql .= " AND (customer_name LIKE ? OR phone LIKE ?)";
    $params[] = "%".$search."%";
    $params[] = "%".$search."%";
    $types .= "ss";
}

if(!empty($status)){
    $sql .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("<div class='alert alert-danger m-3'><strong>Lỗi CSDL:</strong> Bảng <code>orders</code> chưa tồn tại trong MySQL. Xin vui lòng Import (hoặc chạy) lại cấu trúc bảng mới nhất.</div>");
}

if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo "<p class='text-muted text-center py-4'>Không tìm thấy đơn hàng nào.</p>";
} else {
    echo "<div class='table-responsive'>";
    echo "<table class='table table-hover align-middle mb-0'>";
    echo "<thead><tr>
            <th width='5%'>ID</th>
            <th width='25%'>Khách hàng</th>
            <th width='15%'>Liên hệ</th>
            <th width='20%'>Tổng tiền</th>
            <th width='15%'>Trạng thái</th>
            <th class='text-end'>Hành động</th>
          </tr></thead>";
    echo "<tbody>";
    while($row = $result->fetch_assoc()){
        $customer = htmlspecialchars($row['customer_name']);
        $phone = htmlspecialchars($row['phone']);
        $address = htmlspecialchars($row['address']);
        $price = number_format($row['total_price']);
        
        $badgeClass = 'bg-secondary';
        if ($row['status'] == 'Đã hoàn thành') $badgeClass = 'bg-success';
        if ($row['status'] == 'Đang xử lý') $badgeClass = 'bg-warning text-dark';
        if ($row['status'] == 'Đã hủy') $badgeClass = 'bg-danger';

        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>
                <div class='fw-bold text-dark'>$customer</div>
                <small class='text-muted'>$address</small>
              </td>";
        echo "<td>$phone</td>";
        echo "<td><b class='text-danger'>$price $</b></td>";
        echo "<td><span class='badge $badgeClass'>{$row['status']}</span></td>";
        echo "<td class='text-end'>
                <a href='edit_order_form.php?id={$row['id']}' class='btn btn-sm btn-outline-primary'>Cập nhật</a>
                <a href='delete_order.php?id={$row['id']}' class='btn btn-sm btn-outline-danger ms-1' onclick='return confirm(\"Bạn có chắc chắn muốn xóa đơn hàng này?\")'>Xóa</a>
              </td>";
        echo "</tr>";
    }
    echo "</tbody></table></div>";
}
?>
