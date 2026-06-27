<?php
session_start(); // Ensure this is at the top of the page
include 'navbar_travel.php';
include 'db_config.php'; // Include database configuration

// Variables for search results
$flights = [];
$message = "";

// Flight search functionality
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_flights'])) {
    $departure_city = $_POST['departure_city'];
    $arrival_city = $_POST['arrival_city'];
    $departure_date = $_POST['departure_date'];

    // Query to fetch flights including operator details
    $query = "SELECT * FROM flights WHERE departure_city = ? AND arrival_city = ? AND departure_date = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $departure_city, $arrival_city, $departure_date);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $flights[] = $row;
    }

    if (empty($flights)) {
        $message = "No flights found for the selected date. Showing nearby available dates:";

        // Query flights for nearby dates
        $query = "SELECT * FROM flights WHERE departure_city = ? AND arrival_city = ? 
                  AND departure_date BETWEEN DATE_SUB(?, INTERVAL 1 DAY) AND DATE_ADD(?, INTERVAL 1 DAY)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssss", $departure_city, $arrival_city, $departure_date, $departure_date);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $flights[] = $row;
        }
    }
    $stmt->close();
}


// Booking logic with seats_available check
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_flight'])) {

    if (isset($_SESSION['user_id'])) {
        $flight_id = $_POST['flight_id'];
        $num_adults = $_POST['num_adults'];
        $num_children = $_POST['num_children'];
        $class = $_POST['class'];

        // Fetch available seats and flight price
        $query = "SELECT seats_available, price_economy, price_business, price_first_class FROM flights WHERE flight_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $flight_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $flight = $result->fetch_assoc();
        $stmt->close();

        // Calculate total seats required
        $total_seats_booking = $num_adults + $num_children;

        // Check if enough seats are available
        if ($flight['seats_available'] < $total_seats_booking) {
            echo "<script>alert('Not enough seats available for this flight!'); window.history.back();</script>";
            exit();
        }

        // Determine price based on class
        $price = 0;
        switch ($class) {
            case "Economy":
                $price = $flight['price_economy'];
                break;
            case "Business":
                $price = $flight['price_business'];
                break;
            case "First Class":
                $price = $flight['price_first_class'];
                break;
        }

        // Calculate total price
        $total_price = $price * $total_seats_booking;
        $booking_reference = strtoupper(uniqid('FLIGHT-', true));

        // Insert booking into flight_bookings table
        $user_id = $_SESSION['user_id'];
        $payment_status = 'Pending';
        $insert_query = "INSERT INTO flight_bookings (user_id, flight_id, num_adults, num_children, class, total_price, payment_status, booking_reference)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("iiiiiiss", $user_id, $flight_id, $num_adults, $num_children, $class, $total_price, $payment_status, $booking_reference);

        if ($stmt->execute()) {
            $stmt->close();

            // Deduct seats from seats_available
            $update_query = "UPDATE flights SET seats_available = seats_available - ? WHERE flight_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("ii", $total_seats_booking, $flight_id);
            $stmt->execute();
            $stmt->close();

            // Redirect to payment page
            $booking_type = 'flight';
            header("Location: payment_gateway.php?total_price=$total_price&booking_reference=$booking_reference&booking_type=$booking_type");
            exit();
        } else {
            echo "Error in booking: " . $conn->error;
        }
    } else {
        header("Location: login.php?message=Please log in to book a flight.");
        exit();
    }
}


$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Booking</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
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
            background: rgba(0, 0, 0, 0.7);
            padding: 30px;
            border-radius: 10px;
            max-width: 1000px;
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
        .search-btn, .book-btn {
            background-color: #e63946;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .search-btn:hover, .book-btn:hover {
            background-color: #d62839;
        }
        .flight-card {
            background: #ffffff;
            color: #333;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .flight-details {
            flex: 1;
            margin-right: 20px;
        }
        .flight-details p {
            margin: 5px 0;
        }
        .flight-price {
            flex: 0 0 250px;
            font-weight: bold;
            font-size: 20px;
            color: #e63946;
            padding: 10px;
            background: #f1f1f1;
            border-radius: 10px;
            text-align: center;
        }
        .class-selection {
            margin-top: 20px;
        }
        .class-selection label {
            display: block;
            margin-bottom: 5px;
        }
        .class-selection input,
        .class-selection select {
            display: inline-block;
            width: auto;
            margin-right: 10px;
        }
        .message {
            color: #f1faee;
            font-size: 18px;
            text-align: center;
            margin-top: 20px;
        }
    </style>
          <script>
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const dateInput = document.querySelector('input[type="date"]');
            if (dateInput) {
                dateInput.setAttribute('min', today);
            }
        });
    </script>
</head>
<body>
    <div class="header">
        <h1>Flight Booking</h1>
    </div>

    <div class="container">
        <h2>Search for Flights</h2>
        <form method="POST" action="">
            <label>Origin</label>
            <input type="text" name="departure_city" placeholder="Enter Origin" required>
            <label>Destination</label>
            <input type="text" name="arrival_city" placeholder="Enter Destination" required>
            <label>Departure Date</label>
            <input type="date" name="departure_date" required>
            <button type="submit" class="search-btn" name="search_flights">Search Flights</button>
        </form>

        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php foreach ($flights as $flight): ?>
            <div class="flight-card">
                <div class="flight-details">
                    <p><strong>Flight No:</strong> <?php echo htmlspecialchars($flight['flight_id']); ?></p>
                    <p><strong>Operator:</strong> <?php echo htmlspecialchars($flight['operator']); ?></p>
                    <p><strong>From:</strong> <?php echo htmlspecialchars($flight['departure_city']); ?></p>
                    <p><strong>To:</strong> <?php echo htmlspecialchars($flight['arrival_city']); ?></p>
                    <p><strong>Departure Date:</strong> <?php echo htmlspecialchars($flight['departure_date']); ?></p>
                    <p><strong>Departure Time:</strong> <?php echo htmlspecialchars($flight['departure_time']); ?></p>
                    <p><strong>Arrival Time:</strong> <?php echo htmlspecialchars($flight['arrival_time']); ?></p>
                </div>

                <div class="flight-price">
                    <p><strong>Economy:</strong> ₹<?php echo htmlspecialchars($flight['price_economy']); ?></p>
                    <p><strong>Business:</strong> ₹<?php echo htmlspecialchars($flight['price_business']); ?></p>
                    <p><strong>First Class:</strong> ₹<?php echo htmlspecialchars($flight['price_first_class']); ?></p>
                </div>

                <!-- Booking Form -->
                <form method="POST" action="">
                    <div class="class-selection">
                        <label>Adults: 
                            <input type="number" name="num_adults" min="1" value="1" required>
                        </label>
                        <label>Children: 
                            <input type="number" name="num_children" min="0" value="0" required>
                        </label>
                        <label>Class:
                            <select name="class" required>
                                <option value="Economy">Economy</option>
                                <option value="Business">Business</option>
                                <option value="First Class">First Class</option>
                            </select>
                        </label>
                    </div>
                    <input type="hidden" name="flight_id" value="<?php echo $flight['flight_id']; ?>">
                    <button type="submit" class="book-btn" name="book_flight">Book Now</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
