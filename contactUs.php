<?php
include 'dbcon.php'
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .contact-form {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            margin-bottom: 15px;
            text-align: center;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 7px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #0284c7;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .success, .error {
            text-align: center;
            margin-top: 10px;
        }
        .success { color: green; }
        .error { color: red; }

        section{
            position: relative;
            z-index: 3;
            padding-top: 50px;
            padding-bottom: 50;
        }
        .container{
            width: 1080;
            margin-left: auto;
            margin-right: auto;
            margin-left:20px;
            margin-right: 20px;
        }
        section-header{
            margin-bottom: 50px;
            text-align: center;
        }
        section-header h2{
            color: #fff;
            font-size: 3em;
            margin-bottom: 20px;
        }
        .raw{
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }
        contact-info{
            width: 50%;
            display: flex;
            margin-bottom:30px;
        }
        contact-info-icon{
            height: 70px;
            width: 70px;
            background-color: #fff;
            text-align: center;
            border-radius: 50%;
        }
        contact-info-icon i{
            font-size: 30px;
            line-height: 70px;
        }
        contact-info-contnt{
            margin-left: 20px;
        }
        contact-info-content h4{
            color: #1da9c0;
            font-size: 1.4em;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <form class="contact-form" id="contactForm" method="POST" action="submit.php">
        <h2>Contact Us</h2>
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="text" name="subject" placeholder="Subject">
        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
        <button type="submit">Send Message</button>
    </form>
<section>
        <div class="section-header">
            <div class="container">
                <h2>REACH US THROUGH:</h2>
            </div>
        </div>
        <div class="container">
            <div class="raws">
                <div class="contact-info">
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <div
                        contact="-info-content">
                        <h4>Address:</h4>
                        <p>0 0501 (or 00501) Embakasi,<br>
                        Nairobi,Kenya</p>
                    </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div
                        contact="-info-content">
                        <h4>Phone:</h4>
                        <p>Safaricom:+254796729849,<br>
                        Airtel:+254102476286</p>
                    </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div
                        contact="-info-content">
                        <h4>Email:</h4>
                        <p>leather254@gmail.com,<br>
                        ogayenyakwar@gmail.com</p>
                </div>
            </div>
        </div>
            </form>
        </div>
    </section>
<script src="script.js"></script>
</body>
</html>
