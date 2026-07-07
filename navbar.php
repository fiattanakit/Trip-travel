<?php 
session_start();
include 'config.php'
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- fonts -->
        <link rel = "stylesheet" href = "font/fonts.css">
        <!-- normalize css -->
        <link rel = "stylesheet" href = "css/normalize.css">
        <!-- custom css -->
        <link rel = "stylesheet" href = "css/utility.css">
        <link rel = "stylesheet" href = "css/style.css">
        <link rel = "stylesheet" href = "css/responsive.css">
        <style>
            .nav-link{
                padding-right: 10px;
            }
        </style>

</head>
<body>
<nav class = "navbar">
            <div class = "container flex">
                <a href = "index.php" class = "site-brand">
                    Trip<span>Travel</span>
                </a>

                <button type = "button" id = "navbar-show-btn" class = "flex">
                    <i class = "fas fa-bars"></i>
                </button>
                <div id = "navbar-collapse">
                    <button type = "button" id = "navbar-close-btn" class = "flex">
                        <i class = "fas fa-times"></i>
                    </button>
                    <ul class = "navbar-nav">
                        <li class = "nav-item">
                            <a href = "index.php" class = "nav-link">Home</a>
                        </li>
                        
                        <li class = "nav-item">
                            <a href = "contact.php" class = "nav-link">Contact</a>
                        </li>
                        
                            <?php if (isset($_SESSION['username'])): ?>
                                
                    <!-- แสดงชื่อผู้ใช้ และปุ่ม Logout -->
                    <li class="nav-item"><a class="nav-link">👤 <?php echo $_SESSION['username']; ?></a></li>
                    <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
                <?php else: ?>
                    <!-- ถ้ายังไม่ได้ Login ให้แสดงปุ่ม Login & Register -->
                    <li class = "nav-item">
                            <a href = "login.html" class = "nav-link">Login</a>
                    
                <?php endif; ?>
                        </li>
                        <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'admin')): ?>
                        <li class="nav-item"><a href="admin/index.php" class="nav-link">Admin Panel</a></li>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'hotel_owner')): ?>
                        <li class="nav-item">
                        <a href="add-hotel.php" class="nav-link">AddHotel  </a>
                        
                        <a href="add-room.php" class="nav-link">  AddRoom</a></li>
                    <?php endif; ?>
                        
                    </ul>
                    
                </div>
            </div>
        </nav>
</body>
</html>