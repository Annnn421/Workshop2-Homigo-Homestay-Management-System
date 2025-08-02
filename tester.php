<?php 
// Include the header file


// Check if POST data is submitted
if (!empty($_POST)) {
    // Include the database connection file
    include('MysqlConnection.php');
    
    // Retrieve and sanitize POST data
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));
    
    // SQL query to search for homestay owner by usernameH and passwordH
    $query = "SELECT * FROM homestay_owner WHERE usernameH = '$username' AND passwordH = '$password' LIMIT 1";
    
    // Execute the search query
    $result = mysqli_query($conn, $query);
    
    // Check if query executed successfully
    if (!$result) {
        die("Database query failed: " . mysqli_error($conn));
    }
    
    // If one record is found
    if (mysqli_num_rows($result) == 1) {
        // Fetch the record
        $record = mysqli_fetch_assoc($result);
        
        // Start session and assign session variables
        session_start();
        $_SESSION['howner_id'] = $record['howner_id']; // Use the correct column name 'howner_id'
        $_SESSION['howner_name'] = $record['howner_name'];  // Set the session variable for the name
        $_SESSION['contact_info'] = $record['howner_telno']; // Use the correct column name for contact info
        
        // Redirect to the homestay owner dashboard
        echo "<script>window.location.href='headerHowner.php';</script>";
    } else {
        // Invalid username or password
        echo "<script>alert('Login Failed: Incorrect username or password'); window.history.back();</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homestay Owner Login</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body>

<!-- Centered Login Box -->
<div class="w3-container" style="margin-top: 50px; display: flex; justify-content: center; align-items: flex-start; min-height: calc(100vh - 50px);">
  <div class="w3-third w3-card w3-round-large w3-padding-large" style="background-color: #f9f9f9; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <div class="w3-container w3-blue w3-round-large">
      <h4 class="w3-text-white">Homestay Owner Login</h4>
    </div>
    <div class="w3-container">
      <h4>Please fill in all the information below</h4>
      <form action="" method="POST">
        <label>Username</label>
        <input class="w3-input w3-border w3-round-xxlarge w3-large" type="text" name="username" required>
        
        <label>Password</label>
        <input class="w3-input w3-border w3-round-xxlarge w3-large" type="password" name="password" required>
        <br>
        
        <input class="w3-button w3-blue-grey w3-round-xxlarge w3-margin-bottom" type="submit" value="Login">
      </form>
      <p><a href="forgotpassword.php">Forgot Password?</a></p>
    </div>
  </div>
</div>

</body>
</html>
