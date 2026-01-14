<?php
require 'db.php';

// แก้ไขเรื่อง Session ซ้ำซ้อน
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ---------------------------------------------------
// 1. ระบบสมัครสมาชิก (Register)
// ---------------------------------------------------
if (isset($_POST['register'])) {
    $email = $_POST['email'];
    $p1 = $_POST['psw-reg'];
    $p2 = $_POST['psw-repeat'];

    if ($p1 !== $p2) {
        echo "<script>alert('รหัสผ่านไม่ตรงกัน'); window.location='index.php';</script>";
        exit();
    }

    $check = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        echo "<script>alert('อีเมลนี้ถูกใช้งานแล้ว'); window.location='index.php';</script>";
        exit();
    }

    $role = 'user';
    $sql = "INSERT INTO users (username, password, email, role) VALUES ('$email', '$p1', '$email', '$role')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// ---------------------------------------------------
// 2. ระบบเข้าสู่ระบบ (Login)
// ---------------------------------------------------
if (isset($_POST['login'])) {
    $uname = $_POST['uname'];
    $psw = $_POST['psw'];

    $sql = "SELECT * FROM users WHERE username = '$uname' OR email = '$uname'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        if ($psw == $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('ไม่พบชื่อผู้ใช้นี้'); window.location='index.php';</script>";
    }
}

// ---------------------------------------------------
// 3. ระบบออกจากระบบ (Logout)
// ---------------------------------------------------
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// ---------------------------------------------------
// 4. ระบบยืนยันการสั่งซื้อ (Checkout) - อัปเกรดใหม่
// ---------------------------------------------------
if (isset($_POST['confirm_payment'])) {
    // รับค่าจากฟอร์ม
    $cartData = $_POST['cart_data'];
    $totalPrice = $_POST['total_price'];
    $cusName = $_POST['cus_name'];      
    $cusAddr = $_POST['cus_address'];   

    // ตรวจสอบชื่อลูกค้า
    if(empty($cusName)) {
        $cusName = isset($_SESSION['username']) ? $_SESSION['username'] : 'ลูกค้าทั่วไป';
    }

    // บันทึกลงฐานข้อมูล
    $sql = "INSERT INTO orders (customer_name, address, total_price, order_details, status) 
            VALUES ('$cusName', '$cusAddr', '$totalPrice', '$cartData', 'pending')";

    if ($conn->query($sql) === TRUE) {
        
        // ---------------------------------------------------------
        // ✅ ส่วนที่เพิ่มเข้ามา : โค้ดสำหรับตัดสต็อกสินค้า
        // ---------------------------------------------------------
        $items = json_decode($cartData, true); // แปลง JSON กลับเป็น Array
        if ($items) {
            foreach ($items as $item) {
                $p_id = $item['id'];
                $qty = $item['qty'];
                
                // สั่ง SQL ให้ลดค่า stock ลงตามจำนวนที่ซื้อ
                $sql_stock = "UPDATE products SET stock = stock - $qty WHERE id = '$p_id'";
                $conn->query($sql_stock);
            }
        }
        // ---------------------------------------------------------
        // จบส่วนตัดสต็อก
        // ---------------------------------------------------------

        // เตรียมข้อมูลใบเสร็จ
        $last_id = $conn->insert_id;
        $order_id_show = "ORD-" . str_pad($last_id, 5, '0', STR_PAD_LEFT); 

        // เก็บลง Session เพื่อส่งไปหน้าใบเสร็จ
        $_SESSION['bill_info'] = [
            'id' => $order_id_show,
            'name' => $cusName,
            'address' => $cusAddr,
            'total' => $totalPrice,
            'date' => date("d/m/Y H:i"), 
            'items' => json_decode($cartData, true)
        ];

        // เด้งกลับไปหน้า menu และสั่งเปิดบิล
        header("Location: menu.php?show_bill=1");
        exit();

    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>