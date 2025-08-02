<?php
// Database connection settings
include('../configshaf.php');

// Verify if the `homestay` and `house` tables exist in the database
$homestayCheckQuery = "SELECT to_regclass('public.homestay')";
$houseCheckQuery = "SELECT to_regclass('public.house')";

$homestayResult = $pdo->query($homestayCheckQuery)->fetchColumn();
$houseResult = $pdo->query($houseCheckQuery)->fetchColumn();

if (!$homestayResult) {
    die("Error: Table 'homestay' does not exist in the database.");
}

if (!$houseResult) {
    die("Error: Table 'house' does not exist in the database.");
}

// Initialize search variable
$search = '';
if (isset($_POST['search'])) {
    $search = trim($_POST['search']);
}

// SQL Query to join the `homestay` and `house` tables with optional search
$sql_query = "
SELECT 
    homestay.homestay_name, 
    homestay.address, 
    homestay.description AS homestay_description, 
    homestay.homestay_type, 
    house.no_of_room, 
    house.price_per_night, 
    house.acommodate, 
    house.description AS house_description
FROM 
    homestay
JOIN house ON homestay.homestay_id = house.homestay_id
";

if (!empty($search)) {
    $sql_query .= "WHERE homestay.homestay_name ILIKE :search OR homestay.address ILIKE :search";
}

try {
    $stmt = $pdo->prepare($sql_query);
    if (!empty($search)) {
        $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
    }
    $stmt->execute();
} catch (PDOException $e) {
    die("Error executing query: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homestay and House Information</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>
 <!-- Back Button -->
 <a href="admin_page.php" class="back-btn">Back to Dashboard</a>
    <h1>Homestay and House Information</h1>

    <!-- Search Form -->
    <form method="POST" action="">
        <label for="search">Search:</label>
        <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Enter homestay name or address">
        <button type="submit">Search</button>
    </form>

    <?php
    if ($stmt->rowCount() > 0) {
        echo "<table>
                <tr>
                    <th>Homestay Name</th>
                    <th>Address</th>
                    <th>Homestay Description</th>
                    <th>Homestay Type</th>
                    <th>No of Rooms</th>
                    <th>Price Per Night</th>
                    <th>Accommodation Capacity</th>
                    <th>House Description</th>
                </tr>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['homestay_name']) . "</td>
                    <td>" . htmlspecialchars($row['address']) . "</td>
                    <td>" . htmlspecialchars($row['homestay_description']) . "</td>
                    <td>" . htmlspecialchars($row['homestay_type']) . "</td>
                    <td>" . htmlspecialchars($row['no_of_room']) . "</td>
                    <td>" . htmlspecialchars($row['price_per_night']) . "</td>
                    <td>" . htmlspecialchars($row['acommodate']) . "</td>
                    <td>" . htmlspecialchars($row['house_description']) . "</td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No results found.</p>";
    }

    // Close the connection (PDO doesn't need to be explicitly closed, as it will automatically close when the script ends)
    $pdo = null;
    ?>

</body>
</html>
