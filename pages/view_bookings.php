<?php
// Include the database configuration file
include 'db_config.php';
include 'navbar_general.php';

// Start the session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

// Get the logged-in user's ID
$user_id = $_SESSION['user_id'];

// Function to fetch data from the database
function fetchBookings($conn, $query) {
    $result = $conn->query($query);
    if (!$result) {
        die("Query failed: " . $conn->error); // Display error if query fails
    }
    $bookings = [];
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
    return $bookings;
}


// Fetch Flight Bookings
$flight_bookings = fetchBookings($conn, "
    SELECT booking_id, flight_id, departure_city, arrival_city, booking_date, operator, total_price, payment_status, num_adults, num_children,class,booking_reference , departure_date  	 
    FROM fli_book_demo 
    WHERE user_id = $user_id
");


// Fetch Train Bookings
$train_bookings = fetchBookings($conn, "
    SELECT tb.*, t.train_name, t.source, t.destination, t.travel_date, t.arrival_platform, t.arrival_time, t.departure_time 
    FROM train_bookings tb 
    JOIN trains t ON tb.train_id = t.train_id 
    WHERE tb.user_id = $user_id
");

// Fetch Hotel Bookings
$hotel_bookings = fetchBookings($conn, "
    SELECT hb.*, h.name AS hotel_name, h.location, h.price_per_night 
    FROM hotel_bookings hb 
    JOIN hotels h ON hb.hotel_name = h.name 
    WHERE hb.user_id = $user_id
");

// Fetch Guide Bookings
$guide_bookings = fetchBookings($conn, "
    SELECT gb.*, g.name AS guide_name, g.location, g.price_per_day 
    FROM guide_bookings gb 
    JOIN guides g ON gb.guide_id = g.guide_id 
    WHERE gb.user_id = $user_id
");

// Fetch Tour Bookings
$tour_bookings = fetchBookings($conn, "
    SELECT tb.*, tp.name AS package_name, tp.source, tp.destination, tp.duration, tp.price 
    FROM tour_bookings tb 
    JOIN tour_packages tp ON tb.package_id = tp.id 
    WHERE tb.user_id = $user_id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bookings</title>
    <style>
       body {
    font-family: 'Roboto', sans-serif;
    background: url('bk1.jpg') no-repeat center center fixed;
    background-size: cover;
    margin: 0;
    padding: 20px;
    color: #333;
}

h1 {
    font-size: 2.5em;
    font-weight: 600;
    color: #1a237e;
    text-align: center;
    margin-bottom: 40px;
}

h2 {
    font-size: 1.8em;
    color: #3949ab;
    margin-bottom: 15px;
    border-left: 5px solid #3949ab;
    padding-left: 10px;
}

.card {
    background: linear-gradient(135deg, #ffffff, #e3f2fd);
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    padding: 25px;
    margin-bottom: 30px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2);
}

.card-header {
    font-size: 1.5em;
    font-weight: 700;
    color: #1e88e5;
    text-transform: uppercase;
    margin-bottom: 10px;
    border-bottom: 2px solid #1e88e5;
}

.card-content {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
}

.card-item {
    background: #f3f6f9;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    font-size: 1.1em;
    transition: transform 0.3s ease;
}

.card-item:hover {
    transform: translateY(-5px);
}

.card-item strong {
    font-weight: 700;
    color: #3949ab;
}

.card-footer {
    margin-top: 20px;
    text-align: center;
    font-weight: bold;
    color: #555;
}

.no-booking {
    text-align: center;
    font-size: 1.4em;
    color: #757575;
    margin-top: 30px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    border-radius: 8px;
    overflow: hidden;
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 14px;
    text-align: left;
    font-size: 1.1em;
}

th {
    background: #1e88e5;
    color: white;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

tr:nth-child(even) {
    background: #e3f2fd;
}

tr:hover {
    background: #bbdefb;
}

@media (max-width: 768px) {
    h1 {
        font-size: 2em;
    }

    .card-content {
        grid-template-columns: 1fr;
    }
}
.cancel-btn {
    background: #e53935;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1em;
    transition: background 0.3s ease;
}

.cancel-btn:hover {
    background: #b71c1c;
}

    </style>
</head>
<body>
    <h1>Your Bookings</h1>

    <!-- Flight Bookings -->
    <?php if (count($flight_bookings) > 0): ?>
        <h2>Flight Bookings</h2>
        <?php foreach ($flight_bookings as $booking): ?>
            <div class="card">
                <div class="card-header">Flight Booking</div>
                <div class="card-content">
		    <div class="card-item"><strong>Flight ID:</strong> <?php echo $booking['flight_id']; ?></div>
                    <div class="card-item"><strong>Departure City:</strong> <?php echo $booking['departure_city']; ?></div>
                    <div class="card-item"><strong>Arrival City:</strong> <?php echo $booking['arrival_city']; ?></div>
                    <div class="card-item"><strong>Departure Date:</strong> <?php echo $booking['departure_date']; ?></div>
                    <div class="card-item"><strong>Operator:</strong> <?php echo $booking['operator']; ?></div>
                    <div class="card-item"><strong>Class:</strong> <?php echo $booking['class']; ?></div>
                    <div class="card-item"><strong>Total Price:</strong> <?php echo $booking['total_price']; ?></div>
                    <div class="card-item"><strong>Booking Date:</strong> <?php echo $booking['booking_date']; ?></div>
                    <div class="card-item"><strong>Payment Status:</strong> <?php echo $booking['payment_status']; ?></div>
                    <div class="card-item"><strong>Booking Reference:</strong> <?php echo $booking['booking_reference']; ?></div>
                </div>
                <div class="card-footer">Thank you for booking with us!</div>
<div class="card-footer">
            <button class="cancel-btn" onclick="confirmCancellation('<?php echo $booking['booking_reference']; ?>', 'fli_book_demo')">
                Cancel Booking
            </button>
        </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-booking">You have no flight bookings.</div>
    <?php endif; ?>

    <!-- Train Bookings -->
    <?php if (count($train_bookings) > 0): ?>
        <h2>Train Bookings</h2>
        <?php foreach ($train_bookings as $booking): ?>
            <div class="card">
                <div class="card-header">Train Booking</div>
                <div class="card-content">
                    <div class="card-item"><strong>Train Name:</strong> <?php echo $booking['train_name']; ?></div>
                    <div class="card-item"><strong>Source:</strong> <?php echo $booking['source']; ?></div>
                    <div class="card-item"><strong>Destination:</strong> <?php echo $booking['destination']; ?></div>
                    <div class="card-item"><strong>Travel Date:</strong> <?php echo $booking['travel_date']; ?></div>
		    <div class="card-item"><strong>Class:</strong> <?php echo $booking['class_selected']; ?></div>
                    <div class="card-item"><strong>Arrival Platform:</strong> <?php echo $booking['arrival_platform']; ?></div>
                    <div class="card-item"><strong>Arrival Time:</strong> <?php echo $booking['arrival_time']; ?></div>
                    <div class="card-item"><strong>Departure Time:</strong> <?php echo $booking['departure_time']; ?></div>
                    <div class="card-item"><strong>Total Price:</strong> <?php echo $booking['total_price']; ?></div>
                    <div class="card-item"><strong>Booking Date:</strong> <?php echo $booking['booking_date']; ?></div>
                    <div class="card-item"><strong>Payment Status:</strong> <?php echo $booking['payment_status']; ?></div>
                    <div class="card-item"><strong>Booking Reference:</strong> <?php echo $booking['booking_reference']; ?></div>
                </div>
                <div class="card-footer">Thank you for booking with us!</div>
           
        <div class="card-footer">
            <button class="cancel-btn" onclick="confirmCancellation('<?php echo $booking['booking_reference']; ?>', 'train_bookings')">
                Cancel Booking
            </button>
        </div>
</div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-booking">You have no train bookings.</div>
    <?php endif; ?>

    <!-- Hotel Bookings -->
    <?php if (count($hotel_bookings) > 0): ?>
        <h2>Hotel Bookings</h2>
        <?php foreach ($hotel_bookings as $booking): ?>
            <div class="card">
                <div class="card-header">Hotel Booking</div>
                <div class="card-content">
                    <div class="card-item"><strong>Hotel Name:</strong> <?php echo $booking['hotel_name']; ?></div>
                    <div class="card-item"><strong>Location:</strong> <?php echo $booking['location']; ?></div>
                    <div class="card-item"><strong>Check-In Date:</strong> <?php echo $booking['check_in_date']; ?></div>
                    <div class="card-item"><strong>Check-Out Date:</strong> <?php echo $booking['check_out_date']; ?></div>
                    <div class="card-item"><strong>Total Price:</strong> <?php echo $booking['total_price']; ?></div>
                    <div class="card-item"><strong>Booking Date:</strong> <?php echo $booking['booking_date']; ?></div>
                    <div class="card-item"><strong>Payment Status:</strong> <?php echo $booking['payment_status']; ?></div>
                    <div class="card-item"><strong>Booking Reference:</strong> <?php echo $booking['booking_reference']; ?></div>
                </div>
                <div class="card-footer">Thank you for booking with us!</div>
<div class="card-footer">
            <button class="cancel-btn" onclick="confirmCancellation('<?php echo $booking['booking_reference']; ?>', 'hotel_bookings')">
                Cancel Booking
            </button>
        </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-booking">You have no hotel bookings.</div>
    <?php endif; ?>

    <!-- Guide Bookings -->
    <?php if (count($guide_bookings) > 0): ?>
        <h2>Guide Bookings</h2>
        <?php foreach ($guide_bookings as $booking): ?>
            <div class="card">
                <div class="card-header">Guide Booking</div>
                <div class="card-content">
                    <div class="card-item"><strong>Guide Name:</strong> <?php echo $booking['guide_name']; ?></div>
                    <div class="card-item"><strong>Location:</strong> <?php echo $booking['location']; ?></div>
                    <div class="card-item"><strong>Price Per Day:</strong> <?php echo $booking['price_per_day']; ?></div>
                    <div class="card-item"><strong>Booking Date:</strong> <?php echo $booking['booking_date']; ?></div>
	  	    <div class="card-item"><strong>Duration:</strong> <?php echo $booking['duration']; ?> days</div>
                    <div class="card-item"><strong>Total Cost:</strong> <?php echo $booking['total_cost']; ?></div>
                    <div class="card-item"><strong>Payment Status:</strong> <?php echo $booking['payment_status']; ?></div>
                    <div class="card-item"><strong>Booking Reference:</strong> <?php echo $booking['booking_reference']; ?></div>
                </div>
                <div class="card-footer">Thank you for booking with us!</div>
<div class="card-footer">
            <button class="cancel-btn" onclick="confirmCancellation('<?php echo $booking['booking_reference']; ?>', 'guide_bookings')">
                Cancel Booking
            </button>
        </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-booking">You have no guide bookings.</div>
    <?php endif; ?>

    <!-- Tour Bookings -->
    <?php if (count($tour_bookings) > 0): ?>
        <h2>Tour Bookings</h2>
        <?php foreach ($tour_bookings as $booking): ?>
            <div class="card">
                <div class="card-header">Tour Booking</div>
                <div class="card-content">
                    <div class="card-item"><strong>Package Name:</strong> <?php echo $booking['package_name']; ?></div>
                    <div class="card-item"><strong>Source:</strong> <?php echo $booking['source_selected']; ?></div>
                    <div class="card-item"><strong>Destination:</strong> <?php echo $booking['destination']; ?></div>
                    <div class="card-item"><strong>Duration:</strong> <?php echo $booking['duration']; ?></div>
                    <div class="card-item"><strong>Total Price:</strong> <?php echo $booking['total_price']; ?></div>
                    <div class="card-item"><strong>Payment Status:</strong> <?php echo $booking['payment_status']; ?></div>
                    <div class="card-item"><strong>Booking Reference:</strong> <?php echo $booking['booking_reference']; ?></div>
                </div>
                <div class="card-footer">Thank you for booking with us!</div>
            
        <div class="card-footer">
            <button class="cancel-btn" onclick="confirmCancellation('<?php echo $booking['booking_reference']; ?>', 'tour_bookings')">
                Cancel Booking
            </button>
        </div></div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-booking">You have no tour bookings.</div>
    <?php endif; ?>
<script>
function confirmCancellation(bookingReference, tableName) {
    if (confirm("Are you sure you want to cancel this booking? This action cannot be undone.")) {
        // Send AJAX request to cancel_booking.php
        fetch('cancel_booking.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'booking_reference=' + bookingReference + '&table_name=' + tableName
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim() === "success") {
                alert("Booking successfully cancelled.");
                location.reload(); // Refresh page to show updated bookings
            } else {
                alert("Error: " + data);
            }
        })
        .catch(error => console.error("Error:", error));
    }
}
</script>

</body>
</html>
