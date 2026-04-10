<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $ashish = array(
        array("jitu",25,"howrah","0023123456"),
        array("dhananjay",26,"jharkhand","8407123400"),
        array("sunny",28,"koderma","1123456120"),
        array("raj",23,"chhatishgarh","1230460789"),
        array("yogesh",22,"chhatishgarh","1230963078"));

        ?>
        <table border ="1">
        <tr>
        <th>NAME</th>
        <th>AGE</th>
        <th>ADDRESS</th>
        <th>MOBILE</th>
        </tr>

        <?php
        for($i=0;$i<5; $i++)
            {
                echo"<tr>";
                echo "<td>".$ashish[$i][0]."</td>";
                echo "<td>".$ashish[$i][1]."</td>";
                echo "<td>".$ashish[$i][2]."</td>";
                echo "<td>".$ashish[$i][3]."</td>";

            }
            ?>
            </table>

</body>
</html>