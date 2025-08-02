<?php


$loginSuccess = null;
$loginMessage = '';
$registrationSuccess = null;
$registrationMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["login"])) {
        $email = trim($_POST["email"]);
        $password = trim($_POST["password"]);

        try {
            // Fixing the query: remove double quotes around column names
            $sql = "SELECT howner_id, howner_name, passwordH FROM homestay_owner WHERE howner_email = ?";
            $stmt = $pdoShaf->prepare($sql);
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify password and user existence
            if ($user && password_verify($password, $user['passwordH'])) {
                session_start();
                session_regenerate_id(true);
                $_SESSION['howner_id'] = $user['howner_id'];
                $_SESSION['howner_name'] = $user['howner_name'];
            
                // Redirect to the new homepage
                header("Location:http://192.168.192.88/Homestay%20booking%20system2/homePageOWner.php");
            
                exit();
            } else {
                $loginSuccess = false;
                $loginMessage = "Invalid email or password.";
            }
            
        } catch (PDOException $e) {
            $loginSuccess = false;
            $loginMessage = "Error logging in: " . $e->getMessage();
        }
    } elseif (isset($_POST["register"])) {
        $fullName = trim($_POST["fullName"]);
        $icNumber = trim($_POST["icNumber"]);
        $phoneNumber = trim($_POST["phoneNumber"]);
        $email = trim($_POST["email"]);
        $password = trim($_POST["password"]);

        $username = empty($_POST["username"]) 
            ? strtolower(explode(' ', $fullName)[0]) . rand(1000, 9999) 
            : trim($_POST["username"]);

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $registrationSuccess = false;
            $registrationMessage = "Invalid email format.";
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Generate new howner_id
            try {
                $query_last_howner = "SELECT howner_id FROM homestay_owner ORDER BY SUBSTRING(howner_id, 2, 4) DESC LIMIT 1";
                $stmt_last_howner = $pdo->query($query_last_howner);

                $last_howner_id = $stmt_last_howner->fetch(PDO::FETCH_ASSOC)['howner_id'] ?? 'H0000';
                $last_four_digits = (int)substr($last_howner_id, 1);

                $new_howner_id = 'H' . str_pad($last_four_digits + 1, 4, '0', STR_PAD_LEFT);

                // Insert new record
                $sql = "INSERT INTO homestay_owner (howner_name, howner_ic, howner_email, passwordH, howner_telno, usernameH, acc_status, howner_id) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$fullName, $icNumber, $email, $hashedPassword, $phoneNumber, $username, 'no', $new_howner_id]);

                $registrationSuccess = true;
                $registrationMessage = "Registration Successful!";
                
                header("Location: http://192.168.192.88/Homestay%20booking%20system2/homePageOWner.php");
                exit();
            } catch (PDOException $e) {
                $registrationSuccess = false;
                $registrationMessage = "Error registering: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Owner Login/Register</title>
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
        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 100%;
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
    <div class="form-container">
        <h2 class="text-center mb-4">Home Owner Login</h2>
        <?php if ($loginSuccess === false): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($loginMessage); ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100" name="login">Login</button>
        </form>
        <p class="mt-3 text-center">
            Forgot Password? <a href="forgotpassword.php">Forgot Password</a>
            Don't have an account? <a href="howner_registernew.php">Register here</a>
        </p>
    </div>
</body>
</html>


                <!-- Registration Form -->
                <div class="registration-container" id="registrationFormContainer" style="display: none;">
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
                            <div id="icError" class="error-message"></div>
                            <div class="format-prompt">(e.g. 123456789012)</div>
                        </div>
                        <div class="mb-3">
                            <label for="phoneNumber" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phoneNumber" name="phoneNumber" required>
                            <div class="format-prompt">(e.g. 0123456789)</div>
                        </div>
                         <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                             <div class="format-prompt">(e.g. john1234)</div>
                         </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div id="emailError" class="error-message"></div>
                            <div class="format-prompt">(e.g. user@example.com)</div>
                        </div>
                        <div class="mb-3">
                            <label for="register_password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="register_password" name="password" minlength="8" required>
                            <div id="passwordError" class="error-message"></div>
                            <div id="passwordHelp" class="form-text">Password must be at least 8 characters long.</div>
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Re-enter Password</label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" minlength="8" required>
                            <div id="confirmPasswordError" class="error-message"></div>
                        </div>
                        <div class="show-password-container">
                            <input type="checkbox" id="showRegisterPassword">
                            <label for="showRegisterPassword">Show password</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" name="register">Register</button>
                        <p class="mt-3 text-center">
                            Already have an account? <a href="#" id="showLoginLink">Login here</a>
                        </p>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Modals for messages -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php echo htmlspecialchars($loginMessage, ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="registrationModal" tabindex="-1" aria-labelledby="registrationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registrationModalLabel">Registration Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php echo htmlspecialchars($registrationMessage, ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <?php if ($registrationSuccess): ?>
                        <button type="button" class="btn btn-primary" onclick="showLoginForm();">Go to Login</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        const registrationModal = new bootstrap.Modal(document.getElementById('registrationModal'));

        document.addEventListener('DOMContentLoaded', () => {
            <?php if ($loginSuccess !== null): ?>
                loginModal.show();
            <?php endif; ?>
            <?php if ($registrationSuccess !== null): ?>
                registrationModal.show();
            <?php endif; ?>
        });

        function showRegistrationForm() {
            document.getElementById('loginFormContainer').style.display = 'none';
            document.getElementById('registrationFormContainer').style.display = 'block';

            // Add a smooth animation effect
            document.getElementById('loginFormContainer').style.transform = 'translateX(-100%)'; // Slide left
            document.getElementById('registrationFormContainer').style.transform = 'translateX(0)'; // Slide back to the center

            setTimeout(() => {
                document.getElementById('loginFormContainer').style.transform = 'translateX(0)';
            }, 300); // Reset transform after animation
        }

        function showLoginForm() {
            document.getElementById('registrationFormContainer').style.display = 'none';
            document.getElementById('loginFormContainer').style.display = 'block';

            // Add a smooth animation effect
            document.getElementById('registrationFormContainer').style.transform = 'translateX(100%)'; // Slide left
            document.getElementById('loginFormContainer').style.transform = 'translateX(0)'; // Slide back to the center

            setTimeout(() => {
                document.getElementById('registrationFormContainer').style.transform = 'translateX(0)';
            }, 300); // Reset transform after animation
        }

        document.getElementById('showRegisterLink').addEventListener('click', function(event) {
            event.preventDefault(); // Prevent the default link behavior
            showRegistrationForm();
        });

        document.getElementById('showLoginLink').addEventListener('click', function(event) {
            event.preventDefault();
            showLoginForm();
        });

        // Show Password Logic
        const showLoginPasswordCheckbox = document.getElementById('showLoginPassword');
        const loginPasswordInput = document.getElementById('login_password');

        showLoginPasswordCheckbox.addEventListener('change', function() {
            loginPasswordInput.type = this.checked ? 'text' : 'password';
        });

        const showRegisterPasswordCheckbox = document.getElementById('showRegisterPassword');
        const registerPasswordInput = document.getElementById('register_password');

        showRegisterPasswordCheckbox.addEventListener('change', function() {
            registerPasswordInput.type = this.checked ? 'text' : 'password';
        });
    </script>
</body>
</html>