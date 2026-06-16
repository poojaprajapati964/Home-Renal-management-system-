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
// Create a table for register
$sql = "CREATE TABLE `Register` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `Username` VARCHAR(100) NOT NULL,
    `DOB` DATE NOT NULL,
    `Password` VARCHAR(12) UNIQUE NOT NULL,
    `Address` VARCHAR(50) NOT NULL,
    `Pin_code` INT(6) NOT NULL,
    `Email` VARCHAR(12) UNIQUE NOT NULL,
    `Usertype` ENUM('Tenant','Landlord','Admin') NOT NULL,
    `Mo.` BIGINT(10) UNIQUE NOT NULL,
    `Gender` CHAR(1) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$result= mysqli_query($conn, $sql);
if ($result) {
    echo "Table 'signup' created successfully.";
} else {
    echo "Error creating table: " . $conn->error;
}

// Close connection
$conn->close();
?>