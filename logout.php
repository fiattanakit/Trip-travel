<?php
session_start();
session_destroy(); // ลบข้อมูลทั้งหมดใน session
header("Location: index.php"); // กลับไปหน้าแรกหลัง Logout
exit();
