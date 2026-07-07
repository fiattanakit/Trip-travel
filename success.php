<?php
session_start();
include 'config.php';

// ตรวจสอบการจองว่าเสร็จสมบูรณ์หรือไม่
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // ถ้าไม่ได้ล็อกอินให้ไปหน้า login
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_id = $_GET['booking_id'] ?? null;

if (!$booking_id) {
    die("Booking ID not provided.");
}

// ดึงข้อมูลการจองจากฐานข้อมูล
$stmt = $conn->prepare("SELECT * FROM bookings WHERE user_id = ? AND uid_booking = ?");
$stmt->bind_param("is", $user_id, $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $booking = $result->fetch_assoc();
    $total_price = number_format($booking['total_price'], 0);
    $checkin_date = $booking['checkin_date'];
    $checkout_date = $booking['checkout_date'];
    $room_quantity = $booking['room_quantity'];
    $room_id = $booking['room_id'];
    $hotel_id = $booking['hotel_id'];
    $slip_image = $booking['slip_image']; // ดึง path ของสลิป
} else {
    die("ไม่พบข้อมูลการจอง");
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>การชำระเงินสำเร็จ</title>
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Prompt', sans-serif;
      margin: 0;
      padding: 0;
      background: #e6f7ff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background-color: #ffffff;
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      max-width: 500px;
      text-align: center;
    }

    h2 {
      color: #1F3A93;
      font-size: 24px;
      font-weight: 600;
    }

    .details {
      font-size: 16px;
      color: #333;
      margin-top: 20px;
    }

    .details p {
      margin: 5px 0;
    }

    .btn {
      background-color: #013bfb;
      color: white;
      padding: 12px 20px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: bold;
      margin-top: 30px;
      display: inline-block;
    }

    .btn:hover {
      background-color: #154280;
    }

    .slip-image {
      margin-top: 20px;
      max-width: 100%;
      height: auto;
      border: 2px solid #ddd;
      border-radius: 10px;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>การชำระเงินสำเร็จ</h2>
    <p>การชำระเงินของคุณเสร็จสมบูรณ์แล้ว ขอบคุณที่ใช้บริการ!</p>
    
    <div class="details">
      <p><strong>รายละเอียดการจอง:</strong></p>
      <p><strong>การจองห้อง:</strong> ห้องที่ <?php echo $room_id; ?> จำนวน <?php echo $room_quantity; ?> ห้อง</p>
      <p><strong>วันที่เข้าพัก:</strong> <?php echo $checkin_date; ?></p>
      <p><strong>วันที่เช็คเอาท์:</strong> <?php echo $checkout_date; ?></p>
      <p><strong>ยอดเงินที่ต้องชำระ:</strong> ฿<?php echo $total_price; ?></p>
    </div>

    <h3>สลิปการชำระเงิน:</h3>
    <img class="slip-image" src="<?php echo $slip_image; ?>" alt="Slip">

    <a href="index.php" class="btn">กลับไปที่หน้าแรก</a>
  </div>

</body>
</html>
