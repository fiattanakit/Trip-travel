<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$total_amount = isset($_GET['total']) ? $_GET['total'] : 0;
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>อัปโหลดสลิป</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .container {
            text-align: center;
            padding: 20px;
        }
        .qr-code {
            width: 250px;
            border: 2px solid #ddd;
            padding: 10px;
            background: white;
        }
        .download-btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            display: inline-block;
            text-decoration: none;
        }
        .download-btn:hover {
            background: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>กรุณาชำระเงินและอัปโหลดหลักฐาน</h2>
    <p>ยอดเงินที่ต้องชำระ: <strong>฿<?= number_format($total_amount, 2) ?></strong></p>

    <!-- แสดง QR Code -->
    <img src="qr/qr.jpg" id="qrcode" class="qr-code" alt="QR Code">
    <br>

    <!-- ปุ่มดาวน์โหลด QR Code -->
     <h2>กรุงไทย</h2>
    <h2 id="myInput">6604638529</h2>
    <p>ชื่อบัญชี: นายประสิทธิ์ แสนดวง</p>
    <a href="qr/qr.jpg" download="qrcode.jpg" class="download-btn">ดาวน์โหลด QR Code</a>
    <button onclick="copyText()" class="download-btn">คัดลอกเลขบัญชี</button>

    <form id="paymentForm" action="process_order.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="username" value="<?= $_SESSION['username'] ?>">
        <input type="hidden" name="address" value="<?= $_SESSION['address'] ?>">
        <input type="hidden" name="total_amount" value="<?= $total_amount ?>">

        <p>อัปโหลดสลิปการโอนเงิน:</p> 
        <input type="file" name="payment_slip" id="payment_slip" required>
        <button type="submit">ยืนยันการชำระเงิน</button>
    </form>
</div>

<script>
    document.getElementById("paymentForm").addEventListener("submit", function (e) {
        e.preventDefault();
        Swal.fire({
            title: "ยืนยันการชำระเงิน?",
            text: "โปรดตรวจสอบว่าคุณได้แนบสลิปถูกต้องแล้ว",
            icon: "info",
            showCancelButton: true,
            confirmButtonText: "ยืนยัน",
            cancelButtonText: "ยกเลิก"
        }).then((result) => {
            if (result.isConfirmed) {
                e.target.submit();
            }
        });
    });
</script>
<script>
    function copyText() {
      // หาจาก id ของ h2
      var copyText = document.getElementById("myInput");

      // สร้าง input ชั่วคราวเพื่อคัดลอกข้อความ
      var textArea = document.createElement("textarea");
      textArea.value = copyText.textContent;  // ใช้ textContent หรือ innerText
      document.body.appendChild(textArea);
      textArea.select();
      document.execCommand("copy");
      document.body.removeChild(textArea);

      // แจ้งเตือนผู้ใช้
      alert("เลขขัญชีถูกคัดลอกแล้ว");
    }
  </script>

</body>
</html>
