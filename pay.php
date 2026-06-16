<?php
session_start();
$showAlert = false;
$showError = false;
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $card_number = $_POST['card_number'];
    $card_holder_name = $_POST['card_holder_name'];
    $expiry_date = $_POST['expiry_date'];
    $amount = $_POST['amount'];

    // Step 1: Check if the card number already exists in the database
    $check_card_query = "SELECT * FROM `payment` WHERE `card_number` = ?";
    $stmt = $conn->prepare($check_card_query);
    $stmt->bind_param("s", $card_number);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Card number already exists
        $showError = "This card number is already registered. Please use a different card.";
    } else {
        // Step 2: Prepare the insert query
        $sql = "INSERT INTO `payment` (`card_number`, `card_holder_name`, `expiry_date`, `amount`, `payment_status`) 
                VALUES (?, ?, ?, ?, 'Completed')";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $card_number, $card_holder_name, $expiry_date, $amount);
        
        // Step 3: Execute the query
        if ($stmt->execute()) {
            $showAlert = true;
        } else {
            $showError = "The payment was not successful! Error: " . $stmt->error;
        }
    }

    $stmt->close();  // Close the statement
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credit Card Payment</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
        }
        header {
            background-color: #2c3e50;
            color: #fff;
            padding: 1rem 2rem;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 2rem;
        }

        .container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 1.5rem;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
        }
        .btn {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            cursor: pointer;
            border-radius: 5px;
            margin: 5px;
        }
        .btn:hover {
            background-color: rgb(50, 126, 218);
        }
    </style>
</head>
<body>
<header>
    <h1>Payment</h1>
</header>

<?php
if ($showAlert) {
    echo ' <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> Your Transaction is completed....
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
    </div> ';
}
if ($showError) {
    echo ' <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error!</strong> ' . $showError . '
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
    </div> ';
}
?>

<div class="container">
    <form action="" method="post">
        <label>Card Number:</label>
        <input type="text" name="card_number" placeholder="1234 5678 9012 3456" required>

        <label>Card Holder Name:</label>
        <input type="text" name="card_holder_name" placeholder="Enter your full name" required>

        <label>Expiry Date:</label>
        <input type="date" name="expiry_date" required>

        <label>Amount:</label>
        <input type="number" name="amount" placeholder="100.00" required>

        <button type="submit" class="btn">Pay Now</button>
        <br>

        <a href="home.php" class="btn">Back to Home</a>
    </form>
</div>

</body>
</html>
