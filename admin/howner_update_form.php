<?php
include('registered_howner.php');
include('../MysqlConnection.php');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if the `howner_id` is passed in the URL
if (isset($_GET['howner_id'])) {
    $howner_id = mysqli_real_escape_string($conn, $_GET['howner_id']); // Sanitize the homestay owner ID

    // Fetch the homestay owner's current details
    $sql_query = "SELECT * FROM homestay_owner WHERE howner_id = '$howner_id'";
    $result = mysqli_query($conn, $sql_query);

    // Check if the homestay owner exists
    if (mysqli_num_rows($result) > 0) {
        $record = mysqli_fetch_assoc($result);
    } else {
        die("Homestay owner not found.");
    }
}

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the updated data from the form
    $usernameH = mysqli_real_escape_string($conn, $_POST['usernameH']);
    $passwordH = mysqli_real_escape_string($conn, $_POST['passwordH']);
    $howner_name = mysqli_real_escape_string($conn, $_POST['howner_name']);
    $howner_ic = mysqli_real_escape_string($conn, $_POST['howner_ic']);
    $howner_email = mysqli_real_escape_string($conn, $_POST['howner_email']);
    $howner_telno = mysqli_real_escape_string($conn, $_POST['howner_telno']);
    $acc_status = mysqli_real_escape_string($conn, $_POST['acc_status']);

    // SQL query to update the homestay owner details
    $sql_update = "UPDATE homestay_owner SET 
                    usernameH = '$usernameH', 
                    passwordH = '$passwordH', 
                    howner_name = '$howner_name', 
                    howner_ic = '$howner_ic', 
                    howner_email = '$howner_email', 
                    howner_telno = '$howner_telno', 
                    acc_status = '$acc_status'
                    WHERE howner_id = '$howner_id'";

    // Execute the update query
    if (mysqli_query($conn, $sql_update)) {
        // Redirect back to the homestay owners list page after successful update
        echo "<script>alert('Homestay owner updated successfully'); window.location.href='registered_howner.php';</script>";
    } else {
        echo "<script>alert('Error updating homestay owner: " . mysqli_error($conn) . "');</script>";
    }
}

?>

<div class="w3-container w3-blue">
    <h5>Update Homestay Owner</h5>
</div>

<div class="w3-container w3-card-2">
    <form action="howner_update_form.php?howner_id=<?= htmlspecialchars($howner_id) ?>" method="POST">
        <table class="w3-table-all">
            <tr>
                <td>Username</td>
                <td><input type="text" name="usernameH" value="<?= htmlspecialchars($record['usernameH']) ?>" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="passwordH" value="<?= htmlspecialchars($record['passwordH']) ?>" required></td>
            </tr>
            <tr>
                <td>Owner Name</td>
                <td><input type="text" name="howner_name" value="<?= htmlspecialchars($record['howner_name']) ?>" required></td>
            </tr>
            <tr>
                <td>IC Number</td>
                <td><input type="text" name="howner_ic" value="<?= htmlspecialchars($record['howner_ic']) ?>" required></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="email" name="howner_email" value="<?= htmlspecialchars($record['howner_email']) ?>" required></td>
            </tr>
            <tr>
                <td>Phone Number</td>
                <td><input type="text" name="howner_telno" value="<?= htmlspecialchars($record['howner_telno']) ?>" required></td>
            </tr>
            <tr>
                <td>Account Status</td>
                <td>
                    <select name="acc_status" required>
                        <option value="yes" <?= $record['acc_status'] === 'yes' ? 'selected' : '' ?>>Active</option>
                        <option value="no" <?= $record['acc_status'] === 'no' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" class="w3-button w3-blue">Update</button>
                </td>
            </tr>
        </table>
    </form>
</div>
