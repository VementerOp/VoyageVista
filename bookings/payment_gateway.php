<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'db_config.php'; // Include database configuration

// Check if total_price and booking_reference are passed correctly via URL
if (!isset($_GET['total_price']) || !is_numeric($_GET['total_price']) || !isset($_GET['booking_reference'])) {
    die("Required details are missing! Please make sure the total price and booking reference are provided.");
}

$total_price = floatval($_GET['total_price']); // The total price passed via the URL
$booking_reference = $_GET['booking_reference']; // Booking reference
$booking_type = isset($_GET['booking_type']) ? $_GET['booking_type'] : ''; // Booking type (e.g., hotel, train, flight)
$user_id = $_SESSION['user_id'] ?? null; // User ID from session

// Check if the user is logged in, if not redirect to login page
if (!$user_id) {
    echo "<script>alert('You need to log in first!'); window.location.href='login.php';</script>";
    exit();
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ensure all required fields are present
    $payment_method = $_POST['payment_method'] ?? '';
    $card_number = $_POST['card_number'] ?? '';
    $expiry_date = $_POST['expiry_date'] ?? '';


// Convert to DateTime object
$expiry_datetime = DateTime::createFromFormat('Y-m', $expiry_date);
$current_date = new DateTime();

// Check if the expiry date is valid and in the future
if (!$expiry_datetime || $expiry_datetime <= $current_date) {
    echo "<script>alert('Your card expiry date must be in the future!');</script>";
    exit();
}

    $cvv = $_POST['cvv'] ?? '';

    // Validate the form fields: all must be provided
    if (empty($payment_method) || empty($card_number) || empty($expiry_date) || empty($cvv)) {
        echo "<script>alert('Required details are missing!');</script>";
    } else {
        // Validate card number and CVV
        if (!preg_match('/^\d{16}$/', $card_number)) {
            echo "<script>alert('Invalid Card Number');</script>";
        } elseif (!preg_match('/^\d{3}$/', $cvv)) {
            echo "<script>alert('Invalid CVV');</script>";
        } else {
            // Insert payment details into the payments table
            $query = "INSERT INTO payments (user_id, booking_reference, amount, payment_method, card_number, payment_date, status) 
                      VALUES (?, ?, ?, ?, ?, NOW(), 'Completed')";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("isdss", $user_id, $booking_reference, $total_price, $payment_method, $card_number);
            
            // Debugging: Check if the payment insert query is successful
            if ($stmt->execute()) {
                // Insert booking details into bookings table
                $booking_query = "INSERT INTO bookings (user_id, booking_reference, booking_details) 
                                  VALUES (?, ?, 'Sample booking details for now')";
                $booking_stmt = $conn->prepare($booking_query);
                $booking_stmt->bind_param("is", $user_id, $booking_reference);
                $booking_stmt->execute();

                // Update the booking status in the appropriate table based on booking type
                if ($booking_type == 'hotel') {
                    $update_booking_query = "UPDATE hotel_bookings SET payment_status = 'Confirmed' WHERE booking_reference = ?";
                } elseif ($booking_type == 'train') {
                    $update_booking_query = "UPDATE train_bookings SET payment_status = 'Confirmed' WHERE booking_reference = ?";
                } elseif ($booking_type == 'flight') {
                    $update_booking_query = "UPDATE flight_bookings SET payment_status = 'Confirmed' WHERE booking_reference = ?";
                } elseif ($booking_type == 'guide') {
                    $update_booking_query = "UPDATE guide_bookings SET payment_status = 'Confirmed' WHERE booking_reference = ?";
                } elseif ($booking_type == 'package') {
                $update_booking_query = "UPDATE tour_bookings SET payment_status = 'Confirmed' WHERE booking_reference = ?";
 		} elseif ($booking_type == 'flight_demo') {
                $update_booking_query = "UPDATE fli_book_demo SET payment_status = 'Confirmed' WHERE booking_reference = ?";

                } else {
                    echo "<script>alert('Invalid booking type!');</script>";
                    exit();
                }
               
  $update_stmt = $conn->prepare($update_booking_query);
    $update_stmt->bind_param("s", $booking_reference);
    $update_stmt->execute();

    // Update seat availability and seats_booked in flights table for flights
    if ($booking_type == 'flight') {
        // Fetch the flight_id and booked seats
        $flight_query = "SELECT flight_id, num_adults, num_children FROM flight_bookings WHERE booking_reference = ?";
        $flight_stmt = $conn->prepare($flight_query);
        $flight_stmt->bind_param("s", $booking_reference);
        $flight_stmt->execute();
        $flight_stmt->bind_result($flight_id, $num_adults, $num_children);
        $flight_stmt->fetch();
        $flight_stmt->close();

        $total_seats_booked = $num_adults + $num_children;

        if ($flight_id) {
            // Update `seats_booked` and `seats_available` in flights table
            $update_seats_query = "UPDATE flights 
                                   SET seats_available = seats_available - ?, 
                                       seats_booked = seats_booked + ? 
                                   WHERE flight_id = ?";
            $update_seats_stmt = $conn->prepare($update_seats_query);
            $update_seats_stmt->bind_param("iii", $total_seats_booked, $total_seats_booked, $flight_id);
            $update_seats_stmt->execute();
            $update_seats_stmt->close();
        }
    }


                // Check if the payment status update query is successful
                if ($update_stmt->execute()) {
                    echo "Payment status updated to 'Confirmed'!";
                } else {
                    echo "Error updating payment status: " . $update_stmt->error;
                }

                // Payment successful - redirect to view booking page
                echo "<script>alert('Payment Successful!'); 
                      window.location.href='view_bookings.php?booking_reference=" . $booking_reference . "';</script>";
		      exit(); 
            } else {
                // Payment failed - update status in the database
                $update_booking_query = "UPDATE hotel_bookings SET payment_status = 'Failed' WHERE booking_reference = ?";
                $update_stmt = $conn->prepare($update_booking_query);
                $update_stmt->bind_param("s", $booking_reference);

                // Check if the payment failure update query is successful
                if ($update_stmt->execute()) {
                    echo "Payment status updated to 'Failed'!";
                } else {
                    echo "Error updating payment status: " . $update_stmt->error;
                }

                echo "<script>alert('Payment Failed. Please try again.');</script>";
            }

            // Close prepared statements
            $stmt->close();
            $booking_stmt->close();
            $update_stmt->close();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Gateway</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
        }
        .container {
            background: rgba(0, 0, 0, 0.8);
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            margin: 100px auto;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 28px;
            color: #e63946;
        }
        label {
            display: block;
            margin-bottom: 5px;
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
        button {
            background-color: #e63946;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #d62839;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Payment Gateway</h2>
        <form method="POST" action="">
            <p><strong>Total Price:</strong> Rs. <?php echo number_format($total_price, 2); ?></p>
            <label>Payment Method</label>
            <select name="payment_method" required>
                <option value="Credit Card">Credit Card</option>
                <option value="Debit Card">Debit Card</option>
            </select>
            <label>Card Number</label>
            <input type="text" name="card_number" maxlength="16" pattern="\d{16}" placeholder="Enter 16-digit Card Number" required>
            <label>Expiry Date</label>
            <input type="month" name="expiry_date" required>
            <label>CVV</label>
            <input type="password" name="cvv" maxlength="3" pattern="\d{3}" placeholder="Enter 3-digit CVV" required>
            <button type="submit" name="make_payment">Make Payment</button>
        </form>
    </div>
<script>
document.querySelector("form").addEventListener("submit", function (event) {
    let expiryDate = document.querySelector('input[name="expiry_date"]').value;
    let today = new Date();
    let selectedDate = new Date(expiryDate + "-01"); // Set day to 1st of the month

    if (selectedDate <= today) {
        alert("Your card expiry date must be in the future!");
        event.preventDefault(); // Stop form submission
    }
});
</script>

</body>
</html>


