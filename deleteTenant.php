<?php
session_start();

// Database Configuration
$host = 'localhost';
$dbname = 'dbG1';
$username = 'dbG1';
$password = 'group1';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $a) {
    die("Error" . $a->getMessage());
}

// Check if the request contains the tenant_id
if (isset($_POST['tenant_id'])) {
    $tenantId = $_POST['tenant_id'];

    // Get unit_ID of the tenant
    $stmtUnitId = $pdo->prepare("SELECT unit_ID FROM tblTenantsInfo WHERE tenant_id = :tenant_id");
    $stmtUnitId->bindParam(':tenant_id', $tenantId, PDO::PARAM_INT);
    $stmtUnitId->execute();
    $unitId = $stmtUnitId->fetchColumn();

    // Delete the row from tblTenantsInfo
    $stmtDeleteTenant = $pdo->prepare("DELETE FROM tblTenantsInfo WHERE tenant_id = :tenant_id");
    $stmtDeleteTenant->bindParam(':tenant_id', $tenantId, PDO::PARAM_INT);
    $stmtDeleteTenant->execute();

    // Update unit_status in another table (adjust the query according to your table structure)
    $stmtUpdateUnitStatus = $pdo->prepare("UPDATE tblUnits SET unit_status = 'Available' WHERE unit_ID = :unit_ID");
    $stmtUpdateUnitStatus->bindParam(':unit_ID', $unitId, PDO::PARAM_INT);
    $stmtUpdateUnitStatus->execute();

    // Return a success message (you can customize the response as needed)
    echo "success";
} else {
    // Return an error message if tenant_id is not provided
    echo "error";
}

// Close the database connection
$pdo = null;
?>
