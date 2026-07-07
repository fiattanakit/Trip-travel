<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['username'], $_POST['pass'])) {
        echo "<script>alert('กรุณากรอกข้อมูลให้ครบถ้วน'); window.location.replace('login.html');</script>";
        exit();
    }

    $username = trim($_POST['username']);
    $pass = trim($_POST['pass']);

    // ดึงข้อมูล user_id มาด้วย
    $sql = "SELECT user_id, username, pass, role, status FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("เกิดข้อผิดพลาดกับฐานข้อมูล: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if ($row['status'] === "BAN") {
            echo "<script>alert('User ของคุณโดน BAN'); window.location.replace('ban.html');</script>";
            exit();
        }

        if (password_verify($pass, $row['pass'])) {
            session_regenerate_id(true); // ป้องกัน session fixation
            $_SESSION['user_id'] = $row['user_id']; // 🔹 เพิ่ม user_id
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['status'] = $row['status'];

            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.location.replace('login.html');</script>";
            exit();
        }
    } else {
        echo "<script>alert('ไม่พบบัญชีผู้ใช้!'); window.location.replace('login.html');</script>";
        exit();
    }
}
?>