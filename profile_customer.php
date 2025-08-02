<?php
// Include database connection
include_once 'MysqlConnection.php';
include 'headerCust.php';
// Start session


// Check if user is logged in, else redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../workshop/customer_login.php"); // Redirect to login if not authenticated
    exit();
}

// Get the user ID from session
$userId = $_SESSION['user_id']; 

// Fetch user profile data from the database
$query = "SELECT * FROM customer WHERE cust_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update'])) {
        // Update profile details
        $name = $_POST['cust_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone_no'];
        $address = $_POST['cust_address'];

        $updateQuery = "UPDATE customer SET cust_name = ?, email = ?, phone_no = ?, cust_address = ? WHERE cust_id = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("sssss", $name, $email, $phone, $address, $userId);

        if ($updateStmt->execute()) {
            $_SESSION['message'] = 'Profile updated successfully!';
        } else {
            $_SESSION['message'] = 'Error updating profile: ' . $updateStmt->error;
        }
        header("Location: profile_customer.php"); // Redirect to the same page
        exit();
    } elseif (isset($_POST['delete'])) {
        // Delete profile
        $deleteQuery = "DELETE FROM customer WHERE cust_id = ?";
        $deleteStmt = $conn->prepare($deleteQuery);
        $deleteStmt->bind_param("s", $userId);

        if ($deleteStmt->execute()) {
            $_SESSION['message'] = 'Profile deleted successfully!';
            session_destroy(); // End session after deletion
            header("Location: ../workshop/customer_login.php"); // Redirect to login page
            exit();
        } else {
            $_SESSION['message'] = 'Error deleting profile: ' . $deleteStmt->error;
            header("Location: profile_customer.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        // Display the message in an alert when the page loads
        window.onload = function() {
            <?php if (isset($_SESSION['message'])): ?>
                alert("<?php echo $_SESSION['message']; ?>");
                <?php unset($_SESSION['message']); ?> // Clear message after displaying
            <?php endif; ?>
        }
    </script>
</head>
<body>
    <div class="container mt-5">
        <h2>Customer Profile</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="cust_name" class="form-label">Name</label>
                <input type="text" class="form-control" id="cust_name" name="cust_name" value="<?php echo htmlspecialchars($user['cust_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="cust_ic" class="form-label">Identity Card</label>
                <input type="text" class="form-control" id="cust_ic" name="cust_ic" value="<?php echo htmlspecialchars($user['cust_ic']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="phone_no" class="form-label">Phone Number</label>
                <input type="text" class="form-control" id="phone_no" name="phone_no" value="<?php echo htmlspecialchars($user['phone_no']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="cust_address" class="form-label">Address</label>
                <input type="text" class="form-control" id="cust_address" name="cust_address" value="<?php echo htmlspecialchars($user['cust_address']); ?>" required>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" name="update" class="btn btn-primary">Update Profile</button>
                <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete your profile?');">Delete Profile</button>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
