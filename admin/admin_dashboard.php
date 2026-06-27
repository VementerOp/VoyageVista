<?php
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
    header("Location: login.php"); // Redirect non-admin users to login
    exit();
}

include 'db_config.php';
include 'navbar_general.php';

// --------------------------
// DELETE OPERATIONS
// --------------------------
if (isset($_GET['delete_user'])) {
    $user_id = $_GET['delete_user'];
    $conn->query("DELETE FROM users WHERE user_id = $user_id");
    header("Location: admin_dashboard.php");
    exit();
}

if (isset($_GET['delete_booking'])) {
    $booking_id = $_GET['delete_booking'];
    $conn->query("DELETE FROM tour_bookings WHERE booking_id = $booking_id");
    header("Location: admin_dashboard.php");
    exit();
}

if (isset($_GET['delete_guide'])) {
    $guide_id = $_GET['delete_guide'];
    $conn->query("DELETE FROM guides WHERE guide_id = $guide_id");
    header("Location: admin_dashboard.php");
    exit();
}

// --------------------------
// HANDLE UPDATING GUIDE (Edit functionality)
// --------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_guide'])) {
    $guide_id    = $_POST['guide_id'];
    $availability = $_POST['availability'];
    $conn->query("UPDATE guides SET availability = '$availability' WHERE guide_id = $guide_id");
    header("Location: admin_dashboard.php");
    exit();
}

// --------------------------
// HANDLE ADDING A NEW GUIDE
// --------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_guide'])) {
    $guide_name   = $_POST['guide_name'];
    $experience   = $_POST['experience'];
    $location     = $_POST['location'];
    $languages    = $_POST['languages'];
    $price_per_day = $_POST['price_per_day'];
    $availability = $_POST['availability']; // 0 or 1

    if (!empty($guide_name) && !empty($experience) && !empty($location) && !empty($languages) && !empty($price_per_day)) {
        $conn->query("INSERT INTO guides (name, experience, location, languages, price_per_day, availability) VALUES ('$guide_name', '$experience', '$location', '$languages', '$price_per_day', '$availability')");
        header("Location: admin_dashboard.php");
        exit();
    }
}

// --------------------------
// FETCH TOTAL REVENUE
// --------------------------
$result = $conn->query("SELECT SUM(amount) AS total_revenue FROM payments");
$total_revenue = $result->fetch_assoc()['total_revenue'] ?? 0;

// --------------------------
// FETCH USERS (role: user)
// --------------------------
$users = $conn->query("SELECT * FROM users WHERE role='user'");

// --------------------------
// FETCH PACKAGE BOOKINGS (Tour Packages)
// --------------------------
$bookings = $conn->query("SELECT b.booking_id, p.name AS package_name, u.username 
                          FROM tour_bookings b 
                          JOIN tour_packages p ON b.package_id = p.id 
                          JOIN users u ON b.user_id = u.user_id");

// --------------------------
// FETCH GUIDES
// --------------------------
$guides = $conn->query("SELECT * FROM guides");

// --------------------------
// IF EDITING A GUIDE, FETCH THE GUIDE DETAILS
// --------------------------
$editing = false;
$editGuide = [];
if (isset($_GET['edit_guide'])) {
    $editGuideId = $_GET['edit_guide'];
    $editResult = $conn->query("SELECT * FROM guides WHERE guide_id = $editGuideId");
    if ($editResult && $editResult->num_rows > 0) {
        $editGuide = $editResult->fetch_assoc();
        $editing = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* Global Styles */
        body {
            font-family: 'Arial', sans-serif;
            background: url('bk1.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        .dashboard-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        /* Revenue Card */
        .revenue-card {
            background: #27ae60;
            padding: 15px;
            color: white;
            border-radius: 8px;
            font-size: 20px;
            text-align: center;
            margin-bottom: 30px;
        }
        /* Dashboard Grid Layout */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        /* Full-Width Card */
        .full-width {
            grid-column: 1 / -1;
        }
        /* Card Styles */
        .card {
            background: linear-gradient(135deg, #f39c12, #e74c3c);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            color: white;
            font-size: 18px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        }
        .card h2 {
            font-size: 36px;
            margin-bottom: 20px;
        }
        .card a {
            color: white;
            text-decoration: none;
        }
        .card a:hover {
            color: #e67e22;
        }
        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        table th {
            background-color: #f39c12;
            color: white;
        }
        /* Button Styles for Delete and Edit */
        .btn {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 14px;
            text-decoration: none;
            margin-right: 5px;
            display: inline-block;
        }
        .btn-delete {
            background: red;
            color: white;
        }
        .btn-delete:hover {
            background: darkred;
        }
        .btn-edit {
            background: #34495e;
            color: white;
        }
        .btn-edit:hover {
            background: #2c3e50;
        }
        /* Guide Form Styles */
        .guide-form {
            margin-bottom: 20px;
        }
        .guide-form input[type="text"],
        .guide-form input[type="number"],
        .guide-form select {
            width: 30%;
            padding: 10px;
            margin: 5px 1.66%;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        .guide-form button {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            background: #34495e;
            color: #fff;
            cursor: pointer;
        }
        .guide-form button:hover {
            background: #2c3e50;
        }
        /* Edit Guide Form Styles (Inline) */
        .edit-guide-form {
            margin-bottom: 20px;
            background: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            text-align: left;
            color: #333;
        }
        .edit-guide-form label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
        }
        .edit-guide-form input,
        .edit-guide-form select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        .edit-guide-form button {
            margin-top: 15px;
            padding: 10px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            background: #34495e;
            color: #fff;
            cursor: pointer;
        }
        .edit-guide-form button:hover {
            background: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h1>Welcome, Admin!</h1>
        <div class="revenue-card">
            Total Revenue: ₹<?php echo number_format($total_revenue, 2); ?>
        </div>

        <!-- First Row: Manage Users & Package Bookings Side by Side -->
        <div class="dashboard-grid">
            <!-- Manage Users Section -->
            <div class="card">
                <h2>Manage Users</h2>
                <table>
                    <tr>
                        <th>User ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                    <?php while ($user = $users->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $user['user_id']; ?></td>
                        <td><?php echo $user['username']; ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td>
                            <a class="btn btn-delete" href="?delete_user=<?php echo $user['user_id']; ?>">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </div>

            <!-- Manage Package Bookings Section -->
            <div class="card">
                <h2>Manage Package Bookings</h2>
                <table>
                    <tr>
                        <th>Booking ID</th>
                        <th>Package Name</th>
                        <th>Username</th>
                        <th>Action</th>
                    </tr>
                    <?php while ($booking = $bookings->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $booking['booking_id']; ?></td>
                        <td><?php echo $booking['package_name']; ?></td>
                        <td><?php echo $booking['username']; ?></td>
                        <td>
                            <a class="btn btn-delete" href="?delete_booking=<?php echo $booking['booking_id']; ?>">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>

        <!-- Inline Edit Guide Form (if editing) -->
        <?php if ($editing): ?>
        <div class="edit-guide-form">
            <h2>Edit Guide (ID: <?php echo $editGuide['guide_id']; ?>)</h2>
            <form method="POST" action="">
                <input type="hidden" name="guide_id" value="<?php echo $editGuide['guide_id']; ?>">
                <label for="availability">Availability:</label>
                <select name="availability" id="availability" required>
                    <option value="">Select Availability</option>
                    <option value="1" <?php if($editGuide['availability'] == 1) echo 'selected'; ?>>Available</option>
                    <option value="0" <?php if($editGuide['availability'] == 0) echo 'selected'; ?>>Unavailable</option>
                </select>
                <button type="submit" name="update_guide">Update Guide</button>
            </form>
        </div>
        <?php endif; ?>

        <!-- Second Row: Manage Guides Section (Full Width) -->
        <div class="card full-width">
            <h2>Manage Guides</h2>
            <!-- Add New Guide Form with Extra Fields --> 
            <form class="guide-form" method="POST" action="">
                <input type="text" name="guide_name" placeholder="Guide Name" required>
                <input type="number" name="experience" placeholder="Experience (Years)" required>
                <input type="text" name="location" placeholder="Location" required>
                <input type="text" name="languages" placeholder="Languages" required>
                <input type="number" step="0.01" name="price_per_day" placeholder="Price per Day" required>
                <select name="availability" required>
                    <option value="">Select Availability</option>
                    <option value="1">Available</option>
                    <option value="0">Unavailable</option>
                </select>
                <button type="submit" name="add_guide">Add Guide</button>
            </form>
            <!-- Display Guides Table with Edit Option --> 
            <table>
                <tr>
                    <th>Guide ID</th>
                    <th>Guide Name</th>
                    <th>Experience</th>
                    <th>Location</th>
                    <th>Languages</th>
                    <th>Price per Day</th>
                    <th>Availability</th>
                    <th>Action</th>
                </tr>
                <?php while ($guide = $guides->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $guide['guide_id']; ?></td>
                    <td><?php echo $guide['name']; ?></td>
                    <td><?php echo $guide['experience']; ?> years</td>
                    <td><?php echo $guide['location']; ?></td>
                    <td><?php echo $guide['languages']; ?></td>
                    <td>₹<?php echo number_format($guide['price_per_day'], 2); ?></td>
                    <td><?php echo ($guide['availability'] == 1) ? 'Available' : 'Unavailable'; ?></td>
                    <td>
                        <a class="btn btn-delete" href="?delete_guide=<?php echo $guide['guide_id']; ?>">Delete</a>
                        <a class="btn btn-edit" href="?edit_guide=<?php echo $guide['guide_id']; ?>">Edit</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div> <!-- End dashboard-container -->
</body>
</html>
