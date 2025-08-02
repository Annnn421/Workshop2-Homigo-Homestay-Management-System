<?php
// db_connectionisra.php
$servername = "192.168.192.126";
$username = "isra";
$password = "";
$dbname = "workshop2";

// Create connection
$conn_booking = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn_booking->connect_error) {
    die("Connection failed: " . $conn_booking->connect_error);
}

// Handle form input for filtering
$filter_month = isset($_POST['month']) ? $_POST['month'] : '';
$filter_year = isset($_POST['year']) ? $_POST['year'] : '';

// Build SQL query with filters if applicable
$sql = "
    SELECT 
        b.booking_id, 
        b.booking_date, 
        b.total_amount AS booking_total, 
        p.amount_paid, 
        p.payment_date 
    FROM BOOKING b
    LEFT JOIN PAYMENT p ON b.booking_id = p.booking_id
";

// Add filter conditions based on user selection
if ($filter_month) {
    $sql .= " WHERE MONTH(b.booking_date) = '$filter_month'";
} elseif ($filter_year) {
    $sql .= " WHERE YEAR(b.booking_date) = '$filter_year'";
}

$sql .= " ORDER BY b.booking_date DESC";

$result = $conn_booking->query($sql);

// Prepare data for the table and graph
$booking_dates = [];
$booking_totals = [];
$payment_totals = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $booking_dates[] = $row['booking_date'];
        $booking_totals[] = $row['booking_total'];
        $payment_totals[] = $row['amount_paid'];
    }
} else {
    echo "No records found for the selected period.";
}

$conn_booking->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Report</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h1>Booking Report</h1>

    <!-- Search Form -->
    <h2>Filter by Month or Year</h2>
    <form method="POST" action="">
        <label for="month">Month:</label>
        <select name="month" id="month">
            <option value="">--Select Month--</option>
            <option value="1" <?= $filter_month == '1' ? 'selected' : ''; ?>>January</option>
            <option value="2" <?= $filter_month == '2' ? 'selected' : ''; ?>>February</option>
            <option value="3" <?= $filter_month == '3' ? 'selected' : ''; ?>>March</option>
            <option value="4" <?= $filter_month == '4' ? 'selected' : ''; ?>>April</option>
            <option value="5" <?= $filter_month == '5' ? 'selected' : ''; ?>>May</option>
            <option value="6" <?= $filter_month == '6' ? 'selected' : ''; ?>>June</option>
            <option value="7" <?= $filter_month == '7' ? 'selected' : ''; ?>>July</option>
            <option value="8" <?= $filter_month == '8' ? 'selected' : ''; ?>>August</option>
            <option value="9" <?= $filter_month == '9' ? 'selected' : ''; ?>>September</option>
            <option value="10" <?= $filter_month == '10' ? 'selected' : ''; ?>>October</option>
            <option value="11" <?= $filter_month == '11' ? 'selected' : ''; ?>>November</option>
            <option value="12" <?= $filter_month == '12' ? 'selected' : ''; ?>>December</option>
        </select>

        <label for="year">Year:</label>
        <select name="year" id="year">
            <option value="">--Select Year--</option>
            <option value="2025" <?= $filter_year == '2025' ? 'selected' : ''; ?>>2025</option>
            <option value="2024" <?= $filter_year == '2024' ? 'selected' : ''; ?>>2024</option>
            <option value="2023" <?= $filter_year == '2023' ? 'selected' : ''; ?>>2023</option>
            <option value="2022" <?= $filter_year == '2022' ? 'selected' : ''; ?>>2022</option>
        </select>

        <button type="submit">Filter</button>
    </form>

    <!-- Table of Booking Data -->
    <h2>Booking Details</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Booking Date</th>
                <th>Total Amount (RM)</th>
                <th>Amount Paid (RM)</th>
                <th>Payment Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($booking_dates as $key => $date) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($booking_dates[$key]) . "</td>";
                echo "<td>" . htmlspecialchars($date) . "</td>";
                echo "<td>" . number_format($booking_totals[$key], 2) . "</td>";
                echo "<td>" . number_format($payment_totals[$key], 2) . "</td>";
                echo "<td>" . htmlspecialchars($booking_dates[$key]) . "</td>";  // Assuming payment date is same for simplicity
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Graph for Bookings and Payments -->
    <h2>Booking and Payment Graph</h2>
    <canvas id="bookingChart"></canvas>

    <script>
        const ctx = document.getElementById('bookingChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($booking_dates) ?>,
                datasets: [{
                    label: 'Total Booking Amount (RM)',
                    data: <?= json_encode($booking_totals) ?>,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderWidth: 1
                },
                {
                    label: 'Total Payment Amount (RM)',
                    data: <?= json_encode($payment_totals) ?>,
                    borderColor: 'rgba(255, 99, 132, 1)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</body>
</html>
