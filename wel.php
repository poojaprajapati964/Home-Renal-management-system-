<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome Page</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f4f4f9;
      
    }
    

    nav {
      background-color:  #2c3e50;
      padding: 1rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    

    nav .logo {
      color: #fff;
      font-size: 1.5rem;
      font-weight: bold;
      text-decoration: none;
    }

    nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
    }

    nav ul li {
      margin: 0 1rem;
    }

    nav ul li a {
      color: #fff;
      text-decoration: none;
      font-size: 1rem;
    }

    nav ul li a:hover {
      text-decoration: underline;
    }
    
    
    .id{
      
      height:110%;
      width:100%;
      z-index:-1;
      position:absolute;
          
          
      
    }
    .welcome-section {
      
      text-align: center;
      padding: 4rem 6rem 2rem;
      background-color:transparent;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      max-width: 800px;
      margin: 1rem auto;
      vertical-align:middle;
    }

    .welcome-section h1 {
      font-size: 2.5rem;
      color: #333;
      margin-bottom: 1rem;
      
    }

    .welcome-section p {
      font-size: 1.25rem;
      color:black;
      line-height: 1.6;
      
    }
  </style>
</head>
<body>
  
  <nav>
    <a href="#" class="logo">HouseRental</a>
    <ul>
      
      <li><a href="signin.php">Sign in</a></li>
      <li><a href="registration.php">Sign up</a></li>
    </ul>
  </nav>

   <img  src="img/hh.jpeg.jpg" class=id>
      <div class="welcome-section">
      <h1>WELCOME TO OUR WEBSITE</h1>
      <p>We are glad to have you here. Explore our services and learn more about what we offer. </p>
 </div>
 
</body>
</html>
 