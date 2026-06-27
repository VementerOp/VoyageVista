<?php
session_start();
include 'navbar_general.php';
include 'db_config.php'; // Include database configuration

$message = ""; // Placeholder for success or error messages

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Login form processing
    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Fetch user data from the database
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Verify the password
            if (password_verify($password, $user['password'])) {
                if ($user['role'] === 'admin') {
                    // Set session variables for admin login
                    $_SESSION['admin_id'] = $user['user_id'];
                    $_SESSION['admin_username'] = $user['username'];

                    header("Location: admin_dashboard.php"); // Redirect to the admin dashboard
                    exit();
                } else {
                    // Set session variables for regular user login
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['username'] = $user['username'];
                    header("Location: index1.php"); // Redirect to the home page
                    exit();
                }
            } else {
                $message = "<p style='color: red;'>Invalid password!</p>";
            }
        } else {
            $message = "<p style='color: red;'>No user found with that username!</p>";
        }
        $stmt->close();
    }
    // Password reset processing
    elseif (isset($_POST['reset'])) {
        $username = $_POST['reset_username'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Check if the username exists in the database
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            if ($new_password === $confirm_password) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                // Update the password in the database
                $query = "UPDATE users SET password = ? WHERE username = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ss", $hashed_password, $username);
                if ($stmt->execute()) {
                    $message = "<p style='color: green;'>Password reset successful! You can now log in.</p>";
                } else {
                    $message = "<p style='color: red;'>Failed to reset password. Please try again.</p>";
                }
                $stmt->close();
            } else {
                $message = "<p style='color: red;'>Passwords do not match!</p>";
            }
        } else {
            $message = "<p style='color: red;'>No user found with that username!</p>";
        }
if ($login_successful) {
    $_SESSION['loggedin'] = true;
    $_SESSION['user_id'] = $user_id;  // Store any other necessary user data
    header("Location: index1.php");  // Redirect to the home page after login
    exit();
}
        $stmt->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        /* General Body Styling */
        /* General Body Styling */
body {
    margin: 0;
    font-family: 'Arial', sans-serif;
    background: url('background.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
}

/* Container */
.container {
    background-color: rgba(0, 0, 0, 0.8); /* Solid black background with opacity */
    padding: 40px 50px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    text-align: center;
    width: 100%;
    max-width: 400px;
    position: relative;
    backdrop-filter: blur(5px); /* Blurred background for a modern matte effect */
}

/* Message Styling */
.message {
    margin-bottom: 15px;
    font-size: 14px;
}

/* Heading Styling */
.container h1 {
    margin-bottom: 20px;
    font-size: 30px;
    color: #f39c12; /* Golden yellow for a warm, attractive color */
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7); /* Added text shadow */
}

/* Input Groups */
.container label {
    display: block;
    text-align: left;
    margin-bottom: 5px;
    font-size: 14px;
    color: white; /* White text for better contrast */
}

.container input {
    width: 100%;
    padding: 12px; /* Increase padding to make the textboxes larger */
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
    transition: border-color 0.3s;
}

.container input:focus {
    border-color: #f39c12;
    outline: none;
}

/* Buttons */
.container button {
    width: 100%; /* Makes the button as wide as the input fields */
    padding: 12px; /* Same padding as input fields for uniformity */
    background: #f39c12; /* Golden yellow for button */
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.container button:hover {
    background: #e67e22; /* Darker golden color on hover */
}

/* Paragraph and Links */
.container p {
    font-size: 14px;
    margin-top: 10px;
}

.toggle-link {
    color: #f39c12;
    cursor: pointer;
    text-decoration: underline;
}

/* Responsiveness */
@media (max-width: 768px) {
    .container {
        padding: 30px 20px;
    }

    .container h1 {
        font-size: 25px;
    }
}

@media (max-width: 500px) {
    .container {
        padding: 20px 15px;
    }

    .container h1 {
        font-size: 22px;
    }
}
    </style>
    <script>
        function toggleForms(targetForm) {
            const forms = ['login-form', 'reset-form'];

            forms.forEach(form => {
                document.getElementById(form).style.display = form === targetForm ? 'block' : 'none';
            });
        }
    </script>
</head>
<body>
    <div class="container">
        <!-- Display Message -->
        <div class="message">
            <?php echo $message; ?>
        </div>

        <h1>Login</h1>
        <form id="login-form" method="POST" action="">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>

            <button type="submit" name="login">Login</button>
        </form>

        <form id="reset-form" method="POST" action="" style="display: none;">
            <label for="reset_username">Username</label>
            <input type="text" id="reset_username" name="reset_username" placeholder="Enter your username" required>

            <label for="new_password">New Password</label>
            <input type="password" id="new_password" name="new_password" placeholder="Enter new password" required>

            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>

            <button type="submit" name="reset">Reset Password</button>
        </form>

        <p>
            <span class="toggle-link" onclick="toggleForms('reset-form')">Forgot Password?</span> |
            <a href="signup.php" class="toggle-link">Don't have an account? Sign Up</a>
        </p>
    </div>
</body>
</html>
