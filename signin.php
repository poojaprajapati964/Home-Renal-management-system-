<?php
session_start();

$server = "localhost";
$username = "root";
$password = "";
$database = "dbHome";

$conn = mysqli_connect($server, $username, $password, $database);
if (!$conn) {
    die("Database connection failed!");
}

$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];
    $usertype = $_POST["user-type"]; 

    // Check username + password + usertype   (IMPORTANT FIX)
    $sql = "SELECT * FROM Register 
            WHERE Username='$username' 
            AND Password='$password'
            AND usertype='$usertype'";

    $result = mysqli_query($conn, $sql);

    $row = mysqli_fetch_assoc($result);

    if ($row) {

        // Store in session
        $_SESSION['username'] = $row['Username'];
        $_SESSION['usertype'] = $row['usertype'];

        // Redirect based on user type
        if ($row['usertype'] == 'Admin') {
            header("Location: users.php");  // Make sure file name is correct
            exit();
        }

        if ($row['usertype'] == 'Tenant') {
            header("Location: tenant_home.php");
            exit();
        }

        if ($row['usertype'] == 'Landlord') {
            header("Location: landlord_home.php");
            exit();
        }

    } else {
        $showError = "Invalid Username, Password, or User Type!";
    }
}
?>
