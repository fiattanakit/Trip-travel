<?php
session_start();
include 'config.php';

// ตรวจสอบข้อมูลจาก POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // รับค่า user_id จาก session (ถ้าอยู่ใน session) และ hotel_id จาก POST
  $user_id = $_SESSION['user_id']; // ดึง user_id จาก session
  $hotel_id = $_POST['hotel_id'] ?? null; // ดึง hotel_id จาก POST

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
    // ค่าของไฟล์
    $upload_dir = 'uploads/slips/';  // เปลี่ยนที่เก็บไฟล์
    $file_name = $_FILES['slip']['name'];
    $file_tmp = $_FILES['slip']['tmp_name'];
    $file_path = $upload_dir . basename($file_name);

    // ย้ายไฟล์ไปที่ปลายทาง
    if (!move_uploaded_file($file_tmp, $file_path)) {
        die("File upload failed.");
    }

    // เก็บที่อยู่ของไฟล์ในฐานข้อมูล
    $slip_image = $file_path;
  }

  // สร้าง uid_booking
  $uid_booking = 'booking_' . rand(1000000000, 9999999999); // Random 10-digit number with 'booking_' prefix

  // แทรกข้อมูลลงในฐานข้อมูล
//   $stmt = $conn->prepare("INSERT INTO bookings (user_id, hotel_id, room_id, checkin_date, checkout_date, room_quantity, total_price, booking_id, uid_booking, slip_image) 
//                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
//   $stmt->bind_param("iiissiiiss", $user_id, $hotel_id, $room_id, $checkin_date, $checkout_date, $room_quantity, $total_price, $booking_id, $uid_booking, $slip_image);

//   if ($stmt->execute()) {
//       // echo "Booking confirmed successfully!";
//   } else {
//       echo "Error: " . $stmt->error;
//   }

  // ปิดการเชื่อมต่อฐานข้อมูล
//   $stmt->close();
//   $conn->close();
// } else {
//   echo "Invalid request method.";
// }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ชำระเงินผ่าน QR Code</title>
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Prompt', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(to bottom right, rgba(223, 233, 243, 0.7), rgba(255, 255, 255, 0.8)),
                  url('https://watermark.lovepik.com/photo/40246/1166.jpg_wh1200.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background-color: rgb(185, 231, 237);
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      text-align: center;
      max-width: 450px;
      width: 100%;
    }

    h2 {
      color: #000103;
      margin-bottom: 25px;
      font-size: 26px;
      font-weight: 600;
    }

    .qr-code {
      margin: 20px auto;
      width: 220px;
      height: 220px;
      border-radius: 12px;
      padding: 10px;
      background: #ffffff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border: 3px dashed #ffffff;
    }

    .price {
      margin-top: 20px;
      font-size: 20px;
      font-weight: bold;
      color: #1F3A93;
    }

    label {
      display: block;
      text-align: left;
      font-size: 16px;
      margin-top: 20px;
      color: #303;
      font-weight: 600;
    }

    input[type="file"] {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      border: 1.5px solid #030202;
      background: #f7f7f7;
      font-size: 15px;
    }

    button {
      background-color: #013bfb;
      color: white;
      font-size: 18px;
      font-weight: bold;
      border: none;
      padding: 14px;
      width: 100%;
      border-radius: 30px;
      cursor: pointer;
      margin-top: 30px;
    }

    button:hover {
      background-color: #154280;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>ชำระเงินผ่าน QR Code</h2>
    <img class="qr-code" src="images/QRcode.jpg" alt="QR Code">
    <div class="price">ยอดเงินที่ต้องชำระ: ฿<?php echo number_format($total_price, 0); ?></div>
    <!-- <form action="slip.php" method="POST" enctype="multipart/form-data">
      <label for="slip">แนบสลิปโอนเงิน:</label>
      <input type="file" id="slip" name="slip" accept="image/*" required>
      <input type="hidden" name="hotel_id" value="<?php echo $hotel_id; ?>">
      <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
      <input type="hidden" name="checkin_date" value="<?php echo $checkin_date; ?>">
      <input type="hidden" name="checkout_date" value="<?php echo $checkout_date; ?>">
      <input type="hidden" name="room_quantity" value="<?php echo $room_quantity; ?>">
      <input type="hidden" name="room_price" value="<?php echo $room_price; ?>">
      <button type="submit">ยืนยันการชำระเงิน</button>
    </form> -->

    <form action="slip.php" method="POST" enctype="multipart/form-data">
        <label for="slip">แนบสลิปโอนเงิน:</label>
        <input type="file" id="slip" name="slip" accept="image/*" required>
        
        <!-- ส่งข้อมูลที่จำเป็นทั้งหมดไปยัง slip.php -->
        <input type="hidden" name="hotel_id" value="<?php echo $hotel_id; ?>"> <!-- hotel_id -->
        <input type="hidden" name="room_id" value="<?php echo $room_id; ?>"> <!-- room_id -->
        <input type="hidden" name="checkin_date" value="<?php echo $checkin_date; ?>"> <!-- checkin_date -->
        <input type="hidden" name="checkout_date" value="<?php echo $checkout_date; ?>"> <!-- checkout_date -->
        <input type="hidden" name="room_quantity" value="<?php echo $room_quantity; ?>"> <!-- room_quantity -->
        <input type="hidden" name="room_price" value="<?php echo $room_price; ?>"> <!-- room_price -->
        <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>"> <!-- booking_id -->
        
        <button type="submit">ยืนยันการชำระเงิน</button>
        </form>


  </div>
</body>
</html>
