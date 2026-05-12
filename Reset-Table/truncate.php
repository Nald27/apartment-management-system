<?php
//Database Configuration
$host = 'localhost';
$dbname = 'dbG1';
$username = 'dbG1';
$password = 'group1';

// Create a PDO Instance
try{
  $connect = new PDO("mysql:host=$host;dbname=$dbname",$username,$password);
  $connect ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException){
  die("Error" .$a->getMessage());
}
?>

<?php
/* Used to reset the database
$host = 'localhost';
$dbname = 'dbG1';
$username = 'dbG1';
$password = 'group1';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Use TRUNCATE TABLE to delete all data and reset auto-increment counters
    $sql = "TRUNCATE TABLE tblAuditTrail";
    $pdo->exec($sql);

    echo "Table reset successfully.";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
} finally {
    // Close the database connection
    $pdo = null;
}
?>


