<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// First, let's verify the database connection
try {
    require 'db_config.php';
} catch (Exception $e) {
    header("Location: feedback_form.html?status=error&message=" . urlencode("Database connection failed"));
    exit;
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize the input data
    $name = trim($_POST['name'] ?? '');
    $feedback = trim($_POST['message'] ?? '');

    // Validate input
    if (empty($name) || empty($feedback)) {
        header("Location: feedback_form.html?status=error&message=" . urlencode("Both name and feedback are required"));
        exit;
    }

    try {
        // Check if the table exists
        $table_check = $connection->query("SHOW TABLES LIKE 'customer_feedback'");
        if ($table_check->num_rows == 0) {
            // Create the table if it doesn't exist
            
            $connection->query($create_table);
        }

        // Prepare and execute the insert statement
        $query = "INSERT INTO customer_feedback (name, feedback) VALUES (?, ?)";
        $stmt = $connection->prepare($query);
        
        if (!$stmt) {
            throw new Exception("Failed to prepare statement");
        }
        
        $stmt->bind_param("ss", $name, $feedback);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                // Success! Redirect back with success message
                header("Location: feedback_form.html?status=success");
                exit;
            } else {
                throw new Exception("No rows were inserted");
            }
        } else {
            throw new Exception("Failed to execute statement");
        }
        
        $stmt->close();
    } catch (Exception $e) {
        header("Location: feedback_form.html?status=error&message=" . urlencode($e->getMessage()));
        exit;
    }
}

// If we get here, something went wrong with the form submission
header("Location: feedback_form.html?status=error&message=" . urlencode("Invalid form submission"));
exit;
?>