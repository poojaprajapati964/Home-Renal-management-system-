<?php
include 'connection.php';
$showAlert = false;
$showError=false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if the email exists
    $stmt = $conn->prepare("SELECT * FROM Register WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        if ($new_password === $confirm_password) {
            // Hash the new password before updating
            ;

            $stmt = $conn->prepare("UPDATE Register SET  Password = ?  WHERE Email = ?");
            $stmt->bind_param("ss", $new_password, $email);

            if ($stmt->execute()) {
                $showAlert = true;
                echo "Password successfully updated! <a href='signin.php'>Login here</a>";
            } else {
                echo "Error updating password.";
            }
        } else {
            echo "Passwords do not match.";
        }
    } else {
        $showError = "Email not found in our records.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;
    display: flex;
    height: 100vh;
    justify-content: center;
    align-items: center;
}
.bg{
            height:100%;
            width:100%;
            z-index:-1;
            position:absolute;
            
            
            
        }
.container {
   
    text-align: center;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      max-width: 400px;
      margin-top: 30px;
      margin-left: 200px;
      padding: 20px;
      background-color:transparent;
      border-radius: 8px;
      color:white;
        
        
}
.container h2 {
      font-size: 2rem;
      color: #333;
      margin-bottom: 1rem;
      
    }

input, button {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}
button {
    background-color: #333;
    color: white;
    border: none;
    cursor: pointer;
}
button:hover {
    background-color: #555;
}
</style>
</head>
<body>
<img src="img\pexels-sebastians-731082.jpg" class="bg">
<?php
     if($showAlert){
        echo ' <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong>" Password successfully updated!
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
    <div class="container">
        <h2>Forgot Password</h2>
        
        <form  method="POST">
            <input type="email" name="email" placeholder="Enter your email" required>
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit">Reset Password</button>
        </form>
        <p><a href="signin.php">Back to Login</a></p>
    </div>
</body>
</html>
