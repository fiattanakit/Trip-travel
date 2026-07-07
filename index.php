<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Trip Travel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- font awesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <!-- styles -->
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/utility.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <style>
    select {
        color: black; /* ทำให้ข้อความเป็นสีดำ */
        background-color: white; /* กำหนดพื้นหลังเป็นสีขาว */
    }

    option {
        color: black; /* ทำให้ข้อความในแต่ละตัวเลือกเป็นสีดำ */
        background-color: white; /* กำหนดพื้นหลังของตัวเลือกให้เป็นสีขาว */
    }
</style>
</head>
<body>

    <!-- Navbar -->
    <?php
        include 'navbar.php';
         // ต้องเรียกก่อนใช้งาน session

// ถ้าไม่มี user_id ให้เปลี่ยนเส้นทางไปยังหน้า login
     if (!isset($_SESSION['user_id'])) {
        header("Location: login.html");
    exit();
}

// เก็บค่า user_id
$user_id = $_SESSION['user_id'];


// เก็บค่า user_id
$user_id = $_SESSION['user_id'];
        ?>

    <!-- Header -->
    <header class="flex">
        <div class="container">
            <div class="header-title">
                <h1>Find accommodation</h1>
                <p>ค้นหาที่พักราคาถูกได้ง่ายๆ</p>
            </div>
            <div class="header-form">
                <h2>Choose your Travel location:</h2>
                <form class="flex" action="bookindex.php" method="POST">
                <input class="form-control" type="text" id="location" name="province" placeholder="กรองจังหวัด">
                    <input type="date" class="form-control">
                    <input type="date" class="form-control">
                    <input type="number" class="form-control" placeholder="ราคา">
                    <input type="submit" class="btn" id="search-btn" value="ค้นหา">
                </form>
            </div>
            <div class="hotel-list" id="hotel-list">
    </div>
        </div>
    </header>

    <!-- Featured Section -->
    <section id="featured" class="py-4">
        <div class="container">
            <div class="title-wrap">
                <span class="sm-title">สถานที่แนะนำ</span>
                <h2 class="lg-title">แนะนำโรงแรม</h2>
            </div>

            <link rel="stylesheet" href="css/indeximg.css">
                <div class="featured-row">
                <div class="featured-item my-2 shadow">
                <a href="reserve.php?hotel_name=โรงแรมอครา กรุงเทพ"> <rreserve.php?hotel_name=โรงแรมอครา+กรุงเทพ&user_id=28>
                    <img src="images/in1.jpg" alt="โรงแรมอครา กรุงเทพ">
                    <div class="featured-item-content">
                        <span><i class="fas fa-map-marker-alt"></i> โรงแรมอครา กรุงเทพ</span>
                        <p class="text">372 ถ. ศรีอยุธยา แขวงถนนพญาไท เขตราชเทวี กรุงเทพมหานคร 10400⭐⭐⭐⭐⭐⭐</p>
                    </div>
                </a>
                </div>


                    <div class = "featured-item my-2 shadow">
                    <a href="reserve.php?hotel_name=แมริออทรีสอร์ทแอนด์สปา,เมอร์ลินบีช"> <reserve.php?hotel_name=แมริออท+รีสอร์ทแอนด์สปา+เมอร์ลินบีช&user_id=28>
                        <img src = "images/in2.jpg" alt = "แมริออทรีสอร์ทแอนด์สปา,เมอร์ลินบีช">
                        <div class = "featured-item-content">
                            <span>
                                <i class = "fas fa-map-marker-alt"></i>
                                แมริออทรีสอร์ทแอนด์สปา,เมอร์ลินบีช
                            </span>
                            <div>
                                <p class = "text">99 Muen-Ngoen Road, ตำบลป่าตอง Phuket, ภูเก็ต 83150⭐⭐⭐⭐⭐⭐ </p>
                            </div>
                        </div>
                    </a>
                    </div>

                    <div class = "featured-item my-2 shadow">
                    <a href="reserve.php?hotel_name=เมอเวนพิครีสอร์ท เขาใหญ่"> <reserve.php?hotel_name=เมอเวนพิค+รีสอร์ท+เขาใหญ่&user_id=28>
                        <img src = "images/in3.jpg" alt = "เมอเวนพิครีสอร์ท เขาใหญ่">
                        <div class = "featured-item-content">
                            <span>
                                <i class = "fas fa-map-marker-alt"></i>
                                เมอเวนพิครีสอร์ท เขาใหญ่
                            </span>
                            <div>
                                <p class = "text">334 ม.6 ต.วังไทร, อ.ปากช่อง,นครราชสีมา,30130⭐⭐⭐⭐⭐⭐</p>
                            </div>
                        </div>
                    </a>
                    </div>

                    <div class = "featured-item my-2 shadow">
                    <a href="reserve.php?hotel_name=โรงแรมระยองแมริออทรีสอร์ทแอนด์สปา"> <reserve.php?hotel_name=โรงแรมระยอง+แมริออท+รีสอร์ท+แอนด์+สปา&user_id=28>
                        <img src = "images/in4.jpg" alt = "โรงแรมระยองแมริออทรีสอร์ทแอนด์สปา">
                        <div class = "featured-item-content">
                            <span>
                                <i class = "fas fa-map-marker-alt"></i>
                                โรงแรมระยองแมริออทรีสอร์ทแอนด์สปา
                            </span>
                            <div>
                                <p class = "text">99 5 ถนน แพแกงกร่ำ ตำบล ชากพง อำเภอแกลง ระยอง 21190⭐⭐⭐⭐⭐⭐</p>
                            </div>
                        </div>
                    </a>
                    </div>

                    <div class = "featured-item my-2 shadow">
                    <a href="reserve.php?hotel_name=อคิราแมเนอร์เชียงใหม่"> <reserve.php?hotel_name=อคีรา+แมเนอร์+เชียงใหม่&user_id=28>
                        <img src = "images/in5.jpg" alt = "อคิราแมเนอร์เชียงใหม่">
                        <div class = "featured-item-content">
                            <span>
                                <i class = "fas fa-map-marker-alt"></i>
                                อคิราแมเนอร์เชียงใหม่
                            </span>
                            <div>
                                <p class = "text">22/2 ถนน นิมมานเหมินท์ ซอย 9 ตำบลสุเทพ อำเภอเมืองเชียงใหม่ เชียงใหม่ 50200⭐⭐⭐⭐⭐⭐</p>
                            </div>
                        </div>
                    </a>
                    </div>

                    <div class = "featured-item my-2 shadow">
                    <a href="reserve.php?hotel_name=โรงแรมเวลาดี นครพนม"> <reserve.php?hotel_name=โรงแรมเวลาดี+นครพนม&user_id=28>
                        <img src = "images/in6.5.jpg" alt = "โรงแรมเวลาดี นครพนม">
                        <div class = "featured-item-content">
                            <span>
                                <i class = "fas fa-map-marker-alt"></i>
                                โรงแรมเวลาดี นครพนม
                            </span>
                            <div>
                                <p class = "text">19 นครพนม ถนนธาตุพนม, ตำบลในเมือง อำเภอ เมืองนครพนม จังหวัดนครพนม 48000,⭐⭐⭐⭐⭐⭐</p>
                            </div>
                        </div>
                    </a>
                    </div>
                    
                </div>
            </div>
        </section>

    <!-- JavaScript -->
    <script src="js/script.js"></script>
    <script>
    var userId = <?php echo json_encode($_SESSION['user_id']); ?>;

    document.getElementById("search-btn").addEventListener("click", function () {
        if (!userId) {
            alert("กรุณาเข้าสู่ระบบก่อนทำการค้นหา");
            window.location.href = "login.html";
            return;
        }

        let province = document.getElementById("location").value.trim();
        if (province === "") {
            alert("กรุณาป้อนจังหวัดที่ต้องการค้นหา");
            return;
        }

        fetch("booking.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `province=${encodeURIComponent(province)}&user_id=${encodeURIComponent(userId)}`,
        })
        .then(response => response.json())
        .then(data => {
            let hotelList = document.getElementById("hotel-list");
            hotelList.innerHTML = "";

            if (data.length === 0) {
                hotelList.innerHTML = "<p>ไม่พบโรงแรมในจังหวัดนี้</p>";
                return;
            }

            data.forEach(hotel => {
                let hotelItem = `
                    <div class="hotel-card">
                        <img src="data:image/jpeg;base64,${hotel.hotel_image}" alt="${hotel.hotel_name}">
                        <h3>${hotel.hotel_name}</h3>
                        <p>📍 ${hotel.hotel_address}</p>
                        <p>📞 ${hotel.hotel_phone}</p>
                    </div>
                `;
                hotelList.innerHTML += hotelItem;
            });
        })
        .catch(error => console.error("Error:", error));
    });
</script>
<script>
    var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
</script>


</body>
</html>