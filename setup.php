<?php
// Database setup for temporary email service
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'tempmail';

// Create connection
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

$conn->select_db($dbname);

// Create emails table
$sql = "CREATE TABLE IF NOT EXISTS emails (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    email_address VARCHAR(255) NOT NULL,
    sender VARCHAR(255) NOT NULL,
    subject VARCHAR(500) NOT NULL,
    body TEXT NOT NULL,
    received_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_read BOOLEAN DEFAULT FALSE
)";

if ($conn->query($sql) === TRUE) {
    echo "Table emails created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create email_addresses table to track active temporary emails
$sql = "CREATE TABLE IF NOT EXISTS email_addresses (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    email_address VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP DEFAULT (DATE_ADD(NOW(), INTERVAL 1 HOUR))
)";

if ($conn->query($sql) === TRUE) {
    echo "Table email_addresses created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

echo "<br>Setup complete! <a href='index.php'>Go to TempMail</a>";
$conn->close();
?>
