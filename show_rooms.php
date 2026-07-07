<?php
include 'config.php'; // เชื่อมต่อฐานข้อมูล

$sql = "SELECT room_id, room_number, room_type, room_price, room_img, room_datetime FROM rooms";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>รายการห้องพัก</h2>";
    echo "<table border='1'>
            <tr>
                <th>เลขห้อง</th>
                <th>ประเภท</th>
                <th>ราคาต่อคืน</th>
                <th>รูปภาพ</th>
                <th>วันที่เพิ่ม</th>
            </tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['room_number']) . "</td>
                <td>" . htmlspecialchars($row['room_type']) . "</td>
                <td>" . htmlspecialchars($row['room_price']) . " บาท</td>
                <td><img src='data:image/jpeg;base64," . base64_encode($row['room_img']) . "' width='100' height='100'></td>
                <td>" . htmlspecialchars($row['room_datetime']) . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "ไม่มีข้อมูลห้องพัก";
}

$conn->close();
?>
