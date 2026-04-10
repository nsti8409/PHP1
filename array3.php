<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
 $ak= array(
  array("ashish",20,"bokaro","8409712300"),
  array("sumit",26,"dasnagar","7845126390"),
  array("shubham",30,"howrah","1230456700"),
  array("raja",28,"gomia","7894561230"),
  array("kundan",20,"saram","4561201230"),
  array("kumar",26,"crp","4567891200"));

 ?>
 <table>
         <table border ="1">
        <tr>
        <th>name</th>
        <th>age</th>
        <th>address</th>
        <th>mobile</th>
    </tr>
<?php
        for($i=0;$i<5; $i++)
            {
                echo"<tr>";
                echo "<td>".$ak[$i][0]."</td>";
                echo "<td>".$ak[$i][1]."</td>";
                echo "<td>".$ak[$i][2]."</td>";
                echo "<td>".$ak[$i][3]."</td>";
                

            }
            ?>
</body>
</html>