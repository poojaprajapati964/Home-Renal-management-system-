<?php
 
 $servername = "localhost";
$username = "root";
$password = "";
$database ="dbHome";


// Create connection
$conn =mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " .mysqli_connect_error($conn));
}
 // Get form data
 if($_SERVER["REQUEST_METHOD"] == "POST"){
 $user = $_POST["username"];
 $rating = $_POST["rating"];
 $review = $_POST["review"];
 
 // Insert review into the database
 $sql = "INSERT INTO `reviews` (`username`, `rating`, `review`) VALUES ('$user', '$rating', '$review')";
 $result = mysqli_query($conn, $sql);
  if ($result) 
     {
     echo "New review submitted successfully";
      header("location:book.php");
     }
 
  else {
     echo "Error:" .mysqli_error($conn);
     }
}  
 
 
 // Close the connection
 $conn->close();
 ?>
     
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>House Booking Details</title>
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

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .container h1 {
            margin-bottom: 1rem;
            text-align: center;
        }

        .details {
            margin-bottom: 2rem;
        }

        .details p {
            margin: 0.5rem 0;
        }

        .image-gallery {
            display: flex;
            overflow-x: scroll;
            scroll-snap-type: x mandatory;
            gap: 1rem;
            padding: 1rem 0;
        }

        .image-gallery img {
            width: 100%;
            max-width: 400px;
            height: 650px;;
            border-radius: 8px;
            scroll-snap-align: start;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
       .reviews {
            margin-top: 2rem;
        }

        .review {
            border-bottom: 1px solid #ddd;
            padding: 1rem 0;
        }

        .review:last-child {
            border-bottom: none;
        }

        .review h4 {
            margin: 0 0 0.5rem 0;
        }

        .review p {
            margin: 0;
        }

        .add-review {
            margin-top: 2rem;
        }

        .add-review form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .add-review textarea {
            width: 100%;
            height: 100px;
            padding: 0.5rem;
            border: 1px solid #ccc;
            border-radius: 4px;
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
            <a href="home.php">Home</a>
            <a href="details.php">Listings</a>
            <a href="contactus.php">Contact Us</a>
            <a href="logoutnew.php" class="ab">Logout</a>
        </nav>
    </header>

    <div class="container">
        <h1>More Details</h1>
        <div class="details">
            <p><strong>Location:</strong> Sukan Society</p>
            <p><strong>Bedrooms:</strong> 3</p>
            <p><strong>Bathrooms:</strong> 2</p>
            <p><strong>Price:</strong> Rs.6000/-Month</p>
            <p><strong>Description:</strong> See the original image for 3 bhk fully furnished
            home and many more facilities .For more details contact us...</p>
        </div>

        <div class="image-gallery">
            <img src="img\houses\image (23)~2.jpeg" alt="House Image 1">
            <img src="img\houses\image (24)~2.jpeg" alt="House Image 2">
            <img src="img\houses\image (25)~2.jpeg" alt="House Image 3">
            <img src="img\houses\image (26)~2.jpeg" alt="House Image 4">
            <img src="img\houses\image (27)~2.jpeg" alt="House Image 4">
            <img src="img\houses\image (28)~2.jpeg" alt="House Image 4">
            <img src="img\houses\image (29)~2.jpeg" alt="House Image 4">
            <img src="img\houses\image (30)~2.jpeg" alt="House Image 4">
            <img src="img\houses\image (31)~2.jpeg" alt="House Image 4">
            <img src="img\houses\image (32)~2.jpeg" alt="House Image 4">
            <img src="img\houses\image (33)~2.jpeg" alt="House Image 4">
            <img src="img\houses\image (34)~2.jpeg" alt="House Image 4">
            <img src="img\houses\image (35)~2.jpeg" alt="House Image 4">
            <img src="img\houses\image (36)~2.jpeg" alt="House Image 4">
            <img src="img\houses\image (37)~2.jpeg" alt="House Image 4">
            <img src="img\houses\image (38)~2.jpeg" alt="House Image 4">
            

        </div>
        <div class="reviews">
            <h2>Ratings and Reviews</h2>
            
            <div class="review">
                <h4>Arijit singh</h4>
                <p>⭐⭐⭐⭐⭐</p>
                <p>Amazing place, highly recommend!</p>
            </div>

            <div class="review">
                <h4>Shreya goshal</h4>
                <p>⭐⭐⭐⭐</p>
                <p>Great location, but the kitchen could use some improvements.</p>
            </div>
        </div>
       
        <div class="add-review">
            <h2>Add a Review</h2>
            <form>
            <label for="username">Username</label>
      <input type="text" id="username" name="username" required>

                <label for="rating">Rating:</label>
                <select id="rating" name="rating">
                    <option value="5">⭐⭐⭐⭐⭐</option>
                    <option value="4">⭐⭐⭐⭐</option>
                    <option value="3">⭐⭐⭐</option>
                    <option value="2">⭐⭐</option>
                    <option value="1">⭐</option>
                </select>

                <label for="review">Review:</label>
                <textarea id="review" name="review" placeholder="Write your review here..."></textarea>

        
        <a href="book.php" class="button">Book Now</a>

    </div>

    <footer>
        <p>&copy; 2025 HouseRental. All rights reserved.</p>
    </footer>
</body>
</html>