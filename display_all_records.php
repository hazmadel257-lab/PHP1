<?php
    include 'utilities.php';
    check1();
    
    $con = dbconnect();     	
    $sql = "Select * from group74";     	
    $res = $con -> query($sql);
    if($res -> num_rows > 0)
    {
            echo "<table border='1'>";
            echo "<th>Opperss</th><th>Seepage</th><th>Cushion</th>";
            while($row = $res->fetch_assoc())
            {
                    $x = $row["Oppress"];
                    $y = $row["Seepage"];
                    $z = $row["Cushion"];
                    echo "<tr><td>$x</td><td>$y</td><td>$z</td></tr>";
            }
            echo "</table>";
    }
    else
    {
        echo "No data found";
    }
    $con -> close();     
?>
