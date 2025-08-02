<?php
include('../MysqlConnection.php');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Delete Customer
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['cust_id'])) {
    $cust_id = mysqli_real_escape_string($conn, $_GET['cust_id']);

    $sql_delete = "DELETE FROM customer WHERE cust_id = '$cust_id'";

    if (mysqli_query($conn, $sql_delete)) {
        echo "<script>alert('Customer deleted successfully'); window.location.href='registered_customer.php';</script>";
    } else {
        echo "<script>alert('Error deleting customer: " . mysqli_error($conn) . "');</script>";
    }
}

// --- Search Functionality ---
$search_term = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$sql_query = "SELECT * FROM customer";

if (!empty($search_term)) {
    $sql_query .= " WHERE username LIKE '%$search_term%' OR cust_name LIKE '%$search_term%'";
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
    <title>Registered Customers</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
      <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #2e3a59;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header h2 {
            margin: 0;
            flex-grow: 1;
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
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #2e3a59;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .actions a {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        .alert {
            color: #e74c3c;
            font-weight: bold;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .no-customers {
            text-align: center;
            padding: 20px;
            font-size: 18px;
            color: #888;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            table {
                font-size: 14px;
            }

            th, td {
                padding: 10px;
            }

            .container {
                padding: 15px;
            }
        }
         .back-btn {
            display: inline-block;
            padding: 10px 20px;
            margin-bottom: 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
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
            <h2>Registered Customers</h2>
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
                        <th>Customer ID</th>
                        <th>Username</th>
                        <th>Customer Name</th>
                        <th>Customer IC</th>
                        <th>Customer Email</th>
                        <th>Phone Number</th>
                        <th>Customer Address</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($result_query) > 0) {
                        while ($record = mysqli_fetch_assoc($result_query)): 
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($record['cust_id']) ?></td>
                        <td><?= htmlspecialchars($record['username']) ?></td>
                        <td><?= htmlspecialchars($record['cust_name']) ?></td>
                        <td><?= htmlspecialchars($record['cust_ic']) ?></td>
                        <td><?= htmlspecialchars($record['email']) ?></td>
                        <td><?= htmlspecialchars($record['phone_no']) ?></td>
                        <td><?= htmlspecialchars($record['cust_address']) ?></td>
                        <td><?= htmlspecialchars($record['status']) ?></td>
                        <td>
                            <div class="actions">
                                <a href="registered_customer.php?action=delete&cust_id=<?= htmlspecialchars($record['cust_id']) ?>" 
                                   onclick="return confirm('Are you sure you want to delete this customer?')">Delete</a> |
                                <a href="customer_update_form.php?<?= http_build_query($record) ?>">Update</a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='10' class='no-customers'>No customers found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>