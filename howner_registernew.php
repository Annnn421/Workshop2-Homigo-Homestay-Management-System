
<?php

// Database connection settings
$host = "localhost";
$user = "root";
$pass = "1111";  // Update this if your password is different
$db = "workshop2";

try {
    // Create a PDO instance for MySQL connection
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    // Set error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Connection successful (silently handled)
} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Database connection error. Please try again later.");
}

$registrationSuccess = null;
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullName = $_POST["fullName"];
    $icNumber = $_POST["icNumber"];
    $phoneNumber = $_POST["phoneNumber"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    
    // Generate username if not provided
    if (empty($_POST["username"])) {
        $username = strtolower(explode(' ', $fullName)[0]) . rand(1000, 9999);
    } else {
        $username = $_POST["username"];
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Begin a transaction to ensure uniqueness
        $pdo->beginTransaction();

        // Query to get the highest `howner_id`
        $query_last_howner = "SELECT MAX(CAST(SUBSTRING(howner_id, 2) AS UNSIGNED)) AS max_id FROM homestay_owner";
        $stmt_last_howner = $pdo->query($query_last_howner);
        $last_howner_id = $stmt_last_howner->fetch(PDO::FETCH_ASSOC)['max_id'] ?? 0;

        // Increment and format the new `howner_id`
        $new_howner_id = 'H' . str_pad($last_howner_id + 1, 4, '0', STR_PAD_LEFT);

        // Insert the new owner details into the database
        $sql = "INSERT INTO homestay_owner (howner_name, howner_ic, howner_email, passwordH, howner_telno, usernameH, acc_status, howner_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$fullName, $icNumber, $email, $hashedPassword, $phoneNumber, $username, 'yes', $new_howner_id]);

        // Commit the transaction
        $pdo->commit();
        $registrationSuccess = true;
        $message = "Registration Successful";

    } catch (PDOException $e) {
        $pdo->rollBack();
        $registrationSuccess = false;
        $message = "Error registering: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Owner Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 10px;
        }
        .registration-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .error-message {
            color: red;
            font-size: 0.9rem;
        }
        .format-prompt {
            font-size: 0.8rem;
            color: grey;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 registration-container">
                <h2 class="text-center mb-4">Home Owner Registration</h2>
                <form id="registrationForm" method="POST" novalidate>
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="fullName" name="fullName" required>
                        <div class="format-prompt">(e.g. John Smith)</div>
                    </div>
                    <div class="mb-3">
                        <label for="icNumber" class="form-label">IC Number</label>
                        <input type="text" class="form-control" id="icNumber" name="icNumber" required>
                        <div class="format-prompt">(e.g. 123456789012)</div>
                    </div>
                    <div class="mb-3">
                        <label for="phoneNumber" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phoneNumber" name="phoneNumber" required>
                        <div class="format-prompt">(e.g. 0123456789)</div>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username">
                        <div class="format-prompt">(e.g. john1234)</div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <div class="format-prompt">(e.g. user@example.com)</div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" minlength="8" required>
                        <div class="form-text">Password must be at least 8 characters long.</div>
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Re-enter Password</label>
                        <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" minlength="8" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
