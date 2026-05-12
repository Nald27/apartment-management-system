<?php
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

if(isset($_POST['submit'])){
    try {
        $Fname = $_POST['Fname'];
        $Lname = $_POST['Lname'];
        $Email = $_POST['Email'];
        $address = $_POST['userAddress'];
        $contact = $_POST['contact'];
        $Password = password_hash($_POST['Password'], PASSWORD_DEFAULT);

        $select = "SELECT * FROM tblAccounts WHERE Email = :Email";
        $stmt = $pdo->prepare($select);
        $stmt->bindParam(':Email', $Email);
        $stmt->execute();

        if($stmt->rowCount() > 0){
             $error[] = 'User already exists!';
        } else {
            $insert = "INSERT INTO tblAccounts (Fname, Lname, Email, userAddress, contact, Password) VALUES(:Fname, :Lname, :Email, :userAddress, :contact, :Password)";
            $stmt = $pdo->prepare($insert);
            $stmt->bindParam(':Fname', $Fname);
            $stmt->bindParam(':Lname', $Lname);
            $stmt->bindParam(':Email', $Email);
            $stmt->bindParam(':userAddress', $address);
            $stmt->bindParam(':contact', $contact);
            $stmt->bindParam(':Password', $Password);
            $stmt->execute();
            header('location:login.php');
        }
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/registration.css">
</head>
<body>

<div class="container">
    <div class="design">
        <div class="pill-1 rotate-45"></div>
        <div class="pill-2 rotate-45"></div>
        <div class="pill-3 rotate-45"></div>
        <div class="pill-4 rotate-45"></div>
    </div>

    <div class="register">
    <?php
    if(isset($error)){
        foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
        };
    };
    ?>
        <h3 class="title">Registration Form</h3>
       
        <form action="register.php" method="POST">
            <div class="text-input">
                <i class="ri-information-fill"></i>
                <input type="text" name="Fname" placeholder="First Name" required>
            </div>

            <div class="text-input">
                <i class="ri-information-fill"></i>
                <input type="text" name="Lname" placeholder="Last Name" required>
            </div>

            <div class="text-input">
                <i class="ri-user-fill"></i>
                <input type="email" name="Email" placeholder="Email" required>
            </div>

            <div class="text-input">
                <i class="ri-map-fill"></i>
                <input type="text" name="userAddress" placeholder="Address" required>
            </div>

            <div class="text-input">
                <i class="ri-phone-fill"></i>
                <input type="tel" name="contact" placeholder="Contact Number" required>
            </div>

            <div class="text-input">
                <i class="ri-lock-fill"></i>
                <input type="password" name="Password" placeholder="Password" required>
            </div>

            <button type="submit" class="submit-btn" name="submit">Submit</button>
        </form>

        <div class="create">
            <a href="login.php">Already have an account?</a>
            <i><a href = "login.php" class="ri-arrow-right-fill"></a></i>
        </div>
    </div>
</div>

</body>
</html>