<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Listings - Home Rental Management System</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 1rem;
        }

        nav a:hover {
            text-decoration: underline;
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
        header nav .search-bar {
            display: flex;
            align-items: center;
            background-color: #fff;
            padding: 0.5rem;
            border-radius: 4px;
            margin-left: 1rem;
        }

        header nav .search-bar input[type="text"] {
            border: none;
            padding: 0.5rem;
            outline: none;
        }

        header nav .search-bar select {
            border: none;
            padding: 0.5rem;
            margin-left: 0.5rem;
            outline: none;
        }

        header nav .search-bar button {
            background-color: #2c3e50;
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            margin-left: 0.5rem;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .container {
            max-width: 990px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .listings {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .listing {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .listing:hover {
            transform: translateY(-5px);
        }

        .listing img {
            width: 98%;
            height: 298px;
            object-fit:fill;
        }
        .listing{
            width: 100%;
            height: 460px;
            object-fit:fill;
        }

        .listing-content {
            padding: 1rem;
        }

        .listing h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .listing p {
            margin: 0.5rem 0;
            font-size: 1rem;
        }

        .listing .price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #2c3e50;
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
            <a href="wel.php">Home</a>
            <a href="details.php">Listings</a>
            <a href="contactus.php">Contact Us</a>
            <a href="logoutnew.php" class="ab">logout</a>
           
       
   
        </nav>
    </header>   
    <div class="container">
        <h1>Property Listings</h1>
        <div class="listings">
            <div class="listing">
                <img src="img/image (2)~2.jpeg"alt="Property 1">
                <div class="listing-content">
                    <h3>Shreeji Society No.1</h3>
                    <p>2 Badroom, Hall, Kitchen</p>
                    <p class="price">Rs.5000/-Month</p>
                    <a href="scroll.php">View More</a>
                </div>
            </div>

            <div class="listing">
                <img src="img\houses\image~2.jpeg" alt="Property 2">
                <div class="listing-content">
                    <h3>Sukan Society No.1</h3>
                    <p>3 Badroom, Hall, Kitchen</p>
                    <p class="price">Rs.6000/-Month</p>
                    <a href="scroll1.php">View More</a>
                </div>
            </div>

            <div class="listing">
                <img src="img\houses\image (15)~2.jpeg" alt="Property 3">
                <div class="listing-content">
                    <h3>Shreeji Society No.2</h3>
                    <p>3 badroom, Hall, Kitchen</p>
                    <p class="price">Rs.6000/-Month</p>
                    <a href="scroll2.php">View More</a>
                </div>
            </div>

            <div class="listing">
                <img src="img\houses\image (24)~2.jpeg" alt="Property 4">
                <div class="listing-content">
                    <h3>Sukan Society No.2</h3>
                    <p>2 Badroom, Hall, Kitchen</p>
                    <p class="price">Rs.6000/-Month</p>
                    <a href="scroll3.php">View More</a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 HouseRental. All rights reserved.</p>
    </footer>
</body>
</html>
