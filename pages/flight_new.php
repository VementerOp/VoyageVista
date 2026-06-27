<?php
session_start();
include 'navbar_travel.php';
include 'db_config.php';

// Amadeus API Credentials
$client_id = "vmDnchUkT2pjfKusphAMaflSGxJe8Wfi";
$client_secret = "h43pJYTzxuarNEDQ";

// Exchange rate (1 USD = 83 INR)
$exchange_rate = 83;

// Function to get access token
function getAmadeusAccessToken($client_id, $client_secret) {
    $url = "https://test.api.amadeus.com/v1/security/oauth2/token";
    $data = http_build_query([
        "grant_type" => "client_credentials",
        "client_id" => $client_id,
        "client_secret" => $client_secret
    ]);

    $opts = [
        "http" => [
            "method" => "POST",
            "header" => "Content-Type: application/x-www-form-urlencoded",
            "content" => $data
        ]
    ];
    $context = stream_context_create($opts);
    $result = file_get_contents($url, false, $context);
    $response = json_decode($result, true);
    
    return $response['access_token'] ?? null;
}


// Handle flight search
$flights = [];
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_flights'])) {
    $departure_city = $_POST['departure_city'];
    $arrival_city = $_POST['arrival_city'];
    $departure_date = $_POST['departure_date'];
    
    $access_token = getAmadeusAccessToken($client_id, $client_secret);
    if ($access_token) {
        $api_url = "https://test.api.amadeus.com/v2/shopping/flight-offers?originLocationCode={$departure_city}&destinationLocationCode={$arrival_city}&departureDate={$departure_date}&adults=1";
        
        $opts = [
            "http" => [
                "method" => "GET",
                "header" => "Authorization: Bearer $access_token"
            ]
        ];
        $context = stream_context_create($opts);
        $result = file_get_contents($api_url, false, $context);
        $response = json_decode($result, true);
        
        $flights = $response['data'] ?? [];

        // Store flights in session
        $_SESSION['flights'] = $flights;
    }
} else {
    // Retrieve flights from session if available
    $flights = $_SESSION['flights'] ?? [];
}

// Handle booking
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_flight'])) {
    if (isset($_SESSION['user_id'])) {
        $flight_id = $_POST['flight_id'];
	 $departure_date = $_POST['departure_date'];
	$operator = $_POST['operator'];  // Add this field in the form (hidden input)

        $departure_city = $_POST['departure_city'];
        $arrival_city = $_POST['arrival_city'];
        $num_adults = (int) $_POST['num_adults'];
        $num_children = isset($_POST['num_children']) ? (int) $_POST['num_children'] : 0;
        $class = $_POST['class']; // Retrieve class selection

        $total_seats = $num_adults + $num_children;

        // Retrieve flights from session
        $flights = $_SESSION['flights'] ?? [];

        // Find the selected flight
        $selected_flight = null;
        foreach ($flights as $flight) {
            if ($flight['id'] === $flight_id) {
                $selected_flight = $flight;
                break;
            }
        }

        if ($selected_flight) {
            $price_usd = floatval($selected_flight['price']['total']);
            $price_inr = round($price_usd * $exchange_rate, 2);

            // Adjust price for Business class
            if ($class === "Business") {
                $price_inr = round($price_inr * 1.5, 2); // Business class is 1.5x Economy
            }

            // Calculate total price
            $total_price = $price_inr * $total_seats;

            $booking_reference = strtoupper(uniqid('FLIGHT-', true));

            $user_id = $_SESSION['user_id'];
            $payment_status = 'Pending';

            // Insert into demo database
      $insert_query = "INSERT INTO fli_book_demo 
    (user_id, flight_id, operator, departure_city, arrival_city, departure_date, num_adults, num_children, class, total_price, payment_status, booking_reference)  
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";



$stmt = $conn->prepare($insert_query);
$stmt->bind_param("isssssiissss", $user_id, $flight_id, $operator, $departure_city, $arrival_city, $departure_date, $num_adults, $num_children, $class, $total_price, $payment_status, $booking_reference);

            if ($stmt->execute()) {
                header("Location: payment_gateway.php?total_price=$total_price&booking_reference=$booking_reference&booking_type=flight_demo");
                exit();
            } else {
                echo "<script>alert('Error in booking!');</script>";
            }
        } else {
            echo "<script>alert('Flight not found!');</script>";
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
        function updatePrice(selectElement) {
            // Find the closest flight card container
            let flightCard = selectElement.closest(".flight-card");

            // Get the number of adults and children
            let numAdults = parseInt(flightCard.querySelector("input[name='num_adults']").value);
            let numChildren = parseInt(flightCard.querySelector("input[name='num_children']").value);

            // Get the selected class and its base price
            let classSelect = flightCard.querySelector("select[name='class']");
            let selectedOption = classSelect.options[classSelect.selectedIndex];
            let basePrice = parseFloat(selectedOption.getAttribute("data-price"));

            // Calculate the total price
            let totalSeats = numAdults + numChildren;
            let totalPrice = basePrice * totalSeats;

            // Update the displayed price
            flightCard.querySelector(".flight-price").innerText = "Price: ₹" + totalPrice.toLocaleString('en-IN');
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Add event listeners to inputs
            document.querySelectorAll("input[name='num_adults'], input[name='num_children'], select[name='class']").forEach(input => {
                input.addEventListener('change', function() {
                    updatePrice(this);
                });
            });
        });
    </script>
</head>
<body>

<div class="container">
    <h2>Search for Flights</h2>
    <form method="POST" action="">
        <label>Origin</label>
        <input type="text" name="departure_city" placeholder="Enter Origin (e.g. BOM)" required>
        <label>Destination</label>
        <input type="text" name="arrival_city" placeholder="Enter Destination (e.g. DEL)" required>
        <label>Departure Date</label>
        <input type="date" id="departure_date" name="departure_date" min="<?php echo date('Y-m-d'); ?>" required>
        <button type="submit" class="search-btn" name="search_flights">Search Flights</button>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_flights']) && !empty($flights)): ?>
    <?php foreach ($flights as $flight): ?>
        <?php
            $price_usd = floatval($flight['price']['total']);
            $price_inr = round($price_usd * $exchange_rate, 2);
            $business_price = round($price_inr * 1.5, 2);
        ?>
        <div class="flight-card">
            <div class="flight-details">
                <p><strong>Flight:</strong> <?= htmlspecialchars($flight['id']) ?></p>
                <p><strong>Operator:</strong> <?= htmlspecialchars($flight['validatingAirlineCodes'][0]) ?></p>
                <p><strong>From:</strong> <?= htmlspecialchars($departure_city) ?></p>
                <p><strong>To:</strong> <?= htmlspecialchars($arrival_city) ?></p>
                <p><strong>Departure:</strong> <?= htmlspecialchars($flight['itineraries'][0]['segments'][0]['departure']['at']) ?></p>
                <p><strong>Arrival:</strong> <?= htmlspecialchars($flight['itineraries'][0]['segments'][0]['arrival']['at']) ?></p>
            </div>
            <div class="flight-price">Price: ₹<?= $price_inr ?></div>

            <form method="POST" action="">
                <div class="class-selection">
                    <label>Adults: <input type="number" name="num_adults" min="1" value="1" required></label>
                    <label>Children: <input type="number" name="num_children" min="0" value="0"></label>
                    <label>Class: 
                        <select name="class" onchange="updatePrice(this)">
                            <option value="Economy" data-price="<?= $price_inr ?>">Economy - ₹<?= $price_inr ?></option>
                            <option value="Business" data-price="<?= $business_price ?>">Business - ₹<?= $business_price ?></option>
                        </select>
                    </label>
                </div>
               <input type="hidden" name="flight_id" value="<?= htmlspecialchars($flight['id']) ?>">
	       <input type="hidden" name="operator" value="<?= htmlspecialchars($flight['validatingAirlineCodes'][0]) ?>">

                <input type="hidden" name="departure_city" value="<?= htmlspecialchars($departure_city) ?>">
                <input type="hidden" name="arrival_city" value="<?= htmlspecialchars($arrival_city) ?>">
 		<input type="hidden" name="departure_date" value="<?= htmlspecialchars($departure_date) ?>">
                <button type="submit" class="book-btn" name="book_flight">Book Now</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

</body>
</html>