<?php
// Check if GET data is passed
if (!empty($_GET)) {
    // Include the external connection file
    include('../MysqlConnection.php');
    
    // Get GET data
    $table = $_GET['table'];
    $field_id = $_GET['field_id'];
    $id = $_GET['id'];
    
    // SQL query to delete the record
    $delete_query = "DELETE FROM $table WHERE $field_id = '$id'";
    
    // Execute the deletion query and check if it was successful
    if (mysqli_query($condb, $delete_query)) {
        // Record deletion successful
        echo "<script>alert('Record deleted successfully'); window.history.back();</script>";
    } else {
        // Record deletion failed
        echo "<script>alert('Failed to delete record'); window.history.back();</script>";
    }
}
?>
