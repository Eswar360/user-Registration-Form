<?php
$dsn="mysql:host=localhost;dbname=testdb;charset=utf8mb4";
$user="root";
$pass="";
$conn=new PDO($dsn,$user,$pass);
$conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$a=$_POST["username"];
$b=$_POST["email"];
$c=$_POST["password"];
$stmt=$conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
$r=$stmt->execute([$a,$b,$c]);
if($r){ echo "Registration successful"; } else { echo "Error"; }
?>
