<?php
// Database connection
include('../configIsra.php');

// Handle form input for filtering
$filter_year = isset($_POST['year']) ? $_POST['year'] : '';
$filter_month = isset($_POST['month']) ? $_POST['month'] : '';

// Build SQL query with filters if applicable
$sql = "SELECT 
            YEAR(b.booking_date) AS year,
            MONTH(b.booking_date) AS month,
            DAY(b.booking_date) AS day,
            SUM(b.total_amount) AS total_sales,
            SUM(p.amount_paid) AS total_payments,
            (SUM(p.amount_paid) - SUM(b.total_amount)) AS profit
        FROM 
            BOOKING b
        JOIN 
            PAYMENT p ON b.booking_id = p.booking_id
        WHERE 
            b.booking_status = 'Paid'";

// Add filter conditions based on user selection
if ($filter_year) {
    $sql .= " AND YEAR(b.booking_date) = '$filter_year'";
}

if ($filter_month) {
    $sql .= " AND MONTH(b.booking_date) = '$filter_month'";
}

$sql .= " GROUP BY YEAR(b.booking_date), MONTH(b.booking_date), DAY(b.booking_date)
          ORDER BY YEAR(b.booking_date) DESC, MONTH(b.booking_date) DESC, DAY(b.booking_date) DESC";

$result = $conn_booking->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Monthly and Daily Profit Report</h2>";

    // Search Form for filtering by Year or Month
    echo "<form method='POST'>
            <label for='year'>Year:</label>
            <select name='year' id='year'>
                <option value=''>--Select Year--</option>
                <option value='2025' " . ($filter_year == '2025' ? 'selected' : '') . ">2025</option>
                <option value='2024' " . ($filter_year == '2024' ? 'selected' : '') . ">2024</option>
                <option value='2023' " . ($filter_year == '2023' ? 'selected' : '') . ">2023</option>
            </select>

            <label for='month'>Month:</label>
            <select name='month' id='month'>
                <option value=''>--Select Month--</option>
                <option value='1' " . ($filter_month == '1' ? 'selected' : '') . ">January</option>
                <option value='2' " . ($filter_month == '2' ? 'selected' : '') . ">February</option>
                <option value='3' " . ($filter_month == '3' ? 'selected' : '') . ">March</option>
                <option value='4' " . ($filter_month == '4' ? 'selected' : '') . ">April</option>
                <option value='5' " . ($filter_month == '5' ? 'selected' : '') . ">May</option>
                <option value='6' " . ($filter_month == '6' ? 'selected' : '') . ">June</option>
                <option value='7' " . ($filter_month == '7' ? 'selected' : '') . ">July</option>
                <option value='8' " . ($filter_month == '8' ? 'selected' : '') . ">August</option>
                <option value='9' " . ($filter_month == '9' ? 'selected' : '') . ">September</option>
                <option value='10' " . ($filter_month == '10' ? 'selected' : '') . ">October</option>
                <option value='11' " . ($filter_month == '11' ? 'selected' : '') . ">November</option>
                <option value='12' " . ($filter_month == '12' ? 'selected' : '') . ">December</option>
            </select>
            <button type='submit'>Filter</button>
        </form>";

    // Table of results
    echo "<div style='overflow-x:auto;'>
            <table border='1' style='width: 100%; max-width: 800px; margin: 0 auto;'>
                <tr>
                    <th>Year</th>
                    <th>Month</th>
                    <th>Day</th>
                    <th>Total Sales Booking</th>
                    <th>Total Payments Table</th>
                    <th>Profit For Admin</th>
                </tr>";

    $months = [];
    $sales = [];
    $profits = [];
    $dates = [];
    $daily_sales = [];
    $daily_profits = [];

    while($row = $result->fetch_assoc()) {
        $year_month_day = $row['year'] . '-' . str_pad($row['month'], 2, '0', STR_PAD_LEFT) . '-' . str_pad($row['day'], 2, '0', STR_PAD_LEFT);
        echo "<tr>
                <td>" . $row['year'] . "</td>
                <td>" . $row['month'] . "</td>
                <td>" . $row['day'] . "</td>
                <td>" . number_format($row['total_sales'], 2) . "</td>
                <td>" . number_format($row['total_payments'], 2) . "</td>
                <td>" . number_format($row['profit'], 2) . "</td>
            </tr>";

        $months[] = $row['year'] . '-' . str_pad($row['month'], 2, '0', STR_PAD_LEFT);
        $sales[] = $row['total_sales'];
        $profits[] = $row['profit'];
        $dates[] = $year_month_day;
        $daily_sales[] = $row['total_sales'];
        $daily_profits[] = $row['profit'];
    }
    echo "</table></div>";

    // Include Chart.js for the graphs
    echo "<div style='max-width: 800px; margin: 20px auto;'>
            <canvas id='salesChart' height='300'></canvas>
          </div>";

    echo "<div style='max-width: 800px; margin: 20px auto;'>
            <canvas id='profitChart' height='300'></canvas>
          </div>";

    echo "<div style='max-width: 800px; margin: 20px auto;'>
            <canvas id='dailyChart' height='300'></canvas>
          </div>";

    // JavaScript for rendering the graphs
    echo "<script src='https://cdn.jsdelivr.net/npm/chart.js'></script>";
    echo "<script>
            // Monthly Sales Chart
            var ctxSales = document.getElementById('salesChart').getContext('2d');
            var salesChart = new Chart(ctxSales, {
                type: 'line',
                data: {
                    labels: " . json_encode($months) . ",
                    datasets: [{
                        label: 'Total Sales by Month',
                        data: " . json_encode($sales) . ",
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Monthly Profit Chart
            var ctxProfit = document.getElementById('profitChart').getContext('2d');
            var profitChart = new Chart(ctxProfit, {
                type: 'line',
                data: {
                    labels: " . json_encode($months) . ",
                    datasets: [{
                        label: 'Profit by Month',
                        data: " . json_encode($profits) . ",
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Daily Sales and Profit Chart
            var ctxDaily = document.getElementById('dailyChart').getContext('2d');
            var dailyChart = new Chart(ctxDaily, {
                type: 'line',
                data: {
                    labels: " . json_encode($dates) . ",
                    datasets: [{
                        label: 'Total Sales by Day',
                        data: " . json_encode($daily_sales) . ",
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1,
                        fill: false
                    },
                    {
                        label: 'Profit by Day',
                        data: " . json_encode($daily_profits) . ",
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
          </script>";
} else {
    echo "No records found for the selected filter.";
}

$conn_booking->close();
?>
