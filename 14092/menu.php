<?php
require 'db.php';
// เริ่ม Session หากยังไม่ได้เริ่ม
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>รายการสินค้า | ร้านของขวัญแห่งความหอมหวาน</title>

    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="style.css" />
</head>

<body>

    <nav id="navbar">
        <div class="nav-brand">
            <img src="โลโก้/l1.png" alt="ไข่หวานพาแซ่บ โลโก้" class="nav-logo">
            <span>ร้านของขวัญแห่งความหอมหวาน</span>
        </div>

        <div class="cart-wrapper mobile-cart" onclick="openModal('cartModal')">
            <i class="fas fa-shopping-basket cart-icon-btn"></i>
            <span class="cart-badge" id="cartCountMobile">0</span>
        </div>

        <div class="hamburger" id="hamburger">
            <i class="fas fa-bars"></i>
        </div>

        <div class="nav-links">
            <a href="index.php"><i class="fas fa-home"></i> หน้าแรก</a>
            <a href="menu.php" class="active"><i class="fas fa-spray-can"></i> เมนูแนะนำ</a>
            <a href="index.php#payment-section"><i class="fas fa-credit-card"></i> ชำระเงิน</a>
        </div>

        <div class="nav-actions">
            <div class="search-wrapper">
                <input type="text" id="searchInput" class="search-input" onkeyup="searchList()" placeholder="ค้นหา...">
                <i class="fas fa-search search-icon"></i>
            </div>

            <div class="cart-wrapper" onclick="openModal('cartModal')">
                <i class="fas fa-shopping-basket cart-icon-btn"></i>
                <span class="cart-badge" id="cartCountDesktop">0</span>
            </div>

            <?php if (isset($_SESSION['username'])): ?>
                <div class="cart-wrapper" onclick="openModal('orderHistoryModal')" title="ประวัติการสั่งซื้อ">
                    <i class="fas fa-history cart-icon-btn" style="color: var(--primary-dark);"></i>
                </div>
                <span style="font-size:0.9rem;">คุณ <b><?php echo $_SESSION['username']; ?></b></span>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <a href="admin.php" style="color:red; font-size:0.8rem; margin-left:5px;">[จัดการ]</a>
                <?php endif; ?>
                <a href="action.php?logout=1" class="btn btn-login" style="border-color:#aaa; color:#555;">ออกระบบ</a>
            <?php else: ?>
                <button onclick="openModal('loginModal')" class="btn btn-login">เข้าสู่ระบบ</button>
                <button onclick="openModal('registerModal')" class="btn btn-register">สมัครสมาชิก</button>
            <?php endif; ?>
        </div>
    </nav>

    <header>
        <div>✨ เมนูแนะนำ ✨</div>
        <div style="font-size: 1rem; margin-top: 10px; font-weight: 300;">เลือกความอร่อยได้ด้วยตัวคุณเอง</div>
    </header>

    <main class="main-container">

        <div class="category-tabs">
            <button class="cat-btn active" onclick="filterCategory('all', this)">ทั้งหมด</button>
            <button class="cat-btn" onclick="filterCategory('women', this)">ผู้หญิง</button>
            <button class="cat-btn" onclick="filterCategory('men', this)">ผู้ชาย</button>
            <button class="cat-btn" onclick="filterCategory('unisex', this)">Unisex</button>
        </div>

        <div class="menu-grid" id="menuGrid">

            <?php
            $sql = "SELECT * FROM products ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // คำนวณสต็อกเพื่อแสดงผลและควบคุมปุ่ม
                    $stock = $row['stock'];
                    $stockClass = "";
                    if ($stock == 0) {
                        $stockClass = "stock-out";
                    } elseif ($stock <= 10) {
                        $stockClass = "stock-low";
                    }
                    ?>
                    <div class="menu-card" data-category="<?php echo $row['category']; ?>">
                        <img class="menu-img" src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">

                        <div class="menu-info">
                            <div>
                                <div class="menu-name"><?php echo $row['name']; ?></div>
                                <div class="menu-price"><?php echo number_format($row['price']); ?> บาท</div>

                                <div class="menu-stock <?php echo $stockClass; ?>">
                                    <?php
                                    if ($stock > 0) {
                                        echo "คงเหลือ: " . number_format($stock) . " ชิ้น";
                                    } else {
                                        echo "สินค้าหมด";
                                    }
                                    ?>
                                </div>
                            </div>

                            <?php if ($stock > 0): ?>
                                <button class="btn-add-cart"
                                    onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo $row['name']; ?>', <?php echo $row['price']; ?>)">
                                    <i class="fas fa-plus-circle"></i> ใส่ตะกร้า
                                </button>
                            <?php else: ?>
                                <button class="btn-add-cart btn-disabled" disabled>
                                    <i class="fas fa-times-circle"></i> สินค้าหมด
                                </button>
                            <?php endif; ?>

                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='text-align:center; width:100%; color:#888;'>กำลังโหลดสินค้า หรือยังไม่มีสินค้าในระบบ</p>";
            }
            ?>

        </div>

    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                    <img src="โลโก้/l1.png" alt="logo footer" style="width: 50px; margin-right: 10px;">
                    <h3>เกี่ยวกับเรา</h3>
                </div>
                <ul>
                    <li>ร้านของขวัญแห่งความหอมหวาน</li>
                    <li>ตัวแทนจำหน่ายน้ำหอมแท้ 100%</li>
                    <li>ตั้งอยู่ในตัวเมืองสกลนคร</li>
                    <li>เปิดบริการ: 09:00 - 20:00 น.</li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>ติดต่อเรา</h3>
                <ul>
                    <li><i class="fas fa-user"></i> คุณปิติ อินทร์พจน์ (ไข่หวาน) คุณภณิตา ศรีลำพัง (กิ๊ฟซ่า)</li>
                    <li><i class="fas fa-phone"></i> 098-150-9975/0827602203</li>
                    <li><i class="fas fa-envelope"></i> 67319010044@swdtcmail.com</li>
                    <li><a href="https://www.facebook.com/share/1BdZTKfASz/" target="_blank"><i
                                class="fab fa-facebook"></i> Facebook: ปิติ อินทร์พจน์</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>ติดตามข่าวสาร</h3>
                <div class="social-links" style="margin-bottom: 10px;">
                    <a href="https://www.facebook.com/share/1BdZTKfASz/" target="_blank"><i
                            class="fab fa-facebook"></i></a>
                    <a href="https://www.instagram.com/pitiinphot?igsh=aWx3NGh4YzllNXNw" target="_blank"><i
                            class="fab fa-instagram"></i></a>
                    <a href="https://line.me/ti/p/7FKgXfSrA7" target="_blank"><i class="fab fa-line"></i></a>
                </div>
                <form onsubmit="event.preventDefault(); alert('ขอบคุณที่ติดตาม!');" style="display: flex; gap: 5px;">
                    <input type="email" placeholder="อีเมลของคุณ"
                        style="padding: 8px; border: none; border-radius: 4px; flex: 1;">
                    <button
                        style="padding: 8px; border: none; background: white; color: var(--accent-color); border-radius: 4px; cursor: pointer;">ส่ง</button>
                </form>
            </div>

            <div class="footer-section">
                <h3>QR CODE ร้าน</h3>
                <img src="รับตังค์/987.jpg" alt="QR Code" style="width: 100px; border-radius: 5px;">
            </div>
        </div>

        <div class="copyright-bar">
            © 2025 ไข่หวานพาแซ่บ | สดชื่นทุกแก้ว แซ่บทุกคำ
        </div>
    </footer>

    <div id="cartModal" class="modal-overlay">
        <div class="modal-box">
            <span class="modal-close" onclick="closePopup('cartModal')">&times;</span>
            <h2 style="color: var(--accent-color);"><i class="fas fa-shopping-basket"></i> ตะกร้าสินค้า</h2>

            <div id="cartItems" class="cart-items-container">
                <p style="color:#888;">ยังไม่มีสินค้าในตะกร้า</p>
            </div>

            <div class="cart-total-display">
                รวมทั้งหมด: <span id="cartTotal">0</span> บาท
            </div>

            <div style="margin-top: 20px;">
                <button onclick="goToPayment()" class="btn-full"
                    style="background-color: var(--accent-color);">ชำระเงิน</button>
                <button onclick="closePopup('cartModal')" class="btn-full"
                    style="background-color: #ddd; color: #333; margin-top:10px;">เลือกซื้อต่อ</button>
            </div>
        </div>
    </div>

    <div id="paymentModal" class="modal-overlay">
        <div class="modal-box">
            <span class="modal-close" onclick="closePopup('paymentModal')">&times;</span>
            <h2 style="color: var(--accent-color);">ชำระเงิน / จัดส่ง</h2>

            <p style="font-size: 1.1rem;">ยอดชำระทั้งสิ้น: <span id="paymentTotal"
                    style="color: var(--primary-dark); font-weight: bold;">0</span> บาท</p>

            <div
                style="margin: 10px 0; background: #f9f9f9; padding: 10px; border-radius: 10px; display:flex; align-items:center; gap:15px;">
                <img src="รับตังค์/987.jpg" alt="QR Payment" style="width: 80px; border: 1px solid #ddd;">
                <div style="text-align:left; font-size:0.85rem; color:#555;">
                    <b>ธ.กสิกรไทย</b><br>
                    นายปิติ อินทร์พจน์<br>
                    <span style="color:red; font-size:0.7rem;">*สแกนจ่ายแล้วกดยืนยันด้านล่าง</span>
                </div>
            </div>

            <form action="action.php" method="post" id="checkoutForm">

                <div class="address-box">
                    <h4 style="margin:0 0 10px 0; color:var(--primary-dark);"><i class="fas fa-map-marker-alt"></i>
                        ข้อมูลจัดส่ง</h4>

                    <label style="font-size:0.9rem;">ชื่อผู้รับ:</label>
                    <input type="text" name="cus_name" placeholder="ชื่อ-นามสกุล"
                        value="<?php echo isset($_SESSION['username']) ? $_SESSION['username'] : ''; ?>" required>

                    <label style="font-size:0.9rem;">ที่อยู่จัดส่ง:</label>
                    <textarea name="cus_address" placeholder="บ้านเลขที่, ถนน, ตำบล, จังหวัด, รหัสไปรษณีย์..." rows="3"
                        required></textarea>
                </div>

                <input type="hidden" name="cart_data" id="hiddenCartData">
                <input type="hidden" name="total_price" id="hiddenTotalPrice">

                <button type="submit" name="confirm_payment" class="btn-full btn-success">
                    <i class="fas fa-check-circle"></i> ยืนยันการโอนเงิน
                </button>
            </form>

            <button onclick="closePopup('paymentModal')" class="btn-full"
                style="background-color: #ddd; color: #333; margin-top:10px;">ย้อนกลับ</button>
        </div>
    </div>

    <div id="receiptModal" class="modal-overlay">
        <div class="modal-box" style="background-color: #f2f2f2;">
            <span class="modal-close" onclick="closePopup('receiptModal')">&times;</span>
            <div class="bill-paper" id="billContent">
            </div>
        </div>
    </div>

    <div id="loginModal" class="modal-overlay">
        <div class="modal-box">
            <span class="modal-close" onclick="closePopup('loginModal')">&times;</span>
            <img src="https://www.w3schools.com/howto/img_avatar2.png" alt="Avatar"
                style="width: 90px; border-radius: 50%; border: 3px solid #eee; margin-bottom: 15px;">
            <h2 style="margin-top: 0;">เข้าสู่ระบบ</h2>

            <form action="action.php" method="post">
                <div class="form-group">
                    <label>ชื่อผู้ใช้ หรือ อีเมล</label>
                    <input type="text" placeholder="Username" name="uname" required>
                </div>
                <div class="form-group">
                    <label>รหัสผ่าน</label>
                    <input type="password" placeholder="Password" name="psw" required>
                </div>
                <button type="submit" name="login" class="btn-full">เข้าสู่ระบบ</button>
            </form>

            <button onclick="closePopup('loginModal')" class="btn-cancel" style="margin-top:10px;">ยกเลิก</button>
        </div>
    </div>

    <div id="registerModal" class="modal-overlay">
        <div class="modal-box">
            <span class="modal-close" onclick="closePopup('registerModal')">&times;</span>
            <h2 style="color: var(--accent-color);">สมัครสมาชิกใหม่</h2>

            <form action="action.php" method="post">
                <div class="form-group">
                    <label>อีเมล</label>
                    <input type="email" placeholder="name@email.com" name="email" required>
                </div>
                <div class="form-group">
                    <label>รหัสผ่าน</label>
                    <input type="password" placeholder="Password" name="psw-reg" required>
                </div>
                <div class="form-group">
                    <label>ยืนยันรหัสผ่าน</label>
                    <input type="password" placeholder="Confirm Password" name="psw-repeat" required>
                </div>
                <button type="submit" name="register" class="btn-full"
                    style="background: var(--accent-color);">ยืนยันการสมัคร</button>
            </form>
        </div>
    </div>

    <!-- Order History Modal -->
    <div id="orderHistoryModal" class="modal-overlay">
        <div class="modal-box" style="max-width: 600px; max-height: 90vh; overflow: hidden;">
            <span class="modal-close" onclick="closePopup('orderHistoryModal')">&times;</span>
            <h2 style="color: var(--accent-color); margin-bottom: 20px;"><i class="fas fa-history"></i>
                ประวัติการสั่งซื้อ</h2>

            <div id="orderHistoryContent"
                style="max-height: 60vh; overflow-y: auto; text-align: left; padding-right: 5px;">
                <?php
                if (isset($_SESSION['username'])) {
                    $username = mysqli_real_escape_string($conn, $_SESSION['username']);
                    $orders_query = $conn->query("SELECT * FROM orders WHERE customer_name='$username' ORDER BY created_at DESC LIMIT 10");

                    if ($orders_query && $orders_query->num_rows > 0) {
                        $orderIndex = 0;
                        while ($order = $orders_query->fetch_assoc()) {
                            $statusText = 'รอตรวจสอบ';
                            $statusColor = '#ef6c00';
                            $statusBg = '#fff3e0';
                            if ($order['status'] == 'paid') {
                                $statusText = 'ชำระแล้ว';
                                $statusColor = '#2e7d32';
                                $statusBg = '#e8f5e9';
                            }
                            if ($order['status'] == 'shipped') {
                                $statusText = 'จัดส่งแล้ว';
                                $statusColor = '#0277bd';
                                $statusBg = '#e1f5fe';
                            }

                            // Parse order details JSON
                            $items = json_decode($order['order_details'], true);
                            ?>
                            <div class="order-card"
                                style="background: linear-gradient(135deg, #fff 0%, #fff9fa 100%); border-radius: 12px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(255,143,163,0.1); border: 1px solid #ffe0e6; overflow: hidden;">
                                <!-- Order Header -->
                                <div onclick="toggleOrderDetails(<?php echo $orderIndex; ?>)"
                                    style="padding: 15px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: <?php echo $statusBg; ?>;">
                                    <div>
                                        <div style="font-weight: 600; font-size: 1rem; color: var(--primary-dark);">
                                            <i class="fas fa-receipt" style="margin-right: 5px;"></i>
                                            คำสั่งซื้อ #<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?>
                                        </div>
                                        <div style="font-size: 0.8rem; color: #888; margin-top: 3px;">
                                            <i class="far fa-calendar-alt"></i>
                                            <?php echo date("d M Y, H:i น.", strtotime($order['created_at'])); ?>
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <span
                                            style="background: <?php echo $statusColor; ?>; color: white; padding: 4px 12px; border-radius: 15px; font-size: 0.75rem; font-weight: 500;">
                                            <?php echo $statusText; ?>
                                        </span>
                                        <div
                                            style="font-size: 1.1rem; font-weight: 700; color: var(--accent-color); margin-top: 5px;">
                                            ฿<?php echo number_format($order['total_price'], 2); ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Details (Expandable) -->
                                <div id="orderDetails<?php echo $orderIndex; ?>"
                                    style="display: none; padding: 15px; border-top: 1px dashed #ffb3c1;">
                                    <!-- Shipping Address -->
                                    <?php if (!empty($order['address'])): ?>
                                        <div style="background: #f8f9fa; padding: 10px; border-radius: 8px; margin-bottom: 12px;">
                                            <div style="font-size: 0.8rem; color: #888; margin-bottom: 3px;"><i
                                                    class="fas fa-map-marker-alt" style="color: var(--primary-color);"></i>
                                                ที่อยู่จัดส่ง</div>
                                            <div style="font-size: 0.9rem; color: #333;">
                                                <?php echo htmlspecialchars($order['address']); ?></div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Items List -->
                                    <div style="font-size: 0.85rem; color: #666; margin-bottom: 8px; font-weight: 500;">
                                        <i class="fas fa-box" style="color: var(--primary-color);"></i> รายการสินค้า
                                    </div>

                                    <?php if ($items && is_array($items)): ?>
                                        <?php foreach ($items as $item): ?>
                                            <div
                                                style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #f0f0f0;">
                                                <div style="flex: 1;">
                                                    <span
                                                        style="font-weight: 500; color: #333;"><?php echo htmlspecialchars($item['name']); ?></span>
                                                    <span style="color: #888; font-size: 0.85rem;"> x<?php echo $item['qty']; ?></span>
                                                </div>
                                                <div style="font-weight: 600; color: var(--primary-dark);">
                                                    ฿<?php echo number_format($item['price'] * $item['qty'], 2); ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p style="color: #999; font-size: 0.85rem;">ไม่สามารถแสดงรายละเอียดสินค้าได้</p>
                                    <?php endif; ?>

                                    <!-- Total -->
                                    <div
                                        style="display: flex; justify-content: space-between; margin-top: 12px; padding-top: 10px; border-top: 2px solid var(--primary-color);">
                                        <span style="font-weight: 600;">ยอดรวมทั้งสิ้น</span>
                                        <span
                                            style="font-weight: 700; font-size: 1.1rem; color: var(--accent-color);">฿<?php echo number_format($order['total_price'], 2); ?></span>
                                    </div>
                                </div>

                                <!-- Expand/Collapse Indicator -->
                                <div onclick="toggleOrderDetails(<?php echo $orderIndex; ?>)"
                                    style="text-align: center; padding: 8px; cursor: pointer; color: var(--primary-color); font-size: 0.85rem; background: #fff9fa;">
                                    <span id="toggleText<?php echo $orderIndex; ?>"><i class="fas fa-chevron-down"></i>
                                        ดูรายละเอียด</span>
                                </div>
                            </div>
                            <?php
                            $orderIndex++;
                        }
                    } else {
                        echo "<div style='text-align:center; padding: 40px 20px;'>
                                <i class='fas fa-shopping-bag' style='font-size: 3rem; color: #ffb3c1; margin-bottom: 15px; display: block;'></i>
                                <p style='color:#888; margin: 0;'>ยังไม่มีประวัติการสั่งซื้อ</p>
                                <p style='color:#aaa; font-size: 0.85rem; margin-top: 5px;'>เริ่มช้อปปิ้งกันเลย!</p>
                              </div>";
                    }
                } else {
                    echo "<div style='text-align:center; padding: 40px 20px;'>
                            <i class='fas fa-user-lock' style='font-size: 3rem; color: #ffb3c1; margin-bottom: 15px; display: block;'></i>
                            <p style='color:#888; margin: 0;'>กรุณาเข้าสู่ระบบ</p>
                            <p style='color:#aaa; font-size: 0.85rem; margin-top: 5px;'>เพื่อดูประวัติการสั่งซื้อของคุณ</p>
                          </div>";
                }
                ?>
            </div>

            <button onclick="closePopup('orderHistoryModal')" class="btn-full"
                style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); color: white; margin-top: 15px; border-radius: 25px;">
                <i class="fas fa-times"></i> ปิด
            </button>
        </div>
    </div>

    <script>
        function toggleOrderDetails(index) {
            const details = document.getElementById('orderDetails' + index);
            const toggleText = document.getElementById('toggleText' + index);

            if (details.style.display === 'none') {
                details.style.display = 'block';
                toggleText.innerHTML = '<i class="fas fa-chevron-up"></i> ซ่อนรายละเอียด';
            } else {
                details.style.display = 'none';
                toggleText.innerHTML = '<i class="fas fa-chevron-down"></i> ดูรายละเอียด';
            }
        }
    </script>

    <?php if (isset($_GET['show_bill']) && isset($_SESSION['bill_info'])):
        $bill = $_SESSION['bill_info'];
        ?>
        <div id="finalReceiptModal" class="modal-overlay" style="display: flex;">
            <div class="modal-box" style="padding:0; background:transparent; box-shadow:none;">

                <div class="receipt-real-paper">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <h3 style="margin:0; text-transform:uppercase;">ใบเสร็จรับเงิน</h3>
                        <span style="font-size: 12px;">ร้านของขวัญแห่งความหอมหวาน</span>
                    </div>

                    <div class="bill-divider"></div>

                    <div style="font-size: 12px; line-height: 1.6; text-align: left;">
                        <b>เลขที่ใบเสร็จ:</b> <?php echo $bill['id']; ?><br>
                        <b>วันที่:</b> <?php echo $bill['date']; ?><br>
                        <b>ลูกค้า:</b> <?php echo $bill['name']; ?><br>
                        <b>ที่อยู่จัดส่ง:</b><br>
                        <span style="display:block; margin-left:10px; color:#555;"><?php echo $bill['address']; ?></span>
                    </div>

                    <div class="bill-divider"></div>

                    <div style="font-weight: bold; font-size: 12px; margin-bottom: 5px; text-align: left;">รายการสินค้า
                    </div>
                    <?php foreach ($bill['items'] as $item): ?>
                        <div class="bill-row">
                            <span><?php echo $item['name']; ?> (x<?php echo $item['qty']; ?>)</span>
                            <span><?php echo number_format($item['price'] * $item['qty']); ?></span>
                        </div>
                    <?php endforeach; ?>

                    <div class="bill-divider"></div>

                    <div class="bill-row" style="font-weight: bold; font-size: 18px; margin-top:10px;">
                        <span>ยอดรวมสุทธิ</span>
                        <span><?php echo number_format($bill['total']); ?> บาท</span>
                    </div>

                    <div style="text-align: center; margin-top: 30px; font-size:12px;">
                        ขอบคุณที่อุดหนุนค่ะ 🙏<br>**********
                    </div>
                </div>

                <button onclick="finishReceipt()" class="btn-full"
                    style="background: white; color: #333; margin-top: 15px;">ปิดหน้าต่าง</button>
            </div>
        </div>

        <script>
            function finishReceipt() {
                // ล้างตะกร้าสินค้าใน LocalStorage (เพราะจ่ายเงินแล้ว)
                localStorage.removeItem('myCart');
                // รีเฟรชหน้าเพื่อเคลียร์ URL
                window.location.href = 'menu.php';
            }
        </script>
        <?php
        // เคลียร์ Session เพื่อไม่ให้บิลค้าง
        unset($_SESSION['bill_info']);
    endif;
    ?>
    <script>
        // --- Shopping Cart Logic ---
        // เช็คว่ามี myCart ใน localStorage หรือไม่ ถ้ามีให้โหลดมา
        let cart = JSON.parse(localStorage.getItem('myCart')) || [];
        updateCartUI(); // อัพเดทหน้าจอทันทีที่โหลด

        function addToCart(id, name, price) {
            let existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                existingItem.qty++;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    qty: 1
                });
            }

            saveCart(); // บันทึกลง LocalStorage

            const cartBadge = document.getElementById('cartCountDesktop');
            cartBadge.style.transform = "scale(1.5)";
            setTimeout(() => cartBadge.style.transform = "scale(1)", 200);
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            saveCart();
        }

        function changeQty(index, change) {
            cart[index].qty += change;
            if (cart[index].qty <= 0) cart.splice(index, 1); // ลบออกถ้าเหลือน้อยกว่า 1
            saveCart();
        }

        function saveCart() {
            localStorage.setItem('myCart', JSON.stringify(cart));
            updateCartUI();
        }

        function updateCartUI() {
            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            document.getElementById('cartCountDesktop').innerText = totalQty;
            document.getElementById('cartCountMobile').innerText = totalQty;

            const cartItemsContainer = document.getElementById('cartItems');
            const cartTotalElement = document.getElementById('cartTotal');

            let html = '';
            let total = 0;

            if (cart.length === 0) {
                html = '<p style="color:#888; margin-top:20px;">ยังไม่มีสินค้าในตะกร้า</p>';
            } else {
                cart.forEach((item, index) => {
                    let itemTotal = item.price * item.qty;
                    total += itemTotal;
                    html += `
                    <div class="cart-item-row">
                        <div style="flex:1;">
                            <span style="font-weight:500;">${item.name}</span><br>
                            <span style="font-size:0.85rem; color:#888;">${item.price} บ.</span>
                        </div>
                        <div class="cart-controls">
                            <button class="btn-qty" onclick="changeQty(${index}, -1)">-</button>
                            <span>${item.qty}</span>
                            <button class="btn-qty" onclick="changeQty(${index}, 1)">+</button>
                            <i class="fas fa-trash-alt btn-remove" onclick="removeFromCart(${index})"></i>
                        </div>
                    </div>`;
                });
            }
            cartItemsContainer.innerHTML = html;
            cartTotalElement.innerText = total.toLocaleString();

            // เตรียมข้อมูลส่งเข้า Form
            document.getElementById('hiddenCartData').value = JSON.stringify(cart);
            document.getElementById('hiddenTotalPrice').value = total;
            document.getElementById('payTotal') ? document.getElementById('payTotal').innerText = total.toLocaleString() : null; // อัพเดทในหน้า modal จ่ายเงินถ้าเปิดอยู่
        }

        function goToPayment() {
            if (cart.length === 0) {
                alert("กรุณาเลือกสินค้าก่อน");
                return;
            }
            closePopup('cartModal');
            document.getElementById('paymentTotal').innerText = document.getElementById('cartTotal').innerText;
            openModal('paymentModal');
        }

        // --- Standard UI Functions ---
        const hamburger = document.getElementById('hamburger');
        const navbar = document.getElementById('navbar');
        hamburger.addEventListener('click', () => navbar.classList.toggle('active'));

        function openModal(id) {
            document.getElementById(id).classList.add('show');
        }

        function closePopup(id) {
            document.getElementById(id).classList.remove('show');
        }
        window.onclick = function (e) {
            if (e.target.classList.contains('modal-overlay')) e.target.classList.remove('show');
        }

        function searchList() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const cards = document.getElementsByClassName('menu-card');
            for (let i = 0; i < cards.length; i++) {
                const name = cards[i].querySelector('.menu-name').innerText;
                if (name.toLowerCase().indexOf(filter) > -1) {
                    cards[i].style.display = "";
                    // cards[i].parentElement.style.display = ""; // เอาออกถ้าไม่ได้ใช้ div ครอบ
                } else {
                    cards[i].style.display = "none";
                }
            }
        }

        function filterCategory(category, btn) {
            // reset active class
            document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const cards = document.getElementsByClassName('menu-card');
            for (let i = 0; i < cards.length; i++) {
                const cat = cards[i].getAttribute('data-category');

                // Logic: 
                // all -> show all
                // category matches -> show
                // special case: if product has no category (empty), maybe show in all only?
                // for this shop, let's treat 'general' as default if users filter 'unisex' maybe? 
                // But simplified: Direct match.

                if (category === 'all') {
                    if (cards[i].style.display === "none") {
                        cards[i].classList.remove('animate-fade');
                        void cards[i].offsetWidth; // trigger reflow
                        cards[i].classList.add('animate-fade');
                    }
                    cards[i].style.display = "";
                } else if (category === 'unisex') {
                    // Include 'general' in unisex for backward compatibility
                    if (cat === 'unisex' || cat === 'general') {
                        if (cards[i].style.display === "none") {
                            cards[i].classList.remove('animate-fade');
                            void cards[i].offsetWidth;
                            cards[i].classList.add('animate-fade');
                        }
                        cards[i].style.display = "";
                    } else {
                        cards[i].style.display = "none";
                    }
                } else {
                    if (cat === category) {
                        if (cards[i].style.display === "none") {
                            cards[i].classList.remove('animate-fade');
                            void cards[i].offsetWidth;
                            cards[i].classList.add('animate-fade');
                        }
                        cards[i].style.display = "";
                    } else {
                        cards[i].style.display = "none";
                    }
                }
            }
        }
    </script>
</body>

</html>