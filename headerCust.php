<?php
// Start session
session_start();

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : "Page Title"; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .nav-link:hover {
            text-decoration: underline;
        }
        .nav-link.active {
            text-decoration: underline;
            font-weight: bold;
        }
        .dropdown-menu {
            min-width: 200px;
        }
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .cart-icon {
            font-size: 1.5rem;
            margin-right: 10px;
            color: black;
        }
        .profile-icon {
            font-size: 1.5rem;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <?php
    // Get the current page name for highlighting active links
    $currentPage = basename($_SERVER['PHP_SELF']);
    ?>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand ps-4" href="#">
                <img src="images/homigo.png" height="40" alt="Logo" loading="lazy" />
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'home.php' ? 'active' : ''; ?>" href="home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'homestay_overview.php' ? 'active' : ''; ?>" href="homestay_overview.php">Homestay</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'search.php' ? 'active' : ''; ?>" href="search.php">Search</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'booking_history.php' ? 'active' : ''; ?>" href="booking_history.php">History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'reviewpage.php' ? 'active' : ''; ?>" href="http://192.168.192.10/oracle_review/reviewpage.php">Review</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="cart.php" class="cart-icon me-2"><i class="bi bi-cart-fill"></i></a>
                    <div class="dropdown ms-1">
                        <span class="profile-icon" id="accountMenu" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-person-circle"></i></span>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountMenu">
                            <?php if ($isLoggedIn): ?>
                                <li><a class="dropdown-item <?php echo $currentPage == 'profile_customer.php' ? 'active' : ''; ?>" href="profile_customer.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="account/help.php"><i class="bi bi-question-circle me-2"></i>Help</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="customer_login.php"><i class="bi bi-box-arrow-in-right me-2"></i>Login</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Add margin to prevent content overlap with navbar -->
    <div style="margin-top: 80px;"></div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Debugging -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            console.log("Navbar loaded. User logged in: <?php echo $isLoggedIn ? 'Yes' : 'No'; ?>");
        });
    </script>
</body>
</html>

