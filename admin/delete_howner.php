<?php
include('admin_page.php');
include('../MysqlConnection.php');

if (isset($_GET['id'])) {
    $howner_id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql_delete = "DELETE FROM homestay_owner WHERE howner_id = '$howner_id'";

    if (mysqli_query($conn, $sql_delete)) {
        echo "<script>alert('Homestay owner deleted successfully'); window.location.href='admin_page.php';</script>";
    } else {
        echo "<script>alert('Error deleting record: " . mysqli_error($conn) . "');</script>";
    }
}
?>
