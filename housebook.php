<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$database ="dbHome";


// Create connection
$conn =mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " .mysqli_connect_error($conn));
}

// Database creation query
// Create a table for bokking
$sql = "CREATE TABLE `booking` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `Fullname` VARCHAR(100) NOT NULL,
    `Email` VARCHAR(20) UNIQUE NOT NULL,
    `Phone No.` BIGINT(10) NOT NULL,
    `Check-In-Date` DATE NOT NULL,
    `Check-Out-Date` DATE NOT NULL,
    `Number Of Members` ENUM('1 member','2 members','3 members','4 members','5 members') NOT NULL,
    `Additional Request` VARCHAR(225) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$result= mysqli_query($conn, $sql);
if ($result) {
    echo "Table 'booking' created successfully.";
} else {
    echo "Error creating table: " . $conn->error;
}

// Close connection
$conn->close();
?>