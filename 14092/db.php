<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "perfume_shop";

// เชื่อมต่อฐานข้อมูล
$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// เริ่ม Session ทุกครั้งที่มีการเรียกใช้ไฟล์นี้
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>