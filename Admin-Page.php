<?php

session_start();

// Database Configuration
$host = 'localhost';
$dbname = 'dbG1';
$username = 'dbG1';
$password = 'group1';

// Create a PDO Instance
try {
    $connect = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $a) {
    die("Error" . $a->getMessage());
}

// Fetch total number of units
$stmt = $connect->prepare("SELECT COUNT(*) as total_units FROM tblUnits");
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);
$totalUnits = isset($result['total_units']) ? $result['total_units'] : 0;

// Fetch total number of available units
$stmt = $connect->prepare("SELECT COUNT(*) as available_units FROM tblUnits WHERE unit_status = 'Available'");
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);
$availableUnits = isset($result['available_units']) ? $result['available_units'] : 0;

// Fetch total number of rented units
$stmt = $connect->prepare("SELECT COUNT(*) as rented_units FROM tblUnits WHERE unit_status = 'Rented'");
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);
$rentedUnits = isset($result['rented_units']) ? $result['rented_units'] : 0;

// Assuming rented_units represents the total tenants
$totalTenants = $rentedUnits;

// Fetch Due Dates for the current timestamp
$currentTimestamp = time();
$sqlDueDates = "SELECT COUNT(*) AS dueDateCount FROM tblTenantsInfo WHERE DueDate = :currentTimestamp";
$stmtDueDates = $connect->prepare($sqlDueDates);
$stmtDueDates->bindParam(':currentTimestamp', $currentTimestamp);
$stmtDueDates->execute();
$dueDateCount = $stmtDueDates->fetch(PDO::FETCH_ASSOC)['dueDateCount'];

// Set the Due Date variable
$DueDate = $dueDateCount;

// Fetch total amount from tblTransaction
$stmtTotalAmount = $connect->prepare("SELECT SUM(amount) as total_amount FROM tblTransaction");
$stmtTotalAmount->execute();
$resultTotalAmount = $stmtTotalAmount->fetch(PDO::FETCH_ASSOC);
$totalAmount = isset($resultTotalAmount['total_amount']) ? $resultTotalAmount['total_amount'] : 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="styles/responsive.css">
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
            <a href="Admin-Page.php"><span class="material-symbols-outlined">dashboard</span>Dashboard</a>
            <a href="mailto:ronaldsoriano2727@gmail.com"><span class="material-symbols-outlined">chat_info</span>Contact Owner</a>
            <a href="logout.php"><span class="material-symbols-outlined">logout</span>Logout</a>
          </div>
        </div>
      </div>

    </div>
    <!--End Header-->

    <!--Start Main Container-->
    <div class="main-container">

      <div class="sidebar">
        <div class="sidebar-responsive">
          <span class="material-symbols-outlined closeSidebar" onclick="closeSidebar()">menu</span>
        </div>
        <ul class="sidebar-list">
          <li class="sidebar-list-item">
            <a href="Admin-Page.php">
              <span class="material-symbols-outlined">dashboard</span><p>Owner Dashboard</p>
            </a>
          </li>

          <li class="sidebar-list-item">
            <a href="Tenants-information.php">
              <span class="material-symbols-outlined apartment">apartment</span><p>Tenants Information</p>
            </a>
          </li>

          <li class="sidebar-list-item">
            <a href="Audit-Trail.php">
              <span class="material-symbols-outlined apartment">browse_activity</span><p>Audit Trail / Log History</p>
            </a>
          </li>

          <li class="sidebar-list-item">
            <a href="Registered-Accs.php">
              <span class="material-symbols-outlined apartment">manage_accounts</span><p>Registered Accounts</p>
            </a>
          </li>

          <li class="sidebar-list-item">
            <a href="Admin-Transactions.php">
              <span class="material-symbols-outlined">account_balance</span><p>Transaction History</p>
            </a>
          </li>

          <li class="sidebar-list-item">
            <a href="Admin-Payments.php">
              <span class="material-symbols-outlined">payments</span><p>Tenant Payment</p>
            </a>
          </li>
        </ul>
      </div>

      <!--Start Dashboard-->
      <div class="dashboard">

        <div class="main-items">
          <a href="Tenants-information.php" class="box-content">
            <span class="material-symbols-outlined box-items"><img src="images/buildings.png" alt="due date" style="width: 38%"></span>
            <b>TOTAL UNITS</b>
            <h2><?php echo $totalUnits; ?></h2>
          </a>
        </div>

        <div class="main-items">
          <a href="Tenants-information.php" class="box-content">    
            <span class="material-symbols-outlined box-items"><img src="images/agreement.png" alt="due date" style="width: 38%"></span>
            <b class="rented-units">RENTED UNITS</b>
            <h2><?php echo $rentedUnits; ?></h2>
          </a>
        </div>

        <div class="main-items">
          <a href="Tenants-information.php" class="box-content">
            <span class="material-symbols-outlined box-items"><img src="images/available.png" alt="due date" style="width: 38%"></span>
            <b class="available-units">AVAILABLE UNITS</b>
            <h2><?php echo $availableUnits; ?></h2>
          </a>
        </div>

        <div class="main-items alltenants">
          <a href="Tenants-information.php" class="box-content ">
            <span class="material-symbols-outlined box-items"><img src="images/tenant.png" alt="due date" style="width: 38%"></span>
            <b>ALL TENANTS</b>
            <h2><?php echo $totalTenants; ?></h2>
          </a>
        </div>

        <div class="main-items duedate">
          <a href="Tenants-information.php" class="box-content ">
            <span class="material-symbols-outlined box-items"><img src="images/schedule.png" alt="due date" style="width: 38%"></span>
            <b>DUE DATE</b>
            <h2><?php echo $DueDate; ?></h2>
          </a>
        </div>

        <div class="main-items duedates">
          <a href="Admin-Transactions.php" class="box-content ">
            <span class="material-symbols-outlined"><img src="images/economic.png" alt="due date" style="width: 40%"></span>
            <b class="text-duedate">Total Earnings</b>
            <h2><?php echo $totalAmount; ?></h2>
          </a>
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
  </body>
  </html>
