<?php
include "../config/db.php";
if ($_SESSION['user']['role'] != 'admin') exit("เฉพาะแอดมิน");

if ($_POST) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $conn->query("INSERT INTO products(name,price,stock) 
                  VALUES('$name','$price','$stock')");
}
$products = $conn->query("SELECT * FROM products");
?>
<form method="post">
    <input name="name" placeholder="ชื่อสินค้า">
    <input name="price" placeholder="ราคา">
    <input name="stock" placeholder="จำนวน">
    <button>เพิ่มสินค้า</button>
</form>

<?php while($p=$products->fetch_assoc()): ?>
<p>
<?= $p['name'] ?> | ราคา <?= $p['price'] ?> | คงเหลือ <?= $p['stock'] ?>
</p>
<?php endwhile; ?>
