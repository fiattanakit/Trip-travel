<?php

include 'navbar1.php';
$province = isset($_POST['province']) ? trim($_POST['province']) : '';
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ค้นหาโรงแรม</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        /* === รีเซ็ตค่าเริ่มต้น === */
        body {
            background-image: url('images/backgound.jpg');
            /* กำหนดเส้นทางของรูปภาพ */
            background-size: cover;
            /* ทำให้รูปภาพเต็มหน้าจอ */
            background-position: center center;
            /* จัดตำแหน่งของรูปภาพให้อยู่ตรงกลาง */
            background-attachment: fixed;
            /* ให้พื้นหลังคงที่ขณะเลื่อนหน้า */
            color: rgb(0, 0, 0);
            /* เปลี่ยนสีข้อความเป็นสีขาวเพื่อให้เห็นได้ชัด */
            margin: 0;
            /* เอากรอบขอบของ body ออก */
            font-family: Arial, sans-serif;
            /* ตั้งฟอนต์ให้สวยงาม */
            margin-top: 7%;
        }

        /* === กล่องค้นหา === */
        .search-container {
            background: rgba(255, 255, 255, 0.9);
            /* ใช้พื้นหลังขาวโปร่งแสง */
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            /* ทำให้รองรับการจัดเรียงใหม่เมื่อหน้าจอเล็กลง */
        }

        /* === ช่องค้นหาที่ตั้ง === */
        #location {
            flex: 1;
            /* ให้ขยายตามพื้นที่ที่เหลือ */
            max-width: 300px;
            /* กำหนดขนาดสูงสุด */
            padding: 12px 15px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 8px;
            transition: border-color 0.3s;
        }

        #location:focus {
            border-color: #4CAF50;
            outline: none;
        }

        /* === ช่องผู้เข้าพัก === */
        #guests {
            flex: 0 1 150px;
            /* กำหนดให้ไม่เกิน 150px และขยายได้เมื่อมีพื้นที่ */
            padding: 12px 15px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 8px;
            transition: border-color 0.3s;
        }

        #guests:focus {
            border-color: #4CAF50;
            outline: none;
        }

        /* === ปุ่มค้นหา === */
        .search-container button {
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            padding: 12px 20px;
            font-size: 18px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .search-container button:hover {
            background: #348938;
            transform: scale(1.05);
        }

        /* === คอนเทนเนอร์หลัก === */
        .container {
            background-color: burlywood;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8);
            /* สีพื้นหลังโปร่งแสง */
            border-radius: 10px;
            /* ให้มุมมน */
        }

        /* === ส่วนห่อ Date & Time === */
        .datetime-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: space-between;
            width: 100%;
        }

        /* === กล่อง Check in / Check out === */
        .datetime-group {
            flex: 1;
            min-width: 280px;
            background: rgba(245, 245, 245, 0.9);
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* === ป้ายกำกับ === */
        .label {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        /* === กลุ่มอินพุตวันที่และเวลา === */
        .inputs {
            display: flex;
            gap: 10px;
        }

        .inputs input {
            flex: 1;
            padding: 10px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 6px;
            transition: border-color 0.3s;
        }

        .inputs input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        /* === รายการโรงแรม === */
        .hotel-list {
            background-color: #ffffff;
            /* พื้นหลังสีขาว */
            color: #333;
            /* สีตัวอักษรเข้มขึ้น */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .hotel-card {
            display: flex;
            align-items: center;
            background-color: #f8f8f8;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            justify-content: space-between;
            /* ทำให้ปุ่มอยู่ทางขวา */
        }

        .hotel-card img {
            width: 150px;
            height: 150px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 15px;
        }


        .hotel-details {
            flex: 1;
            /* ให้ตัวหนังสือขยายเต็มที่ */
            display: flex;
            flex-direction: column;
        }

        .hotel-details h3 {
            font-size: 1.5em;
            color: #222;
            margin-bottom: 5px;
        }

        .hotel-details p {
            font-size: 1.1em;
            color: #444;
            margin: 3px 0;
        }

        .book-button {
            background-color: #ff6600;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background 0.3s ease;
        }

        .book-button:hover {
            background-color: #e65c00;
        }

        /* === การ์ดแสดงผลหอพัก === */
        .dorm-card {
            display: flex;
            flex-direction: column;
            /* ให้การ์ดเป็นแนวตั้ง */
            align-items: center;
            background-color: #fff;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        /* เอฟเฟกต์ hover ให้การ์ด */
        .dorm-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }

        .dorm-card img {
            width: 200px;
            /* ขยายขนาดรูปภาพ */
            height: 200px;
            /* ขยายขนาดความสูงรูป */
            border-radius: 12px;
            object-fit: cover;
            margin-bottom: 15px;
            /* เพิ่มช่องว่างด้านล่างรูป */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* === รายละเอียดหอพัก === */
        .dorm-details {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            /* จัดให้ข้อความอยู่ตรงกลาง */
            text-align: center;
            /* จัดให้ข้อความเป็นกลาง */
        }

        .dorm-details h3 {
            font-size: 1.8em;
            /* เพิ่มขนาดตัวอักษร */
            color: #333;
            margin-bottom: 12px;
            font-weight: bold;
            /* เพิ่มความหนาของตัวอักษร */
        }

        .dorm-details p {
            font-size: 1.1em;
            color: #555;
            margin: 6px 0;
            line-height: 1.5;
        }

        /* === หมายเลขโทรศัพท์ === */
        .dorm-phone {
            font-size: 1.1em;
            color: #e60000;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 15px;
        }

        /* ไอคอนโทรศัพท์ */
        .dorm-phone::before {
            content: "📞";
            font-size: 1.5em;
        }

        /* === เพิ่มการจัดระเบียบโดยรวม */
        .dorm-card:hover .dorm-details h3 {
            color: #ff5722;
            /* เปลี่ยนสีของชื่อหอเมื่อ hover */
        }
        .hotel-list .reserve{
            color: #4CAF50;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="search-container">
            <form method="POST" action="bookindex.php">
                <input type="text" name="province" placeholder="🔍 ค้นหาจังหวัด..." value="<?php echo htmlspecialchars($province); ?>">
                <button type="submit">🔍 ค้นหาโรงแรม</button>
            </form>

            <select id="guests">
                <option value="1">ผู้เข้าพัก 1 คน</option>
                <option value="2" selected>ผู้เข้าพัก 2 คน</option>
                <option value="3">ผู้เข้าพัก 3 คน</option>
                <option value="4">ผู้เข้าพัก 4 คน</option>
                <option value="5">ผู้เข้าพัก 5 คน</option>
                <option value="6">ผู้เข้าพัก 6 คน</option>
                <option value="7">ผู้เข้าพัก 7 คน</option>
                <option value="8">ผู้เข้าพัก 8 คน</option>
                <option value="9">ผู้เข้าพัก 9 คน</option>
                <option value="10">ผู้เข้าพัก 10 คน</option>
            </select>

            <div class="datetime-wrapper">
                <div class="datetime-group">
                    <div class="label">📅 Check in</div>
                    <div class="inputs">
                        <input type="date" id="checkin-date" name="checkin_date" title="วันที่เข้าพัก">
                        <input type="time" id="checkin-time" name="checkin_time" title="เวลาเข้าพัก">
                    </div>
                </div>
                <div class="datetime-group">
                    <div class="label">🏨 Check out</div>
                    <div class="inputs">
                        <input type="date" id="checkout-date" name="checkout_date" title="วันที่ออก">
                        <input type="time" id="checkout-time" name="checkout_time" title="เวลาออก">
                    </div>
                </div>
            </div>
        </div>

        <div class="hotel-list" id="hotel-list">
            <?php
            if (!empty($province)) {
                include 'config.php'; // เชื่อมต่อฐานข้อมูล
                $sql = "SELECT * FROM hotels WHERE hotel_province LIKE ?";
                $stmt = $conn->prepare($sql);
                $search = "%$province%";
                $stmt->bind_param("s", $search);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="hotel-card">';
                        echo '<img src="' . $row['hotel_image'] . '" alt="' . $row['hotel_name'] . '">';
                        echo '<h3>' . $row['hotel_name'] . '</h3>';
                        echo '<p>📍 ' . $row['hotel_address'] . '</p>';
                        echo '<p>📞 ' . $row['hotel_phone'] . '</p>';
                        
                        // ตรวจสอบ session ของผู้ใช้
                        if (isset($_SESSION['user_id'])) {
                            $user_id = $_SESSION['user_id'];
                            // ส่งค่าผ่าน URL สำหรับการจอง
                            echo '<form action="reserve.php" method="get">';
                            echo '<input type="hidden" name="hotel_name" value="' . $row['hotel_name']. '">';
                            echo '<input type="hidden" name="user_id" value="' . $user_id  . '">';
                            // echo '<input type="hidden" name="checkin_date" value="' . $_POST['checkin_date'] . '">';
                            // echo '<input type="hidden" name="checkin_time" value="' . $_POST['checkin_time']. '">';
                            // echo '<input type="hidden" name="checkout_date" value="' . $_POST['checkout_date'] . '">';
                            // echo '<input type="hidden" name="checkout_time" value="' . $_POST['checkout_time'] . '">';
                            echo '<button type="submit">จองเลย</button>';
                            echo '</form>';
                        } else {
                            // ถ้ายังไม่ได้ล็อกอิน ไม่ต้องแสดงฟอร์มนี้
                            echo 'กรุณาล็อกอินเพื่อทำการจอง';
                        }
                        
                        echo '</div>';
                    }
                } else {
                    echo '<p>ไม่พบโรงแรมในจังหวัดนี้</p>';
                }
                $conn->close();
            }
            ?>
        </div>
    </div>
</body>

</html>