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

// Query to count total number of admin users
$query_admin = mysqli_query($conn, "SELECT COUNT(*) AS total FROM admin");
if (!$query_admin) {
    die('Query failed: ' . mysqli_error($conn));
}
$result_admin = mysqli_fetch_assoc($query_admin);
$totalusers = $result_admin['total'];

// Query to count total number of customers
$query_customer = mysqli_query($conn, "SELECT COUNT(*) AS total FROM customer");
if (!$query_customer) {
    die('Query failed: ' . mysqli_error($conn));
}
$result_customer = mysqli_fetch_assoc($query_customer);
$totalcustomers = $result_customer['total'];

// Query to count total number of homestay owners
$query_howner = mysqli_query($conn, "SELECT COUNT(*) AS total FROM homestay_owner");
if (!$query_howner) {
    die('Query failed: ' . mysqli_error($conn));
}
$result_howner = mysqli_fetch_assoc($query_howner);
$totalhowners = $result_howner['total'];

// Fetch admin profile information
$admin_username = $_SESSION['admin_name']; // Get logged-in admin's username

// Debugging: Check if session is set correctly
if (empty($admin_username)) {
    die("Admin username is not set in session.");
}

// Query to fetch admin profile details
$query_admin_profile = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$admin_username'");
if (!$query_admin_profile) {
    die('Query failed: ' . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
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
        .sidebar {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .sidebar h5 {
            background-color: #0288d1;
            color: white;
            padding: 10px;
            text-align: center;
        }
        .sidebar a {
            display: block;
            color: #333;
            padding: 10px;
            text-decoration: none;
            font-size: 16px;
            border-bottom: 1px solid #ddd;
        }
        .sidebar a:hover {
            background-color: #f4f4f4;
        }
        .dropdown {
            position: relative;
            display: block;
        }
        .dropbtn {
            background-color: #f1f1f1;
            color: black;
            padding: 10px 15px;
            font-size: 16px;
            border: none;
            text-align: left;
            width: 100%;
            cursor: pointer;
        }
        .dropbtn:hover {
            background-color: #ddd;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1;
            width: 100%;
        }
        .dropdown-content a {
            color: black;
            padding: 10px 15px;
            text-decoration: none;
            display: block;
        }
        .dropdown-content a:hover {
            background-color: #ddd;
        }
        .dropdown:hover .dropdown-content {
            display: block;
        }
        .w3-card {
            border-radius: 8px;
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
    <button onclick="goBack()">&#x2190; Back</button>
    <a href="adminprofile.php?id=admin">Profile</a>
    <a href="index.php?id=admin">Logout</a>
</div>
<?php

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

// Initialize search results
$search_result = [];

// Check if search query is submitted
if (isset($_POST['search'])) {
    $search_term = $_POST['search_term'];

    // Prepare the SQL query with a placeholder
    $query = "SELECT * FROM admin WHERE username LIKE ? OR admin_name LIKE ?";
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        die('MySQL prepare error: ' . mysqli_error($conn));
    }

    // Bind parameters to the query
    $like_search_term = "%" . $search_term . "%";
    $stmt->bind_param("ss", $like_search_term, $like_search_term);

    // Execute the query
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch all results
    while ($row = $result->fetch_assoc()) {
        $search_result[] = $row;
    }

    // Close the prepared statement
    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Profile Search</title>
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
        .search-container {
            margin: 20px;
            text-align: center;
        }
        .search-container input {
            padding: 10px;
            width: 300px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .search-container button {
            padding: 10px 20px;
            background-color: #0288d1;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .search-container button:hover {
            background-color: #0277bd;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #0288d1;
            color: white;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

<!-- Search Form -->
<div class="search-container">
    <h2>Search Profile</h2>
    <form action="" method="POST">
        <input type="text" name="search_term" placeholder="Search by Username or Name" required>
        <button type="submit" name="search">Search</button>
    </form>
</div>

<?php
// Assuming the search term is posted
$search_term = isset($_POST['search_term']) ? $_POST['search_term'] : '';

// Query for Customer profiles
$customer_query = "SELECT * FROM customer WHERE cust_name LIKE '%$search_term%' OR username LIKE '%$search_term%' OR email LIKE '%$search_term%'";
$customer_result = mysqli_query($conn, $customer_query);

// Query for Homestay Owner profiles
$howner_query = "SELECT * FROM homestay_owner WHERE howner_name LIKE '%$search_term%' OR usernameH LIKE '%$search_term%' OR howner_email LIKE '%$search_term%'";
$howner_result = mysqli_query($conn, $howner_query);

// Query for Admin profiles
$admin_query = "SELECT * FROM admin WHERE admin_name LIKE '%$search_term%' OR username LIKE '%$search_term%' OR admin_email LIKE '%$search_term%'";
$admin_result = mysqli_query($conn, $admin_query);
?>

<!-- Search Results Table -->
<?php if (isset($_POST['search_term']) && !empty($search_term)): ?>
    <div class="search-container">
        <h3>Search Results</h3>

        <!-- Customer Results -->
        <?php if (mysqli_num_rows($customer_result) > 0): ?>
            <h4>Customer Profiles</h4>
            <table class="w3-table w3-bordered">
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($customer = mysqli_fetch_assoc($customer_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($customer['cust_name']); ?></td>
                            <td><?php echo htmlspecialchars($customer['username']); ?></td>
                            <td><?php echo htmlspecialchars($customer['email']); ?></td>
                            <td><?php echo htmlspecialchars($customer['phone_no']); ?></td>
                            <td><?php echo htmlspecialchars($customer['cust_address']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <!-- Homestay Owner Results -->
        <?php if (mysqli_num_rows($howner_result) > 0): ?>
            <h4>Homestay Owner Profiles</h4>
            <table class="w3-table w3-bordered">
                <thead>
                    <tr>
                        <th>Owner Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($howner = mysqli_fetch_assoc($howner_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($howner['howner_name']); ?></td>
                            <td><?php echo htmlspecialchars($howner['usernameH']); ?></td>
                            <td><?php echo htmlspecialchars($howner['howner_email']); ?></td>
                            <td><?php echo htmlspecialchars($howner['howner_telno']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <!-- Admin Results -->
        <?php if (mysqli_num_rows($admin_result) > 0): ?>
            <h4>Admin Profiles</h4>
            <table class="w3-table w3-bordered">
                <thead>
                    <tr>
                        <th>Admin Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($admin = mysqli_fetch_assoc($admin_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($admin['admin_name']); ?></td>
                            <td><?php echo htmlspecialchars($admin['username']); ?></td>
                            <td><?php echo htmlspecialchars($admin['admin_email']); ?></td>
                            <td><?php echo htmlspecialchars($admin['admin_role']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>
<?php elseif (isset($_POST['search_term']) && empty($search_term)): ?>
    <div class="search-container">
        <p>Please enter a search term.</p>
    </div>
<?php endif; ?>

<!-- Back Button Script -->
<script>
function goBack() {
    window.history.back();
}
</script>

</body>
</html>

<!-- Main Content -->
<div class="w3-row-padding w3-margin-top">

    <!-- Sidebar Menu -->
    <div class="w3-quarter">
        <div class="sidebar">
            <h5>MAIN MENU</h5>
            <a href="admin_page.php"><i class="fa fa-home fa-fw"></i> Admin Page</a>
            <a href="homestay_registration.php"><i class="fa fa-bed fa-fw"></i> Homestay Information</a>
            <a href="admin_bookinglist.php"><i class="fa fa-calendar-check-o fa-fw"></i> Booking Information</a>
            <a href="registered_customer.php"><i class="fa fa-users fa-fw"></i> Customer Listing</a>
            <a href="registered_howner.php"><i class="fa fa-users fa-fw"></i> Homestay Owner Listing</a>
            <a href="admin_registration.php"><i class="fa fa-line-chart"></i> Admin Listing</a>
            <a href="backup.php"><i class="fa fa-bed fa-fw"></i> Backup </a>
            
            <!-- Dropdown for Report & Analysis -->
            <div class="dropdown">
                <button class="dropbtn">
                    <i class="fa fa-upload fa-fw"></i> Report & Analysis 
                    <i class="fa fa-caret-down"></i>
                </button>
                <div class="dropdown-content">
                    <a href="report_sales.php"><i class="fa fa-bar-chart"></i> Sales Report </a>
                    <a href="report_user.php"><i class="fa fa-user"></i> User Report </a>
                    <a href="booking_report.php"><i class="fa fa-calendar"></i> Booking Report</a>
                    <a href="homestay_report.php"><i class="fa fa-bed"></i> Homestay Report</a>
                    <a href="http://192.168.192.10/oracle_review/reviewreport.php"><i class="fa fa-star"></i> Review Rating Report</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Content -->
    <div class="w3-threequarter">
        <h2 style="color: #0288d1; text-align: center; font-family: 'Poppins', sans-serif; font-weight: 600; margin-bottom: 20px;">
            Admin Dashboard
        </h2>
        <div class="w3-row-padding">
            <div class="w3-col l4 m6 s12">
                <div class="w3-card w3-light-blue w3-padding w3-hover-shadow">
                    <h3 style="color: #ffffff; text-align: center; font-family: 'Roboto', sans-serif;">Total Admin Users</h3>
                    <p style="color: #ffffff; text-align: center; font-size: 20px; font-weight: bold;"><?php echo $totalusers; ?></p>
                </div>
            </div>
            <div class="w3-col l4 m6 s12">
                <div class="w3-card w3-light-green w3-padding w3-hover-shadow">
                    <h3 style="color: #ffffff; text-align: center; font-family: 'Roboto', sans-serif;">Total Customers</h3>
                    <p style="color: #ffffff; text-align: center; font-size: 20px; font-weight: bold;"><?php echo $totalcustomers; ?></p>
                </div>
            </div>
            <div class="w3-col l4 m6 s12">
                <div class="w3-card w3-red w3-padding w3-hover-shadow">
                    <h3 style="color: #ffffff; text-align: center; font-family: 'Roboto', sans-serif;">Total Homestay Owners</h3>
                    <p style="color: #ffffff; text-align: center; font-size: 20px; font-weight: bold;"><?php echo $totalhowners; ?></p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Back Button Script -->
<script>
function goBack() {
    window.history.back();
}
</script>

</body>
</html>


