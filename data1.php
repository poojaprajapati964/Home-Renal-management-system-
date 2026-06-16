<?php
// Database connection details
$host = "localhost";
$username = "root";
$password = " ";


// Create connection
$conn = mysqli_connect($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Connection successful
echo "Database connected successfully";
$sql="CREATE DATABASE dbHome";
$result=mysqli_query($conn, $sql);

if($result)
{
    echo"the db was crested successfully !<br>";
}
else
{
    echo"the db was not ctreated successfully because of this error ---> ". mysqli_error($conn);
}
?>
 