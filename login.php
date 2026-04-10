<?php
if($_SERVER['REQUEST_METHOD']=="POST"){
$name=$_POST['name'];
$email=$_POST['email'];
$username=$_POST['username'];
$password=$_POST['password'];

 
    $ashish= new mysqli("localhost","root","","nsti");
     // $ashish->query("create table as1(name varchar(20),email varchar(40),username varchar(20),password varchar(100))");
     $ashish->query("insert into as1 values('$name','$email','$username', '$password')");

     if($ashish){
        header('location:page.php');
     }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            background:lightblue;
            text-align: center;

        }
        </style>
</head>
<body>
    <h1>Registration Form </h1>
    
 <form method="post" border="1">
    
        <input name="name" placeholder="name"><br>
        <input name="email" placeholder="email"><br>
        <input name="username" placeholder="username"><br>
        <input name="password" placeholder="password"><br>
        <button>register</button>
</form>

</body>
</html>