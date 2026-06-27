<?php
// Start session
session_start();
include 'db_config.php'; // Include your database configuration

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    echo "User is not logged in.";
    exit();
}

// Get the logged-in username from the session
$username = trim($_SESSION['username']); // Remove any whitespace from username

// Debugging: Output the session username
echo "Logged in as: " . $username . "<br>";

// Fetch bookings
$trainBookings = mysqli_query($conn, "SELECT * FROM train_bookings WHERE user_id='$username'");

// Debugging: Check if any train bookings are found
if (mysqli_num_rows($trainBookings) > 0) {
    echo "Train bookings found: <br>";
    while ($row = mysqli_fetch_assoc($trainBookings)) {
        echo "<pre>";
        print_r($row);  // Print each booking's details
        echo "</pre>";
    }
} else {
    echo "No train bookings found.";
}
?>
