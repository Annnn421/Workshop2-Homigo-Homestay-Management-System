<?php
include('../MysqlConnection.php');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Delete Homestay Owner
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['howner_id'])) {
    $howner_id = mysqli_real_escape_string($conn, $_GET['howner_id']);

    $sql_delete = "DELETE FROM homestay_owner WHERE howner_id = '$howner_id'";

    if (mysqli_query($conn, $sql_delete)) {
        echo "<script>alert('Homestay owner deleted successfully'); window.location.href='registered_howner.php';</script>";
    } else {
        echo "<script>alert('Error deleting homestay owner: " . mysqli_error($conn) . "');</script>";
    }
}

// --- Search Functionality ---
$search_term = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$sql_query = "SELECT * FROM homestay_owner";

if (!empty($search_term)) {
    $sql_query .= " WHERE usernameH LIKE '%$search_term%' OR howner_name LIKE '%$search_term%'";
}

$result_query = mysqli_query($conn, $sql_query);

if (!$result_query) {
    die("Error executing query: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Homestay Owners</title>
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
             display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header h2 {
            margin: 0;
            flex-grow: 1;
             text-align: center;
        }


         .search-box {
            display: flex;
            align-items: center;
             margin-left: 20px; /* Added margin */
            flex-shrink: 0;
        }

         .search-box input[type="text"] {
                padding: 8px 12px;
                border: 1px solid #ddd;
                border-radius: 4px;
                margin-right: 10px;
            }

            .search-box button {
                padding: 8px 15px;
                background-color: #4CAF50;
                color: white;
                border: none;
                border-radius: 4px;
                cursor: pointer;
            }

            .search-box button:hover {
                background-color: #45a049;
            }


        .table-container {
            margin-top: 30px;
            padding: 20px;
            background-color: #fafafa;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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

        .no-owners {
            text-align: center;
            padding: 20px;
            font-size: 18px;
            color: #777;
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
            <h2>Registered Homestay Owners</h2>
             <!-- Search box -->
            <div class="search-box">
                <form action="" method="GET">
                    <input type="text" name="search" placeholder="Search by username or name" value="<?= htmlspecialchars($search_term) ?>">
                    <button type="submit">Search</button>
                </form>
            </div>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Homestay Owner ID</th>
                        <th>Username</th>
                        <th>Owner Name</th>
                        <th>IC Number</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Account Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($result_query) > 0) {
                        while ($record = mysqli_fetch_assoc($result_query)): 
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($record['howner_id']) ?></td>
                        <td><?= htmlspecialchars($record['usernameH']) ?></td>
                        <td><?= htmlspecialchars($record['howner_name']) ?></td>
                        <td><?= htmlspecialchars($record['howner_ic']) ?></td>
                        <td><?= htmlspecialchars($record['howner_email']) ?></td>
                        <td><?= htmlspecialchars($record['howner_telno']) ?></td>
                        <td><?= htmlspecialchars($record['acc_status']) ?></td>
                        <td>
                            <div class="action-links">
                                <a href="registered_howner.php?action=delete&howner_id=<?= htmlspecialchars($record['howner_id']) ?>" 
                                   onclick="return confirm('Are you sure you want to delete this homestay owner?')">Delete</a> |
                                <a href="howner_update_form.php?<?= http_build_query($record) ?>">Update</a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='9' class='no-owners'>No homestay owners found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>