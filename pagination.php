<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class "a">
    <center>
        <h1>Pagination</h1>

    <?php
    $ashish2= array(
        array("jitu",25,"howrah","0023123456"),
        array("dhananjay",26,"jharkhand","8407123400"),
        array("sunny",28,"koderma","1123456120"),
        array("raj",23,"chhatishgarh","1230460789"),
        array("sumit",20,"dasnagar","1234567890"),
        array("raju",29,"bokaro","1230460789"),
        array("shubham",20,"dhanbad","1234567890"),
        array("raj",23,"chhatishgarh","1230460789"),
        array("sumith",20,"gomia","1234567790"),
        array("rajtk",23,"chhatishgarh","1230260789"),
        array("sumitpk",20,"dasnagar","1234567893"),
        array("rajg",23,"chhatishgarh","1230460789"),
        array("sumity",20,"dasnagar","1234567850"),
        array("vivekp",23,"howrahh","1230410719"),
        array("sumitk",20,"dasnagar","1234567890"),
        array("yogesh",22,"chhatishgarh","1230963078"));


        $records =isset($_GET['records'])?$_GET['records']:1;
        $ppages=7;
        $tp=ceil(count($ashish2)/$ppages);
        $s=($records-1) * $ppages;
        $std=array_slice($ashish2,$s,$ppages);

        ?>
        <table border ="15">
        <tr>
        <th>NAME</th>
        <th>AGE</th>
        <th>ADDRESS</th>
        <th>MOBILE</th>
        </tr>


        <?php foreach ($std as $s): ?>
            <tr align="middle">
                 <td><?php echo $s[0] ?></td>
                 <td><?php echo $s[1] ?></td>
                 <td><?php echo $s[2] ?></td>
                 <td><?php echo $s[3] ?></td>
        </tr>

        <?php endforeach; ?>
        </table>
        </center>
        <div>
            <center>
        <?php for($i=1; $i<=$tp; $i++): ?>
         <?php if ($i==$records):?>
        <strong>
         <?php
         echo $i;
         ?>
         </strong>
         <?php else: ?>
         <a href="?records=<?php echo $i ?>">
            <?php echo $i;?></a>
            <?php endif; ?>
            <?php endfor; ?>
         </center>
            </div>


</body>
</html>