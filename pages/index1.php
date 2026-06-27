<?php
session_start();
include 'navbar_general.php';
include 'carousel.php';
// Simulate login check for demo purposes
if (!isset($_SESSION['logged_in'])) {
    $_SESSION['logged_in'] = true; // Mock login for the example
    $_SESSION['username'] = 'User'; // Mock username
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Website</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
         
   

    <!-- Services Section -->
    <section class="services">
        <div class="services-box">
            <h2 class="services-heading">Our <span>Services</span></h2>
            <div class="service-icons">
                <div class="icon">
                    <a href="flight_new.php">
                        <img src="images/flight.jpg" alt="Flight Booking"></a>
                    <p>Flight Booking</p>
                </div>
                <div class="icon">
                    <a href="train_booking.php">
                        <img src="images/train.jpg" alt="Train Booking"></a>
                    <p>Train Booking</p>
                </div>
                <div class="icon">
                    <a href="hotel_booking.php">
                        <img src="images/hotel.png" alt="Hotel Booking"></a>
                    <p>Hotel Booking</p>
                </div>
                <div class="icon">
                    <a href="tour_guide.php">
                        <img src="images/tour_guide.jpeg" alt="Tour Guide Rental"></a>
                    <p>Tour Guide Rental</p>
                </div>
                <div class="icon">
                    <a href="tour_packages.php">
                        <img src="images/tour.avif" alt="Tour Packages"></a>
                    <p>Tour Packages</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Destinations -->
    <section class="popular-destinations">
        <h2>Popular Destinations</h2>
        <div class="destinations">
            <div class="destination">
             <a href="tour_packages.php?destination=Andaman+and+Nicobar">

                <img src="images/andaman.jpg" alt="Andaman and Nicobar">
                <p>Andaman and Nicobar</p></a>
            </div>
            <div class="destination">
		<a href="tour_packages.php?destination=Rajasthan">
                <img src="images/rajasthan.jpg" alt="Rajasthan"></a>
                <p>Rajasthan</p>
            </div>
            <div class="destination">
		<a href="tour_packages.php?destination=Jammu+and+Kashmir">
                <img src="images/jammu.jpg" alt="Jammu and Kashmir"></a>
                <p>Jammu and Kashmir</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container" id="contact">
            <div>
                <h3>Contact Us</h3>
                <p>Dombivli, Maharashtra, India</p>
                <p>Email: voyagevista69@gmail.com</p>
            </div>
            <div>
                <h3>Social Links</h3>
                <ul>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">Google</a></li>
                    <li><a href="#">Twitter</a></li>
                    <li><a href="#">LinkedIn</a></li>

                </ul>
            </div>
        </div>
        <p>&copy; 2024 Atharva Sadhye & Pranay Mokashi</p>
    </footer>
</body>
</html>
