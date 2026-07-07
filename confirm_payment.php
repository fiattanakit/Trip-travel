<?php
include 'config.php';

// รับข้อมูลจากฟอร์ม
if (isset($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];

    // อัปเดตสถานะการจองเป็น "paid"
    $sql = "UPDATE bookings SET status = 'paid' WHERE uid_booking = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $booking_id);

    if ($stmt->execute()) {
        echo "ชำระเงินสำเร็จ!";
    } else {
        echo "เกิดข้อผิดพลาด: " . $stmt->error;
    }
}
?>
