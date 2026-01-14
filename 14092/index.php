<?php
require 'db.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>สวัสดียินดีต้อนรับ | ร้านของขวัญแห่งความหอมหวาน</title>

    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        /* =========================================
           1. CORE VARIABLES & RESET (เหมือนเดิม)
           ========================================= */
        :root {
            --primary-color: #ff8fa3;
            /* ชมพูพาสเทล */
            --primary-dark: #e06c80;
            /* ชมพูเข้ม */
            --accent-color: #006241;
            /* เขียวเหนี่ยวทรัพย์ */
            --bg-color: #fffdf9;
            /* ครีมอ่อน */
            --text-color: #333333;
            /* เทาเข้ม */
            --white: #ffffff;
            --shadow-soft: 0 4px 15px rgba(0, 0, 0, 0.05);
            --shadow-hard: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Kanit', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            scroll-behavior: smooth;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        img {
            max-width: 100%;
            display: block;
        }

        /* =========================================
           2. NAVIGATION BAR
           ========================================= */
        nav {
            background-color: var(--white);
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow-soft);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            height: 70px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: var(--primary-dark);
            font-size: 1.2rem;
        }

        .nav-logo {
            height: 45px;
            width: auto;
            margin-right: 12px;
        }

        /* Desktop Links */
        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .nav-links a {
            color: #555;
            font-size: 1rem;
            position: relative;
            white-space: nowrap;
        }

        .nav-links a:hover {
            color: var(--primary-dark);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--primary-dark);
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Search & Actions */
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-wrapper {
            position: relative;
        }

        .search-input {
            padding: 8px 35px 8px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            font-family: 'Kanit', sans-serif;
            width: 160px;
            transition: width 0.3s;
        }

        .search-input:focus {
            width: 220px;
            border-color: var(--primary-color);
            outline: none;
        }

        .search-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            pointer-events: none;
        }

        /* Mobile Menu Toggle */
        .hamburger {
            display: none;
            font-size: 1.5rem;
            color: var(--text-color);
            cursor: pointer;
        }

        /* =========================================
           3. UI COMPONENTS (Buttons, Header)
           ========================================= */
        .btn {
            padding: 8px 20px;
            border-radius: 20px;
            border: none;
            cursor: pointer;
            font-family: 'Kanit', sans-serif;
            font-size: 0.9rem;
            transition: 0.3s;
            white-space: nowrap;
        }

        .btn-login {
            background: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-login:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-register {
            background: var(--primary-color);
            color: white;
        }

        .btn-register:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(255, 143, 163, 0.4);
        }

        header {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            color: var(--white);
            padding: 50px 20px;
            text-align: center;
            font-size: 1.8rem;
            margin-top: 70px;
            /* Space for fixed nav */
            box-shadow: var(--shadow-hard);
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        /* =========================================
           4. MAIN CONTENT & SECTIONS
           ========================================= */
        .main-container {
            padding: 40px 20px;
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
            flex: 1;
            /* Pushes footer down */
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        .content-card {
            background-color: var(--white);
            padding: 30px;
            border-radius: 15px;
            box-shadow: var(--shadow-soft);
            text-align: center;
        }

        .content-card h2 {
            color: var(--primary-dark);
            margin-bottom: 25px;
            font-size: 1.8rem;
        }

        /* Image Slider */
        .slider-wrapper {
            position: relative;
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .slide {
            display: none;
        }

        .slide.active {
            display: block;
            animation: fade 1.5s;
        }

        @keyframes fade {
            from {
                opacity: .4
            }

            to {
                opacity: 1
            }
        }

        .slide img {
            width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: cover;
        }

        /* Popup Button */
        #openPopupBtn {
            background-color: var(--accent-color);
            color: white;
            padding: 12px 35px;
            font-size: 1.1rem;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 98, 65, 0.3);
            margin: 10px auto;
            display: block;
            transition: transform 0.2s;
            font-family: 'Kanit', sans-serif;
        }

        #openPopupBtn:hover {
            transform: scale(1.05);
            background-color: #004d33;
        }

        /* Payment Section */
        .payment-qr {
            max-width: 200px;
            border-radius: 10px;
            border: 2px solid #eee;
            margin: 0 auto 15px auto;
        }

        .payment-options {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .payment-options li {
            background: #f8f9fa;
            padding: 10px 20px;
            border-radius: 8px;
            color: #555;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* =========================================
           5. FOOTER
           ========================================= */
        footer {
            background-color: var(--accent-color);
            color: white;
            padding-top: 50px;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 40px 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .footer-section h3 {
            color: #ffe0b2;
            /* ทองอ่อน */
            margin-top: 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 10px;
            display: inline-block;
        }

        .footer-section ul li {
            margin-bottom: 10px;
            font-size: 0.95rem;
        }

        .footer-section a:hover {
            color: #ffe0b2;
            text-decoration: underline;
        }

        .social-links {
            margin-bottom: 15px;
        }

        .social-links a {
            font-size: 1.5rem;
            margin-right: 15px;
            color: white;
        }

        .newsletter-form {
            display: flex;
            gap: 5px;
        }

        .newsletter-form input {
            flex: 1;
            padding: 8px;
            border: none;
            border-radius: 4px;
            font-family: 'Kanit';
        }

        .newsletter-form button {
            padding: 8px 12px;
            border: none;
            background: #ff8fa3;
            color: white;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Kanit';
        }

        .copyright-bar {
            background-color: #004d33;
            /* เขียวเข้มกว่า */
            text-align: center;
            padding: 20px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
        }

        /* =========================================
           6. MODALS & POPUPS
           ========================================= */
        .modal-overlay {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
        }

        /* Class to show flex */
        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 450px;
            position: relative;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            animation: zoomIn 0.3s ease;
            text-align: center;
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 24px;
            color: #aaa;
            cursor: pointer;
        }

        .modal-close:hover {
            color: #333;
        }

        /* Form Inputs */
        .form-group {
            text-align: left;
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-family: 'Kanit';
        }

        .form-group input:focus {
            border-color: var(--primary-color);
            outline: none;
        }

        .btn-full {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            font-family: 'Kanit';
        }

        .btn-cancel {
            background: #f44336;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-family: 'Kanit';
        }

        /* =========================================
           7. RESPONSIVE DESIGN (Mobile)
           ========================================= */
        @media (max-width: 850px) {
            .hamburger {
                display: block;
            }

            /* Hide links & actions on mobile by default */
            .nav-links,
            .nav-actions {
                display: none;
                width: 100%;
                flex-direction: column;
                background-color: white;
                padding: 15px 0;
                border-top: 1px solid #f0f0f0;
                gap: 15px;
            }

            /* Show when active */
            nav.active .nav-links,
            nav.active .nav-actions {
                display: flex;
            }

            nav {
                flex-wrap: wrap;
                height: auto;
            }

            header {
                margin-top: 70px;
            }

            .search-input {
                width: 80%;
            }

            .search-input:focus {
                width: 90%;
            }

            .nav-logo {
                height: 40px;
            }
        }
    </style>
</head>

<body>

    <nav id="navbar">
        <div class="nav-brand">
            <img src="โลโก้/l1.png" alt="ไข่หวานพาแซ่บ โลโก้" class="nav-logo">
            <span>ร้านของขวัญแห่งความหอมหวาน</span>
        </div>

        <div class="hamburger" id="hamburger">
            <i class="fas fa-bars"></i>
        </div>

        <div class="nav-links">
            <a href="index.php"><i class="fas fa-home"></i> หน้าแรก</a>
            <a href="menu.php"><i class="fas fa-spray-can"></i> สินค้าทั้งหมด</a>
            <a href="#payment-section"><i class="fas fa-credit-card"></i> ชำระเงิน</a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <a href="admin.php" style="color:red;">จัดการหลังร้าน</a>
            <?php endif; ?>
        </div>

        <div class="nav-actions">
            <div class="search-wrapper">
                <input type="text" class="search-input" placeholder="ค้นหา...">
                <i class="fas fa-search search-icon"></i>
            </div>

            <?php if (isset($_SESSION['username'])): ?>
                <span style="font-size:0.9rem;">สวัสดี, <b><?php echo $_SESSION['username']; ?></b></span>
                <a href="action.php?logout=1" class="btn btn-login" style="border-color:#aaa; color:#555;">ออกจากระบบ</a>
            <?php else: ?>
                <button onclick="openModal('loginModal')" class="btn btn-login">เข้าสู่ระบบ</button>
                <button onclick="openModal('registerModal')" class="btn btn-register">สมัครสมาชิก</button>
            <?php endif; ?>
        </div>
    </nav>

    <header>
        <div>✨ Welcome to Sweet Scent Gift Shop ✨</div>
        <div style="font-size: 1rem; margin-top: 10px; font-weight: 300;">ของขวัญแห่งความทรงจำ
            ผ่านกลิ่นหอมที่คุณเลือกได้</div>
    </header>

    <main class="main-container">

        <section class="content-card">
            <h2>🔥 โปรโมชั่นและสินค้าแนะนำ</h2>
            <div class="slider-wrapper">
                <div class="slide active">
                    <a href="index.php"><img src="!-- สไลด์โฆษณา --/banner1.png" alt="แบนเนอร์ 1"></a>
                </div>
                <div class="slide">
                    <a href="menu.php"><img src="!-- สไลด์โฆษณา --/banner2.jpg" alt="แบนเนอร์ 2"></a>
                </div>
            </div>
        </section>

        <button id="openPopupBtn"><i class="fas fa-gift"></i> เปิด Popup ต้อนรับ</button>

        <section id="payment-section" class="content-card">
            <h2>💳 ช่องทางการชำระเงิน</h2>
            <p style="color: #777; margin-bottom: 20px;">สะดวก รวดเร็ว ปลอดภัย ตรวจสอบยอดเงินก่อนโอน</p>

            <div style="text-align: center;">
                <img src="รับตังค์/987.jpg" alt="QR Code สำหรับชำระเงิน" class="payment-qr">
                <p><strong>ธนาคาร:</strong> กสิกรไทย <br> <strong>ชื่อบัญชี:</strong> ร้านของขวัญแห่งความหอมหวาน</p>
            </div>

            <ul class="payment-options">
                <li><i class="fas fa-money-bill-wave"></i> เงินสด</li>
                <li><i class="fas fa-credit-card"></i> บัตรเครดิต</li>
                <li><i class="fas fa-mobile-alt"></i> พร้อมเพย์</li>
            </ul>
        </section>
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
                    <li>พิกัด: ตัวเมืองสกลนคร</li>
                    <li>เปิดบริการ: 09:00 - 20:00 น.</li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>ติดต่อเรา</h3>
                <ul>
                    <li><i class="fas fa-user"></i> คุณปิติ อินทร์พจน์ (ไข่หวาน) คุณภณิตา ศรีลำพัง (กิ๊ฟซ่า)</li>
                    <li><i class="fas fa-phone"></i> 098-150-9975/0827602206</li>
                    <li><i class="fas fa-envelope"></i> 67319010044@swdtcmail.com</li>
                    <li><a href="https://www.facebook.com/share/1BdZTKfASz/" target="_blank"><i
                                class="fab fa-facebook"></i> Facebook: ปิติ อินทร์พจน์</a></li>
                    <li><a href="https://line.me/ti/p/7FKgXfSrA7" target="_blank"><i class="fab fa-line"></i> Line
                            ID</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>ติดตามข่าวสาร</h3>
                <div class="social-links">
                    <a href="https://www.facebook.com/share/1BdZTKfASz/" target="_blank"><i
                            class="fab fa-facebook"></i></a>
                    <a href="https://www.instagram.com/pitiinphot?igsh=aWx3NGh4YzllNXNw" target="_blank"><i
                            class="fab fa-instagram"></i></a>
                </div>
                <form class="newsletter-form" onsubmit="event.preventDefault(); alert('ขอบคุณที่ติดตาม!');">
                    <input type="email" placeholder="อีเมลของคุณ">
                    <button type="submit">ส่ง</button>
                </form>
            </div>

            <div class="footer-section">
                <h3>QR CODE ร้าน</h3>
                <img src="รับตังค์/987.jpg" alt="QR Code" style="width: 100px; border-radius: 5px;">
            </div>
        </div>

        <div class="copyright-bar">
            © 2025 ร้านของขวัญแห่งความหอมหวาน - All Rights Reserved.
        </div>
    </footer>

    <div id="welcomePopup" class="modal-overlay">
        <div class="modal-box" style="text-align: center;">
            <span class="modal-close" onclick="closePopup('welcomePopup')">&times;</span>
            <h2 style="color: var(--primary-dark);">ร้านของขวัญแห่งความหอมหวาน</h2>
            <p>"เราเชื่อว่า... กลิ่นหอมคือสิ่งที่บันทึกความทรงจำได้ดีที่สุด"</p>
            <img src="ให้พร/123.png" alt="ภาพต้อนรับ"
                style="border-radius: 50%; margin: 20px auto; max-height: 250px; display: block; border: 4px solid var(--primary-color); box-shadow: 0 8px 25px rgba(255,143,163,0.3);">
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
                    <label>ชื่อผู้ใช้</label>
                    <input type="text" placeholder="Username" name="uname" required>
                </div>
                <div class="form-group">
                    <label>รหัสผ่าน</label>
                    <input type="password" placeholder="Password" name="psw" required>
                </div>

                <button type="submit" name="login" class="btn-full">เข้าสู่ระบบ</button>

                <div style="margin-top: 15px; text-align: left; font-size: 0.9rem;">
                    <input type="checkbox" checked="checked" name="remember"> จดจำฉัน
                </div>
            </form>

            <div
                style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; background-color:#f9f9f9; padding: 10px; border-radius: 8px;">
                <button type="button" onclick="closePopup('loginModal')" class="btn-cancel">ยกเลิก</button>
                <span style="font-size: 0.9rem;">ลืม <a href="#"
                        style="color: var(--primary-dark);">รหัสผ่าน?</a></span>
            </div>
        </div>
    </div>

    <div id="registerModal" class="modal-overlay">
        <div class="modal-box">
            <span class="modal-close" onclick="closePopup('registerModal')">&times;</span>
            <h2 style="color: var(--accent-color);">สมัครสมาชิกใหม่</h2>
            <p style="color: #666; font-size: 0.9rem;">กรอกข้อมูลเพื่อสร้างบัญชีผู้ใช้</p>
            <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">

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

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="button" onclick="closePopup('registerModal')" class="btn-cancel"
                        style="background: #ccc; color: #333;">ยกเลิก</button>
                    <button type="submit" name="register" class="btn-full"
                        style="background: var(--accent-color); margin-top: 0;">ยืนยันการสมัคร</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // --- Slider Logic ---
        let slideIndex = 0;
        const slides = document.getElementsByClassName("slide");

        function showSlides() {
            if (slides.length === 0) return;

            for (let i = 0; i < slides.length; i++) {
                slides[i].classList.remove("active");
            }
            slideIndex++;
            if (slideIndex > slides.length) { slideIndex = 1 }
            slides[slideIndex - 1].classList.add("active");
            setTimeout(showSlides, 4000);
        }
        showSlides(); // Start Slider

        // --- Popup & Modal Logic ---
        function openModal(id) {
            document.getElementById(id).classList.add('show');
        }

        function closePopup(id) {
            document.getElementById(id).classList.remove('show');
        }

        // Welcome Button Event
        document.getElementById('openPopupBtn').addEventListener('click', () => {
            openModal('welcomePopup');
        });

        // Click outside to close
        window.onclick = function (event) {
            if (event.target.classList.contains('modal-overlay')) {
                event.target.classList.remove('show');
            }
        }

        // --- Mobile Menu Toggle ---
        const hamburger = document.getElementById('hamburger');
        const navbar = document.getElementById('navbar');

        hamburger.addEventListener('click', () => {
            navbar.classList.toggle('active');
        });
    </script>
</body>

</html>