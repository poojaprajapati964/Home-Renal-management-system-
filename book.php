<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "dbHome";

$conn =mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}


if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    
    $name = $_POST["name"];
    $email= $_POST["email"];
    $phone= $_POST["phone"];
    $checkin= $_POST["checkin"];
    $checkout = $_POST["checkout"];
    $guest = $_POST["guests"];
    $message=$_POST["message"];
    
    $sql = "INSERT INTO `booking` (`Fullname`, `Email`, `Phone No.`, `Check-In-Date`, `Check-Out-Date`, `Number of Members`, `Additional Request`) VALUES ('$name', '$email', $phone, '$checkin', '$checkout', '$guest', '$message')";
    $result =mysqli_query($conn,$sql);
       
    if($result){
      echo "The record has been inserted successfully successfully!<br>";
      header("location:pay.php");
    }
  else{
      echo "The record was not inserted successfully because of this error ---> ". mysqli_error($conn);
  }
}
   $conn->close();
    
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a House</title>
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

        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        label {
            font-size: 1rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        input, select, textarea {
            width: 100%;
            padding: 0.75rem;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #3498db;
            outline: none;
        }

        
        .button {
        background-color: #2c3e50;
         color: #fff;
        padding: 0.8rem 1.5rem;
       text-decoration: none;
        border-radius: 4px;
        font-size: 1rem;
       display: inline-block;
        text-align: center;
        }

      .button:hover {
           background-color: #1a242f;
       }

        footer {
            background-color: #2c3e50;
            color: #fff;
            text-align: center;
            padding: 1rem 0;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>Book a House</h1>
    </header>

    <div class="container">
        <h2>Fill Out The Form To Book Your House</h2>
        <form  actions="payment.php" method="POST">
            <div>
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            </div>

            <div>
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <div>
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
            </div>

            <div>
                <label for="checkin">Check-In Date</label>
                <input type="date" id="checkin" name="checkin" required>
            </div>

            <div>
                <label for="checkout">Check-Out Date</label>
                <input type="date" id="checkout" name="checkout" required>
            </div>

            <div>
                <label for="guests">Number of member</label>
                <select id="guests" name="guests">
                    <option value="1">1 member</option>
                    <option value="2">2 members</option>
                    <option value="3">3 members</option>
                    <option value="4">4 members</option>
                    <option value="5">5+ members</option>
                </select>
            </div>

            <div>
                <label for="message">Additional Requests</label>
                <textarea id="message" name="message" rows="4" placeholder="Enter any special requests or messages"></textarea>
            </div>

            <input type="submit" class="button" value="submit booking">
        </form>
    </div>

    <footer>
        <p>&copy; 2025 Booking Showcase. All rights reserved.</p>
    </footer>
</body>
</html>
