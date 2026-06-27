<?php
session_start();
include 'db_config.php'; // Database configuration

// Fetch train details
if (isset($_GET['train_id'])) {
    $train_id = $_GET['train_id'];
    $query = "SELECT * FROM trains WHERE train_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $train_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $train = $result->fetch_assoc();
    $stmt->close();
}

$total_price = 0;
$passenger_details = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture passenger details and class selection
    $num_passengers = $_POST['num_passengers'];
    $class = $_POST['class'];
    $price_per_class = 0;

    // Set the price based on the class selected
    switch ($class) {
        case 'first_tier_ac':
            $price_per_class = $train['first_tier_ac_price'];
            break;
        case 'second_tier_ac':
            $price_per_class = $train['second_tier_ac_price'];
            break;
        case 'third_tier_ac':
            $price_per_class = $train['third_tier_ac_price'];
            break;
        case 'sleeper':
            $price_per_class = $train['sleeper_price'];
            break;
    }

    // Calculate total price
    $total_price = $num_passengers * $price_per_class;

    // Store passenger details in an array (for now, you can store in DB if necessary)
    for ($i = 1; $i <= $num_passengers; $i++) {
        $passenger_details[] = [
            'name' => $_POST['passenger_name_' . $i],
            'age' => $_POST['passenger_age_' . $i]
        ];
    }

    // Proceed to payment or confirm booking
    if ($total_price > 0) {
        // You can later store these details in the database after confirmation and payment
        // For now, you can redirect or handle payment here
        echo "<div class='message'>Total Price: ₹" . $total_price . "</div>";
        echo "<pre>";
        print_r($passenger_details);
        echo "</pre>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Booking - Passenger Details</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('bk1.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.9); /* Add transparency */
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 28px;
            color: #4a90e2;
        }
        form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        input, button {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            background-color: #4a90e2;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #357ab8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Enter Passenger Details</h2>
        <form method="POST" action="">
            <div>
                <label for="num_passengers">Number of Passengers</label>
                <input type="number" name="num_passengers" id="num_passengers" min="1" required>
            </div>

            <div id="passenger_details_section"></div> <!-- This will hold passenger details dynamically -->

            <div>
                <label for="class">Class</label>
                <select name="class" id="class" required>
                    <option value="first_tier_ac">First Tier AC</option>
                    <option value="second_tier_ac">Second Tier AC</option>
                    <option value="third_tier_ac">Third Tier AC</option>
                    <option value="sleeper">Sleeper</option>
                </select>
            </div>

            <div>
                <button type="submit">Confirm Booking</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById("num_passengers").addEventListener("input", function() {
            let numPassengers = this.value;
            let passengerSection = document.getElementById("passenger_details_section");
            passengerSection.innerHTML = ""; // Clear previous passenger details

            for (let i = 1; i <= numPassengers; i++) {
                passengerSection.innerHTML += `
                    <div>
                        <label for="passenger_name_${i}">Passenger ${i} Name</label>
                        <input type="text" name="passenger_name_${i}" required>
                    </div>
                    <div>
                        <label for="passenger_age_${i}">Passenger ${i} Age</label>
                        <input type="number" name="passenger_age_${i}" min="1" required>
                    </div>
                `;
            }
        });
    </script>
</body>
</html>
