<?php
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

// Fetch data from tblTenantsInfo
$sql = "SELECT tenant_id, Fname, Lname, Email, userAddress, DateRented, DueDate, unit_id FROM tblTenantsInfo";
$stmt = $connect->prepare($sql);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenants Information</title>
    <link rel="stylesheet" href="styles/Registered-Accs.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <div class="container">
        <!-- Start Header -->
        <div class="header">
            <div class="left-header">
                <div class="logo">
                    <a href="user-dashboard.php"><img src="images/logo.png" alt="LOGO" class="amsLOGO"></a>
                    <i class="system-title">Apartment Management System</i>
                </div>
            </div>
            <div class="right-header">
                <div class="dropdown" >
                    <button onclick="myFunction()" class="dropbtn" ><span class="material-symbols-outlined">account_circle</span>My Profile</button>
                    <div id="myDropdown" class="dropdown-content">
                        <a href="Admin-Page.html"><span class="material-symbols-outlined">dashboard</span>Dashboard</a>
                        <a href="mailto:ronaldsoriano2727@gmail.com"><span class="material-symbols-outlined">chat_info</span>Contact Owner</a>
                        <a href="logout.php"><span class="material-symbols-outlined">logout</span>Logout</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Header -->

        <!-- Start Main Container -->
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

           <!-- Start Dashboard -->
<div class="dashboard">
            
    <div class="account_settings">
        <div class="uiHeaderPage"><h2>Tenants Information</h2></div>
            <div class="user_info">
                <table class="table">
                    <thead>
                     <tr>
                        <th scope="col">ID</th>
                        <th scope="col">FULL NAME</th>
                        <th scope="col">EMAIL</th>
                        <th scope="col">ADDRESS</th>
                        <th scope="col">DATE RENTED</th>
                        <th scope="col">DUE DATE</th>
                        <th scope="col">UNIT ID</th>
                        <th scope="col">REMOVE TENANT</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    // Fetch and display each row
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        // Calculate Due Date by adding 30 days to Date Rented
                        $dueDate = date('Y-m-d', strtotime($row['DateRented'] . ' + 30 days'));

                        echo "<tr id='row_" . $row['tenant_id'] . "'>";
                        echo "<td>" . $row['tenant_id'] . "</td>";
                        echo "<td>" . $row['Fname'] . ' ' . $row['Lname'] . "</td>";
                        echo "<td>" . $row['Email'] . "</td>";
                        echo "<td>" . $row['userAddress'] . "</td>";
                        echo "<td>" . $row['DateRented'] . "</td>";
                        echo "<td>" . $dueDate . "</td>"; // Display Due Date
                        echo "<td>" . $row['unit_id'] . "</td>";

                        // Add delete button
                        echo '<td><button class="btn-delete" onclick="deleteRow(' . $row['tenant_id'] . ')"><strong>REMOVE</strong></button></td>';
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- End Dashboard -->
</div>
<!-- End Main Container -->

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
        function deleteRow(tenantId) {
            if (confirm("Are you sure you want to delete this tenant?")) {
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "deleteTenant.php", true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function () {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        if (xhr.responseText === "success") {
                            var row = document.getElementById("row_" + tenantId);
                            row.parentNode.removeChild(row);
                        } else {
                            alert("Failed to delete tenant.");
                        }
                    }
                };
                xhr.send("tenant_id=" + tenantId);
            }
        }
    </script>
</body>
</html>
