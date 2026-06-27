<?php
// Get the current page name
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <style>
        /* Navbar styling */
        .navbar {
            display: flex;
            justify-content: space-around;
            background-color: rgba(0, 0, 0, 0.7);
            padding: 15px 0;
        }

        .navbar ul {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        .navbar a {
            text-decoration: none;
            color: #fff;
            font-size: 16px;
            transition: color 0.3s, font-weight 0.3s;
        }

        .navbar a:hover {
            color: #00aaff;
        }

        /* Highlight the active page */
        .navbar a.active {
            color: #f39c12;
            font-weight: bold;
            border-bottom: 2px solid #f39c12;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <ul>
                <li><a href="index1.php" class="<?php echo ($current_page == 'index1.php') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="flight_new.php" class="<?php echo ($current_page == 'flight_new.php') ? 'active' : ''; ?>">Flights</a></li>
                <li><a href="train_booking.php" class="<?php echo ($current_page == 'train_booking.php') ? 'active' : ''; ?>">Trains</a></li>
                <li><a href="hotel_booking.php" class="<?php echo ($current_page == 'hotel_booking.php') ? 'active' : ''; ?>">Hotels</a></li>
                <li><a href="tour_guide.php" class="<?php echo ($current_page == 'tour_guide.php') ? 'active' : ''; ?>">Tour Guide</a></li>
                <li><a href="tour_packages.php" class="<?php echo ($current_page == 'tour_packages.php') ? 'active' : ''; ?>">Tour Packages</a></li>
            </ul>
        </nav>
    </header>
</body>
</html>
