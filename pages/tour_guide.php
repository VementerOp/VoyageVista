<?php
session_start();
include 'db_config.php'; // Include database configuration
include 'navbar_travel.php';



// Search guides based on location input (if any)
$locationFilter = '';
if (isset($_POST['location']) && !empty($_POST['location'])) {
    $locationFilter = "WHERE location LIKE '%" . $conn->real_escape_string($_POST['location']) . "%'";
}

// Fetch available guides based on location
$guides = [];
$sql = "SELECT * FROM guides $locationFilter";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $guides[] = $row;
    }
}

// Handle booking form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_guide'])) {
 if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You need to log in first!'); window.location.href='login.php';</script>";
    exit();
}
    $user_id = $_SESSION['user_id']; // Get the logged-in user's ID
    $user_name = $_SESSION['username']; // Get the logged-in user's name
    $guideId = $_POST['guide_id'];
    $bookingDate = $_POST['booking_date'];
    $duration = $_POST['duration'];

    // Fetch guide price per day
    $guideQuery = $conn->query("SELECT price_per_day FROM guides WHERE guide_id = $guideId");
    $guideData = $guideQuery->fetch_assoc();
    $pricePerDay = $guideData['price_per_day'];
    
    // Calculate total cost
    $totalCost = $pricePerDay * $duration;
     $payment_status = 'Pending'; 
    // Create a unique booking reference
    $bookingReference = "REF" . uniqid();
    $booking_type='guide';
    // Insert booking into guide_bookings table
    $bookingSQL = "INSERT INTO guide_bookings (guide_id,user_id, user_name, booking_date, duration, total_cost, booking_reference,payment_status) 
                   VALUES ($guideId,'$user_id', '$user_name', '$bookingDate', $duration, $totalCost, '$bookingReference','$payment_status')";
    if ($conn->query($bookingSQL) === TRUE) {
        // Redirect to payment gateway with total cost and booking reference
        header("Location: payment_gateway.php?total_price=$totalCost&booking_reference=$bookingReference&booking_type=$booking_type");

        exit;
    } else {
        echo "<div class='alert'>Booking failed: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Guide Rental</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: url('bk1.jpg') no-repeat center center fixed;
    	    background-size: cover;
            margin: 0;
            padding: 0;
            color: #333;
        }

        h1, h2 {
            text-align: center;
            color: #2c3e50;
            font-weight: 700;
            margin: 20px 0;
        }

        .container {
            width: 85%;
            margin: 0 auto;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 16px;
            text-align: left;
        }

        th {
            background-color: #2980b9;
            color: white;
            font-size: 16px;
        }

        tr:nth-child(even) {
            background-color: #f7f9fc;
        }

        tr:hover {
            background-color: #ecf0f1;
        }

        .rating {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .rating .star {
            color: #f39c12;
            font-size: 20px;
            margin-right: 5px;
        }

        .rating .empty-star {
            color: #bdc3c7;
        }

        form {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        form input, form button {
            padding: 12px 20px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        form button {
            background-color: #27ae60;
            color: white;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
        }

        form button:hover {
            background-color: #2ecc71;
        }

        .search-form {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }

        .search-form input {
            width: 300px;
            padding: 10px;
            font-size: 16px;
            margin-right: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .search-form button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #2980b9;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .search-form button:hover {
            background-color: #3498db;
        }

        .alert {
            background-color: #e74c3c;
            color: white;
            padding: 10px;
            margin: 10px 0;
            text-align: center;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Tour Guide Rental</h1>

        <div class="search-form">
            <form method="POST">
                <input type="text" name="location" placeholder="Enter location to search guides" required>
                <button type="submit">Search Guides</button>
            </form>
        </div>

        <h2>Available Guides</h2>
        <?php if (!empty($guides)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Guide Name</th>
                        <th>Location</th>
                        <th>Experience (Years)</th>
                        <th>Languages</th>
                        <th>Price per Day</th>
                        <th>Rating</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($guides as $guide): ?>
                        <tr>
                            <td><?= $guide['name'] ?></td>
                            <td><?= $guide['location'] ?></td>
                            <td><?= $guide['experience'] ?></td>
                            <td><?= $guide['languages'] ?></td>
                            <td><?= $guide['price_per_day'] ?></td>

                            <!-- Display Guide Rating -->
                            <td>
                                <div class="rating">
                                    <?php
                                    $rating = $guide['rating'] ?? 0; // Handle null rating
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= $rating) {
                                            echo '<span class="star">&#9733;</span>';
                                        } else {
                                            echo '<span class="star empty-star">&#9733;</span>';
                                        }
                                    }
                                    ?>
                                </div>
                            </td>

                            <td>
                                <form method="POST">
                                    <input type="hidden" name="guide_id" value="<?= $guide['guide_id'] ?>">
                                    <input type="date" name="booking_date" min="<?php echo date('Y-m-d'); ?>" required>

                                    <input type="number" name="duration" placeholder="Duration (Days)" min="1" required>
                                    <button type="submit" name="book_guide">Book Now</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No guides available based on the location you entered.</p>
        <?php endif; ?>
    </div>

</body>
</html>
