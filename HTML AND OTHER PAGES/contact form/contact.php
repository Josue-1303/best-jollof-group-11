<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "LoisAdelaja";
$password = "Peasy@123";
$dbname = "puloraca_fusion";

try {
    // Create connection
    $connection = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($connection->connect_error) {
        throw new Exception("Connection failed: " . $connection->connect_error);
    }

    // Check if form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Validate required fields
        if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['number']) || empty($_POST['message'])) {
            throw new Exception("All fields are required");
        }

        // Validate email
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        // Check if the table exists
        $tableCheck = $connection->query("SHOW TABLES LIKE 'contact'");
        if ($tableCheck->num_rows == 0) {
            // Create the table if it doesn't exist
            $createTable = "CREATE TABLE contact (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL,
                number VARCHAR(20) NOT NULL,
                message TEXT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            $connection->query($createTable);
        }

        // Prepare and bind
        $stmt = $connection->prepare("INSERT INTO contact (name, email, number, message) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $connection->error);
        }

        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $number = trim($_POST['number']);
        $message = trim($_POST['message']);

        $stmt->bind_param("ssss", $name, $email, $number, $message);

        // Execute the statement
        if ($stmt->execute()) {
            $stmt->close();
            $connection->close();
            header("Location: contact.html?status=success&message=Thank you for your message. We will contact you soon!");
            exit();
        } else {
            throw new Exception("Error submitting form: " . $stmt->error);
        }
    }
} catch (Exception $e) {
    header("Location: contact.html?status=error&message=" . urlencode($e->getMessage()));
    exit();
}
?>