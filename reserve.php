<?php 
session_start();
include 'config.php';

if (!isset($_GET['hotel_name']) || empty($_GET['hotel_name'])) {
    die("❌ ไม่พบชื่อโรงแรม"); 
}

$hotel_name = $_GET['hotel_name'];

// ดึงข้อมูลห้องพักตามชื่อโรงแรม
$sql = "SELECT * FROM rooms WHERE hotel_name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $hotel_name);
$stmt->execute();
$result = $stmt->get_result();

// ตรวจสอบว่าพบข้อมูลห้องพักหรือไม่
if ($result->num_rows === 0) {
    die("❌ ไม่พบข้อมูลโรงแรมที่เลือก");
}

$sql_map = "SELECT map, hotel_id FROM hotels WHERE hotel_name = ?";
$stmt_map = $conn->prepare($sql_map);
$stmt_map->bind_param("s", $hotel_name);
$stmt_map->execute();
$result_map = $stmt_map->get_result();
$map_url = "#"; // กำหนดค่าเริ่มต้นเป็น #
$hotel_id = null; // กำหนดค่าเริ่มต้นเป็น null
if ($row_map = $result_map->fetch_assoc()) {
    $map_url = $row_map['map']; // เก็บ URL แผนที่ของโรงแรม
    $hotel_id = $row_map['hotel_id']; // เก็บ hotel_id
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Travel</title>
    <link rel="stylesheet" href="css/reserve.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #ecf0f1;
            margin: 0;
            padding: 0;
            color: #2c3e50;
            background-size: cover;
            background-position: center center;
            transition: background-image 0.5s ease-in-out;
        }
        nav {
            background-color: #2c3e50;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .mainLogo {
            font-size: 26px;
            font-weight: bold;
        }
        .menu {
            display: flex;
            align-items: center;
        }
        .menuLink {
            color: white;
            text-decoration: none;
            font-size: 18px;
            transition: color 0.3s ease-in-out;
            padding: 5px 15px;
            margin-right: 30px;
            border-radius: 5px;
            background-color: #34495e;
        }
        .menuLink:hover {
            color: #f39c12;
            background-color: #2c3e50;
        }
        .wrapper {
            width: 80%;
            margin: auto;
            padding: 30px 20px;
        }
        .room-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        .room-main {
            display: flex;
            gap: 20px;
        }
        .room-image-container {
            width: 400px;
            height: 570px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 5px solid #f39c12;
            border-radius: 10px;
            overflow: hidden;
            background-color: #fff;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }
        .room-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .room-gallery {
            position: absolute;
            bottom: 10px;
            left: 10px;
            right: 10px;
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 10px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
        }
        .room-gallery img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            cursor: pointer;
            transition: transform 0.3s ease-in-out;
        }
        .room-gallery img:hover {
            transform: scale(1.1);
        }
        .content {
            margin-top: auto;
        }
        .map {
            margin-top: 10px;
            text-align: center;
        }
        .map-button {
            display: inline-block;
            padding: 10px 15px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            color: white;
            background-color: rgb(82, 51, 4);
            border-radius: 5px;
            transition: background 0.3s ease-in-out, transform 0.2s ease-in-out;
        }
        .map-button:hover {
            background-color: rgb(201, 169, 11);
            transform: scale(1.05);
        }
    </style>
</head>
<body>
<nav>
    <div class="mainLogo">Trip Travel</div>
    <div class="menu">
        <a href="bookindex.php" class="menuLink">ย้อนกลับ</a>
    </div>
</nav>

<div class="wrapper">
    <section class="content">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="room-card">
                <div class="room-main">
                    <div class="room-image-container">
                        <?php 
                        if (!empty($row['room_img'])) {
                            echo "<img src='" . $row['room_img'] . "' alt='" . $row['hotel_name'] . "'>";
                        } else {
                            echo '<img src="http://localhost/uploads/default.jpg" alt="No Image" class="room-image">';
                        }
                        ?>
                    </div>
                    <div class="room-info">
                        <h2 class="roomTitle"><?php echo $row['hotel_name']; ?> - ห้อง <?php echo $row['room_number']; ?></h2>
                        <p class="roomDesc">ประเภทห้อง: <?php echo $row['room_type']; ?></p>
                        <p class="status-room">
                            สถานะห้อง:
                            <?php 
                            if ($row['status_room'] == 'yes') {
                                echo '<span class="status-available">ว่าง</span>';
                            } else {
                                echo '<span class="status-unavailable">ไม่ว่าง</span>';
                            }
                            ?>
                        </p>
                        <p class="priceFinal"><?php echo number_format($row['room_price'], 0); ?> บาท / คืน</p>
                        <div class="booking-options">
    <form action="payment.php" method="POST">
        <label>เลือกวันที่เข้าพัก:</label>
        <input type="date" name="checkin_date" required>
        <label>เลือกวันที่ออก:</label>
        <input type="date" name="checkout_date" required>
        <label>จำนวนห้อง:</label>
        <input type="number" name="room_quantity" min="1" value="1" required>

        <input type="hidden" name="hotel_id" value="<?php echo $hotel_id; ?>"> <!-- ส่ง hotel_id -->
        <input type="hidden" name="room_id" value="<?php echo $row['room_id']; ?>">
        <input type="hidden" name="room_price" value="<?php echo $row['room_price']; ?>">

        <!-- เพิ่มข้อมูล user_id -->
        <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">

        <!-- เพิ่มปุ่มจอง -->
        <button type="submit" class="btn-reserve">จองห้อง</button>
    </form>
</div>

                        <div class="map">
                            <?php if (!empty($map_url) && $map_url !== "#"): ?>
                                <a href="<?php echo htmlspecialchars($map_url); ?>" target="_blank" class="map-button">
                                    🗺️ ดูที่พักบนแผนที่
                                </a>
                            <?php else: ?>
                                <p style="color: red;">❌ ไม่มีข้อมูลแผนที่สำหรับโรงแรมนี้</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </section>
</div>
</body>
</html>
