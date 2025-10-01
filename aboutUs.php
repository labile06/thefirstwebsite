<?php
// Include database connection if needed
// include 'dbcon.php'; // Uncomment if you're fetching data from DB
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us</title>
    <link rel="stylesheet" href="about.css">
    <style>
        body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8f8f8;
    margin: 0;
    padding: 0;
}

.about-container {
    max-width: 900px;
    margin: 50px auto;
    background: white;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

h1, h2 {
    color: #333;
}

p {
    line-height: 1.8;
    color: #555;
}

.team {
    display: flex;
    gap: 30px;
    margin-top: 20px;
}

.member {
    text-align: center;
}

.member img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    margin-bottom: 10px;
}

    </style>
</head>
<body>
    <div class="about-container">
        <h1>About Us</h1>
        <p>Welcome to <strong>My E-Commerce</strong>, your number one source for all things shopping. We're dedicated to giving you the very best of our products, with a focus on quality, customer service, and uniqueness.</p>

        <h2>Our Story</h2>
        <p>Founded in 2020, My E-Commerce has come a long way from its beginnings in Nairobi, Kenya. When we first started out, our passion for eco-friendly products drove us to start our own business.</p>

        <h2>Our Mission</h2>
        <p>To provide our customers with the best shopping experience by delivering top-quality products and excellent service.</p>

        <h2>Meet the Team</h2>
        <div class="team">
            <div class="member">
                <img src="image/dave.png" alt="CEO">
                <h3>Jane Doe</h3>
                <p>CEO & Founder</p>
            </div>
            <div class="member">
                <img src="image/winner.png" alt="CTO">
                <h3>John Smith</h3>
                <p>CTO</p>
            </div>
            <div class="member">
                <img src="image/belingo.jpg" alt="HR">
                <h3>Jude Belingham</h3>
                <p>HR</p>

            </div>
            <div class="member">
                <img src="image/zirkzee.jpg" alt="HR">
                <h3>zirkzee</h3>
                <p>Finance</p>

            </div>
            <div class="member">
                <img src="image/pic 3.jpg" alt="HR">
                <h3>David Otieno</h3>
                <p>Web designer</p>

            </div>
        </div>

        <h2>Contact Us</h2>
        <p>If you have any questions or comments, please don’t hesitate to contact us at <a href="ogayenyakwar@gmail.com">ogayenyakwar@gmail.com</a>.</p>
    </div>
</body>
</html>


