<?php
// Include database connection
include_once 'MysqlConnection.php';
include 'headerCust.php';


// Check if user is logged in, else redirect to login page
if (!isset($_SESSION['howner_id'])) {
    header("Location: howner_login.php"); // Redirect to login if not authenticated
    exit();
}

// Get the user ID from session
$hownerId = $_SESSION['howner_id'];

// Fetch user profile data from the database
$query = "SELECT * FROM homestay_owner WHERE howner_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $hownerId);
$stmt->execute();
$result = $stmt->get_result();
$howner = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update'])) {
        // Update profile details
        $name = $_POST['howner_name'];
        $email = $_POST['howner_email'];
        $telno = $_POST['howner_telno'];
        $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $howner['passwordH']; // If password is not updated, keep the old one

        $updateQuery = "UPDATE homestay_owner SET howner_name = ?, howner_email = ?, howner_telno = ?, passwordH = ? WHERE howner_id = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("sssss", $name, $email, $telno, $password, $hownerId);

        if ($updateStmt->execute()) {
            $_SESSION['message'] = 'Profile updated successfully!';
        } else {
            $_SESSION['message'] = 'Error updating profile: ' . $updateStmt->error;
        }
        header("Location: profile_howner.php");
        exit();
    } elseif (isset($_POST['delete'])) {
        // Delete profile
        $deleteQuery = "DELETE FROM homestay_owner WHERE howner_id = ?";
        $deleteStmt = $conn->prepare($deleteQuery);
        $deleteStmt->bind_param("s", $hownerId);

        if ($deleteStmt->execute()) {
            $_SESSION['message'] = 'Profile deleted successfully!';
            session_destroy(); // End session after deletion
            header("Location: howner_login.php");
            exit();
        } else {
            $_SESSION['message'] = 'Error deleting profile: ' . $deleteStmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homestay Owner Profile</title>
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
        <h2>Homestay Owner Profile</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($howner['usernameH']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password if you want to change">
            </div>
            <div class="mb-3">
                <label for="howner_name" class="form-label">Name</label>
                <input type="text" class="form-control" id="howner_name" name="howner_name" value="<?php echo htmlspecialchars($howner['howner_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="howner_ic" class="form-label">IC Number</label>
                <input type="text" class="form-control" id="howner_ic" name="howner_ic" value="<?php echo htmlspecialchars($howner['howner_ic']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="howner_email" class="form-label">Email</label>
                <input type="email" class="form-control" id="howner_email" name="howner_email" value="<?php echo htmlspecialchars($howner['howner_email']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="howner_telno" class="form-label">Phone Number</label>
                <input type="text" class="form-control" id="howner_telno" name="howner_telno" value="<?php echo htmlspecialchars($howner['howner_telno']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="acc_status" class="form-label">Status</label>
                <input type="text" class="form-control" id="acc_status" name="acc_status" value="<?php echo htmlspecialchars($howner['acc_status']); ?>" required readonly>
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
