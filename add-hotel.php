<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>TripTravel</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="font/fonts.css">
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/addhotel.css">
</head>
<body>

<?php
        include 'navbar.php';
?>

    <!-- header -->
    <header class="flex">
        <div class="header-title">
            <h1>Add Hotel</h1>
            <p>เพิ่มโรงแรมที่คุณต้องการ</p>
        </div>

        <div class="container">
            <div class="header-title">
                <div class="header-form">
                    <h4>Please fill in the hotel information you want to add!!</h4>
                    <form id="hotelForm" action="configadd_hotel.php" method="post" enctype="multipart/form-data">
    <label>ชื่อโรงแรม:</label>
    <input type="text" id="hotel_name" name="hotel_name" required><br>

    <label>ที่อยู่:</label>
    <textarea id="hotel_address" name="hotel_address" required></textarea><br>

    <label>เบอร์โทร:</label>
    <input type="text" id="hotel_phone" name="hotel_phone" required><br>

    <label>อีเมล:</label>
    <input type="email" id="hotel_email" name="hotel_email" required><br>

    <label>จังหวัด:</label>
    <input type="text" id="hotel_province" name="hotel_province" required><br>


    <label for="price">ราคาต่อคืน:</label>
    <input type="number" id="hotel_price" name="hotel_price" min="0" placeholder="ใส่ราคาของคุณ" required><br>

    <label>Map Link:</label>
    <input type="text" id="map" name="map" required><br>

    <label>อัปโหลดไฟล์:</label>
    <input type="file" id="hotel_image" name="hotel_image" accept=".jpg,.jpeg,.png,.gif" onchange="previewFile();"><br>

    <img id="previewImage" style="max-width: 100%; margin-top: 10px; display: none;" alt="ตัวอย่างรูป">
    <p id="fileName" style="display:none; margin-top: 10px;"></p>

    <button type="submit">บันทึกข้อมูล </button> 
</form>

                </div>
            </div>
        </div>
    </header>

    <script>
        function previewFile() {
            const file = document.getElementById("hotel_image").files[0];
            const previewImage = document.getElementById("previewImage");
            const fileName = document.getElementById("fileName");

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewImage.style.display = "block";
                };
                reader.readAsDataURL(file);
                fileName.textContent = "ไฟล์ที่เลือก: " + file.name;
                fileName.style.display = "block";
            }
        }
    </script>

</body>
</html>
