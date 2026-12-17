<?php
$host     = "localhost";
$user     = "root";
$password = "";   // XAMPP mặc định để rỗng
$database = "fashion_mylishop";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect($host, $user, $password, $database);
    mysqli_set_charset($conn, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Kết nối thất bại: " . $e->getMessage());
}