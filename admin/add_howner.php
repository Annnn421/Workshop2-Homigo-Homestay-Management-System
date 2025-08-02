<?php
include('admin_page.php');
include('../MysqlConnection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $howner_id = mysqli_real_escape_string($conn, $_POST['howner_id']);
    $usernameH = mysqli_real_escape_string($conn, $_POST['usernameH']);
    $passwordH = mysqli_real_escape_string($conn, $_POST['passwordH']);
    $howner_name = mysqli_real_escape_string($conn, $_POST['howner_name']);
    $howner_ic = mysqli_real_escape_string($conn, $_POST['howner_ic']);
    $howner_email = mysqli_real_escape_string($conn, $_POST['howner_email']);
    $howner_telno = mysqli_real_escape_string($conn, $_POST['howner_telno']);
    $acc_status = 'yes';

    $sql_insert = "INSERT INTO homestay_owner 
        (howner_id, usernameH, passwordH, howner_name, howner_ic, howner_email, howner_telno, acc_status)
        VALUES ('$howner_id', '$usernameH', '$passwordH', '$howner_name', '$howner_ic', '$howner_email', '$howner_telno', '$acc_status')";

    if (mysqli_query($conn, $sql_insert)) {
        echo "<script>alert('Homestay owner added successfully'); window.location.href='admin_page.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<div class="w3-container">
    <h3>Add New Homestay Owner</h3>
    <form method="POST">
        <label>ID:</label>
        <input type="text" name="howner_id" required>
        <label>Username:</label>
        <input type="text" name="usernameH" required>
        <label>Password:</label>
        <input type="password" name="passwordH" required>
        <label>Name:</label>
        <input type="text" name="howner_name" required>
        <label>IC:</label>
        <input type="text" name="howner_ic" required>
        <label>Email:</label>
        <input type="email" name="howner_email" required>
        <label>Phone Number:</label>
        <input type="text" name="howner_telno" required>
        <button type="submit">Add</button>
    </form>
</div>
