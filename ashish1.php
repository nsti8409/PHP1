<?php
$connection =new mysqli("localhost","root");
//$connection->query("create database new_db");
$connection->query("use ashish11");
//$connection->query("create table new_table(id int,name varchar(20),address varchar(50)");
$connection->query("insert into new_table values(1,'ashish','howrah')");
$connection->query("insert into new_table values(2,'jitu','gomia')");
$connection->query("insert into new_table values(3,'sumit','saram')");
$connection->query("insert into new_table values(4,'dj','dasnagar')");
$connection->query("insert into new_table values(5,'raja','koderma')");

?>
