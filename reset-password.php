<?php 
include('MysqlConnection.php');

// Retrieve and sanitize parameters from the GET request
$email = isset($_GET['email']) ? mysqli_real_escape_string($conn, trim($_GET['email'])) : '';
$role = isset($_GET['role']) ? mysqli_real_escape_string($conn, trim($_GET['role'])) : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['password'])) {
    // Retrieve and sanitize the new password (plain text)
    $new_password = mysqli_real_escape_string($conn, trim($_POST['password']));

    // Hash the new password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    // Determine table and email field based on role
    $table = $role === 'customer' ? 'customer' : 'homestay_owner';
    $email_field = $role === 'customer' ? 'email' : 'howner_email';
    $password_field = $role === 'customer' ? 'password' : 'passwordH';

    // Update the password in the database (hashed password)
    $update_query = "UPDATE $table SET $password_field = '$hashed_password' WHERE $email_field = '$email'";
    $update_result = mysqli_query($conn, $update_query);

    if ($update_result) {
        if (mysqli_affected_rows($conn) > 0) {
            echo "<script>alert('Password updated successfully'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('No account found with this email or no changes were made.'); window.history.back();</script>";
        }
    } else {
        die("Failed to update password: " . mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body>

<div class="w3-container" style="margin-top: 50px; display: flex; justify-content: center; align-items: flex-start; min-height: calc(100vh - 50px);">
  <div class="w3-third w3-card w3-round-large w3-padding-large" style="background-color: #f9f9f9;">
    <div class="w3-container w3-blue w3-round-large">
      <h4 class="w3-text-white">Reset Password</h4>
    </div>
    <div class="w3-container">
      <h4>Enter a new password for your account</h4>
      <form action="" method="POST">
        <label>New Password</label>
        <input class="w3-input w3-border w3-round-xxlarge w3-large" type="password" name="password" required>
        <br>
        <input class="w3-button w3-blue-grey w3-round-xxlarge w3-margin-bottom" type="submit" value="Reset Password">
      </form>
    </div>
  </div>
</div>

</body>
</html>
