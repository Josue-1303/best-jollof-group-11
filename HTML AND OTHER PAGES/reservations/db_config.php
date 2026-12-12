<?php
$servername = "localhost"; 
$username = "LoisAdelaja";     
$password = "Peasy@123";     
$dbname = "puloraca_fusion";       

// Create a database connection
$connection = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}
?>