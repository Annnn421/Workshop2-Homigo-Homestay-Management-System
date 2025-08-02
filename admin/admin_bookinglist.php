<?php

include('../configIsra.php');

// Verify if the `BOOKING` table exists in the database
$tableCheckQuery = "SHOW TABLES LIKE 'BOOKING'";
$tableResult = $conn_booking->query($tableCheckQuery);  

if ($tableResult->num_rows === 0) {
    die("Error: Table 'BOOKING' does not exist in the database.");
}

// Initialize the SQL query
$sql_query = "
SELECT 
    BOOKING.booking_id, 
    BOOKING.booking_date, 
    BOOKING_DETAIL.check_in_date,
    BOOKING_DETAIL.check_out_date,
    PAYMENT.amount_paid 
FROM 
    BOOKING 
JOIN BOOKING_DETAIL ON BOOKING.booking_id = BOOKING_DETAIL.booking_id
JOIN PAYMENT ON BOOKING.booking_id = PAYMENT.booking_id
";

// Check if a month is selected for filtering
if (isset($_POST['month']) && !empty($_POST['month'])) {
    $month = $_POST['month'];
    // Modify the SQL query to filter by the selected month
    $sql_query .= " WHERE BOOKING.booking_date LIKE '%$month%'";
}

// Execute the query using the booking connection
$result = $conn_booking->query($sql_query);

?>
 <!-- Back Button -->
 <a href="admin_page.php" class="back-btn">Back to Dashboard</a>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Search</title>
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
        .form-container {
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
        }
        select {
            padding: 5px;
            margin-left: 10px;
        }
        input[type="submit"] {
            padding: 5px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <form method="POST" action="">
            <label for="month">Select Month:</label>
            <select name="month" id="month">
                <option value="">-- Select Month --</option>
                <option value="-01-">January</option>
                <option value="-02-">February</option>
                <option value="-03-">March</option>
                <option value="-04-">April</option>
                <option value="-05-">May</option>
                <option value="-06-">June</option>
                <option value="-07-">July</option>
                <option value="-08-">August</option>
                <option value="-09-">September</option>
                <option value="-10-">October</option>
                <option value="-11-">November</option>
                <option value="-12-">December</option>
            </select>
            <input type="submit" value="Search">
        </form>
    </div>

    <?php
    if ($result === false) {
        die("Error executing query: " . $conn_booking->error);
    } else {
        // Display results in a table
        if ($result->num_rows > 0) {
            echo "<table>
                    <tr>
                        <th>Booking ID</th>
                        <th>Booking Date</th>
                        <th>Check-In Date</th>
                        <th>Check-Out Date</th>
                        <th>Amount Paid</th>
                    </tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row['booking_id'] . "</td>
                        <td>" . $row['booking_date'] . "</td>
                        <td>" . $row['check_in_date'] . "</td>
                        <td>" . $row['check_out_date'] . "</td>
                        <td>" . $row['amount_paid'] . "</td>
                    </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No results found for the selected month.</p>";
        }
    }

    // Close connection
    $conn_booking->close();
    ?>

</body>
</html>
