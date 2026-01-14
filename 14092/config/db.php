<?php
$conn = new mysqli("localhost","root","","shop_db");
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว");
}
session_start();
?>
