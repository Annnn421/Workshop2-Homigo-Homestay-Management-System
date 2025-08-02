<?php
include('admin_page.php');
include('../MysqlConnection.php');

if (isset($_GET['id'])) {
    $howner_id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "SELECT * FROM homestay_owner WHERE howner_id = '$howner_id'";
    $result = mysqli_query($conn, $query);
    $record = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $howner_id = mysqli_real_escape_string($conn, $_POST['howner_id']);
    $usernameH = mysqli_real_escape_string($conn, $_POST['usernameH']);
    $passwordH = mysqli_real_escape_string($conn, $_POST['passwordH']);
    $howner_name = mysqli_real_escape_string($conn, $_POST['howner_name']);
    $howner_ic = mysqli_real_escape_string($conn, $_POST['howner_ic']);
    $howner_email = mysqli_real_escape_string($conn, $_POST['howner_email']);
    $howner_telno = mysqli_real_escape_string($conn, $_POST['howner_telno']);
    $acc_status = mysqli_real_escape_string($conn, $_POST['acc_status']);

    $sql_update = "UPDATE homestay_owner SET
        usernameH = '$usernameH',
        passwordH = '$passwordH',
        howner_name = '$howner_name',
        howner_ic = '$howner_ic',
        howner_email = '$howner_email',
        howner_telno = '$howner_telno',
        acc_status = '$acc_status'
        WHERE howner_id = '$howner_id'";

    if (mysqli_query($conn, $sql_update)) {
        echo "<script>alert('Homestay owner updated successfully'); window.location.href='admin_page.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<div class="w3-container">
    <h3>Edit Homestay Owner</h3>
    <form method="POST">
        <input type="hidden" name="howner_id" value="<?= htmlspecialchars($record['howner_id']) ?>">
        <label>Username:</label>
        <input type="text" name="usernameH" value="<?= htmlspecialchars($record['usernameH']) ?>" required>
        <label>Password:</label>
        <input type="password" name="passwordH" value="<?= htmlspecialchars($record['passwordH']) ?>" required>
        <label>Name:</label>
        <input type="text" name="howner_name" value="<?= htmlspecialchars($record['howner_name']) ?>" required>
        <label>IC:</label>
        <input type="text" name="howner_ic" value="<?= htmlspecialchars($record['howner_ic']) ?>" required>
        <label>Email:</label>
        <input type="email" name="howner_email" value="<?= htmlspecialchars($record['howner_email']) ?>" required>
        <label>Phone Number:</label>
        <input type="text" name="howner_telno" value="<?= htmlspecialchars($record['howner_telno']) ?>" required>
        <label>Status:</label>
        <input type="text" name="acc_status" value="<?= htmlspecialchars($record['acc_status']) ?>" required>
        <button type="submit">Update</button>
    </form>
</div>
