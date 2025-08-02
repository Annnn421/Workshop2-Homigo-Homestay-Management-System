<?php
session_start();
date_default_timezone_set("Asia/Kuala_Lumpur");

// Redirect if not logged in
if (empty($_SESSION['admin_name'])) {
    echo "<script>alert('Please log in'); window.location.href='../logout.php?id=admin'</script>";
    exit();
}

include_once('../MysqlConnection.php');

// Check for database connection
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

// Fetch admin profile information
$admin_username = $_SESSION['username']; // Get logged-in admin's username

// Debugging: Check if session is set correctly
if (empty($admin_username)) {
    die("Admin username is not set in session.");
}

// Query to fetch admin profile details using prepared statement
$query_admin_profile = "SELECT * FROM admin WHERE username = ?";
$stmt_admin_profile = mysqli_prepare($conn, $query_admin_profile);
if (!$stmt_admin_profile) {
  die('MySQL prepare error: ' . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt_admin_profile, "s", $admin_username);
mysqli_stmt_execute($stmt_admin_profile);
$result_admin_profile = mysqli_stmt_get_result($stmt_admin_profile);

if (mysqli_num_rows($result_admin_profile) == 0) {
    die('Error: Admin profile not found');
}

$admin_details = mysqli_fetch_assoc($result_admin_profile);
mysqli_stmt_close($stmt_admin_profile);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
     <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
    body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .header {
            color: white;
            padding: 20px 0;
            text-align: center;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background-color: #0288d1;
            padding: 10px;
            text-align: right;
        }
        .navbar a, .navbar button {
            color: white;
            padding: 10px 20px;
            margin: 5px;
            text-decoration: none;
            background-color: #0288d1;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
        }
        .navbar a:hover, .navbar button:hover {
            background-color: #0277bd;
        }
    .profile-container {
        margin: 20px;
        padding: 20px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        font-family: 'Roboto', sans-serif;
    }
     .profile-container h2 {
        color: #0288d1;
        margin-bottom: 20px;
    }
        .profile-container p {
            margin-bottom: 10px;
        }
         .profile-container strong {
            font-weight: 600;
        }
    </style>
</head>
<body>
  <!-- Main Header -->
<div class="header">
    <a href="index.php"><img src="../images/homigo.png" alt="Logo" loading="lazy"></a>
</div>

<!-- Navbar with Logout and Back Button -->
 <div class="navbar">
    <button onclick="goBack()">← Back</button>
    <a href="adminprofile.php?id=admin">Profile</a>
    <a href="../index.php?id=admin">Logout</a>
</div>

<div class="profile-container">
    <h2>Admin Profile</h2>
      <p><strong>Admin ID:</strong> <?php echo htmlspecialchars($admin_details['admin_id']); ?></p>
    <p><strong>Username:</strong> <?php echo htmlspecialchars($admin_details['username']); ?></p>
    <p><strong>Admin Name:</strong> <?php echo htmlspecialchars($admin_details['admin_name']); ?></p>
    <p><strong>Admin Email:</strong> <?php echo htmlspecialchars($admin_details['admin_email']); ?></p>
     <p><strong>Admin Role:</strong> <?php echo htmlspecialchars($admin_details['admin_role']); ?></p>
</div>
   <script>
function goBack() {
    window.history.back();
}
</script>
</body>
</html>