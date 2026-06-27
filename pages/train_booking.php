<?php
session_start();
include 'db_config.php'; // Database configuration
include 'navbar_travel.php';
// Variables for train search
$trains = [];
$message = "";
$search_performed = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_trains'])) {
    $source = $_POST['source'];
    $destination = $_POST['destination'];
    $travel_date = $_POST['travel_date'];

    // Query to fetch trains based on search criteria
    $query = "SELECT * FROM trains WHERE source = ? AND destination = ? AND departure_date = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $source, $destination, $travel_date);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $trains[] = $row;
    }

    if (empty($trains)) {
        $message = "No trains found for the selected route and date.";
    }
    $search_performed = true;
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Booking</title>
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

        input, select {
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

        /* Focus effect for inputs */
        input:focus, select:focus {
            box-shadow: 0 0 10px rgba(72, 144, 226, 0.7);
        }

        button, .book-btn {
            background-color: rgba(0, 0, 0, 0.6); /* Transparent black background */
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
            padding: 15px 30px;
            font-size: 18px;
            border-radius: 10px;
            text-transform: uppercase;
            width: 100%;
            border: none;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); /* Soft shadow effect */
        }

        /* Hover effect */
        button:hover, .book-btn:hover {
            background-color: rgba(0, 0, 0, 0.8); /* Darken the transparent background */
            transform: scale(1.05);
        }

        /* Active effect */
        button:active, .book-btn:active {
            transform: scale(1);
        }

        /* Focus effect */
        button:focus, .book-btn:focus {
            box-shadow: 0 0 10px rgba(72, 144, 226, 0.7);
        }

        .train-grid {
            margin-top: 30px;
        }

        .train-grid table {
            width: 100%;
            border-collapse: collapse;
        }

        .train-grid th, .train-grid td {
            text-align: center;
            padding: 15px;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .train-grid th {
            background-color: rgba(74, 144, 226, 0.9);
            color: white;
        }

        .book-btn {
            display: block; /* Ensures the button is block level */
            width: 100%; /* Makes the button span the full width of the cell */
            background-color: #4a90e2;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            transition: background-color 0.3s;
            margin-top: 10px; /* Adds spacing between price and button */
        }

        .book-btn:hover {
            background-color: #357ab8;
        }

        .message {
            padding: 20px;
            background-color: #f44336;
            color: white;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Search for Trains</h2>
        <form method="POST" action="">
            <input type="text" name="source" placeholder="Source City" required>
            <input type="text" name="destination" placeholder="Destination City" required>
            <!-- Date input with validation for today and future dates -->
            <input 
                type="date" 
                name="travel_date" 
                required 
                min="<?php echo date('Y-m-d'); ?>" 
                title="Please select today or a future date">
            <button type="submit" name="search_trains">Search Trains</button>
        </form>

        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if (!empty($trains)): ?>
            <div class="train-grid">
                <h3><?php echo count($trains); ?> trains found.</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Train No.</th>
                            <th>Train Name</th>
                            <th>Departs</th>
                            <th>Arrives</th>
                            <th>First Tier AC</th>
                            <th>Second Tier AC</th>
                            <th>Third Tier AC</th>
                            <th>Sleeper</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trains as $train): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($train['train_no']); ?></td>
                                <td><?php echo htmlspecialchars($train['train_name']); ?></td>
                                <td><?php echo htmlspecialchars($train['departure_time']); ?> (<?php echo htmlspecialchars($train['departure_platform']); ?>)</td>
                                <td><?php echo htmlspecialchars($train['arrival_time']); ?> (<?php echo htmlspecialchars($train['arrival_platform']); ?>)</td>
                                <td>₹<?php echo htmlspecialchars($train['first_tier_ac_price']); ?></td>
                                <td>₹<?php echo htmlspecialchars($train['second_tier_ac_price']); ?></td>
                                <td>₹<?php echo htmlspecialchars($train['third_tier_ac_price']); ?></td>
                                <td>₹<?php echo htmlspecialchars($train['sleeper_price']); ?></td>
                                <td>
                                    <a href="book_train.php?train_id=<?php echo $train['train_id']; ?>" class="book-btn">Book Now</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
