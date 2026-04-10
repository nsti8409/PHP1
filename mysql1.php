<?php
$conn=new mysqli("localhost","root","","php");
$result=$conn->query('select *from student');




 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
<tr>
    <th>ID</th>
    <th>name</th>
    <th>address</th>
    <th>password</th>
</tr>
<?php
if($result->num_rows >0){
    while($data=$result->fetch_assoc()){
        ?>
<tr>
    <td><?php echo $data['id']; ?></td><br>
    <td><?php echo $data['name']; ?></td><br>
    <td><?php echo $data['address']; ?></td><br>
    <td><?php echo $data['password']; ?></td><br>
    
    
</tr>





<?php
}


}else {
    echo "data not found";
}
?>
</table>

</body>
</html>