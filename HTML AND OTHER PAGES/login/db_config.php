<?php
$servername = "localhost"; 
$username = "LoisAdelaja";     
$password = "Peasy@123";     
$dbname = "puloraca_fusion";       

// Create a database connection
$connection = new mysqli($servername, $username, $password, $dbname);

if ($connection->connect_error) {
    die("Connection failed: {$connection->connect_error}");
}
// Remove the echo "Connected Successfully"; - it's not needed
// Remove the $connection->close(); - we want to keep the connection open
?>