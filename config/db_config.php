<?php
// Database connection settings
$host = 'localhost';      // The hostname of your database server (e.g., localhost)
$user = 'root';           // The username for connecting to the database
$password = '';           // The password for connecting to the database (default is empty for localhost)
$dbname = 'users';  // The name of the database you are connecting to

// Create a database connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check if the connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// If you want to debug, you can use:
// echo "Connected successfully";
?>
