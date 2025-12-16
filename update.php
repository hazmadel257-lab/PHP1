<?php
    include 'utilities.php';
    check2();
    if(isset($_POST["update"]))
    {
        $x = $_POST["x"];//the value of the primary-key field
	    $y = $_POST["y"];
	    $z = $_POST["z"];
	    
	    $con = dbconnect();
	    
        $sql1 = "select * from group74 where Seepage = '$x'";
	    $res = $con->query($sql1);
	    if($res -> num_rows==0)
	    {       die("Seepage does NOT exist");}
	    
       	$sql2 = "Update group74 Set Oppress ='$y',Cushion = '$z'  Where Seepage ='$x'";

        if ($con->query($sql2) == TRUE)
    	{  echo "Record updated successfully"; }
    	else
	    {   echo "Error Updating file"; }
	    $con->close();
     }    
?>
