
<?php
include 'db.php';

$showlogin = false;
$showerror = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['uname'];
    $pass = $_POST['pass'];
       // Prepared statement
        $sql = "SELECT * FROM `user` WHERE  `nmae`='$name'";

        $r = mysqli_query($conn, $sql);
       $num=mysqli_num_rows($r);
if($num==1){
      while($row=mysqli_fetch_assoc($r)){
        if (password_verify($pass,$row['pass'])){
            echo"passowd samma chai thik xa";
             $showlogin=true;

            session_start();
             $_SESSION['loggedin']=true;
             $_SESSION['nmae']=$name;
             header("location: welcome.php");
             exit();
        }
      }
    
      
}
else{
    $showerror=true;
}}
else{
    $showerror=true;
    echo "error";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>log in</title>
</head>

<body>

    <form action="login.php" method="post">

        <label for="user-field">Username</label>
        <input type="text" id="user-field" name="uname" required>

        <label for="pass-field">Password</label>
        <input type="password" id="pass-field" name="pass" required>
        <button type="submit">login</button>

    </form>

    <?php
    if ($showlogin) {
        echo '<div class="alert alert-success">
        <strong>Success!</strong> Your are logined.
        </div>';
    }

    if ($showerror) {
        echo '<div class="alert alert-danger">
        <strong>Error!</strong> Passwords do not match or account creation failed.
        </div>';
    }
    ?>

</body>
</html>