<?php
include "../config/db.php";

if ($_POST) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $res->fetch_assoc();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user'] = $user;
        header("location: ../index.php");
    } else {
        echo "เข้าสู่ระบบไม่สำเร็จ";
    }
}
?>
<form method="post">
    <input name="email">
    <input type="password" name="password">
    <button>เข้าสู่ระบบ</button>
</form>
