<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Mặc định của XAMPP MySQL là rỗng
$dbname = 'product_management';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Vui lòng Import file database.sql vào phpMyAdmin: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
