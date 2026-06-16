<?php include 'connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h2>Manage Users</h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Date of birth</th>
                <th>Address</th>
                <th>Pincode</th>
                <th>Email address</th>
                <th>usertype</th>
                <th>Mobile number</th>
                <th>Gender</th>
               
            </tr>
            <?php
            $query = "SELECT * FROM Register";
            $result = $conn->query($query);
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['Username']}</td>
                        <td>{$row['DOB']}</td>
                        <td>{$row['Address']}</td>
                        <td>{$row['Pin_code']}</td>
                        <td>{$row['Email']}</td>
                        <td>{$row['Usertype']}</td>
                        <td>{$row['Mo.']}</td>
                        <td>{$row['Gender']}</td>

                        
                      </tr>";
            }
           ?>
        </table>
    </div>
</body>
</html>
