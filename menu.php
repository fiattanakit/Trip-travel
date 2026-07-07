<?php
session_start(); // ต้องมีเพื่ออ่านค่า session
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านขายรองเท้า</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
            text-decoration: none;
        }

        body {
            background-color: #f5f5f5;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #333;
            padding: 10px 20px;
            color: white;
        }

        .navbar .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .navbar .menu {
            list-style: none;
            display: flex;
        }

        .navbar .menu li {
            margin: 0 15px;
        }

        .navbar .menu li a {
            text-decoration: none;
            color: white;
            font-size: 16px;
            transition: 0.3s;
        }

        .navbar .menu li a:hover {
            color: #ffcc00;
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-info a {
            text-decoration: none;
            color: white;
            margin-left: 5px;
            padding: 5px 10px;
            background: #007bff;
            border-radius: 15px;
            font-size: 14px;
        }

        .user-info a.logout {
            background: red;
        }

        .search-bar input {
            padding: 7px;
            font-size: 14px;
            border: none;
            border-radius: 10px;
        }

        .search-bar button {
            padding: 4px 4px;
            background-color: rgb(219, 219, 219);
            color: rgb(0, 0, 0);
            border: none;
            border-radius: 25px;
            cursor: pointer;
        }

        .search-bar button:hover {
            background-color: rgb(124, 124, 124);
        }
    </style>
    <link href="<?php echo $base_url; ?>/assets/css/bootstrap.css" rel="stylesheet">
    <link href="<?php echo $base_url; ?>/assets/css/style.css" rel="stylesheet">
    <link href="<?php echo $base_url; ?>/assets/topping/css/fontawesome.min.css" rel="stylesheet">
    <link href="<?php echo $base_url; ?>/assets/topping/css/brands.min.css" rel="stylesheet">
    <link href="<?php echo $base_url; ?>/assets/topping/css/solid.min.css" rel="stylesheet">

</head>

<body>

    <nav class="navbar">
        
        <div class="logo">ShoeStore</div>
        <ul class="menu">
            <li><a href="index.php">หน้าแรก</a></li>
            <li><a href="stores.php">สินค้า</a></li>
            <li><a href="promotion.php">โปรโมชั่น</a></li>
            <li><a href="About.php">ติดต่อเรา</a></li>
            <li><?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin-check.php" class="check-product">Check Product</a>
            <?php endif; ?></li>
            <div class="search-bar">
                <form action="search.php" method="get">
                    <input type="text" name="query" placeholder="ค้นหาสินค้า..." required>
                    <button type="submit">ค้นหา</button>
                </form>

            </div>


        </ul>

        <div class="user-info">
            <?php if (isset($_SESSION['username'])): ?>
                <span><?php echo $_SESSION['username']; ?>👤</span>
                <a href="cart.php" class="logout">ตะกร้า</a>
                <a href="logout.php" class="logout">ออกจากระบบ</a>
                <a href="orders.php" class="setting">ประวัตการสั่งซื้อ</a>
                <a href="setting.php" class="setting">ตั้งค่าโปรไฟล์</a>

            <?php else: ?>
                <a href="login_ui.php">เข้าสู่ระบบ</a>
                <a href="register_ui.php">สมัครสมาชิก</a>
            <?php endif; ?>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="add_product.php" class="add-product">Add Product</a>
                <a href="admin_orders.php" class="add-product">ข้อมูลการสั่งซื้อ</a>
                <a href="admin_users.php" class="check-product">ข้อมูลลูกค้า</a>
            <?php endif; ?>

        </div>

        </div>

    </nav>
    <script src="<?php echo $base_url; ?>/assets/js/bootstrap.js" crossorigin="anonymous"></script>
    <script src="<?php echo $base_url; ?>/assets/js/style.js" crossorigin="anonymous"></script>
    <script src="assets/js/search.js"></script>
    
</body>

</html>