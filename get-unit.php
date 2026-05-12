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

// Check if the unit_ID and unit_type are provided in the URL
if (isset($_GET['unit_ID']) && isset($_GET['unit_type'])) {
    $clickedUnitId = $_GET['unit_ID'];
    $unitType = $_GET['unit_type'];

    // Fetch user information from session
    $userId = $_SESSION['id'];

    // Check if the tenant_id already exists in tblTenantsInfo
    $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM tblTenantsInfo WHERE tenant_id = :tenant_id");
    $stmtCheck->bindParam(':tenant_id', $userId, PDO::PARAM_INT);
    $stmtCheck->execute();
    $rowCount = $stmtCheck->fetchColumn();

    if ($rowCount > 0) {
        // Tenant_id already exists, show prompt and redirect
        echo '<script>alert("Sorry, you can only rent one unit per one account."); window.location.href = "Landing-Page.html";</script>';
        exit();
    }

    // Continue with the insertion if the tenant_id doesn't exist
    $stmtUser = $pdo->prepare("SELECT Fname, Lname, Email, userAddress FROM tblAccounts WHERE id = :id");
    $stmtUser->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmtUser->execute();

    // Check if there are any results
    if ($stmtUser->rowCount() > 0) {
        $userRow = $stmtUser->fetch(PDO::FETCH_ASSOC);

        // Insert information into tblTenantsInfo
        $stmtInsert = $pdo->prepare("INSERT INTO tblTenantsInfo (tenant_id, Fname, Lname, Email, userAddress, DateRented, unit_ID) 
                                     VALUES (:tenant_id, :Fname, :Lname, :Email, :userAddress, NOW(), :unit_ID)");
        $stmtInsert->bindParam(':tenant_id', $userId, PDO::PARAM_INT);
        $stmtInsert->bindParam(':Fname', $userRow['Fname']);
        $stmtInsert->bindParam(':Lname', $userRow['Lname']);
        $stmtInsert->bindParam(':Email', $userRow['Email']);
        $stmtInsert->bindParam(':userAddress', $userRow['userAddress']);
        $stmtInsert->bindParam(':unit_ID', $clickedUnitId, PDO::PARAM_INT);
        $stmtInsert->execute();

        // Update the unit_status to "rented" and change the icon
        $stmtUpdate = $pdo->prepare("UPDATE tblUnits SET unit_status = 'Rented' WHERE unit_ID = :unit_ID");
        $stmtUpdate->bindParam(':unit_ID', $clickedUnitId, PDO::PARAM_INT);
        $stmtUpdate->execute();

        // Insert audit trail record for "Rented a Unit"
        $insertAuditTrailQuery = "INSERT INTO tblAuditTrail (Name, Email, Date, Action) VALUES (:name, :email, NOW(), :action)";
        $stmtAuditTrail = $pdo->prepare($insertAuditTrailQuery);

        // Set values for the audit trail
        $name = $userRow['Fname'] . ' ' . $userRow['Lname'];
        $email = $userRow['Email'];
        $action = "Rented a Unit";

        $stmtAuditTrail->bindParam(':name', $name);
        $stmtAuditTrail->bindParam(':email', $email);
        $stmtAuditTrail->bindParam(':action', $action);
        $stmtAuditTrail->execute();

        // Redirect to User-Page.php
        echo '<script>alert("Rented Successfully."); window.location.href = "User-Page.php";</script>';
        exit();
    } else {
        // Redirect to an error page or the home page if the user information is not found
        header("Location: Landing-Page.html");
        exit();
    }
} else {
    // Redirect to an error page or the home page if the required parameters are not provided
    header("Location: Landing-Page.html");
    exit();
}

// Close the database connection
$pdo = null;
?>
