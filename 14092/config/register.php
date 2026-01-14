<?php
include "../config/db.php";

if ($_POST) {
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(fullname,email,password)
            VALUES('$name','$email','$pass')";
    $conn->query($sql);
    header("location: login.php");
}
?>
<form method="post">
    <input name="fullname" placeholder="ชื่อ-สกุล">
    <input name="email" placeholder="อีเมล">
    <input type="password" name="password" placeholder="รหัสผ่าน">
    <button>สมัครสมาชิก</button>
</form>
