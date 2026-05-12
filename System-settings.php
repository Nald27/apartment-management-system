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
} catch (PDOException $e) {
    die("Error" . $e->getMessage());
}

// Replace this with your actual method of identifying the user (e.g., from a login session)
// For now, assuming user ID is stored in a session variable named 'id'
if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];

    // Query to retrieve user information
    $sql = "SELECT Fname, Lname, Email, userAddress, contact, Password FROM tblAccounts WHERE id = :id";
    $stmt = $connect->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Check if the query was successful and if it returned any rows
    if ($stmt->rowCount() > 0) {
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);

        // Close the database connection
        $connect = null;
    } else {
        // Handle the case where no user data is found
        $userData = array(
            'Fname' => 'N/A',
            'Email' => 'N/A',
            'userAddress' => 'N/A',
            'contact' => 'N/A',
            'Password' => 'N/A'
        );
    }
} else {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>System Settings</title>
  <link rel="stylesheet" href="styles/settings.css">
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

<!--Start Main Container-->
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
    <div class="uiHeaderPage"><h2>General Account Settings</h2></div>
  
    <div class="user_info">
    <li class="user_items">
      <a href="Update-name.php" class="clickEdit"><h5>Name</h5><strong class="userData"><?php echo $userData['Fname'] . ' ' . $userData['Lname']; ?></strong><span>Edit</span></a>
    </li>

    <li class="user_items">
      <a href="Update-email.php" class="clickEdit"><h5>Email</h5><strong class="userData"><?php echo $userData['Email']; ?></strong><span>Edit</span></a>
    </li>

    <li class="user_items">
      <a href="Update-address.php" class="clickEdit"><h5>Address</h5><strong class="userData"><?php echo $userData['userAddress']; ?></strong><span>Edit</span></a>
    </li>

    <li class="user_items">
      <a href="Update-Contact.php" class="clickEdit"><h5>Contact Number</h5><strong class="userData"><?php echo $userData['contact']; ?></strong><span>Edit</span></a>
    </li>

    <li class="user_items last_item">
      <a href="Update-password.php" class="clickEdit"><h5>Password</h5><strong class="userData"><?php echo $userData['Password']; ?></strong><span>Edit</span></a>
    </li>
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
</body>
</html>

