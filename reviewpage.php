<?php

// Oracle database connection details
$host = '192.168.192.10';  // Oracle DB host
$port = '1555';  // Oracle DB port
$service_name = 'orcl';  // Oracle DB service name
$username = 'c##fariz';  // Oracle DB username
$password = '1234';  // Oracle DB password

// Function to connect to the Oracle database
function getOracleConnection() {
    global $host, $port, $service_name, $username, $password;
    $tns = "(DESCRIPTION=(ADDRESS_LIST=(ADDRESS=(PROTOCOL=TCP)(HOST=$host)(PORT=$port)))(CONNECT_DATA=(SERVICE_NAME=$service_name)))";
    $conn = oci_connect($username, $password, $tns);
    if (!$conn) {
        $e = oci_error();
        die("Failed to connect to Oracle: " . $e['message']);
    }
    return $conn;
}

// Fetch reviews and booking IDs
function getReviews() {
    $conn = getOracleConnection();
    $sql_reviews = "SELECT 
                        h.homestay_id,
                        h.homestay_name,
                        r.review_id,
                        r.rating_clean,
                        r.rating_property,
                        r.rating_price,
                        r.rating_amenities,
                        r.cust_comment,
                        r.review_date
                    FROM 
                        homestay h
                    LEFT JOIN 
                        booking_details bd ON h.homestay_id = bd.homestay_id
                    LEFT JOIN 
                        booking b ON bd.booking_id = b.booking_id
                    LEFT JOIN 
                        review r ON b.booking_id = r.booking_id
                    ORDER BY 
                        h.homestay_name, r.review_date ASC";
    $stid_reviews = oci_parse($conn, $sql_reviews);
    oci_execute($stid_reviews);

    $reviews = [];
    while ($row = oci_fetch_assoc($stid_reviews)) {
        $reviews[] = $row;
    }

    oci_free_statement($stid_reviews);
    oci_close($conn);
    return $reviews;
}

function getBookingIds($homestay_id) {
    $conn = getOracleConnection();
    $sql = "SELECT DISTINCT bd.booking_id
            FROM booking_details bd
            JOIN booking b ON bd.booking_id = b.booking_id
            WHERE bd.homestay_id = :homestay_id
            ORDER BY bd.booking_id";
    
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':homestay_id', $homestay_id);
    oci_execute($stid);

    $booking_ids = [];
    while ($row = oci_fetch_assoc($stid)) {
        $booking_ids[] = $row['BOOKING_ID'];
    }

    oci_free_statement($stid);
    oci_close($conn);
    return $booking_ids;
}

// Handling the AJAX request to fetch booking IDs
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['homestayId'])) {
    $homestay_id = $_POST['homestayId'];
    try {
        $booking_ids = getBookingIds($homestay_id);
        echo json_encode(['success' => true, 'booking_ids' => $booking_ids]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error_message' => 'Failed to fetch booking IDs. Please try again later.']);
    }
    exit;
}

?>

<?php include('header.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Reviews</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: url('house.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            color: #fff;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            padding-top: 30px;
            background-color: rgba(0, 0, 0, 0.6);
            padding-bottom: 20px;
            border-radius: 8px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        /* Search Bar Styles */
        .search-bar-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .search-bar-container input {
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ccc;
            width: 50%;
        }
        .search-bar-container button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-left: 10px;
        }
        .search-bar-container button:hover {
            background-color: #45a049;
        }

        .review-item-container {
            display: flex;
            flex-direction: column;
            margin-bottom: 30px;
        }
        .review-item {
            margin: 10px;
            text-align: left;
            background-color: rgba(0, 0, 0, 0.7);
            padding: 20px;
            border-radius: 8px;
            color: #fff;
        }
        .review-details {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }
        .review-details div {
            margin-right: 20px;
        }
        .review-details p {
            margin: 5px 0;
        }
        .no-reviews-message {
            text-align: center;
            color: #fff;
            font-size: 18px;
            font-style: italic;
        }
        .house-image {
            width: 100%;
            max-width: 300px;
            height: auto;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .add-review-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
            font-weight: bold;
            cursor: pointer;
        }
        .add-review-btn:hover {
            background-color: #45a049;
        }
        /* Modal (Popup) Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: -150px;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            padding-top: 60px;
        }
        .modal-content {
            background-color: #222;
            color: #fff;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            border-radius: 8px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        .close:hover,
        .close:focus {
            color: #000;
            text-decoration: none;
            cursor: pointer;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            font-size: 16px;
            margin-bottom: 5px;
            display: block;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group textarea {
            resize: vertical;
        }

        .ratings-container {
            margin-bottom: 20px;
        }
        .ratings-container h3 {
            margin-bottom: 15px;
            font-size: 18px;
            color: #f39c12;
        }
        .rating-group {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .rating-group label {
            flex: 1;
        }
        .rating-group input {
            width: 60px;
            padding: 5px;
            font-size: 14px;
        }

        /* Submit Button */
        .form-group button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        .form-group button:hover {
            background-color: #45a049;
        }

        /* Error Message Style */
        .error-message {
            color: red;
            text-align: center;
            margin-top: 20px;
        }

        /* Responsive Styles */
        @media screen and (max-width: 600px) {
            .modal-content {
                width: 95%;
            }
            .ratings-container h3 {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Search Bar -->
    <div class="search-bar-container">
        <input type="text" id="search-box" placeholder="Search homestays..." />
        <button onclick="searchReviews()">Search</button>
    </div>

    <div class="header">
        <h1>Customer Reviews</h1>
    </div>

   <div class="review-item-container">
        <?php
        $previous_homestay = ''; 
        $reviews_found = false;  

        $reviews = getReviews();
        foreach ($reviews as $review):
            if ($previous_homestay !== $review['HOMESTAY_NAME']):
                if ($previous_homestay !== '' && !$reviews_found): ?>
                    <div class="no-reviews-message">
                        <p>No reviews available for this homestay.</p>
                    </div>
                <?php endif; ?>

                <?php if ($previous_homestay !== ''): ?>
                    </div> <!-- Close previous homestay review section -->
                <?php endif; ?>
                <div class="review-item">
                    <img src="house1.jpg" alt="House Image" class="house-image">
                    <h3><?php echo $review['HOMESTAY_NAME']; ?></h3>
                    <button class="add-review-btn" onclick="showReviewForm('<?php echo $review['HOMESTAY_ID']; ?>')">Add Review</button>
                    <?php $previous_homestay = $review['HOMESTAY_NAME']; ?>
                    <?php $reviews_found = false; // Reset reviews_found for each new homestay ?>
                <?php endif; ?>

                <?php if ($review['REVIEW_ID'] == 0): ?>
                    <!-- Only display this message if there's no review for the homestay -->
                    <?php if (!$reviews_found): ?>
                        <div class="no-reviews-message">
                            <p>No review added for this homestay.</p>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- Display review details if review exists -->
                    <div class="review-details">
                        <div>
                            <p><strong>Review ID:</strong> <?php echo $review['REVIEW_ID']; ?></p>
                            <p><strong>Rating for Cleanliness:</strong> <?php echo $review['RATING_CLEAN']; ?> <i class="fa fa-star"></i></p>
                            <p><strong>Rating for Property:</strong> <?php echo $review['RATING_PROPERTY']; ?> <i class="fa fa-star"></i></p>
                            <p><strong>Rating for Price:</strong> <?php echo $review['RATING_PRICE']; ?> <i class="fa fa-star"></i></p>
                            <p><strong>Rating for Amenities:</strong> <?php echo $review['RATING_AMENITIES']; ?> <i class="fa fa-star"></i></p>
                        </div>
                        <div>
                            <p><strong>Comment:</strong> <?php echo $review['CUST_COMMENT']; ?></p>
                            <p><strong>Review Date:</strong> <?php echo $review['REVIEW_DATE']; ?></p>
                        </div>
                    </div>
                    <?php $reviews_found = true; // Set to true once a valid review is found ?>
                <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal for Submit Review -->
<div id="reviewModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeReviewModal()">&times;</span>
        <h2>Add Review</h2>
        <form id="reviewForm" action="submit_review.php" method="POST">
            <div class="form-group">
                <label for="booking-id">Booking ID:</label>
                <select id="booking-id" name="booking-id" required>
                    <option value="">Select Booking ID</option>
                </select>
            </div>
            <div class="ratings-container">
                <h3>Ratings</h3>
                <div class="rating-group">
                    <label for="cleanliness">Cleanliness:</label>
                    <input type="number" id="cleanliness" name="cleanliness" min="1" max="5" step="0.1" required>
                </div>
                <div class="rating-group">
                    <label for="property">Property:</label>
                    <input type="number" id="property" name="property" min="1" max="5" step="0.1" required>
                </div>
                <div class="rating-group">
                    <label for="price">Price:</label>
                    <input type="number" id="price" name="price" min="1" max="5" step="0.1" required>
                </div>
                <div class="rating-group">
                    <label for="amenities">Amenities:</label>
                    <input type="number" id="amenities" name="amenities" min="1" max="5" step="0.1" required>
                </div>
            </div>

            <div class="form-group">
                <label for="customer-comment">Customer Comment:</label>
                <textarea id="customer-comment" name="customer-comment" rows="4" placeholder="Enter your comments here..."></textarea>
            </div>

            <div class="form-group">
                <button type="submit">Submit Review</button>
            </div>
        </form>
    </div>
</div>

<script>
    function showReviewForm(homestayId) {
        document.getElementById('reviewModal').style.display = 'block';
        fetchBookingIds(homestayId);
    }

    function closeReviewModal() {
        document.getElementById('reviewModal').style.display = 'none';
    }

    function fetchBookingIds(homestayId) {
        const bookingSelect = document.getElementById('booking-id');
        bookingSelect.innerHTML = '<option value="">Select Booking ID</option>';

        fetch('', {
            method: 'POST',
            body: new URLSearchParams({
                homestayId: homestayId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                data.booking_ids.forEach(function(booking_id) {
                    const option = document.createElement('option');
                    option.value = booking_id;
                    option.textContent = booking_id;
                    bookingSelect.appendChild(option);
                });
            } else {
                alert(data.error_message);
            }
        })
        .catch(error => alert("An error occurred while fetching booking IDs."));
    }

    function searchReviews() {
        const searchTerm = document.getElementById('search-box').value.toLowerCase();
        const reviewItems = document.querySelectorAll('.review-item');
        reviewItems.forEach(item => {
            const homestayName = item.querySelector('h3').textContent.toLowerCase();
            if (homestayName.includes(searchTerm)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>

</body>
</html>
