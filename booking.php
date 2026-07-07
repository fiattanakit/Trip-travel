<?php
require 'config.php'; // ไฟล์เชื่อมต่อฐานข้อมูล

session_start(); // เริ่มต้น session เพื่อใช้งาน $_SESSION

header("Content-Type: application/json; charset=UTF-8"); // กำหนด header JSON

// ตรวจสอบว่า user_id มีใน session หรือไม่
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "คุณต้องล็อกอินก่อนที่จะทำการค้นหาโรงแรม"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['province'])) {
    $province = trim($_POST['province']); // ตัดช่องว่างป้องกันข้อผิดพลาด

    // ตรวจสอบว่าค่าที่รับมาไม่ใช่ค่าว่าง
    if (empty($province)) {
        echo json_encode(["error" => "กรุณากรอกชื่อจังหวัด"]);
        exit;
    }

    // เตรียมคำสั่ง SQL
    $stmt = $conn->prepare("SELECT hotel_name, hotel_address, hotel_phone, hotel_image FROM hotels WHERE hotel_province = ?");
    $stmt->bind_param("s", $province);
    $stmt->execute();
    $result = $stmt->get_result();

    $hotels = [];
    while ($row = $result->fetch_assoc()) {
        // เช็คว่า hotel_image มีค่าหรือไม่ก่อนแปลง Base64
        if (!empty($row['hotel_image'])) {
            $row['hotel_image'] = base64_encode($row['hotel_image']);
        } else {
            $row['hotel_image'] = null; // ถ้าไม่มีรูปให้ส่งค่า null
        }
        $hotels[] = $row;
    }

    // ถ้าไม่มีโรงแรมในจังหวัดที่ค้นหา ให้ส่งข้อความแจ้ง
    if (empty($hotels)) {
        echo json_encode(["message" => "ไม่พบโรงแรมในจังหวัดนี้"]);
    } else {
        echo json_encode($hotels);
    }

    exit;
} else {
    echo json_encode(["error" => "Invalid request"]);
    exit;
}
?>