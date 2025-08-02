<?php 
include('MysqlConnection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email']) && isset($_POST['role'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $role = mysqli_real_escape_string($conn, trim($_POST['role'])); // Determine if it's a customer or homestay owner
    
    // Choose the table based on the role
    $table = $role === 'customer' ? 'customer' : 'homestay_owner';
    $email_field = $role === 'customer' ? 'email' : 'howner_email';

    // Check if email exists
    $query = "SELECT * FROM $table WHERE $email_field = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        die("Database query failed: " . mysqli_error($conn));
    }
    
    if (mysqli_num_rows($result) == 1) {
        // Email found
        echo "<script>window.location.href='reset-password.php?email=" . urlencode($email) . "&role=$role';</script>";
    } else {
        echo "<script>alert('Email not found'); window.history.back();</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body>

<div class="w3-container" style="margin-top: 50px; display: flex; justify-content: center; align-items: flex-start; min-height: calc(100vh - 50px);">
  <div class="w3-third w3-card w3-round-large w3-padding-large" style="background-color: #f9f9f9;">
    <div class="w3-container w3-blue w3-round-large">
      <h4 class="w3-text-white">Forgot Password</h4>
    </div>
    <div class="w3-container">
      <h4>Select your role and enter your email address</h4>
      <form action="" method="POST">
        <label>Role</label>
        <select class="w3-input w3-border w3-round-xxlarge" name="role" required>
          <option value="customer">Customer</option>
          <option value="howner">Homestay Owner</option>
        </select>
        <br>
        <label>Email</label>
        <input class="w3-input w3-border w3-round-xxlarge w3-large" type="email" name="email" required>
        <br>
        <input class="w3-button w3-blue-grey w3-round-xxlarge w3-margin-bottom" type="submit" value="Submit">
      </form>
    </div>
  </div>
</div>

</body>
</html>
