<?php
include('../MysqlConnection.php');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$error_message = "";
$success_message = "";



# Save New Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    $admin_id = mysqli_real_escape_string($conn, $_POST['admin_id']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $admin_name = mysqli_real_escape_string($conn, $_POST['admin_name']);
    $admin_email = mysqli_real_escape_string($conn, $_POST['admin_email']);
    $admin_role = mysqli_real_escape_string($conn, $_POST['admin_role']);

    $sql_insert = "INSERT INTO admin (admin_id, username, password, admin_name, admin_email, admin_role) 
                   VALUES ('$admin_id', '$username', '$password', '$admin_name', '$admin_email', '$admin_role')";
    
    if (mysqli_query($conn, $sql_insert)) {
        echo "<script>alert('Admin saved successfully'); window.location.href='admin_registration.php';</script>";
    } else {
        echo "<script>alert('Error saving admin: " . mysqli_error($conn) . "');</script>";
    }
}

# Update Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $admin_id =  trim($_POST['admin_id']);
    $username =  trim($_POST['username']);
    $password =  trim($_POST['password']);
    $admin_name =  trim($_POST['admin_name']);
    $admin_email = trim($_POST['admin_email']);
    $admin_role = trim($_POST['admin_role']);


    $sql_update = "UPDATE admin SET username = ?, admin_name = ?, admin_email = ?, admin_role = ? ";

    if (!empty($password)){
           $hashed_password = password_hash($password, PASSWORD_DEFAULT);
           $sql_update .= ", password = ? ";
    }

    $sql_update .= "WHERE admin_id = ?";
    $stmt_update = mysqli_prepare($conn, $sql_update);


    if ($stmt_update) {

          if (!empty($password)) {
              mysqli_stmt_bind_param($stmt_update, "ssssss", $username, $admin_name, $admin_email, $admin_role, $hashed_password, $admin_id);
          }
          else {
              mysqli_stmt_bind_param($stmt_update, "sssss", $username, $admin_name, $admin_email, $admin_role, $admin_id);
            }
      if (mysqli_stmt_execute($stmt_update)) {
            $success_message = "Admin updated successfully";
            echo "<script>alert('Admin updated successfully'); window.location.href='admin_registration.php';</script>";
        } else {
            $error_message = "Error updating admin: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt_update);
    } else {
        $error_message = "Error preparing statement: " . mysqli_error($conn);
    }
}


# Delete Admin
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $admin_id = mysqli_real_escape_string($conn, $_GET['admin_id']);
    $sql_delete = "DELETE FROM admin WHERE admin_id = ?";
     $stmt_delete = mysqli_prepare($conn, $sql_delete);

        if ($stmt_delete) {
            mysqli_stmt_bind_param($stmt_delete, "s", $admin_id);
        if (mysqli_stmt_execute($stmt_delete)) {
               $success_message ="Admin deleted successfully";
                  echo "<script>alert('Admin deleted successfully'); window.location.href='admin_registration.php';</script>";
            }
            else {
            $error_message = "Error deleting admin: " . mysqli_error($conn);
            }
              mysqli_stmt_close($stmt_delete);
        }
          else {
           $error_message = "Error preparing statement: " . mysqli_error($conn);
          }
}

# Fetch Admin Data
$sql_query = "SELECT * FROM admin";
$result_query = mysqli_query($conn, $sql_query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap">
     <style>
          body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #2e3a59;
            color: #fff;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }

        .form-container {
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 8px;
            background-color: #fafafa;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .form-container input,
        .form-container button {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ddd;
            font-size: 16px;
        }

        .form-container button {
            background-color: #2e3a59;
            color: #fff;
            cursor: pointer;
        }

        .form-container button:hover {
            background-color: #3e4e7b;
        }

        .table-container {
            margin-top: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #2e3a59;
            color: #fff;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        .action-links {
            display: flex;
            gap: 10px;
        }

        .action-links a {
            color: #1f73b7;
            text-decoration: none;
        }

        .action-links a:hover {
            text-decoration: underline;
        }

        .alert {
            color: #f44336;
            font-weight: bold;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert.success {
            color: #4caf50;
        }
           .back-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            display: inline-block;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }

        .back-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
 <!-- Back Button -->
     <a href="admin_page.php" class="back-btn">Back to Dashboard</a>
<div class="container">

    <div class="header">
        <h2>Admin Registration</h2>
    </div>

    <?php if ($error_message): ?>
        <div class="alert"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <?php if ($success_message): ?>
        <div class="alert success"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <!-- Add New Admin Form -->
    <div class="form-container">
        <h3>Add New Admin</h3>
        <form action="" method="POST">
             <input type="hidden" name="action" value="save">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="admin_name" placeholder="Admin Name" required>
            <input type="email" name="admin_email" placeholder="Admin Email" required>
            <input type="text" name="admin_role" placeholder="Admin Role" required>
            <button type="submit">Save Admin</button>
        </form>
    </div>

    <!-- Admin Table -->
    <div class="table-container">
        <h3>Existing Admins</h3>
        <table>
            <tr>
                <th>Admin ID</th>
                <th>Username</th>
                <th>Admin Name</th>
                <th>Admin Email</th>
                <th>Admin Role</th>
                <th>Actions</th>
            </tr>
            <?php while ($record = mysqli_fetch_assoc($result_query)): ?>
                <tr>
                    <td><?= htmlspecialchars($record['admin_id']) ?></td>
                    <td><?= htmlspecialchars($record['username']) ?></td>
                    <td><?= htmlspecialchars($record['admin_name']) ?></td>
                    <td><?= htmlspecialchars($record['admin_email']) ?></td>
                    <td><?= htmlspecialchars($record['admin_role']) ?></td>
                    <td>
                        <div class="action-links">
                            <a href="admin_registration.php?action=delete&admin_id=<?= htmlspecialchars($record['admin_id']) ?>" 
                               onclick="return confirm('Are you sure you want to delete this admin?')">Delete</a>
                            |
                            <a href="admin_update_form.php?<?= http_build_query($record) ?>">Update</a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

</body>
</html>