<?php
$host = "localhost";
$dbname = "buoi2_php";
$user = "root";
$pass = ""; // đổi nếu có

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Lỗi kết nối DB: " . $e->getMessage());
}
