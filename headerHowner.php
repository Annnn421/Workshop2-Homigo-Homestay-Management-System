

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : "Page Title"; ?></title> <!-- Dynamic title -->
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <!-- Bootstrap Icons -->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom CSS -->
    <style>
        /* Add underline on hover */
        .nav-link:hover {
            text-decoration: underline;
        }
        /* Underline active menu */
        .nav-link.active {
            text-decoration: underline;
            font-weight: bold;
        }
        /* Account overlay styles */
        .dropdown-menu {
            min-width: 200px;
        }
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
         /* Cart Icon styling */
        .cart-icon {
            font-size: 1.5rem; /* Adjust icon size as needed */
            margin-right: 10px; /* Space from account icon */
            color: black; /* Set the cart icon color to black */
        }
        /* Profile Icon styling */
        .profile-icon {
            font-size: 1.5rem; /* Adjust icon size as needed */
            cursor: pointer; /* Change cursor on hover */
        }
    </style>
</head>
<body>
    <?php
        // Get the current page name dynamically
        $currentPage = basename($_SERVER['PHP_SELF']);
    ?>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container-fluid">
            <!-- Left: Logo -->
            <a class="navbar-brand ps-4" href="#">
            <img src="images/homigo.png" height="40" alt="Logo" loading="lazy" />
            </a>
            
            <!-- Center: Collapsible Menu -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto"> <!-- Adjusted: me-auto to align left -->
                    <!-- Menu Items -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'homePageOwner.php' ? 'active' : ''; ?>" href="homePageOwner.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage == 'PropertiesListings.php' ? 'active' : ''; ?>" href="properties/PropertiesListings.php">Homestay</a>
                    </li>
                </ul>
                  <!-- Right: Cart Icon and Account Dropdown -->
                  <div class = "d-flex"> 
                    <a href="cart.php" class="cart-icon me-2">  <i class="bi bi-cart-fill"></i> </a>  <!-- Cart Icon -->
                    <div class="dropdown ms-1">
                    <span class="profile-icon" id="accountMenu" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i>
                    </span>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountMenu">
                            <li><a class="dropdown-item" href="profile_howner.php"><i class="bi bi-person me-2"></i>Profile</a></li> <!-- Fixed Profile Link -->
                            <li><a class="dropdown-item" href="account/help.php"><i class="bi bi-question-circle me-2"></i>Help</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="howner_login.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                  </div>
            </div>
        </div>
    </nav>
    <!-- Add spacing to ensure the content doesn't overlap with the fixed navbar -->
    <div style="margin-top: 80px;"></div>
    <!-- Include Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
