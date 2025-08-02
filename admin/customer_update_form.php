<?php
include('registered_customer.php');
include('../MysqlConnection.php');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch customer details for updating
if (isset($_GET['cust_id'])) {
    $cust_id = mysqli_real_escape_string($conn, $_GET['cust_id']);
    $sql_query = "SELECT * FROM customer WHERE cust_id = '$cust_id'";
    $result = mysqli_query($conn, $sql_query);

    if (!$result) {
        die("Error fetching customer data: " . mysqli_error($conn));
    }

    $customer = mysqli_fetch_assoc($result);

    // Check if customer exists
    if (!$customer) {
        echo "<script>alert('Customer not found'); window.location.href='registered_customer.php';</script>";
        exit;
    }
}

// Update customer details
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $cust_id = mysqli_real_escape_string($conn, $_POST['cust_id']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $cust_name = mysqli_real_escape_string($conn, $_POST['cust_name']);
    $cust_ic = mysqli_real_escape_string($conn, $_POST['cust_ic']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone_no = mysqli_real_escape_string($conn, $_POST['phone_no']);
    $cust_address = mysqli_real_escape_string($conn, $_POST['cust_address']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql_update = "UPDATE customer SET 
                   username = '$username',
                   password = '$password',
                   cust_name = '$cust_name',
                   cust_ic = '$cust_ic',
                   email = '$email',
                   phone_no = '$phone_no',
                   cust_address = '$cust_address',
                   status = '$status'
                   WHERE cust_id = '$cust_id'";

    if (mysqli_query($conn, $sql_update)) {
        echo "<script>alert('Customer updated successfully'); window.location.href='registered_customer.php';</script>";
    } else {
        echo "<script>alert('Error updating customer: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<div class='w3-container w3-blue'>
    <h5>Update Customer</h5>
</div>

<div class='w3-container w3-card-2'>
    <form action="" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="cust_id" value="<?= htmlspecialchars($customer['cust_id']) ?>">
        <table class="w3-table-all">
            <tr>
                <td>Customer ID</td>
                <td><input type="text" name="cust_id" value="<?= htmlspecialchars($customer['cust_id']) ?>" disabled></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" value="<?= htmlspecialchars($customer['username']) ?>" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password" value="<?= htmlspecialchars($customer['password']) ?>" required></td>
            </tr>
            <tr>
                <td>Customer Name</td>
                <td><input type="text" name="cust_name" value="<?= htmlspecialchars($customer['cust_name']) ?>" required></td>
            </tr>
            <tr>
                <td>Customer IC</td>
                <td><input type="text" name="cust_ic" value="<?= htmlspecialchars($customer['cust_ic']) ?>" required></td>
            </tr>
            <tr>
                <td>Customer Email</td>
                <td><input type="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>" required></td>
            </tr>
            <tr>
                <td>Phone Number</td>
                <td><input type="text" name="phone_no" value="<?= htmlspecialchars($customer['phone_no']) ?>" required></td>
            </tr>
            <tr>
                <td>Customer Address</td>
                <td><input type="text" name="cust_address" value="<?= htmlspecialchars($customer['cust_address']) ?>" required></td>
            </tr>
            <tr>
                <td>Status</td>
                <td><input type="text" name="status" value="<?= htmlspecialchars($customer['status']) ?>" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" class="w3-button w3-blue">Update</button>
                </td>
            </tr>
        </table>
    </form>
</div>
