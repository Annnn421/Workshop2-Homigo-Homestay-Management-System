<?php
include('admin_registration.php');
include('../MysqlConnection.php');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

# Fetch Admin Data for Pre-filling the Update Form
if (isset($_GET['admin_id'])) {
    $admin_id = mysqli_real_escape_string($conn, $_GET['admin_id']);
    $sql_fetch = "SELECT * FROM admin WHERE admin_id = '$admin_id'";
    $result = mysqli_query($conn, $sql_fetch);

    if (!$result || mysqli_num_rows($result) === 0) {
        die("<script>alert('Admin not found'); window.location.href='admin_registration.php';</script>");
    }

    $admin_data = mysqli_fetch_assoc($result);
} else {
    die("<script>alert('Invalid request'); window.location.href='admin_registration.php';</script>");
}

# Handle Update Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = mysqli_real_escape_string($conn, $_POST['admin_id']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $admin_name = mysqli_real_escape_string($conn, $_POST['admin_name']);
    $admin_email = mysqli_real_escape_string($conn, $_POST['admin_email']);
    $admin_role = mysqli_real_escape_string($conn, $_POST['admin_role']);

    $sql_update = "UPDATE admin SET 
                   username = '$username', 
                   password = '$password', 
                   admin_name = '$admin_name', 
                   admin_email = '$admin_email', 
                   admin_role = '$admin_role' 
                   WHERE admin_id = '$admin_id'";

    if (mysqli_query($conn, $sql_update)) {
        echo "<script>alert('Admin updated successfully'); window.location.href='admin_registration.php';</script>";
    } else {
        echo "<script>alert('Error updating admin: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<div class='w3-container w3-blue'>
    <h5>Update Admin</h5>
</div>

<div class='w3-container w3-card-2 w3-margin-bottom'>
    <form action="" method="POST">
        <input type="hidden" name="admin_id" value="<?= htmlspecialchars($admin_data['admin_id']) ?>">
        <table class="w3-table-all w3-margin">
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" value="<?= htmlspecialchars($admin_data['username']) ?>" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password" value="<?= htmlspecialchars($admin_data['password']) ?>" required></td>
            </tr>
            <tr>
                <td>Admin Name</td>
                <td><input type="text" name="admin_name" value="<?= htmlspecialchars($admin_data['admin_name']) ?>" required></td>
            </tr>
            <tr>
                <td>Admin Email</td>
                <td><input type="email" name="admin_email" value="<?= htmlspecialchars($admin_data['admin_email']) ?>" required></td>
            </tr>
            <tr>
                <td>Admin Role</td>
                <td><input type="text" name="admin_role" value="<?= htmlspecialchars($admin_data['admin_role']) ?>" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" class="w3-button w3-blue">Update</button>
                    <a href="admin_registration.php" class="w3-button w3-red">Cancel</a>
                </td>
            </tr>
        </table>
    </form>
</div>
