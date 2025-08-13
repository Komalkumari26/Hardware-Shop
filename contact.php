<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Section</title>
  <style>
    body {
  margin: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #0b1f3a;
  color: #fff;
}

.contact-section {
  text-align: center;
  padding: 94px 20px;
  background-image: url('bolt.jpg');
  background-color: #0b1f3a;
}

.contact-header {
  background: rgba(244, 252, 18, 0.89); /* semi-transparent */
  backdrop-filter: blur(10px);         /* blur effect */
  -webkit-backdrop-filter: blur(10px); /* Safari support */
  border-radius: 16px;
  padding: 40px 20px;
  margin: 0 auto 40px auto;
  max-width: 800px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}


 .contact-tag {
  color: #f95d6a;
  font-size: 18px;
  letter-spacing: 2px;
  margin-bottom: 10px;
  font-weight: 600;
}

.contact-header h1 {
  font-size: 48px;
  margin: 0;
  color: black;
}

.contact-description {
  max-width: 700px;
  margin: 20px auto;
  font-size: 20px;
  font-weight: 500;
  color: #8c8c8c;
}

.message-button {
  background-color: #f66616;
  color: white;
  padding: 12px 30px;
  font-size: 16px;
  border: none;
  cursor: pointer;
  margin-top: 20px;
  border-radius: 5px;
  box-shadow: 0 8px 20px rgba(255, 79, 124, 0.4);
  transition: all 0.3s ease;
}

.message-button:hover {
  background-color: #191970;
  box-shadow: 0 10px 24px rgba(238, 61, 106, 0.6);
}

.contact-info {
  background-color: white;
  color: #333;
  display: flex;
  flex-wrap: wrap;
  justify-content: space-around;
  padding: 40px 20px;
}

.info-box {
  flex: 1 1 200px;
  text-align: center;
  margin: 20px;
}

.info-box img {
  width: 50px;
  margin-bottom: 10px;
  filter: invert(37%) sepia(67%) saturate(536%) hue-rotate(324deg) brightness(99%) contrast(89%);
}

.info-title {
  font-weight: bold;
  color: #999;
  margin-bottom: 5px;
  text-transform: uppercase;
  font-size: 13px;
}

.info-detail {
  font-size: 16px;
  font-weight: 600;
}

.shop-btn {
            background: #f66616;
            color: #fff;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            border-radius: 25px;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(255, 79, 124, 0.4);
            /* 🔥 Added shadow */
            transition: all 0.3s ease;
        }

        .shop-btn:hover {
            background: #191970;
            box-shadow: 0 10px 24px rgba(238, 61, 106, 0.6);
            /* Slightly more intense on hover */
        }



  </style>
</head>
<body>

  <section class="contact-section">
    <div class="contact-header">
      <p class="contact-tag">Contact</p>
      <h1>Get In Touch</h1>
      <p class="contact-description">
        Have questions or need support? Contact us and we’ll be happy to help.
      </p>
      <button class="message-button">Message Us</button>
    </div>

    <div class="contact-info">
      <div class="info-box">
        <img src="images/tele.png" alt="Phone Icon" />
        <p class="info-title">Call Us</p>
        <p class="info-detail">(233) 293-1531</p>
      </div>

      <div class="info-box">
        <img src="images/mass.png" alt="Email Icon" />
        <p class="info-title">Email Us</p>
        <p class="info-detail">info@divifurniture.com</p>
      </div>

      <div class="info-box">
        <img src="images/clock.png" alt="Clock Icon" />
        <p class="info-title">Store Hours</p>
        <p class="info-detail">M-F: 8AM–6PM<br>S-S: 10AM–5PM</p>
      </div>

      <div class="info-box">
        <img src="images/mark.png" alt="Map Icon" />
        <p class="info-title">Visit Us</p>
        <p class="info-detail">1234 Divi St. San Francisco, CA 92153</p>
      </div>
    </div>

    <div style="margin-top: 60px;">  
      <a href="shop.php" class="shop-btn">Back to Shop</a>
    </div>

  </section>

</body>
</html>