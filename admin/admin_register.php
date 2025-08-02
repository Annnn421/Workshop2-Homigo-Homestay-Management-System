<?php
$host = "192.168.192.94";
$user = "root";
$pass = "1111";  // Update this if your password is different
$db = "workshop2";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Failed to connect DB: " . $conn->connect_error);
} 
?>

<?php
// Start session
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body>

<div class='w3-container w3-dark-grey'>
    <h5 class='w3-center'>Admin Registration Page</h5>
</div>

<div class='w3-row w3-margin'>
    <div class='w3-third w3-container'></div>
    <div class='w3-third w3-container'>
        <div class='w3-container w3-blue'>
            <h4>Register New Admin</h4>
        </div>
        <div class='w3-container w3-card-2'>
            <form action='' method='POST'>
                <label>Username</label>
                <input class='w3-input w3-border' type='text' name='username' required>
                
                <label>Password</label>
                <input class='w3-input w3-border' type='password' name='password' required>
                
                <label>Admin Name</label>
                <input class='w3-input w3-border' type='text' name='admin_name' required>
                
                <label>Admin Role</label>
                <input class='w3-input w3-border' type='text' name='admin_role' required>
                
                <input class='w3-button w3-blue-grey w3-round-xlarge w3-margin-top w3-margin-bottom' type='submit' value='Register'>
            </form>
        </div>
    </div>
    <div class='w3-third w3-container'></div>
</div>

<?php
// Check if POST data is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve POST data
    $username = $_POST['username'];
    $password = $_POST['password'];
    $admin_name = $_POST['admin_name'];
    $admin_role = $_POST['admin_role'];
    
    // Validate POST data
    if (empty($username) || empty($password) || empty($admin_name) || empty($admin_role)) {
        echo "<script>alert('Please complete all fields'); window.history.back();</script>";
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Generate unique admin ID (you can adjust this logic as needed)
    $query = "SELECT MAX(admin_id) AS max_id FROM admin";
    $result = mysqli_query($conn, $query);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $max_id = $row['max_id'];
        $next_id = $max_id ? sprintf("A%04d", substr($max_id, 1) + 1) : "A0001";
    } else {
        // If query fails, fallback to default ID generation
        $next_id = "A0001";
    }

    // SQL query to insert data into the admin table
    $insert_query = "INSERT INTO admin (admin_id, username, password, admin_name, admin_role)
                     VALUES ('$next_id', '$username', '$hashed_password', '$admin_name', '$admin_role')";
    
    // Execute the insert query and provide feedback
    if (mysqli_query($conn, $insert_query)) {
        echo "<script>alert('Registration Successful'); window.location.href='admin_page.php';</script>";
    } else {
        echo "<script>alert('Registration Failed: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
}
?>

</body>
</html>
