<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurantdb";

// Create connection without selecting database initially
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if database exists
$databaseExists = false;
$result = $conn->query("SHOW DATABASES LIKE '$dbname'");
if ($result && $result->num_rows > 0) {
    $databaseExists = true;
}

// Create database if it doesn't exist
if (!$databaseExists) {
    $sql = "CREATE DATABASE $dbname";
    if ($conn->query($sql) === FALSE) {
        die("Error creating database: " . $conn->error);
    }
}

// Select the database
if (!$conn->select_db($dbname)) {
    die("Error selecting database: " . $conn->error);
}

// Check if table exists
$tableExists = false;
$result = $conn->query("SHOW TABLES LIKE 'feedback'");
if ($result && $result->num_rows > 0) {
    $tableExists = true;
}

// Create table if it doesn't exist
if (!$tableExists) {
    $sql = "CREATE TABLE feedback (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    if ($conn->query($sql) === FALSE) {
        die("Error creating table: " . $conn->error);
    }
}
?>