<?php
    include 'utilities.php';
    check2();
    
    if(isset($_POST["delete"]))
    {
        $x = $_POST["x"];
        $con = dbconnect();
        
        $sql1 = "select * from group74 where Seepage = '$x'";
	    $res = $con->query($sql1);
	    if($res -> num_rows==0)
	    {       die("Seepage does NOT exist");}
        
        $sql2 = "Delete from group74 Where Seepage ='$x'";
        if ($con->query($sql2) === TRUE)
        {
            echo "Record deleted successfully";
        }
        else
        {
            echo "Error: <br>" . $con->error;
        }
        $con->close();
     }
?>
