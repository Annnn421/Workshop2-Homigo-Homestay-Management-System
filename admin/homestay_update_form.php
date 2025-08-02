<?php
// Database connection settings (assuming you have a config file)
include('../configshaf.php');

// Check if the required data is available
if (!isset($_GET['homestay_id']) || !isset($_GET['house_id'])) {
    die("Error: Homestay ID and House ID are missing.");
}

$homestay_id = trim($_GET['homestay_id']);
$house_id = trim($_GET['house_id']);

// SQL Query to fetch homestay and house details
$sql_query = "
SELECT 
    homestay.homestay_id,
    house.house_id,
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
WHERE
    homestay.homestay_id = ? AND house.house_id = ?
";

try {
    $stmt = $pdo->prepare($sql_query);
    $stmt->execute([$homestay_id, $house_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

     if (!$row) {
        die("Error: Homestay and house not found.");
     }
} catch (PDOException $e) {
    die("Error fetching data: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Homestay and House</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .form-container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="number"], textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
<!-- Back Button -->
 <a href="homestay_registration.php" class="back-btn">Back</a>
    <h1>Edit Homestay and House</h1>
    <div class="form-container">
        <form method="POST" action="homestay_registration.php">
        <input type="hidden" name="action" value="update">
          <input type="hidden" name="homestay_id" value="<?php echo htmlspecialchars($row['homestay_id']); ?>">
             <input type="hidden" name="house_id" value="<?php echo htmlspecialchars($row['house_id']); ?>">
           <label for="homestay_name">Homestay Name:</label><br>
            <input type="text" id="homestay_name" name="homestay_name" value="<?php echo htmlspecialchars($row['homestay_name']); ?>" required><br>

            <label for="address">Address:</label><br>
            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($row['address']); ?>" required><br>

            <label for="homestay_description">Homestay Description:</label><br>
            <textarea id="homestay_description" name="homestay_description" rows="3" required><?php echo htmlspecialchars($row['homestay_description']); ?></textarea><br>

            <label for="homestay_type">Homestay Type:</label><br>
            <input type="text" id="homestay_type" name="homestay_type" value="<?php echo htmlspecialchars($row['homestay_type']); ?>" required><br>

            <label for="no_of_room">Number of Rooms:</label><br>
            <input type="number" id="no_of_room" name="no_of_room" value="<?php echo htmlspecialchars($row['no_of_room']); ?>" required><br>

            <label for="price_per_night">Price Per Night:</label><br>
            <input type="number" id="price_per_night" name="price_per_night" step="0.01" value="<?php echo htmlspecialchars($row['price_per_night']); ?>" required><br>

            <label for="acommodate">Accommodation:</label><br>
            <input type="number" id="acommodate" name="acommodate" value="<?php echo htmlspecialchars($row['acommodate']); ?>" required><br>

            <label for="house_description">House Description:</label><br>
            <textarea id="house_description" name="house_description" rows="3" required><?php echo htmlspecialchars($row['house_description']); ?></textarea><br>

             <button type="submit">Update Homestay and House</button>
        </form>
    </div>
</body>
</html>