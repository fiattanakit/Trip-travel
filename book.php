<?php
session_start();
include 'config.php';

// ตรวจสอบว่าผู้ใช้ล็อกอินอยู่หรือไม่
if (!isset($_SESSION['user_id'])) {
    die("❌ คุณต้องล็อกอินเพื่อทำการจอง");
}

// รับข้อมูลจากฟอร์ม
$user_id = $_SESSION['user_id']; // สมมติว่า user_id ถูกเก็บใน session หลังจากการล็อกอิน
$room_id = $_POST['room_id'];
$checkin_date = $_POST['checkin_date'];
$checkout_date = $_POST['checkout_date'];
$room_quantity = $_POST['room_quantity'];
$room_price = $_POST['room_price'];

// คำนวณราคารวม
$days = (strtotime($checkout_date) - strtotime($checkin_date)) / (60 * 60 * 24);
$total_price = $room_price * $room_quantity * $days;

// สร้างคำสั่ง SQL เพื่อบันทึกข้อมูลการจอง
$sql = "INSERT INTO bookings (user_id, room_id, checkin_date, checkout_date, total_price, status)
        VALUES (?, ?, ?, ?, ?, 'pending')"; // สถานะเริ่มต้นเป็น 'pending'
$stmt = $conn->prepare($sql);
$stmt->bind_param("iissd", $user_id, $room_id, $checkin_date, $checkout_date, $total_price);

// ตรวจสอบผลลัพธ์
if ($stmt->execute()) {
    // ถ้าสำเร็จ ให้ redirect ไปยังหน้าชำระเงิน
    $booking_id = $stmt->insert_id; // ได้ booking_id ที่เพิ่งสร้าง
    header("Location: payment.php?booking_id=$booking_id");
    exit();
} else {
    die("❌ การจองล้มเหลว");
}
?>
