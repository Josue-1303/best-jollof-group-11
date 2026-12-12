<?php
$servername = "localhost"; 
$username = "LoisAdelaja";     
$password = "Peasy@123";     
$dbname = "puloraca_fusion";      

try {
    // Create a database connection
    $connection = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($connection->connect_error) {
        throw new Exception("Connection failed: " . $connection->connect_error);
    }

    // Set charset to utf8mb4
    if (!$connection->set_charset("utf8mb4")) {
        throw new Exception("Error setting charset: " . $connection->error);
    }

} catch (Exception $e) {
    die("Connection error: " . $e->getMessage());
}
?>