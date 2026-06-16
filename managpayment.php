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
        <h2>Manage Payment</h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Card number</th>
                <th>card holder system</th>
                <th>Expiry date</th>
                <th>Cvv</th>
                <th>Amount</th>
                <th>payment status</th>
                
               
            </tr>
            <?php
            $query = "SELECT * FROM payment";
            $result = $conn->query($query);
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['card_number']}</td>
                        <td>{$row['card_holder_name']}</td>
                        <td>{$row['expiry_date']}</td>
                        <td>{$row['cvv']}</td>
                        <td>{$row['amount']}</td>
                        <td>{$row['payment_status']}</td>
                        
                 </tr>";
            
            }
        
            ?>
        </table>
    </div>
</body>
</html>
