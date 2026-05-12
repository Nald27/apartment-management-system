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
} catch (PDOException $e) {
    die("Error" . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Units Information</title>
    <link rel="stylesheet" href="styles/responsive.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="left-header">
                <div class="logo">
                    <a href="#"><img src="images/logo.png" alt="LOGO" class="amsLOGO"></a>
                    <i class="system-title">Apartment Management System</i>
                </div>
            </div>
            <div class="right-header">
                <div class="dropdown" >
                    <button onclick="myFunction()" class="dropbtn">
                        <span class="material-symbols-outlined">account_circle</span>My Profile
                    </button>
                    <div id="myDropdown" class="dropdown-content">
                        <a href="#"><span class="material-symbols-outlined">dashboard</span>Dashboard</a>
                        <a href="#"><span class="material-symbols-outlined">chat_info</span>Give Feedbacks</a>
                        <a href="#"><span class="material-symbols-outlined">update</span>Edit Profile</a>
                        <a href="#"><span class="material-symbols-outlined">logout</span>Logout</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Header -->

        <div class="main-container">
            <div class="sidebar">
                <div class="sidebar-responsive">
                    <span class="material-symbols-outlined closeSidebar" onclick="closeSidebar()">menu</span>
                </div>
                <ul class="sidebar-list">
                    <li class="sidebar-list-item">
                        <a href="#">
                            <span class="material-symbols-outlined">dashboard</span><p>Tenant Dashboard</p>
                        </a>
                    </li>
                    <li class="sidebar-list-item">
                        <a href="#">
                            <span class="material-symbols-outlined">info</span><p>Unit Information</p>
                        </a>
                    </li>
                    <li class="sidebar-list-item">
                        <a href="#">
                            <span class="material-symbols-outlined">qr_code_scanner</span><p>Payment Management</p>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Start Dashboard -->
            <?php
            // Check if a unit is clicked
            if (isset($_GET['unit_id'])) {
                $clickedUnitId = $_GET['unit_id'];

                // Fetch the clicked unit's data
                $stmt = $pdo->prepare("SELECT * FROM tblUnits WHERE unit_ID = :unit_id");
                $stmt->bindParam(':unit_id', $clickedUnitId, PDO::PARAM_INT);
                $stmt->execute();
                $clickedUnit = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($clickedUnit) {
                    // Redirect based on unit_type, passing the unit_ID as a query parameter
                    if ($clickedUnit['unit_type'] == 'A') {
                        header("Location: Unit-A.php?unit_ID=" . $clickedUnitId);
                        exit();
                    } elseif ($clickedUnit['unit_type'] == 'B') {
                        header("Location: Unit-B.php?unit_ID=" . $clickedUnitId);
                        exit();
                    }
                }
            }

            // Fetch data from tblUnits if no unit is clicked or redirection didn't happen
            $stmt = $pdo->prepare("SELECT * FROM tblUnits");
            $stmt->execute();
            $units = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <div class="dashboard">
                <?php foreach ($units as $unit): ?>
                    <?php
                    $imageSource = "images/default_image.png"; // Default image source
                    if ($unit['unit_type'] == 'A') {
                        $imageSource = "images/house.png";
                    } elseif ($unit['unit_type'] == 'B') {
                        $imageSource = "images/mansion.png";
                    }

                    // Check if the unit is rented and update imageSource accordingly
                    if ($unit['unit_status'] == 'Rented') {
                        $imageSource = "images/key-chain.png";

                        // Check if unit_ID is already present in tblTenantsInfo
                        $stmtCheckRented = $pdo->prepare("SELECT COUNT(*) AS count FROM tblTenantsInfo WHERE unit_ID = :unit_id");
                        $stmtCheckRented->bindParam(':unit_id', $unit['unit_ID'], PDO::PARAM_INT);
                        $stmtCheckRented->execute();
                        $isAlreadyRented = $stmtCheckRented->fetchColumn() > 0;

                        if ($isAlreadyRented) {
                            // Prompt the user if the unit is already rented
                            $onclickAttribute = 'onclick="return showRentedMessage();"';
                        } else {
                            // Unit is rented but not present in tblTenantsInfo, proceed with link
                            $onclickAttribute = '';
                        }
                    } else {
                        // Unit is not rented
                        $onclickAttribute = '';
                    }
                    ?>

                    <div class="main-items">
                        <a href="#" class="box-content" <?php echo $onclickAttribute; ?>>
                            <span class="material-symbols-outlined box-items">
                                <img src="<?php echo $imageSource; ?>" alt="" style="width: 40%;">
                            </span>
                            <b><?php echo $unit['unit_status']; ?></b>
                            <h3>UNIT <?php echo $unit['unit_ID']; ?></h3> <!-- Echo unit_ID -->
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- End Dashboard -->
        </div>
        <!-- End Main Container -->

        <!-- Footer -->
        <footer class="footer">
            <div class="social-icons">
                <a href="#" class="icon-link"><i class='bx bxl-facebook'></i></a>
                <a href="#" class="icon-link"><i class='bx bxl-twitter'></i></a>
                <a href="#" class="icon-link"><i class='bx bxl-instagram'></i></a>
                <a href="#" class="icon-link"><i class='bx bxl-discord'></i></a>
            </div>
            <div class="footer-links">
                <p><a href="#">About Us</a></p>
                <p><a href="#">Location</a></p>
                <p><a href="#">Need Help?</a></p>
                <p><a href="#">Contact Us</a></p>
            </div>
            <p>©2023 APARTMENT MANAGEMENT SYSTEM</p>
        </footer>
        <!-- End Footer -->

        <!-- Scripts -->
        <script src="js/script.js"></script>
        <script>
            

            document.addEventListener('DOMContentLoaded', function() {
        // Get all anchor tags on the page with href="#"
        const anchorTags = document.querySelectorAll('a[href="#"]');

        // Attach click event listener to each anchor tag with href="#"
        anchorTags.forEach(function(link) {
            link.addEventListener('click', function(event) {
                // Prompt the user to log in
                alert("You must log in first."); window.location.href='login.php';
                event.preventDefault();
            });
        });
    });
        </script>

        
    </body>
    </html>
