<?php
session_start(); // เริ่ม session

include 'config.php';

// ตรวจสอบว่าผู้ใช้ล็อกอินหรือไม่
if (!isset($_SESSION['user_id'])) {
    // ถ้าไม่ได้ล็อกอิน ให้รีไดเร็คไปยังหน้า login.php หรือหน้าอื่นๆ ที่คุณต้องการ
    header("Location: login.php"); // หรือหน้าอื่นที่คุณต้องการ
    exit(); // หยุดการทำงานของสคริปต์
}

// ตรวจสอบข้อมูลที่ส่งมาจากฟอร์ม
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับข้อมูลจากฟอร์ม
    $user_id = $_SESSION['user_id']; // สมมติว่าผู้ใช้ล็อกอินแล้วและ user_id เก็บไว้ใน session
    $hotel_name = $_POST['hotel_name'];
    $room_id = $_POST['room_id'];
    $room_type = $_POST['room_type'];
    $checkin_date = $_POST['checkin_date'];
    $checkout_date = $_POST['checkout_date'];
    $room_quantity = $_POST['room_quantity'];
    $room_price = $_POST['room_price'];

    // คำนวณจำนวนคืน
    $checkin = new DateTime($checkin_date);
    $checkout = new DateTime($checkout_date);
    $interval = $checkin->diff($checkout);
    $nights = $interval->days;

    // คำนวณราคารวม
    $total_price = $room_price * $nights * $room_quantity;

    // กำหนดสถานะเริ่มต้นเป็น "pending"
    $status = 'pending';

    // SQL Query สำหรับบันทึกการจอง
    $sql = "INSERT INTO bookings (user_id, room_id, checkin_date, checkout_date, total_price, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())";

    // ใช้ prepared statement เพื่อป้องกัน SQL Injection
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissds", $user_id, $room_id, $checkin_date, $checkout_date, $total_price, $status);

    if ($stmt->execute()) {
        // การจองสำเร็จให้รีไดเร็คไปยังหน้า slip.php
        $booking_id = $stmt->insert_id; // รหัสการจองที่เพิ่มใหม่
        header("Location: slip.php?booking_id=$booking_id");
    } else {
        echo "เกิดข้อผิดพลาด: " . $stmt->error;
    }
}
?>
