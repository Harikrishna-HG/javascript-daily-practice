<?php
session_start();
require_once "../includes/connection.php";

if(isset($_SESSION['id'])){
     header('Location:dashboard.php');
     exit();
 }

if(isset($_POST['email'])){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $stmt=$conn->prepare("Select * from student where Email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result=$stmt->get_result();
    $row=$result->num_rows==1 ? $result->fetch_assoc() : null;
    
    // password_hash() is the safe way to store passwords; md5 is only for old accounts
    if($row && (password_verify($password,$row['Password']) || hash_equals($row['Password'],md5($password)))){
      
        session_regenerate_id(true);
        $_SESSION['id']=$row['Id'];
        $_SESSION['email']=$row['Email'];
        $_SESSION['Name']=$row['First_Name'].' '.$row['Last_Name'];
        //die('I AM HERE');
        header("Location:dashboard.php?success=Log In");
        
        exit();
    }
    else{
        $error="Invalid username or Password";
    }
}

?>
<?php
   if(isset($_GET['success'])){
      echo '<div class="success">'.htmlspecialchars($_GET['success']) .'</div>';

   }

   if(isset($error)){
      echo '<div class="error">'.htmlspecialchars($error) .'</div>';

   }

   ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="../assets/css/style2.css">
</head>
<body>
    <div class="login_box">
        <form class="form" action="" method="post" name="login">
            <h2>Login</h2>
            <div class="input">
                <label for="email">Username:</label>
                <input type="text" id="email" name="email" required>
            </div>
            <div class="input">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
            <br>
            <br>
            <div class="input">
            dont't have account? <a href="registration.php"> Register Now </a>

            </div>

            
        </form>
    </div>
</body>
</html>