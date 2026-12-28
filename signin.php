
<?php
include 'db.php';

$showalert = false;
$showerror = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['uname'];
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];
    $existsql = "SELECT * FROM `user` WHERE  `nmae`='$name'";
     $result = mysqli_query($conn, $existsql);
     $n=mysqli_num_rows($result);
     if($n>0){
        $exist=true;
     }
     else{
        $exist= false;          
     }
    if ($pass === $cpass && $exist==false ) {

        $hash=password_hash($pass,PASSWORD_DEFAULT);

        // Prepared statement
        $sql = "INSERT INTO `user` (`nmae`, `pass`, `date`) VALUES ('$name', '$hash', current_timestamp())";

        $r = mysqli_query($conn, $sql);

if($pass==$cpass){
        if ($r) {
            $showalert = true;
        }

    } else {
        $showerror = true;
    }
}

else{
    echo "the username already exists";
}
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in</title>
</head>

<body>

    <form action="signin.php" method="post">

        <label for="user-field">Username</label>
        <input type="text" id="user-field" name="uname" required>

        <label for="pass-field">Password</label>
        <input type="password" id="pass-field" name="pass" required>

        <label for="cpass-field">Confirm Password</label>
        <input type="password" id="cpass-field" name="cpass" required>

        <button type="submit">Send</button>

    </form>

    <?php
    if ($showalert) {
        echo '<div class="alert alert-success">
        <strong>Success!</strong> Your account is now created.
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