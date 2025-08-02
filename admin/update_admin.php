<!-- Include the manager header -->
<?php include ('admin_page.php'); ?>

<!-- Form to update manager data -->
<div class='w3-container w3-deep-orange'>
    <h5>Update Manager Information</h5>
</div>
<div class='w3-container w3-card-2 w3-margin-bottom'>
    <form class='w3-margin' action='' method='POST'>
        
        <label><b>Manager Name</b></label>
        <input class='w3-input w3-border w3-round-xxlarge w3-large' type='text' name='new_name' value='<?php echo $_GET['name']; ?>'><br>
        
        <label><b>Manager Identity Number (IC)</b></label>
        <input class='w3-input w3-border w3-round-xxlarge w3-large' type='text' name='new_ic' value='<?php echo $_GET['ic']; ?>'><br>
        
        <label><b>Manager Password</b></label>
        <input class='w3-input w3-border w3-round-xxlarge w3-large' type='password' name='new_password' value='<?php echo $_GET['password']; ?>'><br>
        
        <input class='w3-button w3-yellow w3-round-xxlarge w3-margin-bottom' type='submit' value='Update'>
    </form>
</div>

<?php include('../footer.php'); ?>

<?php
// Check if POST data is present
if (!empty($_POST)) {
    // Include the connection file from external folder
    include ('../MysqlConnection.php');
    
    // Get POST data
    $new_name = $_POST['new_name'];
    $new_ic = $_POST['new_ic'];
    $new_password = $_POST['new_password'];
    $old_ic = $_GET['ic'];
    
    // SQL query to update manager data in the table
    $sql_update = "UPDATE manager SET
        manager_name='$new_name',
        manager_ic='$new_ic',
        password='$new_password'
        WHERE
        manager_ic='$old_ic'";
    
    // Execute the update process
    if (mysqli_query($condb, $sql_update)) {
        // Successfully updated
        echo "<script>alert('Update Successful');
        window.location.href='manager_info.php';
        </script>";
    } else {
        // Update failed
        echo "<script>alert('Update Failed');
        window.history.back();</script>";
    }
}
?>
