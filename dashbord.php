<?php include 'connection.php';
session_start();
if(!isset($_SESSION['username']) || $_SESSION['usertype'] != 'Admin'){
    header("Location: login.php"); 
    exit();
}
?>
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    display: flex;
    margin: 0;
}
.sidebar {
    width: 250px;
    height: 100vh;
    background:   #2c3e50;
    color: white;
    padding: 20px;
    position: fixed;
}
.sidebar h2 {
    text-align: center;
}
.sidebar ul {
    list-style: none;
    padding: 0;
}
.sidebar ul li {
    padding: 15px;
    text-align: center;
}
.sidebar ul li a {
    color: white;
    text-decoration: none;
    display: block;
}
.sidebar ul li:hover {
    background:#2c3e50;
}
.main-content {
    margin-left: 270px;
    padding: 20px;
    text-align: center;
}
        h1{
            text-align:center;
        }
        p{
            text-align:center;
        }
</style>

</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1>Admin Dashboard</h2>
        <p>Welcome to the House Rental Management System.</p>
    </div>
</body>
</html>
