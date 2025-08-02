<?php
// Oracle DB connection parameters
$oracle_host = '192.168.192.10';  // Oracle DB host
$oracle_port = '1555';  // Oracle DB port
$oracle_service_name = 'orcl';  // Oracle DB service name
$oracle_username = 'c##fariz';  // Oracle DB username
$oracle_password = '1234';  // Oracle DB password

// Construct the Oracle connection string (using service name)
$conn_str = "(DESCRIPTION=(ADDRESS_LIST=(ADDRESS=(PROTOCOL=TCP)(HOST=$oracle_host)(PORT=$oracle_port)))(CONNECT_DATA=(SERVICE_NAME=$oracle_service_name)))";

// Try to establish the connection
$conn = oci_connect($oracle_username, $oracle_password, $conn_str);

// Check if the connection failed
if (!$conn) {
    $e = oci_error();
    die("Failed to connect to Oracle: " . $e['message']); // Exit the script if connection fails
}

// SQL query to fetch reviews and average ratings from Oracle database
$sql_reviews = "
SELECT 
    h.homestay_name,
    AVG(r.rating_clean) AS average_rating_clean,
    AVG(r.rating_property) AS average_rating_property,
    AVG(r.rating_price) AS average_rating_price,
    AVG(r.rating_amenities) AS average_rating_amenities,
    COUNT(r.review_id) AS total_reviews
FROM 
    fetch_homestay h
LEFT JOIN 
    fetch_booking_details bd ON h.homestay_id = bd.homestay_id
LEFT JOIN 
    fetch_booking b ON bd.booking_id = b.booking_id
LEFT JOIN 
    review r ON b.booking_id = r.booking_id
GROUP BY 
    h.homestay_name
ORDER BY 
    h.homestay_name ASC
";

// Prepare and execute the query
$stid = oci_parse($conn, $sql_reviews);
oci_execute($stid);

// Initialize arrays to store data for chart
$homestays = [];
$rating_clean = [];
$rating_property = [];
$rating_price = [];
$rating_amenities = [];
$total_reviews = [];

$highest_clean = ['name' => '', 'value' => 0];
$highest_property = ['name' => '', 'value' => 0];
$highest_price = ['name' => '', 'value' => 0];
$highest_amenities = ['name' => '', 'value' => 0];
$total_homestays = 0;
$total_reviews_count = 0;

while ($row = oci_fetch_assoc($stid)) {
    $homestays[] = $row['HOMESTAY_NAME'];
    $rating_clean[] = $row['AVERAGE_RATING_CLEAN'];
    $rating_property[] = $row['AVERAGE_RATING_PROPERTY'];
    $rating_price[] = $row['AVERAGE_RATING_PRICE'];
    $rating_amenities[] = $row['AVERAGE_RATING_AMENITIES'];
    $total_reviews[] = $row['TOTAL_REVIEWS'];

    // Track the highest ratings
    if ($row['AVERAGE_RATING_CLEAN'] > $highest_clean['value']) {
        $highest_clean = ['name' => $row['HOMESTAY_NAME'], 'value' => $row['AVERAGE_RATING_CLEAN']];
    }
    if ($row['AVERAGE_RATING_PROPERTY'] > $highest_property['value']) {
        $highest_property = ['name' => $row['HOMESTAY_NAME'], 'value' => $row['AVERAGE_RATING_PROPERTY']];
    }
    if ($row['AVERAGE_RATING_PRICE'] > $highest_price['value']) {
        $highest_price = ['name' => $row['HOMESTAY_NAME'], 'value' => $row['AVERAGE_RATING_PRICE']];
    }
    if ($row['AVERAGE_RATING_AMENITIES'] > $highest_amenities['value']) {
        $highest_amenities = ['name' => $row['HOMESTAY_NAME'], 'value' => $row['AVERAGE_RATING_AMENITIES']];
    }
    $total_homestays++;
    $total_reviews_count += $row['TOTAL_REVIEWS']; // Sum up the total reviews
}

// Close the Oracle connection
oci_free_statement($stid);
oci_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homestay Ratings</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f9;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        h2 {
            text-align: center;
            margin-top: 50px;
            color: #333;
        }
        canvas {
            width: 100% !important;
            height: 500px !important;
            margin: 20px auto;
        }
        .chart-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        .chart-section {
            margin-top: 50px;
        }
        .summary-section {
            text-align: center;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }
        table {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
            text-align: left;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
    <h1>Homestay Average Ratings by Category</h1>

    <!-- Bar Chart for Overall Ratings -->
    <div class="chart-container">
        <canvas id="ratingsChart"></canvas>
    </div>

    <!-- Table for Highest Ratings -->
    <div class="chart-section">
        <h2>Homestays with Highest Average Ratings</h2>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Homestay Name</th>
                    <th>Highest Rating</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Cleanliness</td>
                    <td><?php echo $highest_clean['name']; ?></td>
                    <td><?php echo number_format($highest_clean['value'], 2); ?></td>
                </tr>
                <tr>
                    <td>Property</td>
                    <td><?php echo $highest_property['name']; ?></td>
                    <td><?php echo number_format($highest_property['value'], 2); ?></td>
                </tr>
                <tr>
                    <td>Price</td>
                    <td><?php echo $highest_price['name']; ?></td>
                    <td><?php echo number_format($highest_price['value'], 2); ?></td>
                </tr>
                <tr>
                    <td>Amenities</td>
                    <td><?php echo $highest_amenities['name']; ?></td>
                    <td><?php echo number_format($highest_amenities['value'], 2); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Summary Section -->
    <div class="summary-section">
        <h2>Summary</h2>
        <p><strong>Total Homestays:</strong> <?php echo $total_homestays; ?></p>
        <p><strong>Total Reviews:</strong> <?php echo $total_reviews_count; ?></p>
        <p><strong>Highest Cleanliness Rating:</strong> <?php echo $highest_clean['name']; ?> with a rating of <?php echo number_format($highest_clean['value'], 2); ?></p>
        <p><strong>Highest Property Rating:</strong> <?php echo $highest_property['name']; ?> with a rating of <?php echo number_format($highest_property['value'], 2); ?></p>
        <p><strong>Highest Price Rating:</strong> <?php echo $highest_price['name']; ?> with a rating of <?php echo number_format($highest_price['value'], 2); ?></p>
        <p><strong>Highest Amenities Rating:</strong> <?php echo $highest_amenities['name']; ?> with a rating of <?php echo number_format($highest_amenities['value'], 2); ?></p>
    </div>

    <script>
        // Bar Chart for Overall Ratings
        var ctx = document.getElementById('ratingsChart').getContext('2d');
        var ratingsChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($homestays); ?>, // Homestay names
                datasets: [{
                    label: 'Cleanliness Rating',
                    data: <?php echo json_encode($rating_clean); ?>,
                    backgroundColor: 'rgba(75, 192, 192, 0.7)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }, {
                    label: 'Property Rating',
                    data: <?php echo json_encode($rating_property); ?>,
                    backgroundColor: 'rgba(153, 102, 255, 0.7)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 1
                }, {
                    label: 'Price Rating',
                    data: <?php echo json_encode($rating_price); ?>,
                    backgroundColor: 'rgba(255, 159, 64, 0.7)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 1
                }, {
                    label: 'Amenities Rating',
                    data: <?php echo json_encode($rating_amenities); ?>,
                    backgroundColor: 'rgba(255, 99, 132, 0.7)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Average Ratings for Homestays by Category',
                        font: {
                            size: 20,
                            weight: 'bold'
                        },
                        color: '#333'
                    },
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            font: {
                                size: 14
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 5, // Ratings are typically between 0-5
                        title: {
                            display: true,
                            text: 'Average Rating',
                            font: {
                                size: 16
                            }
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Homestay Name',
                            font: {
                                size: 16
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                barThickness: 30, // Thicker bars for better visibility
                responsive: true,
                maintainAspectRatio: false, // Allow chart to fill container width
                layout: {
                    padding: {
                        left: 10,
                        right: 10,
                        top: 20,
                        bottom: 20
                    }
                }
            }
        });
    </script>
</body>
</html>
