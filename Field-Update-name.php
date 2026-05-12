<?php
session_start();

// Database Configuration
$host = 'localhost';
$dbname = 'dbG1';
$username = 'dbG1';
$password = 'group1';

try {
    $connect = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error" . $e->getMessage());
}

// Step 2: Retrieve user ID from session
if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];

    // Step 3: Handle form submission (assuming you have a form)
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
        // Step 4: Update the database
        $newFname = $_POST['newFname'];
        $newLname = $_POST['newLname'];

        // Update the specific field in the database
        $updateQuery = "UPDATE tblAccounts SET Fname = :newFname, Lname = :newLname WHERE id = :id";
        $stmt = $connect->prepare($updateQuery);
        $stmt->bindParam(':newFname', $newFname);
        $stmt->bindParam(':newLname', $newLname);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Insert audit trail record with the current date and time
        $insertAuditTrailQuery = "INSERT INTO tblAuditTrail (Name, Email, Date, Action) VALUES (:name, :email, NOW(), :action)";
        $stmtAuditTrail = $connect->prepare($insertAuditTrailQuery);

        // Get user information for the audit trail
        $getUserInfoQuery = "SELECT Fname, Lname, Email FROM tblAccounts WHERE id = :id";
        $stmtUserInfo = $connect->prepare($getUserInfoQuery);
        $stmtUserInfo->bindParam(':id', $id);
        $stmtUserInfo->execute();
        $userInfo = $stmtUserInfo->fetch(PDO::FETCH_ASSOC);

        // Set values for the audit trail
        $name = $userInfo['Fname'] . ' ' . $userInfo['Lname'];
        $email = $userInfo['Email'];
        $action = "Updated Name";

        $stmtAuditTrail->bindParam(':name', $name);
        $stmtAuditTrail->bindParam(':email', $email);
        $stmtAuditTrail->bindParam(':action', $action);
        $stmtAuditTrail->execute();

        // You can redirect the user to another page after the update
        echo "<script>alert('Name updated successfully.'); window.location.href='User-Page.php';</script>";
        exit();
    }

} else {
    header("Location: login.php");
}
?>
