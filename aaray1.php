<?php
echo "<h2>array and its types</h2>";

echo "<h3>indexed array</h3>";
//indexed aaray
$animal = array("tiger","lion","elephant");
//or
$animal1 =["lion","dog","cat"];
echo $animal[0]."<br>";
echo $animal1[1]."<br>";

echo"<h3>associative array</h3>";
//associative array
// => fatcomma
$student = array("name" =>"ashish","age"=>21);
//or
$student1 =["name"=> "vishal","age"=>25];
echo $student["name"]."<br>";
echo$student1["age"]."<br>";

?>
