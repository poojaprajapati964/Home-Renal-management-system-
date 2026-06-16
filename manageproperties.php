<?php include 'connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Properties</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h2>Manage Booking </h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Full name</th>
                <th>Email</th>
                <th>Phone no.</th>
                <th>Check-in-date</th>
                <th>Check-out-date</th>
                <th>Numbers of members</th>
                <th>Additional request</th>
               
            </tr>
            <?php
            $query = "SELECT * FROM booking";
            $result = $conn->query($query);
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['Fullname']}</td>
                        <td>{$row['Email']}</td>
                        <td>{$row['Phone No.']}</td>
                        <td>{$row['Check-In-Date']}</td>
                        <td>{$row['Check-Out-Date']}</td>
                        <td>{$row['Number Of Members']}</td>
                        <td>{$row['Additional Request']}</td>
                      
                      </tr>";
            }
         ?>
        </table>
    </div>
</body>
</html>
