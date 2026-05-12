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
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Email = $_POST["Email"];
    $Password = $_POST["Password"];

    // Hash the entered password
    $hashedPassword = password_hash($Password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT * FROM tblAccounts WHERE Email = :Email");
    $stmt->bindParam(':Email', $Email);
    $stmt->execute();
    
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && password_verify($Password, $row['Password'])) {
        // Successful login

        // Insert into Audit Trail
        $auditName = $row['Fname'] . ' ' . $row['Lname'];
        $auditEmail = $row['Email'];
        $auditAction = "Logged In";

        $stmtAudit = $pdo->prepare("INSERT INTO tblAuditTrail (Name, Email, Date, Action) VALUES (:auditName, :auditEmail, NOW(), :auditAction)");
        $stmtAudit->bindParam(':auditName', $auditName);
        $stmtAudit->bindParam(':auditEmail', $auditEmail);
        $stmtAudit->bindParam(':auditAction', $auditAction);
        $stmtAudit->execute();

        // Set session variables and redirect
        $_SESSION['id'] = $row['id'];
        
        if ($row["account_type"] == "user") {
            header("location: User-Page.php");
        } else if ($row["account_type"] == "admin") {
            header("location: Admin-Page.php");
        }
    } else {
        $error[] = "Incorrect Email or Password";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/login.css">
</head>
<body>
    <form action="" method = "POST">
        <div class="container">
            <div class="design">
                <div class="pill-1 rotate-45"></div>
                <div class="pill-2 rotate-45"></div>
                <div class="pill-3 rotate-45"></div>
                <div class="pill-4 rotate-45"></div>
            </div>
            <div class="login">
                
            <?php
            if(isset($error)){
                foreach($error as $error){
                    echo '<span class="error-msg">'.$error.'</span>';
                };
            };
            ?>

            <h3 class="title">User Login</h3>
            <div class="text-input">
                <i class="ri-user-fill"></i>
                <input type="Email" name ="Email" placeholder="Email" required>
            </div>
            <div class="text-input">
                <i class="ri-lock-fill"></i>
                <input type="password" name = "Password" placeholder="Password" required>
            </div>
            <button class="login-btn" name="submit">LOGIN</button>
            <a class="viewtenants-btn" href="viewtenants.php">View Tenants</a>
        
            <div class="create">
                <a href="register.php">Create Your Account</a>
                <i><a href = "register.php" class="ri-arrow-right-fill"></a></i>
            </div>
        </div>
    </div>
    </form>   
</body>
</html>