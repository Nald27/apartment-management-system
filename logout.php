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

session_start();
session_unset();
session_destroy();

header('location:Landing-Page.html');

?>