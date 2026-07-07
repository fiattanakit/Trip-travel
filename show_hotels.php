<?php
include 'config.php'; // เชื่อมต่อฐานข้อมูล

$sql = "SELECT hotel_id, hotel_name, hotel_address, hotel_phone, hotel_email, hotel_province, hotel_price, hotel_image, date FROM hotels";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>รายการโรงแรม</h2>";
    echo "<table border='1'>
            <tr>
                <th>ชื่อโรงแรม</th>
                <th>ที่อยู่</th>
                <th>เบอร์โทร</th>
                <th>อีเมล</th>
                <th>จังหวัด</th>
                <th>ราคาต่อคืน</th>
                <th>รูปภาพ</th>
                <th>วันที่เพิ่ม</th>
            </tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['hotel_name']) . "</td>
                <td>" . htmlspecialchars($row['hotel_address']) . "</td>
                <td>" . htmlspecialchars($row['hotel_phone']) . "</td>
                <td>" . htmlspecialchars($row['hotel_email']) . "</td>
                <td>" . htmlspecialchars($row['hotel_provincel']) . "</td>
                <td>" . htmlspecialchars($row['hotel_price']) . " บาท</td>
                <td><img src='data:image/jpeg;base64," . base64_encode($row['hotel_image']) . "' width='100' height='100'></td>
                <td>" . htmlspecialchars($row['date']) . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "ไม่มีข้อมูลโรงแรม";
}

$conn->close();
?>
