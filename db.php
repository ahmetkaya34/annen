<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$servername = "localhost";
$username = "u127683734_excode"; 
$password = "Fatihs1ker@"; 
$dbname = "u127683734_excode"; 

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    header('Content-Type: text/plain');
    die('Database connection failed: ' . $e->getMessage());
}
?>
