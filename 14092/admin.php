<?php
session_start();
require 'db.php';

// --- 1. Security Check: ต้องเป็น Admin เท่านั้น ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('คุณไม่มีสิทธิ์เข้าถึงหน้านี้'); window.location='index.php';</script>";
    exit();
}

// --- ตัวแปรสำหรับโหมดแก้ไข ---
$edit_mode = false;
$edit_data = [];

// ถ้ามีการกดปุ่ม "แก้ไข" (ส่ง id มาทาง URL)
if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($conn, $_GET['edit']);
    $result = $conn->query("SELECT * FROM products WHERE id = $id");
    if ($result->num_rows > 0) {
        $edit_mode = true;
        $edit_data = $result->fetch_assoc();
    }
}

// --- 2. Handle Form Submissions (PHP Logic) ---

// (A) เพิ่มสินค้า
if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    // จัดการอัปโหลดรูปภาพ
    $target_dir = "รูปสินค้า/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $filename = basename($_FILES["image"]["name"]);

    // ตั้งชื่อไฟล์ใหม่ป้องกันชื่อซ้ำ (ใช้เวลาปัจจุบัน + ชื่อไฟล์เดิม)
    if ($filename != "") {
        $new_filename = time() . "_" . $filename;
        $target_file = $target_dir . $new_filename;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image_path = $target_file;
    } else {
        $image_path = "https://via.placeholder.com/150"; // รูป default
    }

    $sql = "INSERT INTO products (name, price, image, stock, category) VALUES ('$name', '$price', '$image_path', '$stock', '$category')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['msg'] = "เพิ่มสินค้าเรียบร้อยแล้ว!";
        header("Location: admin.php");
        exit();
    }
}

// (B) อัปเดตแก้ไขสินค้า
if (isset($_POST['update_product'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $old_image = $_POST['old_image'];

    // เช็คว่ามีการเปลี่ยนรูปไหม
    if ($_FILES["image"]["name"] != "") {
        $target_dir = "รูปสินค้า/";
        $filename = basename($_FILES["image"]["name"]);
        $new_filename = time() . "_" . $filename;
        $target_file = $target_dir . $new_filename;

        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image_path = $target_file;
    } else {
        $image_path = $old_image; // ใช้รูปเดิม
    }

    $sql = "UPDATE products SET name='$name', price='$price', stock='$stock', category='$category', image='$image_path' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['msg'] = "แก้ไขสินค้าเรียบร้อยแล้ว!";
        header("Location: admin.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// (C) ลบสินค้า
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    $sql = "DELETE FROM products WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['msg'] = "ลบสินค้าเรียบร้อยแล้ว!";
        header("Location: admin.php");
        exit();
    }
}

// (D) จัดการ Admin (เพิ่ม/ลบ/แก้ไข)
// เพิ่ม Admin
if (isset($_POST['add_admin'])) {
    $username = mysqli_real_escape_string($conn, $_POST['admin_username']);
    $email = mysqli_real_escape_string($conn, $_POST['admin_email']);
    $password = mysqli_real_escape_string($conn, $_POST['admin_password']);
    
    // เช็คว่ามี username/email ซ้ำไหม
    $check = $conn->query("SELECT * FROM users WHERE username='$username' OR email='$email'");
    if($check->num_rows > 0) {
        echo "<script>alert('Username หรือ Email นี้มีผู้ใช้งานแล้ว'); window.location='admin.php#admin-section';</script>";
        exit();
    }

    $sql = "INSERT INTO users (username, password, email, role) VALUES ('$username', '$password', '$email', 'admin')";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['msg'] = "เพิ่มผู้ดูแลระบบเรียบร้อยแล้ว!";
        header("Location: admin.php#admin-section");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// แก้ไข Admin
if (isset($_POST['update_admin'])) {
    $id = $_POST['admin_id'];
    $username = mysqli_real_escape_string($conn, $_POST['admin_username']);
    $email = mysqli_real_escape_string($conn, $_POST['admin_email']);
    $password = mysqli_real_escape_string($conn, $_POST['admin_password']);

    // ถ้ามีการกรอกรหัสผ่านใหม่ ให้แก้รหัสด้วย
    if (!empty($password)) {
        $sql = "UPDATE users SET username='$username', email='$email', password='$password' WHERE id=$id";
    } else {
        $sql = "UPDATE users SET username='$username', email='$email' WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        $_SESSION['msg'] = "แก้ไขข้อมูลผู้ดูแลระบบเรียบร้อยแล้ว!";
        header("Location: admin.php#admin-section");
        exit();
    }
}

// ลบ Admin
if (isset($_GET['delete_admin'])) {
    $id = $_GET['delete_admin'];
    // ป้องกันการลบตัวเอง
    if($id == $_SESSION['user_id']) {
        echo "<script>alert('ไม่สามารถลบบัญชีตัวเองขณะล็อกอินได้'); window.location='admin.php#admin-section';</script>";
        exit();
    }
    
    $conn->query("DELETE FROM users WHERE id=$id");
    $_SESSION['msg'] = "ลบผู้ดูแลระบบเรียบร้อยแล้ว!";
    header("Location: admin.php#admin-section");
    exit();
}

// (E) อัพเดทสถานะ Order
if (isset($_GET['update_order_status']) && isset($_GET['status'])) {
    $order_id = (int)$_GET['update_order_status'];
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    
    // ตรวจสอบว่า status ถูกต้อง
    $allowed_status = ['pending', 'paid', 'shipped'];
    if (in_array($status, $allowed_status)) {
        $conn->query("UPDATE orders SET status='$status' WHERE id=$order_id");
        $_SESSION['msg'] = "อัพเดทสถานะคำสั่งซื้อเรียบร้อยแล้ว!";
    }
    header("Location: admin.php#order-section");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | ร้านของขวัญแห่งความหอมหวาน</title>

    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            /* Admin specific vars */
            --secondary: #fff0f3;
            --accent: #2e7d32;
            --warning: #ffb300;
            --danger: #e53935;
            --shadow: 0 8px 24px rgba(255, 143, 163, 0.15);
            --card-radius: 16px;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 25px;
            position: fixed;
            height: 100%;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.05);
            z-index: 100;
        }

        .brand {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 50px;
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: 0.5px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .menu-item:hover,
        .menu-item.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            transform: translateX(5px);
            font-weight: 500;
        }

        .menu-item i {
            width: 28px;
            font-size: 1.1rem;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 40px;
            width: calc(100% - 260px);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: var(--white);
            padding: 30px;
            border-radius: var(--card-radius);
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.3s;
            border: 1px solid #f0f0f0;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(255, 143, 163, 0.25);
        }

        .card-info h3 {
            margin: 0;
            font-size: 2.2rem;
            color: var(--primary-dark);
            font-weight: 600;
        }

        .card-info p {
            margin: 5px 0 0;
            color: #888;
            font-size: 0.95rem;
        }

        .card-icon {
            font-size: 3rem;
            color: var(--primary-color);
            opacity: 0.15;
        }

        /* Content Box */
        .content-box {
            background: var(--white);
            border-radius: var(--card-radius);
            padding: 35px;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
            border: 1px solid #f0f0f0;
            position: relative;
            overflow: hidden;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 2px solid var(--secondary);
            padding-bottom: 15px;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Form Override */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .full-width {
            grid-column: span 2;
        }
        
        /* Tables */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            background-color: var(--secondary);
            color: var(--primary-dark);
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        th:first-child { border-top-left-radius: 10px; }
        th:last-child { border-top-right-radius: 10px; }

        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
            font-size: 0.95rem;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: #fff9fa;
        }

        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #eee;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        /* Buttons Specific to Admin */
        .btn-primary {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 4px 10px rgba(255, 143, 163, 0.4);
        }
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(224, 108, 128, 0.5);
        }

        .btn-warning {
            background: var(--warning);
            color: #fff;
        }
        .btn-warning:hover {
            background: #ffa000;
        }
        
        .btn-icon-only {
            padding: 8px;
            border-radius: 8px;
            width: 35px;
            height: 35px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin-right: 5px;
        }

        .btn-edit {
            background: #fff8e1;
            color: #ffa000;
        }
        .btn-edit:hover {
            background: #ffecb3;
        }

        .btn-del {
            background: #ffebee;
            color: #e53935;
        }
        .btn-del:hover {
            background: #ffcdd2;
        }

        /* Badge Status */
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .bg-pending { background: #fff3e0; color: #ef6c00; }
        .bg-success { background: #e8f5e9; color: #2e7d32; }
        .bg-info { background: #e1f5fe; color: #0277bd; }

        /* File Input */
        .file-upload-wrapper {
            position: relative;
            width: 100%;
            height: 100px;
            border: 2px dashed #ffb3c1;
            border-radius: 12px;
            background: #fff0f3;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            cursor: pointer;
            transition: 0.3s;
        }
        .file-upload-wrapper:hover {
            background: #ffe6eb;
            border-color: var(--primary-color);
        }
        .file-upload-wrapper input {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        .file-upload-text {
            color: var(--primary-color);
            font-size: 0.9rem;
            pointer-events: none;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                padding: 20px 10px;
            }
            .sidebar .brand span,
            .sidebar .menu-item span { display: none; }
            .sidebar .menu-item { justify-content: center; padding: 15px; }
            .sidebar .menu-item i { margin: 0; font-size: 1.5rem; }
            .main-content {
                margin-left: 100px;
                width: calc(100% - 100px);
            }
        }
        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .main-content { padding: 20px; }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-crown"></i> <span>Admin Panel</span>
        </div>
        <a href="#" class="menu-item active"><i class="fas fa-th-large"></i> <span>ภาพรวม</span></a>
        <a href="#product-section" class="menu-item"><i class="fas fa-box-open"></i> <span>จัดการสินค้า</span></a>
        <a href="#admin-section" class="menu-item"><i class="fas fa-users-cog"></i> <span>จัดการผู้ดูแล</span></a>
        <a href="#order-section" class="menu-item"><i class="fas fa-file-invoice-dollar"></i>
            <span>รายการสั่งซื้อ</span></a>
        <a href="index.php" class="menu-item"><i class="fas fa-store"></i> <span>กลับหน้าร้าน</span></a>
        <div style="margin-top: auto;">
            <a href="action.php?logout=1" class="menu-item" style="background: rgba(255,255,255,0.1);"><i
                    class="fas fa-sign-out-alt"></i> <span>ออกจากระบบ</span></a>
        </div>
    </div>

    <div class="main-content">

        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 35px;">
            <div>
                <h1 style="margin: 0; color: var(--text-color); font-size: 2rem;">สวัสดี,
                    <?php echo htmlspecialchars($_SESSION['username']); ?> 👋
                </h1>
                <p style="margin: 8px 0 0; color: #888;">จัดการร้าน "ของขวัญแห่งความหอมหวาน" ได้ที่นี่</p>
            </div>
            <div>
                <span
                    style="background: var(--white); padding: 8px 20px; border-radius: 30px; font-size: 0.9rem; color: #666; box-shadow: var(--shadow); display: flex; align-items: center; gap: 8px;">
                    <i class="far fa-calendar-alt" style="color: var(--primary-color);"></i> <?php echo date("d/m/Y"); ?>
                </span>
            </div>
        </div>

        <?php
        // นับจำนวนสินค้า
        $res_prod = $conn->query("SELECT COUNT(*) as total FROM products");
        $total_products = $res_prod->fetch_assoc()['total'];

        // นับจำนวนออเดอร์
        // ตรวจสอบก่อนว่ามีตาราง orders หรือไม่ เพื่อป้องกัน error
        $check_table = $conn->query("SHOW TABLES LIKE 'orders'");
        if ($check_table->num_rows > 0) {
            $res_ord = $conn->query("SELECT COUNT(*) as total FROM orders");
            $total_orders = $res_ord->fetch_assoc()['total'];

            // ยอดขายรวม
            $res_sales = $conn->query("SELECT SUM(total_price) as total FROM orders");
            $total_sales = $res_sales->fetch_assoc()['total'];
        } else {
            $total_orders = 0;
            $total_sales = 0;
        }
        ?>

        <div class="stats-grid">
            <div class="card">
                <div class="card-info">
                    <h3><?php echo number_format($total_products); ?></h3>
                    <p>สินค้าทั้งหมด</p>
                </div>
                <i class="fas fa-box card-icon"></i>
            </div>
            <div class="card">
                <div class="card-info">
                    <h3><?php echo number_format($total_orders); ?></h3>
                    <p>คำสั่งซื้อทั้งหมด</p>
                </div>
                <i class="fas fa-shopping-bag card-icon" style="color: #42a5f5;"></i>
            </div>
            <div class="card">
                <div class="card-info">
                    <h3>฿<?php echo number_format($total_sales, 0); ?></h3>
                    <p>ยอดขายรวม</p>
                </div>
                <i class="fas fa-coins card-icon" style="color: #ffd700;"></i>
            </div>
        </div>

        <div class="content-box" id="product-section"
            style="border-top: 5px solid <?php echo $edit_mode ? 'var(--warning)' : 'var(--primary-color)'; ?>;">
            <div class="section-header">
                <div class="section-title">
                    <?php if ($edit_mode): ?>
                        <i class="fas fa-edit" style="color: var(--warning);"></i> แก้ไขสินค้า (ID:
                        <?php echo $edit_data['id']; ?>)
                    <?php else: ?>
                        <i class="fas fa-plus-circle" style="color: var(--primary-color);"></i> เพิ่มสินค้าใหม่
                    <?php endif; ?>
                </div>
            </div>

            <form action="admin.php" method="post" enctype="multipart/form-data">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                    <input type="hidden" name="old_image" value="<?php echo $edit_data['image']; ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label>ชื่อสินค้า</label>
                        <input type="text" name="name" required placeholder="เช่น น้ำหอมกลิ่นกุหลาบ"
                            value="<?php echo $edit_mode ? $edit_data['name'] : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>หมวดหมู่</label>
                        <select name="category">
                            <?php $cat = $edit_mode ? $edit_data['category'] : ''; ?>
                            <option value="unisex" <?php if ($cat == 'unisex' || $cat == 'general')
                                echo 'selected'; ?>>
                                Unisex (ใช้ได้ทุกเพศ)</option>
                            <option value="women" <?php if ($cat == 'women')
                                echo 'selected'; ?>>Women (ผู้หญิง)</option>
                            <option value="men" <?php if ($cat == 'men')
                                echo 'selected'; ?>>Men (ผู้ชาย)</option>
                            <option value="best_seller" <?php if ($cat == 'best_seller')
                                echo 'selected'; ?>>สินค้าขายดี
                                (Best Seller)</option>
                            <option value="new" <?php if ($cat == 'new')
                                echo 'selected'; ?>>สินค้ามาใหม่ (New Arrival)
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>ราคา (บาท)</label>
                        <input type="number" name="price" required placeholder="0.00" step="0.01"
                            value="<?php echo $edit_mode ? $edit_data['price'] : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>จำนวนสต็อก</label>
                        <input type="number" name="stock" required placeholder="จำนวนชิ้น"
                            value="<?php echo $edit_mode ? $edit_data['stock'] : '100'; ?>">
                    </div>

                    <div class="form-group full-width">
                        <label>รูปภาพสินค้า <?php echo $edit_mode ? '(อัปโหลดใหม่เพื่อเปลี่ยนรูป)' : ''; ?></label>

                        <?php if ($edit_mode && !empty($edit_data['image'])): ?>
                            <div style="display: flex; align-items: center; margin-bottom: 10px; gap: 10px;">
                                <img src="<?php echo $edit_data['image']; ?>" height="60"
                                    style="border-radius: 8px; border: 1px solid #ddd;">
                                <span style="font-size: 0.85rem; color: #888;">รูปปัจจุบัน</span>
                            </div>
                        <?php endif; ?>

                        <div class="file-upload-wrapper">
                            <input type="file" name="image" <?php echo $edit_mode ? '' : 'required'; ?>
                                accept="image/*">
                            <div class="file-upload-text">
                                <i class="fas fa-cloud-upload-alt"
                                    style="font-size: 1.5rem; margin-bottom: 5px; display: block; text-align: center;"></i>
                                คลิกเพื่อเลือกรูปภาพ หรือลากไฟล์มาวางที่นี่
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 25px; padding-top: 20px; border-top: 1px solid #eee;">
                    <?php if ($edit_mode): ?>
                        <button type="submit" name="update_product" class="btn btn-warning">
                            <i class="fas fa-save"></i> บันทึกการแก้ไข
                        </button>
                        <a href="admin.php" class="btn btn-cancel">ยกเลิก</a>
                    <?php else: ?>
                        <button type="submit" name="add_product" class="btn btn-primary"
                            style="width: 100%; justify-content: center;">
                            <i class="fas fa-save"></i> บันทึกสินค้าลงระบบ
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="content-box">
            <div class="section-header">
                <div class="section-title"><i class="fas fa-list"></i> รายการสินค้าในสต็อก</div>
                <div style="position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 10px; top: 10px; color: #aaa;"></i>
                    <input type="text" placeholder="ค้นหาสินค้า..."
                        style="padding: 8px 10px 8px 35px; border: 1px solid #ddd; border-radius: 20px; font-family: 'Kanit'; outline: none;">
                </div>
            </div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th width="80">รูปภาพ</th>
                            <th>ชื่อสินค้า</th>
                            <th>หมวดหมู่</th>
                            <th>ราคา</th>
                            <th>สต็อก</th>
                            <th width="120" style="text-align: center;">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM products ORDER BY id DESC";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><img src="<?php echo $row['image']; ?>" class="product-img"
                                            onerror="this.src='https://via.placeholder.com/60'"></td>
                                    <td style="font-weight: 500;"><?php echo $row['name']; ?></td>
                                    <td>
                                        <?php
                                        if ($row['category'] == 'best_seller')
                                            echo '<span style="color:#d32f2f; font-size:0.8rem;"><i class="fas fa-fire"></i> ขายดี</span>';
                                        elseif ($row['category'] == 'new')
                                            echo '<span style="color:#1976d2; font-size:0.8rem;"><i class="fas fa-star"></i> มาใหม่</span>';
                                        elseif ($row['category'] == 'women')
                                            echo '<span style="color:#e91e63; font-size:0.8rem;"><i class="fas fa-female"></i> ผู้หญิง</span>';
                                        elseif ($row['category'] == 'men')
                                            echo '<span style="color:#3f51b5; font-size:0.8rem;"><i class="fas fa-male"></i> ผู้ชาย</span>';
                                        elseif ($row['category'] == 'unisex')
                                            echo '<span style="color:#9c27b0; font-size:0.8rem;"><i class="fas fa-venus-mars"></i> Unisex</span>';
                                        else
                                            echo '<span style="color:#757575; font-size:0.8rem;">ทั่วไป</span>';
                                        ?>
                                    </td>
                                    <td style="color: var(--accent); font-weight: 600;">
                                        ฿<?php echo number_format($row['price']); ?></td>
                                    <td>
                                        <span
                                            style="background: <?php echo ($row['stock'] < 10) ? '#ffebee' : '#f1f8e9'; ?>; color: <?php echo ($row['stock'] < 10) ? '#c62828' : '#33691e'; ?>; padding: 4px 10px; border-radius: 12px; font-size: 0.85rem; font-weight: 500;">
                                            <?php echo $row['stock']; ?> ชิ้น
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="admin.php?edit=<?php echo $row['id']; ?>" class="btn-icon-only btn-edit"
                                            title="แก้ไข"><i class="fas fa-pen"></i></a>
                                        <a href="#" onclick="confirmDelete(<?php echo $row['id']; ?>)"
                                            class="btn-icon-only btn-del" title="ลบ"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center; padding: 40px; color: #999;'><i class='fas fa-box-open' style='font-size: 3rem; margin-bottom: 10px; display: block; opacity: 0.3;'></i>ยังไม่มีสินค้าในระบบ</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="content-box" id="order-section">
            <div class="section-header">
                <div class="section-title"><i class="fas fa-file-invoice-dollar"></i> รายการสั่งซื้อล่าสุด</div>
                <a href="#" style="font-size: 0.9rem; color: var(--primary-color); text-decoration: none;">ดูทั้งหมด <i
                        class="fas fa-arrow-right"></i></a>
            </div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>ชื่อลูกค้า</th>
                            <th>วันที่สั่งซื้อ</th>
                            <th>ยอดรวม</th>
                            <th>สถานะ</th>
                            <th>รายละเอียด</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($check_table->num_rows > 0) {
                            $sql_orders = "SELECT * FROM orders ORDER BY created_at DESC LIMIT 10"; // ใช้ created_at หรือ order_date ตาม DB จริง
                            // ถ้า DB ใช้ order_date ให้แก้บรรทัดบนเป็น ORDER BY order_date DESC
                        
                            $res_orders = $conn->query($sql_orders);

                            if ($res_orders && $res_orders->num_rows > 0) {
                                while ($ord = $res_orders->fetch_assoc()) {
                                    $statusClass = 'bg-pending';
                                    if ($ord['status'] == 'paid')
                                        $statusClass = 'bg-success';
                                    if ($ord['status'] == 'shipped')
                                        $statusClass = 'bg-info';
                                    ?>
                                    <tr>
                                        <td><span
                                                style="font-family: monospace; background: #f5f5f5; padding: 3px 6px; border-radius: 4px;">#<?php echo str_pad($ord['id'], 5, '0', STR_PAD_LEFT); ?></span>
                                        </td>
                                        <td><?php echo $ord['customer_name']; ?></td>
                                        <td style="color: #666; font-size: 0.9rem;">
                                            <?php
                                            // เช็คว่า field ไหนมีค่า (created_at หรือ order_date)
                                            echo isset($ord['created_at']) ? date("d/m/Y H:i", strtotime($ord['created_at'])) :
                                                (isset($ord['order_date']) ? date("d/m/Y H:i", strtotime($ord['order_date'])) : '-');
                                            ?>
                                        </td>
                                        <td style="font-weight: 600;">฿<?php echo number_format($ord['total_price'], 2); ?></td>
                                        <td>
                                            <span class="badge <?php echo $statusClass; ?>">
                                                <?php echo isset($ord['status']) ? $ord['status'] : 'รอตรวจสอบ'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn-icon-only" style="background: #f0f0f0; color: #555;"
                                                onclick="viewOrder(<?php echo $ord['id']; ?>)"><i class="fas fa-eye"></i></button>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center; padding: 30px; color: #999;'>ยังไม่มีคำสั่งซื้อเข้ามา</td></tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center; padding: 30px; color: #999;'>ไม่พบตาราง Orders ในฐานข้อมูล</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Order Detail Modal -->
        <div id="orderDetailModal" class="modal-overlay" style="display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center;">
            <div style="background: white; padding: 30px; border-radius: 16px; max-width: 600px; width: 95%; max-height: 85vh; overflow-y: auto; position: relative; box-shadow: 0 20px 50px rgba(0,0,0,0.3);">
                <span onclick="closeOrderModal()" style="position: absolute; top: 15px; right: 20px; font-size: 28px; cursor: pointer; color: #aaa;">&times;</span>
                
                <h2 style="color: var(--primary-dark); margin-bottom: 20px;"><i class="fas fa-file-invoice"></i> รายละเอียดคำสั่งซื้อ</h2>
                
                <div id="orderDetailContent">
                    <!-- Content will be loaded by JavaScript -->
                </div>
                
                <button onclick="closeOrderModal()" style="width: 100%; padding: 12px; margin-top: 20px; background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white; border: none; border-radius: 25px; cursor: pointer; font-family: 'Kanit'; font-size: 1rem;">
                    <i class="fas fa-times"></i> ปิด
                </button>
            </div>
        </div>

        <div class="content-box" id="admin-section">
            <div class="section-header">
                <div class="section-title"><i class="fas fa-users-cog"></i> จัดการผู้ดูแลระบบ</div>
            </div>

            <div class="form-grid" style="grid-template-columns: 1fr 2fr; gap: 40px;">
                <!-- ฟอร์มเพิ่ม/แก้ไข -->
                <div style="background: #fff9fa; padding: 20px; border-radius: 12px; border: 1px dashed var(--primary-color);">
                    <h4 style="margin-top: 0; color: var(--primary-dark);">
                        <?php echo isset($_GET['edit_admin']) ? 'แก้ไขข้อมูล' : 'เพิ่มผู้ดูแลใหม่'; ?>
                    </h4>
                    
                    <form action="admin.php" method="post">
                        <?php
                            $edit_admin_data = null;
                            if(isset($_GET['edit_admin'])) {
                                $aid = $_GET['edit_admin'];
                                $res_a = $conn->query("SELECT * FROM users WHERE id=$aid");
                                $edit_admin_data = $res_a->fetch_assoc();
                            }
                        ?>
                        
                        <input type="hidden" name="admin_id" value="<?php echo isset($edit_admin_data) ? $edit_admin_data['id'] : ''; ?>">

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="admin_username" required value="<?php echo isset($edit_admin_data) ? $edit_admin_data['username'] : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="admin_email" required value="<?php echo isset($edit_admin_data) ? $edit_admin_data['email'] : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Password <?php echo isset($edit_admin_data) ? '<small>(เว้นว่างถ้าไม่เปลี่ยน)</small>' : ''; ?></label>
                            <input type="password" name="admin_password" <?php echo isset($edit_admin_data) ? '' : 'required'; ?>>
                        </div>
                        
                        <?php if(isset($edit_admin_data)): ?>
                            <button type="submit" name="update_admin" class="btn btn-warning" style="width:100%; justify-content:center; margin-top:10px;">บันทึกแก้ไข</button>
                            <a href="admin.php#admin-section" class="btn btn-cancel" style="width:100%; justify-content:center; margin-top:5px; box-sizing:border-box;">ยกเลิก</a>
                        <?php else: ?>
                            <button type="submit" name="add_admin" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:10px;">เพิ่มผู้ดูแล</button>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- ตารางรายชื่อ -->
                <div>
                     <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th width="100">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $res_admins = $conn->query("SELECT * FROM users WHERE role='admin'");
                            while($adm = $res_admins->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?php echo $adm['id']; ?></td>
                                <td>
                                    <?php echo $adm['username']; ?>
                                    <?php if($adm['id'] == $_SESSION['user_id']) echo ' <span class="badge bg-success">คุณ</span>'; ?>
                                </td>
                                <td><?php echo $adm['email']; ?></td>
                                <td>
                                    <a href="admin.php?edit_admin=<?php echo $adm['id']; ?>#admin-section" class="btn-icon-only btn-edit"><i class="fas fa-pen"></i></a>
                                    <?php if($adm['id'] != $_SESSION['user_id']): ?>
                                    <a href="javascript:void(0)" onclick="confirmDeleteAdmin(<?php echo $adm['id']; ?>)" class="btn-icon-only btn-del"><i class="fas fa-trash"></i></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                     </table>
                </div>
            </div>
        </div>

    </div>

    <script>
        // แสดงข้อความแจ้งเตือนเมื่อสำเร็จ
        <?php if (isset($_SESSION['msg'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'สำเร็จ!',
                text: '<?php echo $_SESSION['msg']; ?>',
                confirmButtonColor: '#ff8fa3',
                timer: 2000,
                timerProgressBar: true
            });
            <?php unset($_SESSION['msg']); ?>
        <?php endif; ?>

        // ฟังก์ชันยืนยันการลบ
        function confirmDelete(id) {
            Swal.fire({
                title: 'ยืนยันการลบสินค้า?',
                text: "หากลบแล้วจะไม่สามารถกู้คืนข้อมูลได้!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e53935',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'ใช่, ลบเลย!',
                cancelButtonText: 'ยกเลิก',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "admin.php?delete=" + id;
                }
            })
        }

        function confirmDeleteAdmin(id) {
            Swal.fire({
                title: 'ลบผู้ดูแลระบบ?',
                text: "ต้องการลบสิทธิ์การเข้าถึงของผู้ใช้นี้ใช่หรือไม่?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e53935',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'ใช่, ลบเลย!',
                cancelButtonText: 'ยกเลิก',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "admin.php?delete_admin=" + id;
                }
            })
        }


        // ฟังก์ชันดูออเดอร์
        const ordersData = <?php
            $ordersJson = [];
            if ($check_table->num_rows > 0) {
                $all_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 50");
                while ($o = $all_orders->fetch_assoc()) {
                    $ordersJson[$o['id']] = $o;
                }
            }
            echo json_encode($ordersJson, JSON_UNESCAPED_UNICODE);
        ?>;
        
        function viewOrder(id) {
            const order = ordersData[id];
            if (!order) {
                Swal.fire('Error', 'ไม่พบข้อมูลคำสั่งซื้อ', 'error');
                return;
            }
            
            // Parse items
            let items = [];
            try {
                items = JSON.parse(order.order_details);
            } catch(e) {
                items = [];
            }
            
            // Status styling
            let statusText = 'รอตรวจสอบ';
            let statusColor = '#ef6c00';
            let statusBg = '#fff3e0';
            if (order.status === 'paid') { statusText = 'ชำระแล้ว'; statusColor = '#2e7d32'; statusBg = '#e8f5e9'; }
            if (order.status === 'shipped') { statusText = 'จัดส่งแล้ว'; statusColor = '#0277bd'; statusBg = '#e1f5fe'; }
            
            // Build items HTML
            let itemsHtml = '';
            if (items.length > 0) {
                items.forEach(item => {
                    itemsHtml += `
                        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                            <div>
                                <span style="font-weight: 500;">${item.name}</span>
                                <span style="color: #888;"> x${item.qty}</span>
                            </div>
                            <div style="font-weight: 600; color: var(--primary-dark);">฿${(item.price * item.qty).toLocaleString()}</div>
                        </div>
                    `;
                });
            } else {
                itemsHtml = '<p style="color: #999;">ไม่สามารถแสดงรายละเอียดสินค้าได้</p>';
            }
            
            // Build modal content
            const content = `
                <div style="background: ${statusBg}; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 1.2rem; font-weight: 600; color: var(--primary-dark);">
                                <i class="fas fa-receipt"></i> #${String(order.id).padStart(5, '0')}
                            </div>
                            <div style="font-size: 0.85rem; color: #666; margin-top: 5px;">
                                <i class="far fa-calendar-alt"></i> ${order.created_at || '-'}
                            </div>
                        </div>
                        <span style="background: ${statusColor}; color: white; padding: 6px 15px; border-radius: 20px; font-size: 0.85rem; font-weight: 500;">
                            ${statusText}
                        </span>
                    </div>
                </div>
                
                <div style="background: #f8f9fa; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
                    <h4 style="margin: 0 0 10px 0; color: var(--primary-dark);"><i class="fas fa-user"></i> ข้อมูลลูกค้า</h4>
                    <div style="font-size: 0.95rem;">
                        <p style="margin: 5px 0;"><strong>ชื่อ:</strong> ${order.customer_name || '-'}</p>
                    </div>
                </div>
                
                <div style="background: #fff0f3; padding: 15px; border-radius: 12px; margin-bottom: 20px; border: 1px dashed #ffb3c1;">
                    <h4 style="margin: 0 0 10px 0; color: var(--primary-dark);"><i class="fas fa-map-marker-alt"></i> ที่อยู่จัดส่ง</h4>
                    <p style="margin: 0; font-size: 0.95rem; color: #555;">${order.address || 'ไม่ระบุที่อยู่'}</p>
                </div>
                
                <div style="background: white; border: 1px solid #eee; border-radius: 12px; padding: 15px;">
                    <h4 style="margin: 0 0 15px 0; color: var(--primary-dark);"><i class="fas fa-shopping-cart"></i> รายการสินค้า</h4>
                    ${itemsHtml}
                    <div style="display: flex; justify-content: space-between; margin-top: 15px; padding-top: 15px; border-top: 2px solid var(--primary-color);">
                        <span style="font-weight: 600; font-size: 1.1rem;">ยอดรวมทั้งสิ้น</span>
                        <span style="font-weight: 700; font-size: 1.2rem; color: var(--accent);">฿${Number(order.total_price).toLocaleString()}</span>
                    </div>
                </div>
                
                <div style="margin-top: 20px; padding: 15px; background: #f5f5f5; border-radius: 12px;">
                    <h4 style="margin: 0 0 10px 0; color: #555;"><i class="fas fa-edit"></i> อัพเดทสถานะ</h4>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button onclick="updateOrderStatus(${order.id}, 'pending')" class="btn" style="background: #fff3e0; color: #ef6c00; border: 1px solid #ef6c00;"><i class="fas fa-clock"></i> รอตรวจสอบ</button>
                        <button onclick="updateOrderStatus(${order.id}, 'paid')" class="btn" style="background: #e8f5e9; color: #2e7d32; border: 1px solid #2e7d32;"><i class="fas fa-check"></i> ชำระแล้ว</button>
                        <button onclick="updateOrderStatus(${order.id}, 'shipped')" class="btn" style="background: #e1f5fe; color: #0277bd; border: 1px solid #0277bd;"><i class="fas fa-truck"></i> จัดส่งแล้ว</button>
                    </div>
                </div>
            `;
            
            document.getElementById('orderDetailContent').innerHTML = content;
            document.getElementById('orderDetailModal').style.display = 'flex';
        }
        
        function closeOrderModal() {
            document.getElementById('orderDetailModal').style.display = 'none';
        }
        
        function updateOrderStatus(orderId, status) {
            Swal.fire({
                title: 'อัพเดทสถานะ?',
                text: 'ต้องการเปลี่ยนสถานะคำสั่งซื้อนี้ใช่หรือไม่?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ff8fa3',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'ใช่, อัพเดท',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `admin.php?update_order_status=${orderId}&status=${status}`;
                }
            });
        }
        
        // Close modal when clicking outside
        document.getElementById('orderDetailModal').addEventListener('click', function(e) {
            if (e.target === this) closeOrderModal();
        });
    </script>

</body>

</html>