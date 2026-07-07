<?php
session_start();
include 'config.php'; // ไฟล์เชื่อมต่อฐานข้อมูล

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hotel_name = $_POST['hotel_name'];
    $hotel_address = $_POST['hotel_address'];
    $hotel_phone = $_POST['hotel_phone'];
    $hotel_email = $_POST['hotel_email'];
    $hotel_province = $_POST['hotel_province'];
    $hotel_price = $_POST['hotel_price'];
    $map = $_POST['map'];

    // 📌 ตั้งค่าพาธโฟลเดอร์อัปโหลด
    $upload_dir = "uploads/"; 

    // ✅ ตรวจสอบว่ามีโฟลเดอร์อัปโหลดหรือไม่ ถ้าไม่มีให้สร้าง
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // 📌 ตรวจสอบว่ามีไฟล์อัปโหลดมาหรือไม่
    if (isset($_FILES['hotel_image']) && $_FILES['hotel_image']['error'] == 0) {
        $file_tmp = $_FILES['hotel_image']['tmp_name']; // ไฟล์ชั่วคราว
        $file_name = uniqid() . "_" . basename($_FILES['hotel_image']['name']); // ตั้งชื่อไฟล์ใหม่กันซ้ำ
        $target_file = $upload_dir . $file_name; // กำหนดพาธปลายทาง

        // ✅ ย้ายไฟล์ไปยังโฟลเดอร์ `uploads/`
        if (move_uploaded_file($file_tmp, $target_file)) {
            // 🔥 บันทึกพาธของไฟล์ลงฐานข้อมูล (ไม่เก็บไฟล์เป็น BLOB)
            $sql = "INSERT INTO hotels (hotel_name, hotel_address, hotel_phone, hotel_email, hotel_province, hotel_price, hotel_image, map) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("sssssiss", $hotel_name, $hotel_address, $hotel_phone, $hotel_email, $hotel_province, $hotel_price, $target_file, $map);
                if ($stmt->execute()) {
                    echo "<script>alert('เพิ่มข้อมูลโรงแรมเรียบร้อย!'); window.location.href='add-room.php';</script>";
                    exit();
                } else {
                    echo "เกิดข้อผิดพลาด: " . $stmt->error;
                }
                $stmt->close();
            } else {
                echo "เกิดข้อผิดพลาดในการเตรียมคำสั่ง SQL: " . $conn->error;
            }
        } else {
            echo "❌ เกิดข้อผิดพลาดในการย้ายไฟล์!";
        }
    } else {
        echo "⚠️ กรุณาอัปโหลดไฟล์รูปภาพ!";
    }
}

$conn->close();
