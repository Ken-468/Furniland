<?php

// Kết nối CSDL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "furniland_db";

try {
    // Thêm charset=utf8 vào DSN để thiết lập UTF-8
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    debug("Connection failed: " . $e->getMessage());
}
