<?php
session_start();
include 'navbar_general.php';
// Ensure only admin can access this page
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit();
}

include 'db_config.php';
// include 'navbar_general.php'; // Uncomment if you have a navbar

// Handle reply submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_submit'])) {
    $query_id = $_POST['query_id'];
    $reply_text = $conn->real_escape_string($_POST['reply_text']);

    // Update the reply and set reply_date to current timestamp
    $sql_update = "UPDATE user_queries 
                   SET reply = '$reply_text', reply_date = NOW() 
                   WHERE query_id = $query_id";
    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('Reply sent successfully!'); window.location.href='admin_query.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

// Fetch all user queries
$sql = "SELECT query_id, full_name, email, query, query_date, reply, reply_date 
        FROM user_queries 
        ORDER BY query_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Queries - Admin</title>
    <style>
        /* 
         * Global Body & Background 
         */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: url('bk1.jpg') no-repeat center center fixed; /* Update image path if needed */
            background-size: cover;
            color: #333;
        }

        /*
         * Header 
         */
        .header {
            background: rgba(0, 0, 0, 0.6);
            text-align: center;
            padding: 40px 0;
            color: #fff;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
        }
        .header h1 {
            margin: 0;
            font-size: 36px;
            letter-spacing: 1.5px;
        }

        /*
         * Main Container
         */
        .container {
            width: 90%;
            max-width: 1100px;
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(3px);
            padding: 30px;
        }

        /*
         * Table Styles
         */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th,
        table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }
        table th {
            background-color: #333;
            color: #fff;
            font-weight: 600;
        }
        table tr:nth-child(even) {
            background-color: rgba(0, 0, 0, 0.03);
        }

        /*
         * Buttons
         */
        .btn {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            margin-right: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn-reply {
            background-color: #34495e;
            color: #fff;
            border: none;
        }
        .btn-reply:hover {
            background-color: #2c3e50;
        }

        /*
         * Reply Form (Toggle)
         */
        .reply-row {
            display: none; /* hidden by default */
        }
        .reply-form {
            background: #ecf0f1;
            border-radius: 4px;
            padding: 15px;
            margin-top: 10px;
        }
        .reply-form textarea {
            width: 100%;
            height: 70px;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
            resize: vertical;
            font-family: 'Arial', sans-serif;
        }
        .reply-form button {
            margin-top: 10px;
            background-color: #27ae60;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
        }
        .reply-form button:hover {
            background-color: #1e8449;
        }
    </style>
</head>
<body>
    <!-- Optional header section -->
    <div class="header">
        <h1>User Queries - Admin Panel</h1>
    </div>

    <!-- Main container -->
    <div class="container">
        <h2>All Queries</h2>
        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Query ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Query</th>
                    <th>Query Date</th>
                    <th>Reply</th>
                    <th>Reply Date</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['query_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($row['query'])); ?></td>
                        <td><?php echo $row['query_date']; ?></td>
                        <td>
                            <?php 
                                if (!empty($row['reply'])) {
                                    echo nl2br(htmlspecialchars($row['reply']));
                                } else {
                                    echo "<em>No reply yet</em>";
                                }
                            ?>
                        </td>
                        <td>
                            <?php echo !empty($row['reply_date']) ? $row['reply_date'] : 'N/A'; ?>
                        </td>
                        <td>
                            <button class="btn btn-reply" onclick="toggleReplyForm(<?php echo $row['query_id']; ?>)">Reply/Edit</button>
                        </td>
                    </tr>
                    <!-- Hidden row for reply form -->
                    <tr id="reply-row-<?php echo $row['query_id']; ?>" class="reply-row">
                        <td colspan="8">
                            <form class="reply-form" method="POST" action="">
                                <input type="hidden" name="query_id" value="<?php echo $row['query_id']; ?>">
                                <textarea name="reply_text" placeholder="Type your reply here..."><?php echo htmlspecialchars($row['reply']); ?></textarea>
                                <button type="submit" name="reply_submit">Send Reply</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No queries found.</p>
        <?php endif; ?>
    </div>

    <script>
        function toggleReplyForm(queryId) {
            var row = document.getElementById('reply-row-' + queryId);
            if (row.style.display === 'none' || row.style.display === '') {
                row.style.display = 'table-row';
            } else {
                row.style.display = 'none';
            }
        }
    </script>
</body>
</html>
