<?php
session_start();
// Database Configuration
$host = 'localhost';
$dbname = 'dbG1';
$username = 'dbG1';
$password = 'group1';

// Create a PDO Instance
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $a) {
    die("Error" . $a->getMessage());
}

// Retrieve unit_ID from the URL
if (isset($_GET['unit_ID'])) {
    $clickedUnitId = $_GET['unit_ID'];
    // Fetch data for the clicked unit as needed
} else {
    // Handle the case where unit_ID is not provided in the URL
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Unit A Information</title>
  <link rel="stylesheet" href="styles/Units.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"/>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
  <div class="container">
<!--Header-->
    <div class="header">

      <div class="left-header">
        <div class = "logo">
          <a href="#"><img src="images/logo.png" alt="LOGO" class="amsLOGO"></a>
          <i class = "system-title">Apartment Management System</i>
        </div>
      </div>

      <div class="right-header">
        <div class="dropdown" >
          <button onclick="myFunction()" class="dropbtn" ><span class="material-symbols-outlined">account_circle</span>My Profile</button>
          <div id="myDropdown" class="dropdown-content">
            <a href="User-Page.php"><span class="material-symbols-outlined">dashboard</span>Dashboard</a>
            <a href="mailto:ronaldsoriano2727@gmail.com"><span class="material-symbols-outlined">chat_info</span>Give Feedbacks</a>
            <a href="System-settings.php"><span class="material-symbols-outlined">update</span>Edit Profile</a>
            <a href="logout.php"><span class="material-symbols-outlined">logout</span>Logout</a>
          </div>
        </div>
      </div>

    </div>
<!--End Header-->

<div class="main-container">

<div class="sidebar">
<div class="sidebar-responsive">
      <span class="material-symbols-outlined closeSidebar" onclick="closeSidebar()">menu</span>
    </div>

      <ul class="sidebar-list">
        <li class="sidebar-list-item">
          <a href="User-Page.php">
            <span class="material-symbols-outlined">dashboard</span><p>Tenant Dashboard</p>
          </a>
        </li>

        <li class="sidebar-list-item">
          <a href="unit-information.php">
            <span class="material-symbols-outlined">info</span><p>Unit Information</p>
          </a>
        </li>

        <li class="sidebar-list-item">
          <a href="Payment.Html">
            <span class="material-symbols-outlined">qr_code_scanner</span><p>Payment Management</p>
          </a>
        </li>

      </ul>
</div>
<!--Start Dashboard-->

<div class="dashboard">

  <div class="account_settings">
    <div class="uiHeaderPage"><h2>Unit A Information</h2></div>

    <div class="units">

      <div class="unitA">
        <div class="unitA-img"><img src="images/unitA.jpg" alt=""></div>
        
      </div>
  
      <div class="unitA-contract">

       <div class="contract-description">
        <div class="top-description"><h2>Unit A with Lot Area of 40.50 sqm</h2></div>

        <div class="content">
          <div class="left-description"><h3>GROUND FLOOR</h3><h4>- Toilet &Bath</h4><h4>- Laundry</h4><h4>- Kitchen</h4><h4>- Dining</h4><h4>- Living Room</h4></div>
          <div class="right-description"><h3>SECOND FLOOR</h3><h4>- Master's Bedroom</h4><h4>- Bedroom 1</h4></div>
        </div>
        
        <div class="inquire-container">
          <a href="#" onclick="confirmRent('<?php echo $clickedUnitId; ?>')">Get Unit</a>
        </div>
       
       </div>
      </div>
    </div>
  </div>
</div>
</div>
<!--End Dashboard-->
</div>
<!--End Main Container-->

 <!-- Footer -->
 <footer class="footer">
  <div class="social-icons">
    <a href="https://www.facebook.com/profile.php?id=61553945188545&mibextid=ZbWKwL" class="icon-link"><i class='bx bxl-facebook'></i></a>
    <a href="https://twitter.com/themodernloft?t=-bOG5v8sI7lH2UT0dKofQQ&s=09&fbclid=IwAR1f1qK5-b3ihJ4JWuBc7NR3lY6gMpQXd2C8vJ-M_IOKT3eUGcZf-ECgikQ" class="icon-link"><i class='bx bxl-twitter'></i></a>
    <a href="https://www.instagram.com/themodernloft2/?fbclid=IwAR0iNL2K66aifkLx-LXvUQ258YR0Qij_qfRZ8xtjMfydpa3Yqe2gw303LWs" class="icon-link"><i class='bx bxl-instagram'></i></a>
    <a href="https://discord.gg/pnFnk4J5" class="icon-link"><i class='bx bxl-discord'></i></a>
  </div>
  <div class="footer-links">
    <p><a href="About Us/AboutUs.html">About Us</a></p>
    <p><a href="https://www.google.com/maps/@14.9972121,120.6530769,3a,75y,57.06h,98.98t/data=!3m6!1e1!3m4!1sxqycIf4jsBPM6D5P9OPTog!2e0!7i16384!8i8192?entry=ttu">Location</a></p>
    <p><a href="#">Need Help?</a></p>
    <p><a href="https://www.facebook.com/messages/t/158618044010026">Contact Us</a></p>
  </div>
  <p>©2023 APARTMENT MANAGEMENT SYSTEM</p>
</footer>
<!-- End Footer -->

    <!-- Scripts -->
    <script src="js/script.js"></script>
    <script>
    function confirmRent(unitId) {
        // Display a confirmation prompt
        var confirmation = confirm("Are you sure you want to rent this unit?");
        
        // If the user clicks OK, redirect to the "get-unit.php" page
        if (confirmation) {
            window.location.href = "get-unit.php?unit_ID=" + unitId + "&unit_type=A";
        }
    }
</script>
</body>
</html>