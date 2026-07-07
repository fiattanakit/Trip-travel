<?php
session_start();
include 'config.php';

// ตรวจสอบข้อมูลจาก POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id']; // ดึง user_id จาก session
    $hotel_id = $_POST['hotel_id'] ?? null;
    $room_id = $_POST['room_id'];
    $checkin_date = $_POST['checkin_date'];
    $checkout_date = $_POST['checkout_date'];
    $room_quantity = $_POST['room_quantity'];
    $room_price = $_POST['room_price'];
    $booking_id = $_POST['booking_id'] ?? null;

    // คำนวณ total_price
    $total_price = $room_price * $room_quantity;

    // ตรวจสอบการอัพโหลดสลิป
    if (isset($_FILES['slip']) && $_FILES['slip']['error'] == 0) {
        // กำหนดที่เก็บไฟล์
        $upload_dir = 'uploads/slips/';
        $file_name = $_FILES['slip']['name'];
        $file_tmp = $_FILES['slip']['tmp_name'];
        $file_path = $upload_dir . basename($file_name);

        // ย้ายไฟล์ไปที่ปลายทาง
        if (!move_uploaded_file($file_tmp, $file_path)) {
            die("การอัพโหลดไฟล์ล้มเหลว.");
        }

        // เก็บที่อยู่ของไฟล์ในฐานข้อมูล
        $slip_image = $file_path;
    }

    // สร้าง uid_booking
    $uid_booking = 'booking_' . rand(1000000000, 9999999999); // Random 10-digit number with 'booking_' prefix

    // แทรกข้อมูลลงในฐานข้อมูล
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, hotel_id, room_id, checkin_date, checkout_date, room_quantity, total_price, booking_id, uid_booking, slip_image) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiissiiiss", $user_id, $hotel_id, $room_id, $checkin_date, $checkout_date, $room_quantity, $total_price, $booking_id, $uid_booking, $slip_image);

    if ($stmt->execute()) {
        echo "<script>window.location.href='success.php?booking_id=" . urlencode($uid_booking) . "';</script>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $stmt->error;
    }

    // ปิดการเชื่อมต่อฐานข้อมูล
    $stmt->close();
    $conn->close();
} else {
    echo "วิธีการร้องขอไม่ถูกต้อง.";
}
?>
