<?php include 'connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h2>Manage Bookings</h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Property</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php
            $query = "SELECT bookings.id, users.name AS user, properties.name AS property, bookings.status FROM bookings 
                      JOIN users ON bookings.user_id = users.id 
                      JOIN properties ON bookings.property_id = properties.id";
            $result = $conn->query($query);
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['user']}</td>
                        <td>{$row['property']}</td>
                        <td>{$row['status']}</td>
                        <td><a href='edit_booking.php?id={$row['id']}'>Edit</a> | <a href='delete_booking.php?id={$row['id']}'>Delete</a></td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
