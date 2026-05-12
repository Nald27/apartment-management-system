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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['savePayment'])) {
    // Check if form is submitted

    // Get input data
    $tenant_id = $_POST["tenant_id"];
    $email = $_POST["Email"];
    $amount = $_POST["amount"];

    // Fetch Fname, Lname, and Email of the tenant_id
    $tenant_info_sql = "SELECT Fname, Lname, Email FROM tblTenantsInfo WHERE tenant_id = :tenant_id";
    $tenant_info_stmt = $connect->prepare($tenant_info_sql);
    $tenant_info_stmt->bindParam(":tenant_id", $tenant_id, PDO::PARAM_INT);
    $tenant_info_stmt->execute();
    $tenant_info = $tenant_info_stmt->fetch(PDO::FETCH_ASSOC);

    if ($tenant_info) {
        $fname = $tenant_info['Fname'];
        $lname = $tenant_info['Lname'];
        $tenant_email = $tenant_info['Email'];

        // Check if the inputted email matches the tenant's email
        if ($email != $tenant_email) {
            // Tenant email does not match the inputted email
            echo "<script>alert('Email not matched with the Tenant ID.'); window.location.href='Admin-Payments.php';</script>";
            exit();
        }

        // Tenant exists, insert into tblTransaction
        $insert_sql = "INSERT INTO tblTransaction (tenant_id, tenant_name, Email, dateOfPayment, amount) VALUES (:tenant_id, :tenant_name, :email, NOW(), :amount)";
        $insert_stmt = $connect->prepare($insert_sql);

        // Bind parameters using variables
        $insert_stmt->bindParam(":tenant_id", $tenant_id, PDO::PARAM_INT);
        $insert_stmt->bindParam(":tenant_name", $tenant_name, PDO::PARAM_STR);
        $insert_stmt->bindParam(":email", $email, PDO::PARAM_STR);
        $insert_stmt->bindParam(":amount", $amount, PDO::PARAM_STR);

        // Set the value of the variable
        $tenant_name = "$fname $lname";

        if ($insert_stmt->execute()) {
            // Payment recorded successfully
            echo "<script>alert('Payment recorded successfully.'); window.location.href='Admin-Payments.php';</script>";
            exit();
        } else {
            // Error recording payment
            echo "<script>alert('Error Recording Payment.'); window.location.href='Admin-Payments.php';</script>";
            exit();
        }
    } else {
        // Tenant does not exist
        echo "<script>alert('Tenant ID not found.'); window.location.href='Admin-Payments.php';</script>";
        exit();
    }
}
?>
