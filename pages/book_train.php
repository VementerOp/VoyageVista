<?php
session_start();
include 'db_config.php';

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You need to log in first!'); window.location.href='login.php';</script>";
    exit();
}

// Check if train_id is provided in the URL
if (!isset($_GET['train_id']) || !is_numeric($_GET['train_id'])) {
    die("Invalid train selected.");
}

$train_id = intval($_GET['train_id']);
$user_id = $_SESSION['user_id'];

// Fetch train details from the database
$query = "SELECT * FROM trains WHERE train_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $train_id);
$stmt->execute();
$train = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$train) {
    die("Train not found.");
}

// Handle passenger details form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['passenger_details'])) {
    $class_selected = $_POST['class_selected'];
    $passenger_names = $_POST['passenger_name'];
    $passenger_ages = $_POST['passenger_age'];

    // Determine price based on class selected
    $class_price = 0;
    switch ($class_selected) {
        case "First Tier AC":
            $class_price = $train['first_tier_ac_price'];
            break;
        case "Second Tier AC":
            $class_price = $train['second_tier_ac_price'];
            break;
        case "Third Tier AC":
            $class_price = $train['third_tier_ac_price'];
            break;
        case "Sleeper":
            $class_price = $train['sleeper_price'];
            break;
        default:
            die("Invalid class selected.");
    }

    // Calculate total price
    $total_passengers = count($passenger_names);
    $total_price = $class_price * $total_passengers;

    // Insert passenger details into the database
    $booking_reference = "REF" . uniqid();
    $insert_query = "INSERT INTO train_bookings (user_id, train_id, class_selected, booking_reference, total_price) 
                     VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("iissd", $user_id, $train_id, $class_selected, $booking_reference, $total_price);
    $stmt->execute();
    $booking_id = $stmt->insert_id;  // Get the booking ID after insertion
    $stmt->close();

    // Store passenger details in the database
    foreach ($passenger_names as $index => $name) {
        $age = $passenger_ages[$index];
        $insert_passenger_query = "INSERT INTO train_passengers (booking_id, name, age) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insert_passenger_query);
        $stmt->bind_param("isi", $booking_id, $name, $age);
        $stmt->execute();
        $stmt->close();
    }

    // Redirect to payment gateway with total price and booking reference
    $_SESSION['booking_reference'] = $booking_reference;
    $booking_type = 'train';
    header("Location: payment_gateway.php?total_price=$total_price&booking_reference=$booking_reference&booking_type=$booking_type");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Train</title>
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
        }

        .container {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)); /* Semi-transparent black */
            padding: 40px;
            border-radius: 20px;
            max-width: 700px;
            margin: 50px auto;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            text-align: center;
            position: relative;
            border: 1px solid #fff;
            backdrop-filter: blur(8px); /* Adds blur effect to the background */
        }

        h2 {
            font-size: 36px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 20px;
            text-shadow: 3px 3px 5px rgba(0, 0, 0, 0.4);
        }

        label {
            font-size: 18px;
            color: #fff;
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
        }

        input, select, button {
            width: 100%;
            padding: 15px;
            font-size: 16px;
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
            outline: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            background-color: rgba(255, 255, 255, 0.8); /* Semi-transparent input background */
            color: #333;
            transition: all 0.3s ease;
        }

        input:focus, select:focus, button:focus {
            box-shadow: 0 0 10px rgba(72, 144, 226, 0.7);
        }

        button {
            background-color: #4a90e2;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
            padding: 15px 30px;
            font-size: 18px;
            border-radius: 10px;
            text-transform: uppercase;
        }

        button:hover {
            background-color: #357ab8;
            transform: scale(1.05);
        }

        button:active {
            transform: scale(1);
        }

        #passenger_list input {
            width: 45%;
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        #passenger_list input:last-child {
            margin-right: 0;
        }

        select {
            background-color: #fff;
            padding: 10px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        p {
            font-size: 16px;
            margin-bottom: 15px;
            color: #fff;
            text-align: left;
            padding: 10px;
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 10px;
        }

        #passenger_list {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        #passenger_list div {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        #passenger_list div input {
            width: 48%;
        }

    </style>
</head>
<body>
    <div class="container">
        <h2>Book Train</h2>
        <form method="POST" action="">
            <p><strong>Train:</strong> <?php echo htmlspecialchars($train['train_name']); ?></p>
            <p><strong>From:</strong> <?php echo htmlspecialchars($train['source']); ?></p>
            <p><strong>To:</strong> <?php echo htmlspecialchars($train['destination']); ?></p>
            <p><strong>Date:</strong> 
       
    <?php 
        // Check if 'travel_date' is present and in a valid format
        if (!empty($train['departure_date'])) {
            $travel_date = DateTime::createFromFormat('Y-m-d', $train['departure_date']);
            if ($travel_date) {
                echo $travel_date->format('d-m-Y');  // Display in d-m-Y format
            } else {
                echo "Invalid date format";  // Display message if date format is incorrect
            }
        } else {
            echo "Date not available";  // Display message if no date is available
        }
    ?>
</p>            
            <label for="class_selected">Select Class:</label>
            <select name="class_selected" id="class_selected" required>
                <option value="First Tier AC">First Tier AC (₹<?php echo $train['first_tier_ac_price']; ?>)</option>
                <option value="Second Tier AC">Second Tier AC (₹<?php echo $train['second_tier_ac_price']; ?>)</option>
                <option value="Third Tier AC">Third Tier AC (₹<?php echo $train['third_tier_ac_price']; ?>)</option>
                <option value="Sleeper">Sleeper (₹<?php echo $train['sleeper_price']; ?>)</option>
            </select>

            <label for="num_passengers">Number of Passengers:</label>
            <input type="number" name="num_passengers" id="num_passengers" value="1" min="1" max="10" required>
            
            <div id="passenger_list">
                <div>
                    <input type="text" name="passenger_name[]" placeholder="Passenger Name" required>
                    <input type="number" name="passenger_age[]" placeholder="Passenger Age" required>
                </div>
            </div>

            <button type="submit" name="passenger_details">Proceed to Payment</button>
        </form>
    </div>

    <script>
        // JavaScript to handle dynamic passenger input fields
        document.getElementById('num_passengers').addEventListener('change', function() {
            var numPassengers = this.value;
            var passengerList = document.getElementById('passenger_list');
            
            // Clear existing passenger fields
            passengerList.innerHTML = '';

            // Add new fields based on number of passengers
            for (var i = 0; i < numPassengers; i++) {
                var div = document.createElement('div');
                div.innerHTML = `
                    <input type="text" name="passenger_name[]" placeholder="Passenger Name" required>
                    <input type="number" name="passenger_age[]" placeholder="Passenger Age" required>
                `;
                passengerList.appendChild(div);
            }
        });
    </script>
</body>
</html>
