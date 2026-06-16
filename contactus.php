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
    /* include 'partials/_dbconnect.php';*/
     
     $name = $_POST["name"];
     $email= $_POST["email"];
     $message= $_POST["message"];
    
    
     $sql = "INSERT INTO `contact` (`Fullname`,`Emailaddress`, `Message`) VALUES ('$name', '$email', '$message')";
     $result =mysqli_query($conn,$sql);
        
     if($result){
       echo "The record has been inserted successfully successfully!<br>";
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
    <title>Contact Us</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            color: #333;
        }

        header {
            background-color: #2c3e50;
            color: #fff;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        header nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 1rem;
        }
        .ab{
        background-color:blue;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .ab:hover {
            background-color: #45a049;
        }

        .bg{
          
          height:110%;
          width:100%;
          z-index:-2;
          position:absolute;
          
        }

        .container {
            margin-top: 5%;
            margin-left: 15%;
            background-color: white;
            padding: 0 2rem ;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.9);
            width:30%;
            height:550px;
            background: transparent;
            color: white;
        }

        
        /*.container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 2rem;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }*/

        .container h1 {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
            background-color: transparent;
            color:white;

        }

        .form-group textarea {
            resize: vertical;
            height: 150px;
        }

        .form-group button {
            background-color: #2c3e50;
            color: #fff;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
        }

        .form-group button:hover {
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
        <div class="logo">HouseRental</div>
        <nav>
            <a href="Home.php">Home</a>
            <a href="details.php">Listings</a>
            <a href="contactus.php">Contact Us</a>
            <a href="logoutnew.php" class="ab">logout</a>
        </nav>
    </header>
    <img  src="img\pexels-sebastians-731082.jpg" class="bg">


    <div class="container">
        <h1>Contact Us</h1>
        <form method="POST">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email address" required>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" placeholder="Type your message here" required></textarea>
            </div>
            <div class="form-group">
                <button type="submit">Send Message</button>
            </div>
        </form>
    </div>

    <footer>
        <p>&copy; 2025 HouseRental. All rights reserved.</p>
    </footer>
</body>
</html>