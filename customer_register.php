<?php
include('header.php');

// Centered New Customer Registration Box
?>
<div class="w3-container" style="margin-top: 50px; display: flex; justify-content: center; align-items: flex-start; min-height: calc(100vh - 50px);">
  <div class="w3-third w3-card w3-round-large w3-padding-large" style="background-color: #f9f9f9; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <div class="w3-container w3-blue w3-round-large">
      <h4 class="w3-text-white">New Customer Registration</h4>
    </div>
    <div class="w3-container">
      <h4>Please fill out all the required information below</h4>
      <form action="" method="POST">
        <label>Username <span class="w3-badge w3-grey w3-tiny">required</span></label>
        <input class="w3-input w3-border w3-round-xxlarge w3-large" type="text" name="username" required>
        <label>Password <span class="w3-badge w3-grey w3-tiny">required</span></label>
        <input class="w3-input w3-border w3-round-xxlarge w3-large" type="password" name="password" required>
        <label>Full Name <span class="w3-badge w3-grey w3-tiny">required</span></label>
        <input class="w3-input w3-border w3-round-xxlarge w3-large" type="text" name="cust_name" required>
        <label>National ID (IC) <span class="w3-badge w3-grey w3-tiny">required</span></label>
        <input class="w3-input w3-border w3-round-xxlarge w3-large" type="text" name="cust_ic" required>
        <label>Email <span class="w3-badge w3-grey w3-tiny">required</span></label>
        <input class="w3-input w3-border w3-round-xxlarge w3-large" type="email" name="email" required>
        <label>Phone Number <span class="w3-badge w3-grey w3-tiny">required</span></label>
        <input class="w3-input w3-border w3-round-xxlarge w3-large" type="text" name="phone_no" required>
        <label>Home Address <span class="w3-badge w3-grey w3-tiny">required</span></label>
        <input class="w3-input w3-border w3-round-xxlarge w3-large" type="text" name="cust_address" required>
        <input class="w3-button w3-blue-grey w3-round-xxlarge w3-margin-bottom" type="submit" value="Register">
      </form>
    </div>
  </div>
</div>
<?php include('footer.php'); ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include('MysqlConnection.php');
    
    // Sanitize input
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Raw password for hashing
    $cust_name = mysqli_real_escape_string($conn, $_POST['cust_name']);
    $cust_ic = mysqli_real_escape_string($conn, $_POST['cust_ic']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone_no = mysqli_real_escape_string($conn, $_POST['phone_no']);
    $cust_address = mysqli_real_escape_string($conn, $_POST['cust_address']);
    
    // Validate input
    if (strlen($cust_ic) != 12 || !ctype_digit($cust_ic)) {
        echo "<script>alert('National ID (IC) must be exactly 12 numeric characters.'); window.history.back();</script>";
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.'); window.history.back();</script>";
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Generate unique customer ID
    $query = "SELECT MAX(cust_id) AS max_id FROM customer";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $max_id = $row['max_id'];
    $next_id = $max_id ? sprintf("C%04d", (int)substr($max_id, 1) + 1) : "C0001";
    
    // Insert into the database
    $insert_query = "INSERT INTO customer (cust_id, username, password, cust_name, cust_ic, email, phone_no, cust_address, status)
                     VALUES ('$next_id', '$username', '$hashed_password', '$cust_name', '$cust_ic', '$email', '$phone_no', '$cust_address', 'Active')";

    if (mysqli_query($conn, $insert_query)) {
        echo "<script>alert('Registration Successful'); window.location.href='customer_login.php';</script>";
    } else {
        error_log("MySQL Error: " . mysqli_error($conn)); // Log error for debugging
        echo "<script>alert('Registration Failed. Please try again later.'); window.history.back();</script>";
    }
}
?>
