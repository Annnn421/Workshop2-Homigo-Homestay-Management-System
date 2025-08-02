<?php
# Start the session
session_start();
date_default_timezone_set("Asia/Kuala_Lumpur");
# Get today's and tomorrow's dates
$CheckInDate = date("Y-m-d");
$CheckOutDate = date('Y-m-d', strtotime(' +1 day'));

#----------------- Login & Logout Session Section ------------#
$currentFile = basename($_SERVER['PHP_SELF']); 

# Check if the user is logged in based on their role
if (
    ($currentFile != 'index.php' && $currentFile != '../admin/index.php' 
    && $currentFile != 'booking_list.php' && $currentFile != 'customer_register.php' 
    && $currentFile != 'customer_login.php' && $currentFile != 'howner_registernew.php' 
    && $currentFile != 'howner_loginnew.php') 
    && empty($_SESSION['CustomerName']) && empty($_SESSION['hownerName'])
) {
    die("<script>alert('Please log in');window.location.href='logout.php'</script>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Homestay Booking System</title>

  <!-- W3.CSS Framework -->
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
  
  <!-- Google Fonts for modern typography -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Custom Styling -->
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background-color: #f4f6f9;
      color: #333;
      margin: 0;
      padding: 0;
    }

    .header {
      background-color:rgb(247, 249, 255);
      color: light;
      padding: 20px 0;
      text-align: left;  /* Align the header content to the left */
      font-family: 'Poppins', sans-serif;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 20px;
    }

    .header img {
      height: 40px;
    }

    .header h2 {
      font-weight: 700;
    }

    .header p {
      font-size: 18px;
      margin-top: 5px;
    }

    .w3-bar {
  
      color: light;
      padding: 10px 0;

    }

    .w3-bar-item {
      font-size: 16px;
      padding: 12px 20px;
    }

    .w3-bar-item:hover {
      background-color: #5c6d7b;
    }

    .w3-dropdown-content a {
      font-size: 14px;
      color: #333;
      padding: 12px 20px;
    }

    .w3-dropdown-content a:hover {
      background-color: #dce2e9;
    }

    .w3-dropdown-hover:hover .w3-dropdown-content {
      display: block;
    }

    .w3-button {
      border-radius: 25px;
      padding: 10px 30px;
      font-size: 14px;
      transition: background-color 0.3s ease;
    }

    .w3-button:hover {
      background-color: #4f72a1;
    }

    .logout-btn {
      background-color: #00796b;
      color: white;
    }

    .logout-btn:hover {
      background-color: #004d40;
    }

    .profile-btn {
      background-color: #03a9f4;
      color: white;
    }

    .profile-btn:hover {
      background-color: #0288d1;
    }
  </style>
</head>
<body>

  <!-- Header with Logo on the Left -->
  <div class="header">
    <a href="index.php"><img src="images/homigo.png" alt="Logo" loading="lazy"></a>

    <!-- Navbar for Home and Login/Logout/Register -->
    <div class="w3-bar w3- w3-mobile w3-right">
      <a href='index.php' class='w3-bar-item w3-button w3-mobile'>Home</a>
      <a href='../workshop/admin/index.php' class='w3-bar-item w3-button w3-mobile'>Admin</a>
      
      <?php
      # Check for the existence of the session for customers or owners
      if (empty($_SESSION["CustomerName"]) && empty($_SESSION["OwnerName"])) {
          # Display login and registration links if the user is not logged in
          echo "
          <div class='w3-dropdown-hover'>
              <a href='#' class='w3-button w3-'>Customer</a>
              <div class='w3-dropdown-content w3-bar-block w3-border'>
                  <a href='http://192.168.192.172/workshop2/customer_login2.php' class='w3-bar-item w3-sand w3-button'>Login</a>
              </div>
          </div>
          <div class='w3-dropdown-hover'>
              <a href='#' class='w3-button w3-'>Homestay Owner</a>
              <div class='w3-dropdown-content w3-bar-block w3-border'>
                  <a href='http://192.168.192.88/Homestay%20booking%20system2/account/howner_login.php' class='w3-bar-item w3-sand w3-button'>Login</a>
              </div>
          </div>";
      } else if (!empty($_SESSION["CustomerName"])) {
          # Display customer-specific options
          echo "
          <a href='logout.php' class='w3-bar-item w3-button w3-right w3-margin-right logout-btn'>Logout</a>
          <a href='customer_booking_list.php' class='w3-bar-item w3-button w3-right w3-margin-right profile-btn'>"
          . $_SESSION['CustomerName'] . "</a>";
      } else if (!empty($_SESSION["OwnerName"])) {
          # Display owner-specific options
          echo "
          <div class='w3-dropdown-hover w3-right'>
              <a href='#' class='w3-button w3-dark-grey'>" . $_SESSION['OwnerName'] . "</a>
              <div class='w3-dropdown-content w3-bar-block w3-border'>
                  <a href='howner_dashboard.php' class='w3-bar-item w3-sand w3-button'>Dashboard</a>
                  <a href='logout.php' class='w3-bar-item w3-sand w3-button logout-btn'>Logout</a>
              </div>
          </div>";
      }
      ?>
    </div>
  </div>

</body>
</html>
