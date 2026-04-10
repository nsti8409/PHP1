<?php
$conn=new mysqli("localhost","root","","h5");

$conn->query('create table table_name(id int,name varchar(20),address varchar(100))');

$server="localhost";
$username="root";
$password="";
$databasename="h5";
$conn=new mysqli($server,$username,$password,$databasename);
if ($conn){
    echo "login successfully";
}



?>
