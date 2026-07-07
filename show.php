<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ค้นหาโรงแรม</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #74ebd5, #acb6e5);
      margin: 0;
      padding: 0;
      color: #333;
      font-size: 18px;
    }
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }
    .search-container {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      text-align: center;
    }
    .search-container input,
    .search-container select,
    .search-container button {
      margin: 10px;
      padding: 10px;
      font-size: 18px;
      border: 1px solid #ddd;
      border-radius: 4px;
    }
    .search-container {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px; /* ปรับระยะห่างขององค์ประกอบ */
}

#guests {
  width: 300px;
  
}

#search-btn {
  margin-left: 10px; /* ขยับปุ่มไปทางขวาให้ชิดกับช่องผู้เข้าพัก */
}

    
    /* กำหนดความกว้างให้ช่องค้นหาสถานที่ให้ยาวขึ้น */
    #location {  
    width: 82%;
    float: left;
    }
    #guests {
    width: 300px;
    float: left;
    }
    .search-container button {
      background-color: #4CAF50;
      color: white;
      border: none;
      cursor: pointer;
    }
    .search-container button:hover {
      background-color: #45a049;
    }
    /* Container สำหรับ Check in และ Check out ให้อยู่ซ้ายและขวา */
    .datetime-wrapper {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }
    .datetime-group {
      display: flex;
      flex-direction: column;
      align-items: center;
      min-width: 250px;
    }
    .datetime-group .label {
      font-weight: bold;
      font-size: 20px;
      margin-bottom: 10px;
    }
    .datetime-group .inputs {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      justify-content: center;
    }
    .datetime-group input {
      width: 200px;
    }
    /* จัดเรียงโรงแรมในแนวตั้ง */
    .hotel-list {
      display: flex;
      flex-direction: column;
      gap: 20px;
      padding: 20px;
      background: rgba(255, 255, 255, 0.8);
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .hotel-card {
      background: #fff;
      width: 100%;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s;
      display: flex;
      overflow: hidden;
    }
    .hotel-card:hover {
      transform: translateY(-5px);
    }
    .hotel-card img {
      width: 300px;
      height: 200px;
      object-fit: cover;
    }
    .hotel-card .info {
      padding: 15px;
      flex: 1;
    }
    .hotel-card .info h3 {
      margin: 0 0 10px 0;
      font-size: 24px;
      color: #333;
    }
    .hotel-card .info p {
      margin: 0;
      font-size: 20px;
      color: #666;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="search-container">
      <input type="text" id="location" placeholder="ค้นหาจังหวัด...">
      
      <div class="datetime-wrapper">
        <div class="datetime-group">
          <div class="label">Check in</div>
          <div class="inputs">
            <input type="date" id="checkin-date" title="วันที่เข้าพัก">
            <input type="time" id="checkin-time" title="เวลาเข้าพัก">
          </div>
        </div>
        <div class="datetime-group">
          <div class="label">Check out</div>
          <div class="inputs">
            <input type="date" id="checkout-date" title="วันที่ออก">
            <input type="time" id="checkout-time" title="เวลาออก">
          </div>
        </div>
      </div>
      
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
      <button id="search-btn">ค้นหา</button>
    </div>
  
    <div class="hotel-list" id="hotel-list">
      <!-- รายการโรงแรมจะแสดงที่นี่ -->
    </div>
  </div>

  <script>
    document.getElementById('search-btn').addEventListener('click', function() {
      const hotelList = document.getElementById('hotel-list');
      hotelList.innerHTML = '';

      const hotels = [
        { 
          name: 'โรงแรมหรู กรุงเทพ', 
          image: 'https://source.unsplash.com/featured/?hotel,city,thailand', 
          price: '3,500 บาท / คืน' 
        },
        { 
          name: 'รีสอร์ท ริมทะเล', 
          image: 'https://source.unsplash.com/featured/?resort,beach', 
          price: '2,800 บาท / คืน' 
        },
        { 
          name: 'โฮสเทล ประหยัด', 
          image: 'https://source.unsplash.com/featured/?hostel', 
          price: '900 บาท / คืน' 
        },
        { 
          name: 'โรงแรมสะดวกสบาย เชียงใหม่', 
          image: 'https://source.unsplash.com/featured/?hotel,chiangmai', 
          price: '1,200 บาท / คืน' 
        },
        { 
          name: 'รีสอร์ท วิวภูเขา', 
          image: 'https://source.unsplash.com/featured/?resort,mountain', 
          price: '2,000 บาท / คืน' 
        },
        { 
          name: 'โรงแรมกลางคืน กรุงเทพ', 
          image: 'https://source.unsplash.com/featured/?hotel,night', 
          price: '1,800 บาท / คืน' 
        },
        { 
          name: 'โรงแรมใกล้สนามบิน', 
          image: 'https://source.unsplash.com/featured/?hotel,airport', 
          price: '2,200 บาท / คืน' 
        },
        { 
          name: 'โฮสเทล นักท่องเที่ยว', 
          image: 'https://source.unsplash.com/featured/?hostel,travel', 
          price: '800 บาท / คืน' 
        },
        { 
          name: 'รีสอร์ท หาดทราย', 
          image: 'https://source.unsplash.com/featured/?resort,sand', 
          price: '2,500 บาท / คืน' 
        },
        { 
          name: 'โรงแรมสำหรับครอบครัว', 
          image: 'https://source.unsplash.com/featured/?hotel,family', 
          price: '1,500 บาท / คืน' 
        }
      ];

      hotels.forEach(hotel => {
        const hotelCard = document.createElement('div');
        hotelCard.classList.add('hotel-card');
        hotelCard.innerHTML = `
          <img src="${hotel.image}" alt="${hotel.name}">
          <div class="info">
            <h3>${hotel.name}</h3>
            <p>ราคา: ${hotel.price}</p>
          </div>
        `;
        hotelList.appendChild(hotelCard);
      });
    });
  </script>
</body>
</html>
