<?php
// Include database connection files
include('../MysqlConnection.php');

// --- Pagination Settings ---
$recordsPerPage = 10;

// --- Customer Data ---
// Get current page number for customers
$customerPage = isset($_GET['customer_page']) ? intval($_GET['customer_page']) : 1;
$customerOffset = ($customerPage - 1) * $recordsPerPage;

// Fetch customer data with pagination
$customerQuery = "SELECT cust_name, cust_id, phone_no, email, status FROM customer LIMIT $recordsPerPage OFFSET $customerOffset";
$customerResult = mysqli_query($conn, $customerQuery);

// Count total number of customer records (for pagination links)
$customerTotalRecordsQuery = "SELECT COUNT(*) as total FROM customer";
$customerTotalResult = mysqli_query($conn, $customerTotalRecordsQuery);
$customerTotalRows = mysqli_fetch_assoc($customerTotalResult)['total'];
$customerTotalPages = ceil($customerTotalRows / $recordsPerPage);


// --- Homestay Owner Data ---
// Get current page number for homestay owners
$ownerPage = isset($_GET['owner_page']) ? intval($_GET['owner_page']) : 1;
$ownerOffset = ($ownerPage - 1) * $recordsPerPage;

// Fetch homestay owner data with pagination
$ownerQuery = "SELECT howner_name, howner_id, howner_telno, howner_email, acc_status FROM homestay_owner LIMIT $recordsPerPage OFFSET $ownerOffset";
$ownerResult = mysqli_query($conn, $ownerQuery);

// Count total number of homestay owner records (for pagination links)
$ownerTotalRecordsQuery = "SELECT COUNT(*) as total FROM homestay_owner";
$ownerTotalResult = mysqli_query($conn, $ownerTotalRecordsQuery);
$ownerTotalRows = mysqli_fetch_assoc($ownerTotalResult)['total'];
$ownerTotalPages = ceil($ownerTotalRows / $recordsPerPage);


// Prepare data for Chart.js
$customerData = [];
$ownerData = [];
$statusCounts = ['Active' => 0, 'Inactive' => 0];
$ownerStatusCounts = ['Yes' => 0, 'No' => 0];

// Process customer data
while ($row = mysqli_fetch_assoc($customerResult)) {
    $customerData[] = $row;
    $statusCounts[$row['status']]++;
}

// Process homestay owner data
while ($row = mysqli_fetch_assoc($ownerResult)) {
    $ownerData[] = $row;
    $status = ucfirst(strtolower($row['acc_status']));
    if (!isset($ownerStatusCounts[$status])) {
        $ownerStatusCounts[$status] = 0;
    }
    $ownerStatusCounts[$status]++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer and Homestay Owner Reports</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        canvas {
            max-width: 500px;
            max-height: 300px;
            width: 100%;
        }
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        .pagination a {
            padding: 8px 12px;
            margin: 0 4px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #333;
        }
        .pagination a.active {
            background-color: #4CAF50;
            color: white;
            border-color: #4CAF50;
        }
         .pagination a:hover:not(.active) {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
    <h1>Report: Customer and Homestay Owner Data</h1>

    <!-- Customer Table -->
    <h2>Customer Data</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Customer Name</th>
                <th>ID</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customerData as $customer): ?>
                <tr>
                    <td><?= htmlspecialchars($customer['cust_name']) ?></td>
                    <td><?= htmlspecialchars($customer['cust_id']) ?></td>
                    <td><?= htmlspecialchars($customer['phone_no']) ?></td>
                    <td><?= htmlspecialchars($customer['email']) ?></td>
                    <td><?= htmlspecialchars($customer['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Customer Pagination -->
    <div class="pagination">
        <?php if($customerTotalPages > 1): ?>
            <?php for ($i = 1; $i <= $customerTotalPages; $i++): ?>
                <a href="?customer_page=<?= $i ?>" class="<?= ($i == $customerPage) ? 'active' : ''; ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        <?php endif; ?>
    </div>

     <!-- Customer Status Chart -->
    <h3>Customer Status Distribution</h3>
    <canvas id="customerChart"></canvas>

    <!-- Homestay Owner Table -->
    <h2>Homestay Owner Data</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Owner Name</th>
                <th>ID</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ownerData as $owner): ?>
                <tr>
                    <td><?= htmlspecialchars($owner['howner_name']) ?></td>
                    <td><?= htmlspecialchars($owner['howner_id']) ?></td>
                    <td><?= htmlspecialchars($owner['howner_telno']) ?></td>
                    <td><?= htmlspecialchars($owner['howner_email']) ?></td>
                    <td><?= htmlspecialchars($owner['acc_status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

        <!-- Owner Pagination -->
        <div class="pagination">
            <?php if($ownerTotalPages > 1): ?>
                <?php for ($i = 1; $i <= $ownerTotalPages; $i++): ?>
                    <a href="?owner_page=<?= $i ?>" class="<?= ($i == $ownerPage) ? 'active' : ''; ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            <?php endif; ?>
         </div>


     <!-- Homestay Owner Status Chart -->
    <h3>Homestay Owner Status Distribution</h3>
    <canvas id="ownerChart"></canvas>

    <!-- Chart.js Script -->
    <script>
        const customerChart = new Chart(document.getElementById('customerChart'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_keys($statusCounts)) ?>,
                datasets: [{
                    label: 'Customer Status',
                    data: <?= json_encode(array_values($statusCounts)) ?>,
                    backgroundColor: ['rgba(54, 162, 235, 0.5)', 'rgba(255, 99, 132, 0.5)'],
                    borderColor: ['rgba(54, 162, 235, 1)', 'rgba(255, 99, 132, 1)'],
                    borderWidth: 1
                }]
            }
        });
        const ownerChart = new Chart(document.getElementById('ownerChart'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_keys($ownerStatusCounts)) ?>,
                datasets: [{
                    label: 'Owner Status',
                    data: <?= json_encode(array_values($ownerStatusCounts)) ?>,
                    backgroundColor: ['rgba(75, 192, 192, 0.5)', 'rgba(153, 102, 255, 0.5)'],
                    borderColor: ['rgba(75, 192, 192, 1)', 'rgba(153, 102, 255, 1)'],
                    borderWidth: 1
                }]
            }
        });
    </script>
</body>
</html>