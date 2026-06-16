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
// Create a table for payment
$sql = "CREATE TABLE `payment` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `card_number` INT(16) UNIQUE NOT NULL,
    `card_holder_name` VARCHAR(100) NOT NULL,
    `expiry_date` DATE NOT NULL,
    `cvv` INT(3) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `payment_status` ENUM('Pending', 'Completed', 'Failed') DEFAULT 'Pending',
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$result= mysqli_query($conn, $sql);
if ($result) {
    echo "Table 'payment' created successfully.";
} else {
    echo "Error creating table: " . $conn->error;
}

// Close connection
$conn->close();
?>
