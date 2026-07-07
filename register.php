<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $mail = $_POST['mail']; // ใช้ชื่อ mail ตามที่ฟอร์มส่งมา
    $pass = $_POST['pass'];
    $phone = $_POST['phone'];
    $role = $_POST['role']; // รับข้อมูลจากฟอร์มที่ส่งมา

    // ใช้ password_hash เพื่อเข้ารหัสรหัสผ่านก่อนบันทึก
    $pass = password_hash($pass, PASSWORD_DEFAULT);

    // เตรียมคำสั่ง SQL เพื่อแทรกข้อมูลใหม่ลงในฐานข้อมูล
    $sql = "INSERT INTO users (username, mail, pass, phone, role) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // ตรวจสอบการเตรียมคำสั่ง SQL
    if ($stmt === false) {
        die('Error preparing the query: ' . $conn->error);
    }

    // ผูกพารามิเตอร์ที่รับจากฟอร์ม
    $stmt->bind_param("sssss", $username, $mail, $pass, $phone, $role);
    
    // เรียกใช้คำสั่ง SQL เพื่อแทรกข้อมูล
    if ($stmt->execute()) {
        // ลงทะเบียนสำเร็จ
        header("Location: login.html"); // ไปยังหน้า login หลังจากลงทะเบียนเสร็จ
        exit();
    } else {
        echo "เกิดข้อผิดพลาด: " . $stmt->error;
    }
}
?>


