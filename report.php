<?php
// Database connection
$host = 'localhost';
$dbname = 'workshop2';
$username = 'root';
$password = '1111';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function fetchReport($query, $pdo) {
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Booking Report
$bookingQuery = "SELECT b.booking_id, c.cust_name, b.booking_date, b.total_amount, b.booking_status FROM booking b JOIN customer c ON b.cust_id = c.cust_id";
$bookingReport = fetchReport($bookingQuery, $pdo);

// User Report
$userQuery = "SELECT cust_id, username, cust_name, email, phone_no, cust_address FROM customer";
$userReport = fetchReport($userQuery, $pdo);

// Homestay Report
$homestayQuery = "SELECT h.homestay_id, h.homestay_name, h.location, h.address, h.no_of_rooms, h.price_per_night, o.howner_name FROM homestay h JOIN homestay_owner o ON h.howner_id = o.howner_id";
$homestayReport = fetchReport($homestayQuery, $pdo);

// Review and Rating Report
$reviewQuery = "SELECT r.review_id, c.cust_name, r.review_date, r.rating_clean, r.rating_property, r.rating_price, r.rating_amenities, r.cust_comment FROM review r JOIN booking b ON r.booking_id = b.booking_id JOIN customer c ON b.cust_id = c.cust_id";
$reviewReport = fetchReport($reviewQuery, $pdo);

// Sales Report for Admin
$adminSalesQuery = "SELECT p.payment_date, SUM(p.amount_payment) AS total_sales FROM payment p WHERE p.payment_status = 'yes' GROUP BY p.payment_date ORDER BY p.payment_date";
$adminSalesReport = fetchReport($adminSalesQuery, $pdo);

// Sales Report for Homestay Owner
$ownerSalesQuery = "SELECT o.howner_name, h.homestay_name, SUM(p.amount_payment) AS total_sales FROM homestay_owner o JOIN homestay h ON o.howner_id = h.howner_id JOIN booking_details bd ON h.homestay_id = bd.homestay_id JOIN booking b ON bd.booking_id = b.booking_id JOIN payment p ON b.booking_id = p.booking_id WHERE p.payment_status = 'yes' GROUP BY o.howner_name, h.homestay_name ORDER BY o.howner_name";
$ownerSalesReport = fetchReport($ownerSalesQuery, $pdo);

// Display Reports (example output)
function displayReport($title, $report) {
    echo "<h2>$title</h2><table border='1'><tr>";
    foreach (array_keys($report[0]) as $column) {
        echo "<th>$column</th>";
    }
    echo "</tr>";
    foreach ($report as $row) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>$value</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}

displayReport("Booking Report", $bookingReport);
displayReport("User Report", $userReport);
displayReport("Homestay Report", $homestayReport);
displayReport("Review and Rating Report", $reviewReport);
displayReport("Sales Report for Admin", $adminSalesReport);
displayReport("Sales Report for Homestay Owner", $ownerSalesReport);
?>
