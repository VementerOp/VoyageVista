<?php
include 'db_config.php';

// Initialize variables
$error_message = '';
$success_message = '';
$package_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$price_per_person = 0;
$itinerary = '';
$activities = '';
$hotel = '';
$transportation = '';
$departure_time = '';
$username = ''; 
$email = '';
$phone_number = '';
$user_id = '';
$selected_source='';

// Fetch the logged-in user's details
session_start();
if (isset($_SESSION['username']) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username']; 
    $query_user = "SELECT email, phone_number FROM users WHERE user_id = ?";
    $stmt_user = $conn->prepare($query_user);
    $stmt_user->bind_param("i", $user_id);
    $stmt_user->execute();
    $stmt_user->bind_result($email, $phone_number);
    $stmt_user->fetch();
    $stmt_user->close();
}

// Handle form submission for booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_source = $_POST['selected_source'];
    $passenger_names = $_POST['passenger_name'];
    $passenger_ages = $_POST['passenger_age'];
    $package_id = $_POST['package_id'];
    $total_price = isset($_POST['total_price']) ? (float)$_POST['total_price'] : 0.0;

    $passenger_names_str = implode(",", $passenger_names);
    $passenger_ages_str = implode(",", $passenger_ages);

    $total_passengers = count($passenger_names);
    if ($total_price === 0.0) {
        $total_price = $total_passengers * $price_per_person;
    }

    // Generate a unique booking reference
    $booking_reference = "BV" . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8)); 
    $booking_type = 'package';

    // Insert booking data
    $query_booking = "INSERT INTO tour_bookings (package_id, total_price, user_id, username, email, phone_number, payment_status, booking_reference, passenger_names, passenger_ages,source_selected) 
                       VALUES (?, ?, ?, ?, ?, ?, 'Pending', ?, ?, ?,?)";
    $stmt_booking = $conn->prepare($query_booking);
    $stmt_booking->bind_param("idisssssss", $package_id, $total_price, $user_id, $username, $email, $phone_number, $booking_reference, $passenger_names_str, $passenger_ages_str, $selected_source);
    $stmt_booking->execute();
    $stmt_booking->close();

    // Redirect to payment gateway
   // In package_details.php, ensure the redirect includes booking_type:
header("Location: payment_gateway.php?booking_reference=" . urlencode($booking_reference) . "&total_price=" . urlencode($total_price) . "&booking_type=package");
    exit;
}

// Fetch package details
if ($package_id > 0) {
    $query = "SELECT p.*, tp.price AS package_price, tp.source 
              FROM package_details p 
              JOIN tour_packages tp ON p.package_id = tp.id 
              WHERE p.package_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $package_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $package_details = $result->fetch_assoc();
         $itinerary = $package_details['itinerary'];
        $activities = $package_details['activities'];
        $hotel = $package_details['hotel'];
        $transportation = $package_details['transportation'];
        $departure_time = $package_details['departure_time'];
        
        $sources = array_filter(
            explode(',', $package_details['source']), 
            function($source) { return !empty(trim($source)); }
        );
        
        // Add error if no sources available
        if (empty($sources)) {
            $error_message = "No departure cities available for this package.";
        }
        $price_per_person = $package_details['package_price'];
    } else {
        $error_message = "Package details not found.";
 }

}



$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package Details | VoyageVista</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Arial', sans-serif;
    background: url("bk1.jpg") no-repeat center center fixed;
    background-size: cover;
    color: #333;
}

.package-details {
    padding: 30px;
    background: rgba(255, 255, 255, 0.9);
    max-width: 900px;
    margin: 50px auto;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    text-align: center;
}

.package-details h2 {
    font-size: 2rem;
    margin-bottom: 30px;
    color: #2C3E50;
}

.package-details .section {
    margin-bottom: 20px;
    text-align: left;
}

.package-details .section h3 {
    font-size: 1.4rem;
    color: #2980B9;
}

.package-details p {
    font-size: 1rem;
    line-height: 1.5;
    color: #34495E;
}

.package-details button {
    background-color: #2980B9;
    color: white;
    padding: 12px 24px;
    border: none;
    font-size: 1rem;
    cursor: pointer;
    border-radius: 8px;
    transition: background-color 0.3s ease;
}

.package-details button:hover {
    background-color: #1D6F92;
}

footer {
    background-color: #2C3E50;
    color: #fff;
    text-align: center;
    padding: 15px;
    position: fixed;
    width: 100%;
    bottom: 0;
}

input[type="text"], input[type="number"] {
    width: 100%;
    padding: 10px;
    margin: 5px 0 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

input[type="hidden"] {
    display: none;
}

/* Total Price Section */
h3.total-price {
    font-size: 1.2rem;
    color: #27AE60;
    font-weight: bold;
    margin-top: 20px;
}

#passenger-container div {
    margin-bottom: 20px;
}

/* Form Buttons */
button[type="submit"] {
    background-color: #E67E22;
    padding: 12px 30px;
    font-size: 1rem;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button[type="submit"]:hover {
    background-color: #D35400;
}
select {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            background-color: white;
            font-size: 1rem;
        }
    </style>
</head>
<body>
    <div class="package-details">
        <?php if ($error_message): ?>
            <h2><?php echo $error_message; ?></h2>
        <?php else: ?>
            <h2>Tour Package Details</h2>

            <div class="section">
                <h3>Itinerary</h3>
                <p><?php echo nl2br(htmlspecialchars($itinerary)); ?></p>
            </div>

            <div class="section">
                <h3>Activities</h3>
                <p><?php echo nl2br(htmlspecialchars($activities)); ?></p>
            </div>

            <div class="section">
                <h3>Hotel</h3>
                <p><?php echo htmlspecialchars($hotel); ?></p>
            </div>

            <div class="section">
                <h3>Transportation</h3>
                <p><?php echo htmlspecialchars($transportation); ?></p>
            </div>

            <div class="section">
                <h3>Departure Time</h3>
                <p><?php echo htmlspecialchars($departure_time); ?></p>
            </div>

            <div class="section">
                <h3>Price Per Person</h3>
                <p>₹<?php echo htmlspecialchars(number_format($price_per_person, 2)); ?></p>
            </div>
	<form method="POST" onsubmit="return validateAndSubmitForm()">
    <input type="hidden" name="package_id" value="<?php echo $package_id; ?>">
    <input type="hidden" name="total_price" id="hidden-total-price" value="0">

    <div class="section">
        <h3>Departure City</h3>
        <select name="selected_source" required>
            <option value="">Select Departure City</option>
            <?php foreach ($sources as $source): 
                $source = trim($source); ?>
                <option value="<?php echo htmlspecialchars($source); ?>">
                    <?php echo htmlspecialchars($source); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
	
           


                <div id="passenger-container"></div>
                <button type="button" onclick="addPassenger()">Add Passenger</button>

                <h3 class="total-price">Total Price: ₹<span id="total-price">0.00</span></h3>

                <button type="submit">Proceed to Book</button>
            </form>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2025 VoyageVista. All Rights Reserved.</p>
    </footer>

    <script>
        let passengerCount = 0;
        let totalPrice = 0;
        const pricePerPerson = <?php echo $price_per_person; ?>;

        function addPassenger() {
            passengerCount++;
            let passengerContainer = document.getElementById('passenger-container');

            let div = document.createElement('div');
            div.innerHTML = `
                <label for="passenger_name_${passengerCount}">Passenger Name:</label>
                <input type="text" name="passenger_name[]" id="passenger_name_${passengerCount}" required>
                <label for="passenger_age_${passengerCount}">Age:</label>
                <input type="number" name="passenger_age[]" id="passenger_age_${passengerCount}" required>
                <button type="button" onclick="removePassenger(${passengerCount})">Remove Passenger</button>
            `;
            passengerContainer.appendChild(div);

            updateTotalPrice();
        }

        function removePassenger(passengerIndex) {
            let passengerContainer = document.getElementById('passenger-container');
            let passengerDiv = document.getElementById(`passenger_name_${passengerIndex}`).parentNode;
            passengerContainer.removeChild(passengerDiv);

            passengerCount--;
            updateTotalPrice();
        }

        function updateTotalPrice() {
            totalPrice = passengerCount * pricePerPerson;
            document.getElementById('total-price').innerText = totalPrice.toFixed(2);
            document.getElementById('hidden-total-price').value = totalPrice.toFixed(2);
        }

        function validateAndSubmitForm() {
            if (passengerCount === 0) {
                alert("Please add at least one passenger.");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>A
