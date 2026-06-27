<?php
session_start();
include 'db_config.php'; // Include your database configuration file
include 'navbar_general.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details from the database
$query = "SELECT first_name, last_name, email, address_line1, address_line2, dob FROM users WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}

// Update profile logic
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_profile'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $address_line1 = $_POST['address_line1'];
    $address_line2 = $_POST['address_line2'];
    $dob = $_POST['dob'];

    $update_query = "UPDATE users SET first_name = ?, last_name = ?, email = ?, address_line1 = ?, address_line2 = ?, dob = ? WHERE user_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ssssssi", $first_name, $last_name, $email, $address_line1, $address_line2, $dob, $user_id);

    if ($stmt->execute()) {
        header("Location: profile.php?success=Profile updated successfully");
        exit();
    } else {
        echo "Error updating profile: " . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - VoyageVista</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: url('bk1.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }

        .header {
            background: rgba(0, 0, 0, 0.7);
            color: white;
            text-align: center;
            padding: 40px 0;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
        }

        .header h1 {
            margin: 0;
            font-size: 36px;
            letter-spacing: 1.5px;
        }

        .container {
            width: 80%;
            margin: 40px auto;
            padding: 40px;
            background-color: rgba(0, 0, 0, 0.8);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px); /* Blurred background effect */
        }

        .profile-card {
            background-color: #2c3e50;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .profile-card h2 {
            color: #f39c12;
            font-size: 28px;
            margin-bottom: 15px;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7);
        }

        .profile-card p {
            font-size: 18px;
            line-height: 1.8;
            color: white;
            margin-bottom: 10px;
        }

        .profile-card p strong {
            color: #f39c12;
        }

        .btn-container {
            text-align: center;
            margin-top: 20px;
        }

        .btn {
            background-color: #007bff;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        #update-form {
            display: none;
            margin-top: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-size: 16px;
            font-weight: bold;
            color: #f39c12; /* Golden yellow color for labels */
            display: block;
            margin-bottom: 8px;
        }

        input[type="text"], input[type="email"], input[type="date"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            background-color: #f9f9f9;
        }

        input[type="text"]:focus, input[type="email"]:focus, input[type="date"]:focus {
            border-color: #007bff;
            background-color: #e9f1fe;
        }

        button[type="submit"] {
            background-color: #28a745;
            color: white;
            font-size: 18px;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: #218838;
        }

        .back-btn {
            background-color: #e74c3c;
            color: white;
            padding: 12px 25px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 30px;
        }

        .back-btn:hover {
            background-color: #c0392b;
        }

        .footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px 0;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>My Profile</h1>
    </div>

    <div class="container">
        <!-- Profile Card -->
        <div class="profile-card" id="my-profile-section">
      
            <p><strong>First Name:</strong> <?php echo htmlspecialchars($user['first_name']); ?></p>
            <p><strong>Last Name:</strong> <?php echo htmlspecialchars($user['last_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Address Line 1:</strong> <?php echo htmlspecialchars($user['address_line1']); ?></p>
            <p><strong>Address Line 2:</strong> <?php echo htmlspecialchars($user['address_line2']); ?></p>
            <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($user['dob']); ?></p>
        </div>

        <div class="btn-container" id="edit-btn-container">
            <button class="btn" onclick="showEditForm()">Edit Profile</button>
        </div>

        <!-- Update Profile Form -->
        <form id="update-form" method="POST" action="">
            <div class="form-group">
                <label for="first_name">First Name:</label>
                <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="last_name">Last Name:</label>
                <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="address_line1">Address Line 1:</label>
                <input type="text" id="address_line1" name="address_line1" value="<?php echo htmlspecialchars($user['address_line1']); ?>" required>
            </div>
            <div class="form-group">
                <label for="address_line2">Address Line 2:</label>
                <input type="text" id="address_line2" name="address_line2" value="<?php echo htmlspecialchars($user['address_line2']); ?>">
            </div>
            <div class="form-group">
                <label for="dob">Date of Birth:</label>
                <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($user['dob']); ?>" required>
            </div>
            <button type="submit" class="btn" name="update_profile">Update Profile</button>
        </form>

        <!-- Back Button -->
        <button class="back-btn" onclick="window.location.href = '<?php echo isset($_POST['update_profile']) ? 'profile.php' : 'index1.php'; ?>'">Back</button>
    </div>

    <div class="footer">
        <p>&copy; 2025 VoyageVista. All rights reserved.</p>
    </div>

    <script>
        function showEditForm() {
            // Hide the My Profile section and show the edit form
            document.getElementById('my-profile-section').style.display = 'none';
            document.getElementById('edit-btn-container').style.display = 'none';
            document.getElementById('update-form').style.display = 'block';
        }
    </script>

</body>
</html>
