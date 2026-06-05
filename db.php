<?php
$servername = "sql302.infinityfree.com";
$username = "if0_42081902";
$password = "w6bWbeI8FbPI"; // اتركه فارغاً تماماً بدون أي أحرف
$dbname = "if0_42081902_ewan_db"; // اسم قاعدة البيانات المحلية عندك

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// ضبط الترميز للعربي
$conn->set_charset("utf8mb4");
?>