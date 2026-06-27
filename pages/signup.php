<?php
include 'navbar_general.php';
include 'db_config.php'; // Include database configuration

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'] ?? ''; // Handle last name being optional
    $username = $_POST['username'];
    $email = $_POST['email'];
    $dob = $_POST['dob'];
    $address_line1 = $_POST['address_line1'];
    $address_line2 = $_POST['address_line2'];
    $postal_code = $_POST['postal_code'];
    $phone_number = $_POST['phone_number'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hashing password

    // Check if the username already exists
    $sql_check = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql_check);

    if ($result->num_rows > 0) {
        echo "<script>alert('Username already exists. Please choose a different username.'); window.location.href='signup.php';</script>";
    } else {
        // SQL query to insert the data into the users table
        $sql = "INSERT INTO users (first_name, last_name, username, email, dob, address_line1, address_line2, postal_code, phone_number, password)
                VALUES ('$first_name', '$last_name', '$username', '$email', '$dob', '$address_line1', '$address_line2', '$postal_code', '$phone_number', '$password')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Account created successfully!'); window.location.href='login.php';</script>";
        } else {
            echo "<script>alert('Error: " . $sql . "<br>" . $conn->error . "');</script>";
        }
    }

    // Close the database connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <style>
        /* General Body Styling */
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            background-color: #f4f4f4;
        }
        /* Signup Container */
        .signup-container {
            background-color: rgba(0, 0, 0, 0.8);
            padding: 40px 50px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 700px;
            margin: 50px auto;
            position: relative;
            backdrop-filter: blur(5px);
        }
        /* Heading Styling */
        .signup-container h1 {
            font-size: 2.5rem;
            color: #f39c12;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);
            margin-bottom: 30px;
            font-weight: bold;
        }
        /* Input Fields */
        .signup-container label {
            display: block;
            font-size: 1.1rem;
            margin-bottom: 8px;
            text-align: left;
            font-weight: bold;
            color: white;
        }
        .signup-container input[type="text"],
        .signup-container input[type="email"],
        .signup-container input[type="password"],
        .signup-container input[type="date"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1.1rem;
            background-color: #f9f9f9;
            transition: border-color 0.3s ease;
        }
        /* Using type="text" for postal_code and phone_number for better validation */
        .signup-container input.postal,
        .signup-container input.phone {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1.1rem;
            background-color: #f9f9f9;
            transition: border-color 0.3s ease;
        }
        .signup-container input[type="text"]:focus,
        .signup-container input[type="email"]:focus,
        .signup-container input[type="password"]:focus,
        .signup-container input[type="date"]:focus,
        .signup-container input.postal:focus,
        .signup-container input.phone:focus {
            border-color: #f39c12;
            outline: none;
        }
        /* Error Message Styling */
        .error-message {
            color: red;
            margin-top: 5px;
            font-size: 1rem;
            text-align: left;
        }
        /* Button Styling */
        .signup-container button {
            width: 100%;
            padding: 15px;
            background-color: #f39c12;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .signup-container button:hover {
            background-color: #e67e22;
        }
        /* Link Styling */
        .signup-container a {
            display: block;
            margin-top: 25px;
            color: #f39c12;
            font-size: 1.1rem;
            text-decoration: none;
        }
        .signup-container a:hover {
            text-decoration: underline;
        }
        /* Responsive Styles */
        @media (max-width: 768px) {
            .signup-container {
                padding: 30px 20px;
                max-width: 90%;
            }
        }
        @media (max-width: 500px) {
            .signup-container h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h1>Create Your Account</h1>
        <form method="POST" action="" onsubmit="return validateForm()">
            <label for="first_name">First Name: <span style="color: red;">*</span></label>
            <input type="text" id="first_name" name="first_name" required>
            <div id="first_name_error" class="error-message"></div><br>

            <label for="last_name">Last Name: (Optional)</label>
            <input type="text" id="last_name" name="last_name">
            <div id="last_name_error" class="error-message"></div><br>

            <label for="username">Username: <span style="color: red;">*</span></label>
            <input type="text" id="username" name="username" required>
            <div id="username_error" class="error-message"></div><br>

            <label for="email">Email: <span style="color: red;">*</span></label>
            <input type="email" id="email" name="email" required>
            <div id="email_error" class="error-message"></div><br>

            <label for="dob">Date of Birth: <span style="color: red;">*</span></label>
            <input type="date" id="dob" name="dob" required>
            <div id="dob_error" class="error-message"></div><br>

            <label for="address_line1">Address Line 1: <span style="color: red;">*</span></label>
            <input type="text" id="address_line1" name="address_line1" required>
            <div id="address_line1_error" class="error-message"></div><br>

            <label for="address_line2">Address Line 2:</label>
            <input type="text" id="address_line2" name="address_line2">
            <div id="address_line2_error" class="error-message"></div><br>

            <label for="postal_code">Postal Code: <span style="color: red;">*</span></label>
            <input type="text" class="postal" id="postal_code" name="postal_code" required>
            <div id="postal_code_error" class="error-message"></div><br>

            <label for="phone_number">Phone Number: <span style="color: red;">*</span></label>
            <input type="text" class="phone" id="phone_number" name="phone_number" required>
            <div id="phone_number_error" class="error-message"></div><br>

            <label for="password">Password: <span style="color: red;">*</span></label>
            <input type="password" id="password" name="password" required>
            <div id="password_error" class="error-message"></div><br>

            <button type="submit">Signup</button>
        </form>
        <a href="login.php">Already have an account? Login</a>
    </div>

  <script>
    function validateForm() {
        let isValid = true;

        // Clear previous error messages
        document.querySelectorAll(".error-message").forEach(element => element.textContent = '');

        // Validate First Name
        const firstName = document.getElementById("first_name").value.trim();
        if (!/^[a-zA-Z]+$/.test(firstName)) {
            document.getElementById("first_name_error").textContent = "First Name must contain only alphabets.";
            isValid = false;
        }

        // Validate Last Name (optional)
        const lastName = document.getElementById("last_name").value.trim();
        if (lastName && !/^[a-zA-Z]+$/.test(lastName)) {
            document.getElementById("last_name_error").textContent = "Last Name must contain only alphabets.";
            isValid = false;
        }

        // Validate Username
        const username = document.getElementById("username").value.trim();
        if (!/^[a-zA-Z0-9_]+$/.test(username)) {
            document.getElementById("username_error").textContent = "Username must contain only alphabets, numbers, and underscores.";
            isValid = false;
        }

        // Validate Email
        const email = document.getElementById("email").value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        console.log("Email Entered:", email); // Debugging
        if (!emailRegex.test(email)) {
            document.getElementById("email_error").textContent = "Please enter a valid email address.";
            isValid = false;
        }

        // Validate Date of Birth (should not be today or future date)
        const dob = document.getElementById("dob").value;
        const today = new Date().toISOString().split("T")[0];
        console.log("DOB Entered:", dob); // Debugging
        if (dob >= today) {
            document.getElementById("dob_error").textContent = "Date of Birth cannot be today or a future date.";
            isValid = false;
        }

        // Validate Address Line 1
        const address1 = document.getElementById("address_line1").value.trim();
        if (address1.length < 3) {
            document.getElementById("address_line1_error").textContent = "Address Line 1 must have at least 3 characters.";
            isValid = false;
        }

        // Validate Postal Code (5 or 6 digits)
        const postalCode = document.getElementById("postal_code").value.trim();
        console.log("Postal Code Entered:", postalCode); // Debugging
        if (!/^\d{5,6}$/.test(postalCode)) {
            document.getElementById("postal_code_error").textContent = "Postal Code must be a valid number (5-6 digits).";
            isValid = false;
        }

        // Validate Phone Number (10 digits)
        const phoneNumber = document.getElementById("phone_number").value.trim();
        console.log("Phone Number Entered:", phoneNumber); // Debugging
        if (!/^\d{10}$/.test(phoneNumber)) {
            document.getElementById("phone_number_error").textContent = "Phone Number must be exactly 10 digits.";
            isValid = false;
        }

        // Validate Password (min 6 chars)
        const password = document.getElementById("password").value;
        if (password.length < 6) {
            document.getElementById("password_error").textContent = "Password must be at least 6 characters long.";
            isValid = false;
        }

        return isValid;
    }
</script>


</body>
</html>
