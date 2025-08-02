<?php
// Start session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color:rgb(232, 234, 237);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .header {
            
            color: blue;
            padding: 20px;
            text-align: center;
        }

        .header h2 {
            margin: 0;
            font-weight: 700;
        }

        .header p {
            font-size: 16px;
            margin: 5px 0 0;
        }

        .main-content {
            flex-grow: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-form-container {
            background-color:rgb(235, 219, 219);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        .login-header {
            background-color: #0288d1;
            color: white;
            padding: 15px;
            border-radius: 10px 10px 0 0;
            text-align: center;
            margin-bottom: 20px;
        }

        .login-form label {
            font-size: 14px;
            color: #333;
            margin-bottom: 5px;
            display: block;
        }

        .login-form input {
            width: 100%;
            padding: 12px;
            border-radius: 25px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
            font-size: 14px;
            color: #333;
        }

        .login-form input:focus {
            border-color: #0288d1;
            outline: none;
        }

        .login-form input[type="submit"] {
            background-color: #0288d1;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .login-form input[type="submit"]:hover {
            background-color: #0277bd;
        }

        .alert {
            color: red;
            text-align: center;
            margin-top: 20px;
        }

        .footer {
            background-color: #2a3d67;
            color: white;
            text-align: center;
            padding: 10px;
            font-size: 12px;
        }
    </style>
</head>
<body>

<div class="header">
    <a href="index.php"><img src="../images/homigo.png" alt="Logo" loading="lazy"></a>

<div class="main-content">
    <div class="login-form-container">
        <div class="login-header">
            <h4>Admin Login</h4>
        </div>
        <div class="login-form">
            <p>Please enter your username and password to continue.</p>
            <form action="" method="POST">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <input type="submit" value="Login">
            </form>
        </div>
    </div>
</div>

<div class="footer">
    &copy; 2024 Homigo Homestay Booking System. All rights reserved.
</div>

<?php
// Check if POST data is submitted
if (!empty($_POST)) {
    // Include the database connection file
    include('../MysqlConnection.php');

    // Retrieve POST data and sanitize input
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    // Validate POST data
    if (empty($username) || empty($password)) {
        echo "<div class='alert'><strong>Error:</strong> Please complete all fields.</div>";
        exit;
    }

    // Query to select matching admin record from the database
    $sql = "SELECT * FROM admin WHERE username='$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    // Check if query executed successfully
    if (!$result) {
        die("Database query failed: " . mysqli_error($conn));
    }

    // Check if one record is found
    if (mysqli_num_rows($result) == 1) {
        // Fetch the record
        $record = mysqli_fetch_assoc($result);

        // Compare the raw password with the one in the database
        if ($password === $record['password']) {
            // Login successful. Set session variables
            $_SESSION['admin_name'] = $record['admin_name'];
            $_SESSION['username'] = $record['username'];
            $_SESSION['admin_role'] = $record['admin_role'];

            // Redirect to admin homepage
            header("Location: admin_page.php");
            exit;
        } else {
            // Incorrect password
            echo "<div class='alert'><strong>Error:</strong> Incorrect password.</div>";
        }
    } else {
        // Username not found
        echo "<div class='alert'><strong>Error:</strong> Username not found.</div>";
    }
}
?>
</body>
</html>
