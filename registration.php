<?php
$showAlert = false;
$showError = false;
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
  
   
   
    $username = $_POST["username"];
    $dob= $_POST["birthdate"];
    $password= $_POST["password"];
    $address = $_POST["address"];
    $pincode = $_POST["pincode"];
   
    $usertype=$_POST["user-type"];
   
    $gender= $_POST["gender"];

    $email = trim($_POST["email"]);
    $mobile = trim($_POST["mobile-no"]);
    $errors = [];

   
   
    $sql = "INSERT INTO `Register` (`Username`,  `DOB`, `Password`, `Address`, `Pin_code`, `Email`, `Usertype`, `Gender`, `Mo.`) VALUES ('$username', '$dob', '$password', '$address','$pincode', '$email', '$usertype', '$gender', '$mobile')";
    $result =mysqli_query($conn,$sql);
       
    if($result){
    
       // Validate Email
         if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          $errors[] = "Invalid email format!";
         }

  // Validate Mobile Number (Indian format: 10 digits, starts with 6-9)
       if (!preg_match('/^[6-9][0-9]{9}$/', $mobile)) {
        $errors[] = "Invalid mobile number! It should be 10 digits and start with 6-9.";
      }

 
       // Check for errors
       if (empty($errors)) {
        $showAlert = true;
           // Here, you can proceed with database insertion
       } else {
           foreach ($errors as $error) {
            $showError = "<p style='color:red;'>$error</p>";
           }
       }
   }
      
    }
  

   $conn->close();
    
?>




<!DOCTYPE html>
<html>
<head>
<!--- this is bootstrap css link--->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

    <title>Register</title>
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
      color:white;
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
        .bg{
          
            height:160%;
            width:100%;
            z-index:-1;
            position:absolute;
            
            
        }
        .container {
           margin-left: 10%;
            background-color: white;
            padding: 27px ;
            border-radius: 5px;
            box-shadow: black;
            width:35%;
            height:1%;
            background: transparent;
            color: white;
        }
        
        input[type="text"], input[type="password"],input[type="date"],input[type="number"]{
            width: 100%;
            padding: 10px;
            margin: 5px 0 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color:transparent;
            color:white ;
            
        }
        select{
          width: 105%;
            padding: 10px;
            margin: 5px 0 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color:transparent;
            color:white ;
            
        }
        option{
          width: 100%;
            padding: 10px;
            margin: 5px 0 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color:transparent;
            color:black ;
            
        }
        
        input[type="submit"] {
            background-color:blue;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
<nav>
    <a href="#" class="logo">HouseRental</a>
    <ul>
      <li><a href="wel.php">Welcome</a></li>
      <li><a href="signin.php">signin</a></li>
      
    </ul>

  </nav>
  <img  src="img\pexels-sebastians-731082.jpg" class="bg">
            
  <?php
    if($showAlert){
    echo ' <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> Your account is now created and you can login
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
    </div> ';
    }
    if($showError){
    echo ' <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error!</strong> '. $showError.'
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
    </div> ';
    }
    ?>
    <!---<img  src="img\pexels-sebastians-731082.jpg" class="bg">--->
            
    <div class="container">
        <h2><center>Register</center></h2>
        <form  method="POST" onsubmit="return validateForm()">
            <label for="username">Username: </label>
            <input type="text" id="username" name="username"  placholder=" enter a full name "required>
            <br>

           <label for="birthdate">Birthdate:</label>
            <input type="date" id="birthdate" name="birthdate" required><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br>

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required><br>


            <label for="pincode">Pincode:</label>
            <input type="text" id="pincode" name="pincode" required><br>

            <label for="email">Email:</label>
            <input type="text" id="email" name="email" required><br>

            <label for="user-type" class="hp">User Type:</label>
            <select id="user-type" name="user-type" required>
            <option value="">Select User Type</option>
            <option value="Tenant">Tenant</option>
            <option value="Landlord">Landlord</option>
            <option value="Admin">Admin</option>
            </select><br>


            <label for="mobile-no">Mobile-no:</label>
            <input type="text" id="mobile-no" name="mobile-no"  required><br>

            <label for="gender">Gender:</label>
            <input type="radio" id="gender" name="gender"  value="M" required >Male
            <input type="radio" id="gender" name="gender"  value="F" required>Female<br>
            
            <input type="submit" value="Register">
            <script>
               function validateForm() {
               let email = document.getElementById("email").value;
               let mobile = document.getElementById("mobile-no").value;
               let mobilePattern = /^[6-9][0-9]{9}$/; // Indian mobile number pattern
               let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; // Standard email pattern

              if (!emailPattern.test(email)) {
               alert("Invalid email format! Please enter a valid email address.");
              return false;
              }
              

               if (!mobilePattern.test(mobile)) {
                alert("Invalid mobile number! It should be 10 digits and start with 6-9.");
                  return false;
               }
                return true;
              }
            </script>
        </form>
    </div>
</body>
</html>
 