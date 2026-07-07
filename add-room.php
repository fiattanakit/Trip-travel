<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>TripTravel</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="font/fonts.css">
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/utility.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/React.css">
</head>

<body>
    <?php
    include 'navbar.php';
    ?>

    <!-- header -->
    <header class="flex">
        <div class="header-title">
            <h1>Add Room</h1>
            <p>เพิ่มโรงแรมที่คุณต้องการ</p>
        </div>

        <link rel="stylesheet" href="css/addhotel.css">
        <div class="container">
            <div class="header-title">
                <div class="header-form">
                    <h4>Please fill in the hotel information you want to add!!</h4>
                    <form id="roomForm" action="configadd_room.php" method="post" enctype="multipart/form-data">
                        <label>ชื่อโรงแรม:</label>
                        <input type="text" id="hotel_name" name="hotel_name" required><br>

                        <label>เลขห้อง:</label>
                        <input type="text" id="room_number" name="room_number" required><br>

                        <label>ประเภท:</label>
                        <input type="text" id="room_type" name="room_type" required><br>

                        <label for="price">ราคาต่อคืน:</label>
                        <input type="number" id="room_price" name="room_price" min="0" placeholder="ใส่ราคาของคุณ" required><br>

                     
                        <input type="file" name="room_img[]" multiple>
                        

                        <img id="previewImage" style="max-width: 100%; margin-top: 10px; display: none;" alt="ตัวอย่างรูป">
                        <p id="fileName" style="display:none; margin-top: 10px;"></p>

                        <button type="submit">บันทึกข้อมูล</button>
                    </form>


                </div>
            </div>
    </header>
    <!-- header -->
    <footer class="py-4">
        <div class="container footer-row">
            <div class="footer-item">
                <a href="index.html" class="site-brand">

                </a>
                <p class="text"></p>
            </div>


        </div>
    </footer>
    <!-- js -->
    <script src="js/script.js"></script>
    <script>

    </script>
</body>

</html>