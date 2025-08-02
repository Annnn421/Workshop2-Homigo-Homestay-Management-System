<!DOCTYPE html> 
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php
require_once 'connection/config.php';
include('MysqlConnection.php');


session_start();
if (!isset($_SESSION['howner_id'])) {
    echo "Session not set. Redirecting to login.";
    header('Location: account/howner_loginnew.php');
    exit();
} else {
    echo "Session User ID: " . $_SESSION['howner_id'];
    echo "Session User Name: " . $_SESSION['howner_name'];
}

?>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php include 'header/header.php'; ?>

  <style>
    .hero-section {
      background-color: #f8f9fa;
      padding: 80px 0;
      text-align: center;
    }
    .hero-section h1 {
      font-size: 2.5rem;
      font-weight: bold;
    }
    .hero-section p {
      font-size: 1.1rem;
      margin-bottom: 20px;
    }
    .property-card img {
      height: 200px;
      object-fit: cover;
    }
    .steps-section {
      margin-top: 50px;
      text-align: center;
    }
    .steps-section h4 {
      font-weight: bold;
      margin-bottom: 20px;
    }
    .steps-section .step-box {
      padding: 20px;
      background-color: #f8f9fa;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body>

    <!-- Hero Section -->
    <div class="hero-section">
      <h1>List Your Homestay Property</h1>
      <p>Reach thousands of travelers and start earning today</p>
      <a class="btn btn-primary" href="#">List Your Property</a>
    </div>

    <!--Main layout-->
    <main class="my-5">
      <section class="text-center container">
        <h4 class="mb-5"><strong>Latest Homestay Listings</strong></h4>

        <div class="row">
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="card property-card">
              <img src="https://via.placeholder.com/400x200" class="img-fluid" alt="Homestay 1">
              <div class="card-body">
                <h5 class="card-title">Cozy Apartment in the City</h5>
                <p class="card-text">Located in the heart of the city with modern amenities.</p>
                <a href="#" class="btn btn-primary">View Details</a>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 mb-4">
            <div class="card property-card">
              <img src="https://via.placeholder.com/400x200" class="img-fluid" alt="Homestay 2">
              <div class="card-body">
                <h5 class="card-title">Beachside Bungalow</h5>
                <p class="card-text">Relax and unwind with a beautiful view of the ocean.</p>
                <a href="#" class="btn btn-primary">View Details</a>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 mb-4">
            <div class="card property-card">
              <img src="https://via.placeholder.com/400x200" class="img-fluid" alt="Homestay 3">
              <div class="card-body">
                <h5 class="card-title">Mountain Retreat Cabin</h5>
                <p class="card-text">Escape the city and enjoy nature in this cozy cabin.</p>
                <a href="#" class="btn btn-primary">View Details</a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Steps Section -->
      <section class="steps-section">
        <h4>How to List Your Homestay</h4>
        <div class="row justify-content-center">
          <div class="col-lg-3 col-md-6 mb-4">
            <div class="step-box">
              <h5>1. Sign Up</h5>
              <p>Create an account to get started.</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 mb-4">
            <div class="step-box">
              <h5>2. Add Your Property</h5>
              <p>Upload photos and provide details.</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 mb-4">
            <div class="step-box">
              <h5>3. Set Prices</h5>
              <p>Set your preferred prices and availability.</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 mb-4">
            <div class="step-box">
              <h5>4. Start Earning</h5>
              <p>Go live and welcome your first guests!</p>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- Footer -->
    <?php include 'footer.php'; ?> <!-- Include the footer file -->

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
      $(document).ready(function() {
        function checkSession() {
          $.ajax({
            url: '/check_session.php', // Replace with your session check endpoint
            method: 'GET',
            success: function(response) {
              if (response !== 'active') {
                alert('Your session has expired. Please log in again.');
                window.location.href = '/howner_loginnew.php'; // Redirect to login page
              }
            },
            error: function() {
              console.error('Session check failed.');
            }
          });
        }

        // Check session every 5 minutes
        setInterval(checkSession, 300000);
      });
    </script>
</body>
</html>
