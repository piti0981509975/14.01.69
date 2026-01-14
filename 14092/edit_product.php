<?php
require 'db.php';
session_start();

// เช็คว่าเป็น Admin ไหม
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php"); exit();
}

// ดึงข้อมูลสินค้าเดิมมาแสดง
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id = $id");
$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขสินค้า</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .card { background: white; padding: 30px; border-radius: 10px; width: 400px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        .btn { width: 100%; padding: 10px; border: none; cursor: pointer; color: white; border-radius: 5px; }
        .btn-save { background: #27ae60; }
        .btn-back { background: #95a5a6; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="text-align:center;">✏️ แก้ไขสินค้า</h2>
        <form action="action.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="p_id" value="<?php echo $product['id']; ?>">
            
            <label>ชื่อสินค้า:</label>
            <input type="text" name="p_name" value="<?php echo $product['name']; ?>" required>
            
            <label>หมวดหมู่:</label>
            <select name="p_category">
                <option value="coffee" <?php if($product['category']=='coffee') echo 'selected'; ?>>กาแฟ</option>
                <option value="tea" <?php if($product['category']=='tea') echo 'selected'; ?>>ชา & นม</option>
                <option value="soda" <?php if($product['category']=='soda') echo 'selected'; ?>>โซดา</option>
                <option value="dessert" <?php if($product['category']=='dessert') echo 'selected'; ?>>ของหวาน</option>
            </select>

            <label>ราคา:</label>
            <input type="number" name="p_price" value="<?php echo $product['price']; ?>" required>
            
            <label>สต็อก:</label>
            <input type="number" name="p_stock" value="<?php echo $product['stock']; ?>" required>
            
            <label>เปลี่ยนรูปภาพ (ถ้าไม่เปลี่ยนให้เว้นว่าง):</label>
            <img src="<?php echo $product['image']; ?>" style="width: 50px; display:block; margin-bottom:5px;">
            <input type="file" name="p_image" accept="image/*">
            
            <button type="submit" name="update_product" class="btn btn-save">บันทึกการแก้ไข</button>
            <a href="admin.php#products"><button type="button" class="btn btn-back">ยกเลิก</button></a>
        </form>
    </div>
</body>
</html>