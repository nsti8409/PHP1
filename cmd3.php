<?php
$conn=new mysqli("localhost","root","","hello5");
$conn->query('create table ashish (id int,name varchar(20),address varchar(100))');

$server="localhost";
$username="root";
$password="";
$databasename="hello5";

print_r($conn);
if ($conn){
    echo "submit";
    }
    ?>

   