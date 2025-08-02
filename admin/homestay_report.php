<?php
// Database configuration
$db_host = '192.168.192.88'; // Change this to your database host
$db_port = '5432';       // Change this to your database port
$db_name = 'workshop2';   // Change this to your database name
$db_user = 'postgres';   // Change this to your database user
$db_password = '1234';  // Change this to your database password


try {
    // Create a PDO instance for PostgreSQL connection
    $pdo = new PDO("pgsql:host=$db_host;port=$db_port;dbname=$db_name", $db_user, $db_password);
    
    // Fetch homestay booking data
    $stmt = $pdo->query("
        SELECT 
            h.homestay_name,
            COUNT(b.booking_id) AS total_bookings,
            SUM(b.total_amount) AS total_revenue
        FROM homestay h
        JOIN house ho ON h.homestay_id = ho.homestay_id
        JOIN booking_details bd ON ho.house_id = bd.house_id
        JOIN booking b ON bd.booking_id = b.booking_id
        GROUP BY h.homestay_name
        ORDER BY total_bookings DESC
    ");
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Prepare data for the graph
    $labels = [];
    $data = [];
    foreach ($bookings as $row) {
        $labels[] = $row['homestay_name'];
        $data[] = $row['total_bookings'];
    }
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homestay Report</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h1>Homestay Report</h1>

    <!-- Table -->
    <h2>Booking Data</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Homestay Name</th>
                <th>Total Bookings</th>
                <th>Total Revenue (RM)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['homestay_name']) ?></td>
                    <td><?= htmlspecialchars($row['total_bookings']) ?></td>
                    <td><?= number_format($row['total_revenue'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Graph -->
    <h2>Booking Graph</h2>
    <canvas id="bookingChart"></canvas>

    <script>
        const ctx = document.getElementById('bookingChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Total Bookings',
                    data: <?= json_encode($data) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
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
