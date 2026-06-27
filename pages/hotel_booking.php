<?php
session_start();
include 'db_config.php'; // Database configuration
include 'navbar_travel.php'; // Include your navbar

// Variables for search and results
$hotels = [];
$message = "";
$hotel_details = null;
$search_performed = false;

// Hotel search functionality
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_hotels'])) {
    $destination = $_POST['destination'];
    $check_in_date = $_POST['check_in_date'];
    $check_out_date = $_POST['check_out_date'];
    $num_guests = $_POST['num_guests'];

    // Date validation
    if ($check_in_date >= $check_out_date) {
        $message = "Check-out date must be after the check-in date.";
    } else {
        // Query to fetch hotels based on search criteria
        $query = "SELECT * FROM hotels WHERE destination = ? AND available_from <= ? AND available_to >= ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sss", $destination, $check_in_date, $check_out_date);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $hotels[] = $row;
        }

        if (empty($hotels)) {
            $message = "No hotels found for the selected dates and destination.";
        }
        $search_performed = true;
        $stmt->close();
    }
}

// Fetch hotel details for "View Hotel Details"
if (isset($_GET['hotel_id'], $_GET['check_in_date'], $_GET['check_out_date'])) {
    $hotel_id = $_GET['hotel_id'];
    $check_in_date = $_GET['check_in_date'];
    $check_out_date = $_GET['check_out_date'];

    $query = "SELECT * FROM hotels WHERE hotel_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $hotel_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $hotel_details = $result->fetch_assoc();
    $stmt->close();

    // Date validation for selected check-in and check-out dates
    $check_in_date_obj = new DateTime($check_in_date);
    $check_out_date_obj = new DateTime($check_out_date);
    $num_nights = $check_out_date_obj->diff($check_in_date_obj)->days;

    if ($num_nights <= 0) {
        $message = "Invalid dates selected.";
        $total_price = "";
    } else {
        $total_price = $hotel_details['price_per_night'] * $num_nights;
    }
}

// Handle the booking confirmation and redirect to payment gateway
if (isset($_POST['confirm_booking'])) {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $hotel_name = $_POST['hotel_name'];
        $check_in_date = $_POST['check_in_date'];
        $check_out_date = $_POST['check_out_date'];
        $num_guests = $_POST['num_guests'];
        $total_price = $_POST['total_price'];

        // Generate a unique booking reference
        $booking_reference = uniqid('BOOK-', true); // A unique booking reference

        // Insert the booking into the database (without payment processing)
        $query = "INSERT INTO hotel_bookings (user_id, hotel_name, check_in_date, check_out_date, num_guests, total_price, booking_reference) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("isssiis", $user_id, $hotel_name, $check_in_date, $check_out_date, $num_guests, $total_price, $booking_reference);
        $stmt->execute();
        $stmt->close();
	$booking_type = 'hotel';
        // Redirect to payment gateway with total price
        header("Location: payment_gateway.php?total_price=$total_price&booking_reference=$booking_reference&booking_type=$booking_type");
        exit(); // Make sure the script stops executing here
    } else {
        $message = "Please log in to confirm your booking.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Booking</title>
    <style>
        /* Your original CSS */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('hotel-bg.avif') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }
        .header {
            background: rgba(0, 0, 0, 0.8);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            margin: 0;
            color: #e63946;
            font-size: 24px;
        }
        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            max-width: 1200px;
            margin: 50px auto;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 28px;
            color: #e63946;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 16px;
            border-radius: 5px;
            border: none;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        .search-btn {
            background-color: #e63946;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .search-btn:hover {
            background-color: #d62839;
        }
        .hotel-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .hotel-card {
            background: #ffffff;
            color: #333;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        .hotel-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .hotel-card h3 {
            margin: 10px 0;
            font-size: 20px;
        }
        .hotel-card p {
            margin: 5px 0;
        }
        .hotel-card .price {
            font-weight: bold;
            color: #e63946;
            font-size: 18px;
        }
        .hotel-card button {
            background-color: #e63946;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .hotel-card button:hover {
            background-color: #d62839;
        }
        .hotel-details button {
            background-color: #e63946;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .hotel-details button:hover {
            background-color: #d62839;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Hotel Booking</h1>
    </div>

    <div class="container">
        <?php if (!$hotel_details && !$search_performed): ?>
            <h2>Search for Hotels</h2>
            <form method="POST" action="">
                <label>Destination</label>
                <input type="text" name="destination" placeholder="Enter Destination" required>
                <label>Check-in Date</label>
                <input type="date"  name="check_in_date" min="<?php echo date('Y-m-d'); ?>" required>

                <label>Check-out Date</label>
                <input type="date" name="check_out_date" min="<?php echo date('Y-m-d'); ?>"  required>
                <label>Number of Guests</label>
                <input type="number" name="num_guests" min="1" required>
                <button type="submit" class="search-btn" name="search_hotels">Search Hotels</button>
            </form>
        <?php endif; ?>

        <?php if ($hotel_details): ?>
            <div class="hotel-details">
                <h2><?php echo htmlspecialchars($hotel_details['name']); ?></h2>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($hotel_details['location']); ?></p>
                <p><strong>Description:</strong> <?php echo htmlspecialchars($hotel_details['description']); ?></p>
                <p><strong>Amenities:</strong> <?php echo htmlspecialchars($hotel_details['amenities']); ?></p>
                <div class="price">₹<?php echo htmlspecialchars($hotel_details['price_per_night']); ?> per night</div>
                <p>Total Price: ₹<?php echo $total_price; ?></p>

                <!-- Booking Form - Redirect to payment gateway -->
                <form method="POST" action="">
                    <input type="hidden" name="hotel_name" value="<?php echo htmlspecialchars($hotel_details['name']); ?>">
                    <input type="hidden" name="check_in_date" value="<?php echo $check_in_date; ?>">
                    <input type="hidden" name="check_out_date" value="<?php echo $check_out_date; ?>">
                    <input type="hidden" name="total_price" value="<?php echo $total_price; ?>">
                    <input type="hidden" name="num_guests" value="<?php echo $num_guests; ?>">
                    <button type="submit" name="confirm_booking">Confirm Booking</button>
                </form>
            </div>
        <?php else: ?>
            <div class="hotel-grid">
                <?php foreach ($hotels as $hotel): ?>
                    <div class="hotel-card">
                        <img src="uploads/images/<?php echo htmlspecialchars($hotel['image_path']); ?>" alt="Hotel Image">
                        <h3><?php echo htmlspecialchars($hotel['name']); ?></h3>
                        <p><strong>Location:</strong> <?php echo htmlspecialchars($hotel['location']); ?></p>
                        <p class="price">₹<?php echo htmlspecialchars($hotel['price_per_night']); ?> per night</p>
                        <a href="?hotel_id=<?php echo $hotel['hotel_id']; ?>&check_in_date=<?php echo htmlspecialchars($_POST['check_in_date']); ?>&check_out_date=<?php echo htmlspecialchars($_POST['check_out_date']); ?>">
                            <button>View Hotel Details</button>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <p><?php echo $message; ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
