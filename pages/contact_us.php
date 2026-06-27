<?php
session_start();
include 'navbar_general.php';
include 'db_config.php';

$isLoggedIn = isset($_SESSION['user_id']);
$user_id = $isLoggedIn ? $_SESSION['user_id'] : null;

// If the user is logged in and email is not set, fetch it from the database
if ($isLoggedIn && !isset($_SESSION['email'])) {
    $resultUser = $conn->query("SELECT email, CONCAT(first_name, ' ', last_name) AS full_name FROM users WHERE user_id = $user_id");
    if ($resultUser && $resultUser->num_rows > 0) {
        $rowUser = $resultUser->fetch_assoc();
        $_SESSION['email'] = $rowUser['email'];
        $_SESSION['full_name'] = $rowUser['full_name'];
    }
}

$userEmail = $_SESSION['email'] ?? '';
$userFullName = $_SESSION['full_name'] ?? '';

// Handle form submission for new query
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_query'])) {
    // If user is logged in, override the full_name and email with session data
    $fullName = $isLoggedIn ? $userFullName : $_POST['full_name'];
    $email = $isLoggedIn ? $userEmail : $_POST['email'];
    $queryText = $_POST['query'];

    // Build the INSERT query; if logged in, store user_id as well.
    if ($isLoggedIn) {
        $sql = "INSERT INTO user_queries (user_id, full_name, email, query, query_date) 
                VALUES ($user_id, '$fullName', '$email', '$queryText', NOW())";
    } else {
        $sql = "INSERT INTO user_queries (full_name, email, query, query_date) 
                VALUES ('$fullName', '$email', '$queryText', NOW())";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert success'>Your query has been submitted successfully. We will get back to you soon!</div>";
    } else {
        echo "<div class='alert error'>Error: " . $conn->error . "</div>";
    }
}

// Fetch user's queries if logged in (using email as identifier)
$userQueries = [];
if ($isLoggedIn && !empty($userEmail)) {
    $sqlFetch = "SELECT query_id, query, query_date, reply, reply_date 
                 FROM user_queries 
                 WHERE email = '$userEmail'
                 ORDER BY query_date DESC";
    $result = $conn->query($sqlFetch);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $userQueries[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - VoyageVista</title>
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
            text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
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
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            backdrop-filter: blur(5px);
        }
        .section {
            margin-bottom: 30px;
        }
        .section h2, .section h3 {
            color: #f39c12;
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: bold;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
        }
        .section p {
            font-size: 18px;
            line-height: 1.8;
            color: #ecf0f1;
            font-weight: 400;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
        }
        .form-container {
            background-color: rgba(0, 0, 0, 0.85);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.6);
            margin-bottom: 40px;
        }
        .form-container h3 {
            margin-bottom: 15px;
            color: #f39c12;
            font-size: 24px;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
        }
        .form-container input,
        .form-container textarea,
        .form-container button {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .form-container input,
        .form-container textarea {
            background-color: rgba(255, 255, 255, 0.7);
            color: #333;
        }
        .form-container input:focus,
        .form-container textarea:focus {
            border-color: #f39c12;
            background-color: rgba(255, 255, 255, 0.9);
        }
        .form-container button {
            background-color: #f39c12;
            color: white;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
        }
        .form-container button:hover {
            background-color: #e67e22;
        }
        .alert {
            padding: 10px;
            margin-bottom: 20px;
            text-align: center;
            border-radius: 5px;
        }
        .success {
            background-color: #27ae60;
            color: white;
        }
        .error {
            background-color: #e74c3c;
            color: white;
        }
        .user-queries {
            margin-top: 20px;
            background-color: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 8px;
        }
        .user-queries h3 {
            margin-bottom: 15px;
            color: #f39c12;
            font-size: 24px;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
        }
        .queries-table {
            width: 100%;
            border-collapse: collapse;
        }
        .queries-table th, .queries-table td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
            background-color: rgba(255, 255, 255, 0.8);
            color: #333;
        }
        .queries-table th {
            background-color: #333;
            color: #fff;
        }
        .no-queries {
            font-style: italic;
            color: #eee;
            margin-top: 10px;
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
            text-align: center;
        }
        .back-btn:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Contact Us</h1>
    </div>

    <div class="container">
        <div class="section">
            <h2>We'd love to hear from you!</h2>
            <p>If you have any questions, suggestions, or need assistance, feel free to get in touch with us.</p>
            <p>Our office is located in Dombivli, and we're always happy to assist you!</p>
        </div>

        <div class="section">
            <div class="form-container">
                <h3>Submit Your Query</h3>
                <form method="POST" action="">
                    <!-- If user is logged in, optionally hide full name and email fields -->
                    <?php if (!$isLoggedIn): ?>
                        <input type="text" name="full_name" placeholder="Full Name" required>
                        <input type="email" name="email" placeholder="Email Address" required>
                    <?php else: ?>
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($userFullName); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($userEmail); ?></p>
                    <?php endif; ?>
                    <textarea name="query" rows="5" placeholder="Your Query" required></textarea>
                    <button type="submit" name="submit_query">Send Query</button>
                </form>
            </div>
        </div>

        <!-- Display User's Queries & Replies if logged in -->
        <?php if ($isLoggedIn && !empty($userEmail)): ?>
            <div class="section user-queries">
                <h3>Your Submitted Queries</h3>
                <?php if (!empty($userQueries)): ?>
                    <table class="queries-table">
                        <tr>
                            <th>Query</th>
                            <th>Query Date</th>
                            <th>Admin Reply</th>
                            <th>Reply Date</th>
                        </tr>
                        <?php foreach ($userQueries as $q): ?>
                            <tr>
                                <td><?php echo nl2br(htmlspecialchars($q['query'])); ?></td>
                                <td><?php echo $q['query_date']; ?></td>
                                <td>
                                    <?php 
                                        if (!empty($q['reply'])) {
                                            echo nl2br(htmlspecialchars($q['reply']));
                                        } else {
                                            echo "<em>No reply yet</em>";
                                        }
                                    ?>
                                </td>
                                <td><?php echo !empty($q['reply_date']) ? $q['reply_date'] : 'N/A'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p class="no-queries">You haven't submitted any queries yet.</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="section user-queries">
                <p style="color: #fff;">
                    <strong>Note:</strong> Please <a href="login.php" style="color: #f39c12;">log in</a> to view your submitted querieres and replies.
                </p>
            </div>
        <?php endif; ?>

        <button class="back-btn" onclick="window.location.href = 'index1.php'">Back</button>
    </div>
</body>
</html>
