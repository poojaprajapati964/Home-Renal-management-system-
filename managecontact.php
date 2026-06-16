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
        <h2>Show Report</h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Full name</th>
                <th>Email</th>
                <th>Message</th>
                
               
            </tr>
            <?php
            $query = "SELECT * FROM  contact";
            $result = $conn->query($query);
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['Fullname']}</td>
                        <td>{$row['Emailaddress']}</td>
                        <td>{$row['Message']}</td>
                       
                        
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
