<?php
$is_invalid = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mysqli = require DIR . "/database.php";
    
    // Use prepared statements for better security
    $stmt = $mysqli->prepare("SELECT * FROM user_info WHERE email = ?");
    $stmt->bind_param("s", $_POST["email"]);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the query executed successfully
    if (!$result) {
        die("Query failed: " . $mysqli->error);
    }
    
    $user = $result->fetch_assoc();
    if ($user) {
        if (password_verify($_POST["password"], $user["password_hash"])) {
            session_start();  // session_start() should be at the top of the script
            session_regenerate_id();
            $_SESSION["user_id"] = $user["id"];
            header("Location: ../home.php");
            exit;
        }
    }
    $is_invalid = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in</title>
    <link href="https://fonts.googleapis.com/css?family=Ubuntu" rel="stylesheet">
    <style>
        /* Global styles */
        body {
            font-family: 'Ubuntu', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Container for the login form */
        .main {
            background-color: #fff;
            border-radius: 8px;
            padding: 30px;
            width: 300px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Title of the login form */
        .sign {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
            color: #333;
        }

        /* Styling for form input fields */
        .input, .un, .pass {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            background-color: #f9f9f9;
        }

        .input:focus, .un:focus, .pass:focus {
            border-color: #007bff;
            outline: none;
        }

        /* Submit button styles */
        .submit {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            border: none;
            color: white;
            font-size: 16px;
            cursor: pointer;
            border-radius: 4px;
        }

        .submit:hover {
            background-color: #0056b3;
        }

        /* Styling for invalid login message */
        em {
            color: red;
            font-size: 14px;
            display: block;
            text-align: center;
            margin-bottom: 10px;
        }

        /* Forgot password link styles */
        .forgot {
            font-size: 14px;
            text-align: center;
        }

        .forgot a {
            color: #007bff;
            text-decoration: none;
        }

        .forgot a:hover {
            text-decoration: underline;
        }

        /* Responsive design for mobile view */
        @media screen and (max-width: 600px) {
            .main {
                width: 80%;
            }
        }
    </style>
</head>
<body>
    <div class="main">
        <p class="sign" align="center">Log in</p>
        <?php if ($is_invalid): ?>
            <em>Invalid login</em>
        <?php endif; ?>
        <form class="form1" method="post">
            <input class="un" type="text" align="center" name="email" placeholder="Email" id="email" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>">
            <input class="pass" type="password" id="password" align="center" name="password" placeholder="Password">
            <button class="submit" type="submit" align="center">Sign in</button>
            <p class="forgot" align="center"><a href="#">Forgot Password?</a></p>
        </form>
    </div>
</body>
</html>
