<?php
  include 'connection.php';
  $sql = " CREATE TABLE `reviews` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(100) NOT NULL,
        `rating` ENUM('5','4','3','2','1') NOT NULL,
        `review` VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    
)";
$result=mysqli_query($conn, $sql);


if ($result) {
    echo "Table 'reviews' created successfully.";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}

// Close connection
$conn->close();
?>
   