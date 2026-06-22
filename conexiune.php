<?php
$host = "localhost";
$user = "root";       
$pass = "";           
$db_name = "bakery_db"; 

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Conexiunea a eșuat: " . $e->getMessage();
}
?>

