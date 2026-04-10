<?php
if($_SERVER['REQUEST_METHOD']=="POST"){


$name=$_POST['name'];
$fathername=$_POST['fathername'];
$mothername=$_POST['mothername'];
$email=$_POST['email'];
$password=$_POST['password'];





 //$enpassword=hash('SHA256',$password);
          // echo $enpassword;



     $conn=new mysqli("localhost","root","","php");
    
     //$conn->query("insert into my_ak values($idint,'$name','$fathername','$mothername','$email',$password)");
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

        <input idint="idint" placeholder="id"><br>
        <input name="name" placeholder="name"><br>
        <input name="fathername" placeholder="fathername"><br>
        <input name="mothername" placeholder="mothername"><br>
        <input name="email" placeholder="email"><br>
        <input name="password" placeholder="password"><br>
        <button>login</button>
</form>

</body>
</html>