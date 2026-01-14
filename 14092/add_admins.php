<?php
require 'db.php';

// รายชื่อแอดมินที่จะเพิ่ม
$admins = [
    [
        'email' => '67319010053@swdtcmail.com',
        'password' => '1234'
    ],
    [
        'email' => '67319010044@swdtcmail.com',
        'password' => '1234'
    ]
];

echo "<h3>กำลังเพิ่มข้อมูลผู้ดูแลระบบ...</h3>";

foreach ($admins as $admin) {
    $email = $admin['email'];
    $raw_pass = $admin['password'];
    
    // 1. สร้าง Username จากอีเมล (เอาส่วนหน้า @)
    $username = explode("@", $email)[0];
    
    // 2. เข้ารหัสรหัสผ่าน (สำคัญมาก)
    $hashed_password = password_hash($raw_pass, PASSWORD_DEFAULT);
    
    // 3. ตรวจสอบว่ามีอีเมลนี้อยู่แล้วหรือยัง
    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    
    if ($check->num_rows > 0) {
        // ถ้ามีอยู่แล้ว ให้ปรับเป็น Admin และแก้รหัสผ่าน
        $sql = "UPDATE users SET role='admin', password='$hashed_password', username='$username' WHERE email='$email'";
        if ($conn->query($sql)) {
            echo "<p style='color:green;'>✓ อัปเดตสิทธิ์ Admin ให้: $email เรียบร้อย (รหัส: $raw_pass)</p>";
        } else {
            echo "<p style='color:red;'>✗ เกิดข้อผิดพลาดกับ: $email - " . $conn->error . "</p>";
        }
    } else {
        // ถ้ายังไม่มี ให้เพิ่มใหม่
        $sql = "INSERT INTO users (username, password, email, role) VALUES ('$username', '$hashed_password', '$email', 'admin')";
        if ($conn->query($sql)) {
            echo "<p style='color:green;'>✓ เพิ่ม Admin ใหม่: $email เรียบร้อย (รหัส: $raw_pass)</p>";
        } else {
            echo "<p style='color:red;'>✗ เกิดข้อผิดพลาดกับ: $email - " . $conn->error . "</p>";
        }
    }
}

echo "<br><a href='index.php'>กลับหน้าหลัก</a>";
?>