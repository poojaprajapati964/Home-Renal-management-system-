<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Rental Management System</title>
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
        .hero {
            background: url('https://via.placeholder.com/1920x600') no-repeat center center/cover;
            height: 60vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
        }
        
        .img{
            width:50%;
            height:100%;
        }
        

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .feature {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            text-align: center;
        }

        .feature h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .feature p {
            font-size: 1rem;
            line-height: 1.6;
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
    
    <section class="hero">
         <img src="img\home.jpg"class="img">
        
    </section>
        
        
    <section class="container">
        <h1> Why Choose Us ? </h1>
    
        <div class="features">
            <div class="feature">
                <h3>Enhanced Customer Service </h3>
                <p>  A House Rental System Can Help Property Managers provide Better Customer Service to Tenants and Landlords, improving overall Satisfaction.</p>           
         </div>
            <div class="feature">
                <h3>Easy Management</h3>
                <p>Manage your rentals efficiently with our streamlined platform.</p>
            </div>
            <div class="feature">
                <h3>Enhanced Security</h3>
                <p> A House Rental System Can provide Secure Online Payment processing and Data storage, protecting sensitive information.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 HouseRental. All rights reserved.</p>
    </footer>
</body>
</html>
