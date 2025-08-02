<?php
// Function to add cust_id to links
function addCustIdToLink($url, $custId) {
    if ($custId !== null) {
        $separator = (strpos($url, '?') === false) ? '?' : '&';
        return $url . $separator . 'cust_id=' . htmlspecialchars($custId);
    }
    return $url;
}

// Retrieve cust_id from the URL (if available)
$custID = null;
if (isset($_GET['cust_id'])) {
    $custID = $_GET['cust_id'];
    // IMPORTANT: You MUST validate this value. Consider sanitizing it to avoid security risks.
    // Example: Check if it's a valid number or sanitize as needed.
}


session_start(); // Start the session at the beginning
$max_attempts = 3;
$lockout_duration = 300; // Lockout duration in seconds (5 minutes)
$lockout_message = ""; // Initialize lockout message


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include('MysqlConnection.php');

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

      // Check if user is locked out (before processing)
    if (isset($_SESSION['lockout_time'][$username]) && $_SESSION['lockout_time'][$username] > time()) {
        $remaining_time = $_SESSION['lockout_time'][$username] - time();
        $lockout_message = "Account locked. Try again after " . gmdate("i:s", $remaining_time) . " minutes";

    }else{

        $query = "SELECT * FROM customer WHERE username = ? LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows == 1) {
            $record = $result->fetch_assoc();

            if (password_verify($password, $record['password'])) {
                $_SESSION['user_id'] = $record['cust_id'];
                $_SESSION['cust_name'] = $record['cust_name'];
                $_SESSION['cust_ic'] = $record['cust_ic'];
                $_SESSION['phone_no'] = $record['phone_no'];
                $_SESSION['cust_address'] = $record['cust_address'];

                // Reset failed attempts upon successful login
               unset($_SESSION['login_attempts'][$username]);
               unset($_SESSION['lockout_time'][$username]);

               // Redirect with the customer ID as part of the query string
               header("Location: https://192.168.192.94/workshop2/.php?customerid=" . urlencode($record['cust_id']));
                exit; // Make sure to exit after the redirection
            } else {
                // Increment the failed attempt count for the user
                $_SESSION['login_attempts'][$username] = isset($_SESSION['login_attempts'][$username]) ? $_SESSION['login_attempts'][$username] + 1 : 1;

                // Check if max login attempts have been exceeded
                if($_SESSION['login_attempts'][$username] >= $max_attempts) {
                     $_SESSION['lockout_time'][$username] = time() + $lockout_duration;
                     $lockout_message = "Account locked. Try again after " . gmdate("i:s", $lockout_duration) . " minutes";
                } else {
                    $lockout_message = 'Login Failed: Incorrect password';
                }
            }
        } else {
            // Increment the failed attempt count for the user
            $_SESSION['login_attempts'][$username] = isset($_SESSION['login_attempts'][$username]) ? $_SESSION['login_attempts'][$username] + 1 : 1;

            // Check if max login attempts have been exceeded
            if($_SESSION['login_attempts'][$username] >= $max_attempts) {
                 $_SESSION['lockout_time'][$username] = time() + $lockout_duration;
                  $lockout_message = "Account locked. Try again after " . gmdate("i:s", $lockout_duration) . " minutes";
            } else {
               $lockout_message = 'Login Failed: Username not found';
          }
        }
         $stmt->close();
    }

}

 // Check if user is locked out (on page load), to show timeout
    if (isset($_SESSION['lockout_time'][$username]) && $_SESSION['lockout_time'][$username] > time()) {
         $remaining_time = $_SESSION['lockout_time'][$username] - time();
         $lockout_message = "Account locked. Try again after " . gmdate("i:s", $remaining_time) . " minutes";
    }


?>

<!-- Include the header file -->
<?php include('header.php'); ?>
<style>
/* Modern styling for the login box */
body {
  font-family: Arial, sans-serif;
  background-color: #f2f2f2;
  margin: 0;
  padding: 0;
}

.modern-login-box {
  background-color: #ffffff;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
  padding: 30px;
}

.modern-header {
  background: linear-gradient(to right, #007bff, #6610f2);
  padding: 20px;
  border-radius: 12px 12px 0 0;
  text-align: center;
}
.modern-title {
  color: #ffffff;
  font-size: 1.5rem;
  margin: 0;
}

.modern-content h4 {
  color: #333;
  margin-bottom: 20px;
}

.modern-input {
  width: 100%;
  padding: 10px;
  margin: 10px 0 20px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 1rem;
}

.modern-button {
  background-color: #007bff;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  cursor: pointer;
  width: 100%;
  text-transform: uppercase;
  letter-spacing: 1px;
  transition: background-color 0.3s;
}

.modern-button:hover {
  background-color: #0056b3;
}

.modern-link {
  color: #007bff;
  text-decoration: none;
  font-weight: bold;
}

.modern-link:hover {
  text-decoration: underline;
}

.error-message {
  color: red;
  margin-top: 10px;
  text-align: center;
}
</style>
<!-- Centered Customer Login Box -->
<div class="w3-container" style="margin-top: 50px; display: flex; justify-content: center; align-items: flex-start; min-height: calc(100vh - 50px);">
  <div class="w3-third w3-card w3-round-large w3-padding-large modern-login-box">
    <div class="modern-header">
      <h4 class="modern-title">Customer Login</h4>
    </div>
    <div class="modern-content">
      <h4>Please fill in all the information below</h4>
      <form action="" method="POST">
        <label>Username</label>
        <input class="modern-input" type="text" name="username" required>

        <label>Password</label>
        <input class="modern-input" type="password" name="password" required>
        <br>

        <input class="modern-button" type="submit" value="Login">
        <?php if ($lockout_message) { ?>
            <p class="error-message"><?php echo $lockout_message; ?></p>
        <?php } ?>
      </form>
      <p><a href="forgotpassword.php" class="modern-link">Forgot Password?</a></p>
      Don't have an account? <a href="customer_register.php" class="modern-link">Register here</a>
    </div>
  </div>
</div>

<!-- Dynamic Navigation Link with cust_id -->
<li class="nav-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
    <a class="nav-link" href="<?php echo addCustIdToLink('index.php', $custID); ?>" style="color: black;">Home</a>
</li>

<?php include('footer.php'); ?>