<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);

// Check if admin or user is logged in
$is_admin = isset($_SESSION['admin_id']);
$is_user  = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Remove any extra space above the navbar */
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
        }

        /* Navbar Styling */
        .navbar {
            display: flex;
            justify-content: center;
            background-color: rgba(0, 0, 0, 0.8);
            padding: 15px 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }

        .navbar ul {
            list-style: none;
            display: flex;
            gap: 25px;
            padding: 0;
        }

        .navbar li {
            display: inline-block;
        }

        .navbar a {
            text-decoration: none;
            color: white;
            font-size: 17px;
            font-weight: 500;
            padding: 8px 15px;
            transition: color 0.3s ease, border-bottom 0.3s ease;
        }

        .navbar a:hover {
            color: #00aaff;
            border-bottom: 2px solid #00aaff;
        }

        /* Active Page Styling */
        .navbar a.active {
            color: #f39c12;
            font-weight: bold;
            border-bottom: 2px solid #f39c12;
        }

        /* Responsive Styling */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: center;
            }
            .navbar ul {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <ul>
            <li><a href="index1.php" class="<?php echo ($current_page == 'index1.php') ? 'active' : ''; ?>">Home</a></li>
            <li><a href="about_us.php" class="<?php echo ($current_page == 'about_us.php') ? 'active' : ''; ?>">About Us</a></li>
            <li><a href="contact_us.php" class="<?php echo ($current_page == 'contact_us.php') ? 'active' : ''; ?>">Contact Us</a></li>

            <?php if ($is_admin): ?>
                <!-- If admin is logged in, show Admin Dashboard link -->
                <li><a href="admin_dashboard.php" class="<?php echo ($current_page == 'admin_dashboard.php') ? 'active' : ''; ?>">Admin Dashboard</a></li>
		<li><a href="admin_query.php" class="<?php echo ($current_page == 'admin_query.php') ? 'active' : ''; ?>">Queries</a></li>
                <li><a href="logout.php" class="<?php echo ($current_page == 'logout.php') ? 'active' : ''; ?>">Logout</a></li>
            <?php elseif ($is_user): ?>
                <!-- If regular user is logged in, show their options -->
                <li><a href="profile.php" class="<?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">Profile</a></li>
                <li><a href="view_bookings.php" class="<?php echo ($current_page == 'view_bookings.php') ? 'active' : ''; ?>">View Bookings</a></li>
                <li><a href="logout.php" class="<?php echo ($current_page == 'logout.php') ? 'active' : ''; ?>">Logout</a></li>
            <?php else: ?>
                <!-- If no one is logged in, show login/signup links -->
                <li><a href="login.php" class="<?php echo ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a></li>
                <li><a href="signup.php" class="<?php echo ($current_page == 'signup.php') ? 'active' : ''; ?>">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var navbar = document.querySelector('.navbar');
            if (navbar && getComputedStyle(navbar).position === 'fixed') {
                var navbarHeight = navbar.offsetHeight;
                document.body.style.paddingTop = navbarHeight + "px";
            }
        });
    </script>
</body>
</html>
