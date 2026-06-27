<?php
session_start();
include 'navbar_general.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - VoyageVista</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: url('bk1.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }

        .header {
            background: rgba(0, 0, 0, 0.7); /* Transparent black background */
            color: white;
            text-align: center;
            padding: 40px 0;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5); /* Added text shadow */
        }

        .header h1 {
            margin: 0;
            font-size: 36px;
            letter-spacing: 1.5px;
        }

        .container {
            width: 80%;
            margin: 40px auto;
            padding: 40px;
            background-color: rgba(0, 0, 0, 0.8); /* Solid black background with opacity */
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px); /* Blurred background for a modern matte effect */
        }

        .section {
            margin-bottom: 30px;
        }

        .section h2, .section h3 {
            color: #f39c12; /* Golden yellow for a warm, attractive color */
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: bold;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7); /* Shadow effect to make it pop */
        }

        .section p {
            font-size: 18px;
            line-height: 1.8;
            color: white; /* White text for better contrast */
            margin-bottom: 20px;
        }

        .footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px 0;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        .back-btn {
            background-color: #e74c3c;
            color: white;
            padding: 12px 25px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 30px;
            text-align: center;
        }

        .back-btn:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>About Us - VoyageVista</h1>
    </div>

    <div class="container">
        <div class="section">
            <h2>Who We Are</h2>
            <p>At VoyageVista, we are dedicated to offering you the best travel experiences. Whether you're booking a tour package, reserving a hotel, or seeking a knowledgeable guide, we make your journey seamless and unforgettable. Our team is passionate about travel and committed to ensuring that every step of your adventure is filled with excitement and comfort.</p>
        </div>

        <div class="section">
            <h2>Our Mission</h2>
            <p>Our mission is to make travel easier and more enjoyable by offering diverse tour packages, hassle-free bookings, and personalized services. We aim to be your go-to platform for all travel needs, ensuring that you explore the world with confidence and ease.</p>
        </div>

        <!-- Back Button -->
        <button class="back-btn" onclick="window.location.href = 'index1.php'">Back</button>
    </div>

    <div class="footer">
        <p>&copy; 2025 VoyageVista. All rights reserved.</p>
    </div>

</body>
</html>
