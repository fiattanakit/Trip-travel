<?php
$servername = "localhost";
$username = "root"; // หรือชื่อผู้ใช้ฐานข้อมูลของคุณ
$password = ""; // หรือรหัสผ่านฐานข้อมูลของคุณ
$dbname = "trip-travel"; // ชื่อฐานข้อมูลที่คุณใช้

// สร้างการเชื่อมต่อ
$conn = mysqli_connect($servername, $username, $password, $dbname);

$sql = $conn->prepare("SELECT * FROM users WHERE username = ?");
$sql->bind_param("s", $user);
$sql->execute();
$result = $sql->get_result();

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
