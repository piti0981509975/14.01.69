<?php
include "../config/db.php";
if ($_SESSION['user']['role'] != 'admin') exit("เฉพาะแอดมิน");
?>

<h2>📊 หลังร้าน (Admin Dashboard)</h2>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">
  <div>👤 ผู้ใช้ทั้งหมด<br>
  <?php echo $conn->query("SELECT * FROM users")->num_rows; ?></div>

  <div>📦 สินค้าทั้งหมด<br>
  <?php echo $conn->query("SELECT * FROM products")->num_rows; ?></div>

  <div>🛒 คำสั่งซื้อทั้งหมด<br>
  <?php echo $conn->query("SELECT * FROM orders")->num_rows; ?></div>
</div>
