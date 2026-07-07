<?php
session_start();
include 'config.php'; 

$upload_dir = "uploads/"; 
$image_paths = []; 

// ตรวจสอบว่า $_FILES['room_img']['tmp_name'] เป็น array จริง ๆ หรือไม่
if (isset($_FILES['room_img']['tmp_name']) && is_array($_FILES['room_img']['tmp_name'])) {
    foreach ($_FILES['room_img']['tmp_name'] as $key => $tmp_name) {
        if (!empty($tmp_name)) { 
            $file_name = basename($_FILES['room_img']['name'][$key]);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($file_ext, $allowed_types)) {
                $new_file_name = uniqid() . '.' . $file_ext;
                $target_file = $upload_dir . $new_file_name;

                if (move_uploaded_file($tmp_name, $target_file)) {
                    $image_paths[] = $target_file;
                }
            } else {
                echo "<p style='color: red;'>Error: Only JPG, JPEG, PNG & GIF files are allowed.</p>";
            }
        }
    }
} else {
    echo "<p style='color: red;'>No files were uploaded.</p>";
}

// บันทึกลงฐานข้อมูล
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hotel_name = $_POST['hotel_name'];
    $room_number = $_POST['room_number'];
    $room_type = $_POST['room_type'];
    $room_price = $_POST['room_price'];
    $room_datetime = date("Y-m-d H:i:s");

    if (!empty($image_paths)) {
        $img = implode(",", $image_paths);

        $sql = "INSERT INTO rooms (hotel_name, room_number, room_type, room_price, room_img, room_datetime) 
                VALUES (?, ?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sssdss", $hotel_name, $room_number, $room_type, $room_price, $img, $room_datetime);

            if ($stmt->execute()) {
                echo "<script>alert('เพิ่มข้อมูลห้องพักเรียบร้อย!'); window.location.href='add-room.php';</script>";
            } else {
                echo "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "เกิดข้อผิดพลาดในการเตรียมคำสั่ง SQL: " . $conn->error;
        }
    } else {
        echo "<p style='color: red;'>กรุณาอัปโหลดไฟล์รูปภาพ!</p>";
    }
}

$conn->close();
?>
