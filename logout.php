<?PHP
# Starting the session function
session_start();
# Removing the values of session variables
session_unset();
# Stopping the session function
session_destroy();

if(!empty($_GET))
{
    if($_GET['id'] == "admin"); 
    header("location:admin/index.php"); 
}
else
{
    header("location:index.php");
}

?>
