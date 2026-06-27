<?php
session_start();
include 'db_config.php'; // Include database configuration

// Fetch user data if logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
    } else {
        header("Location: login.php");
        exit();
    }
    $stmt->close();
} else {
    header("Location: login.php");
    exit();
}

// Fetch additional data like bookings and tickets
//$bookings_query = "SELECT * FROM bookings WHERE user_id = ?";
//$bookings_stmt = $conn->prepare($bookings_query);
//$bookings_stmt->bind_param("i", $user_id);
//$bookings_stmt->execute();
//$bookings_result = $bookings_stmt->get_result();

//$etickets_query = "SELECT * FROM etickets WHERE user_id = ?";
//$etickets_stmt = $conn->prepare($etickets_query);
//$etickets_stmt->bind_param("i", $user_id);
//$etickets_stmt->execute();
//$etickets_result = $etickets_stmt->get_result();

//$bookings_stmt->close();
//$etickets_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            color: #fff;
        }

        .container {
            background: rgba(0, 0, 0, 0.7); /* Dark background with some transparency */
            padding: 30px 40px;
            border-radius: 15px;
            width: 100%;
            max-width: 700px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        h1 {
            color: #00aaff;
            margin-bottom: 20px;
            font-size: 36px;
        }

        .profile-info, .dashboard-options {
            background: rgba(255, 255, 255, 0.1); /* Light transparent background */
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: left;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 10px;
        }

        .profile-info h2, .dashboard-options h2 {
            color: #00aaff;
            font-size: 24px;
            grid-column: span 2;
            margin-bottom: 20px;
        }

        .profile-info p, .dashboard-options p {
            font-size: 18px;
            margin: 10px 0;
        }

        .profile-info strong, .dashboard-options strong {
            color: #00aaff;
        }

        .dashboard-options a {
            background-color: #00aaff;
            color: #fff;
            padding: 15px;
            text-decoration: none;
            text-align: center;
            font-size: 18px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            display: block;
        }

        .dashboard-options a:hover {
            background-color: #007acc;
        }

        .btn-edit-profile {
            background-color: #00aaff;
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
            max-width: 200px;
            margin: 0 auto;
        }

        .btn-edit-profile:hover {
            background-color: #007acc;
        }

        .back-link {
            margin-top: 20px;
            font-size: 16px;
        }

        .back-link a {
            color: #00aaff;
            text-decoration: none;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>

<div class="container">
    <h1>Welcome to Your Dashboard</h1>

    <!-- Profile Information -->
    <div class="profile-info">
        <h2>My Profile</h2>
        <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['firstname'] . " " . $user['lastname']); ?></p>
        <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($user['dob']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
    </div>

    <!-- Dashboard Options with Information -->
    <div class="dashboard-options">
        <h2>My E-Tickets</h2>
        <!--<?php if ($etickets_result->num_rows > 0): ?>
            <p><strong>Tickets:</strong> <?php while($ticket = $etickets_result->fetch_assoc()) {
                echo "Ticket ID: " . $ticket['ticket_id'] . "<br>";
            } ?></p>
        <?php else: ?>
            <p>No e-tickets found.</p>
        <?php endif; ?>>

        <h2>My Bookings</h2>
       >!-- <?php if ($bookings_result->num_rows > 0): ?>
            <p><strong>Bookings:</strong> <?php while($booking = $bookings_result->fetch_assoc()) {
                echo "Booking ID: " . $booking['booking_id'] . "<br>";
            } ?></p>
        <?php else: ?>
            <p>No bookings found.</p>
        <?php endif; ?>>
    </div>

    <!-- Edit Profile Button -->
    <a href="edit_profile.php" class="btn-edit-profile">Edit My Profile</a>

    <!-- Back to Dashboard -->
    <div class="back-link">
        <a href="index1.php">Back to Dashboard</a>
    </div>
</div>

</body>
</html>
