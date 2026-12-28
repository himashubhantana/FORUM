<?php
$servername="localhost";
$username="root";
$pass="";
$dbase ="form";
$conn=mysqli_connect($servername,$username,$pass,$dbase);
if(!$conn){
  die ("failed to connect".mysqli_connect_error());
}
else{

}?>