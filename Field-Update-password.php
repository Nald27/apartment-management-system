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

// Replace this with your actual method of identifying the user (e.g., from a login session)
// For now, assuming user ID is stored in a session variable named 'id'
if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];

    // Handle form submission (assuming you have a form)
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
        // Validate the old password (you may want to enhance this)
        $oldPassword = $_POST['Password']; // Assuming you have an input field named 'Password'

        // Retrieve the user's current hashed password from the database
        $sql = "SELECT Password FROM tblAccounts WHERE id = :id";
        $stmt = $connect->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $userData = $stmt->fetch(PDO::FETCH_ASSOC);
            $hashedPassword = $userData['Password'];

            // Verify the old password using password_verify
            if (password_verify($oldPassword, $hashedPassword)) {
                // Old password is correct, now check if the new password matches the confirm password
                $newPassword = $_POST['newPassword']; // Assuming you have an input field named 'newPassword'
                $confirmPassword = $_POST['CPassword']; // Assuming you have an input field named 'CPassword'

                if ($newPassword == $confirmPassword) {
                    // Passwords match, proceed with updating the hashed password
                    $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $updateQuery = "UPDATE tblAccounts SET Password = :hashedNewPassword WHERE id = :id";
                    $stmt = $connect->prepare($updateQuery);
                    $stmt->bindParam(':hashedNewPassword', $hashedNewPassword);
                    $stmt->bindParam(':id', $id);
                    $stmt->execute();

                    // Get updated user information for the audit trail
                    $getUserInfoQuery = "SELECT Fname, Lname, Email FROM tblAccounts WHERE id = :id";
                    $stmtUserInfo = $connect->prepare($getUserInfoQuery);
                    $stmtUserInfo->bindParam(':id', $id);
                    $stmtUserInfo->execute();
                    $userInfo = $stmtUserInfo->fetch(PDO::FETCH_ASSOC);

                    // Insert audit trail record with the current date and time
                    $insertAuditTrailQuery = "INSERT INTO tblAuditTrail (Name, Email, Date, Action) VALUES (:name, :email, NOW(), :action)";
                    $stmtAuditTrail = $connect->prepare($insertAuditTrailQuery);

                    // Set values for the audit trail
                    $name = $userInfo['Fname'] . ' ' . $userInfo['Lname'];
                    $email = $userInfo['Email'];
                    $action = "Updated Password";

                    $stmtAuditTrail->bindParam(':name', $name);
                    $stmtAuditTrail->bindParam(':email', $email);
                    $stmtAuditTrail->bindParam(':action', $action);
                    $stmtAuditTrail->execute();

                    // Display alert and redirect back to User-Page.php
                    echo "<script>alert('Password updated successfully.'); window.location.href='User-Page.php';</script>";
                    exit();
                } else {
                    // New password and confirm password don't match
                    echo "<script>alert('New password and confirm password do not match.'); window.location.href='Update-password.php';</script>";
                    exit();
                }
            } else {
               // Old password doesn't match
               echo "<script>alert('Old password is incorrect.'); window.location.href='Update-password.php';</script>";
               exit();
            }
        }
    }

    // Close the database connection
    $connect = null;
} else {
    header("Location: login.php");
}
?>
