<?php
    include 'utilities.php';
    check2();
    if(isset($_POST['insert']))
    {
            $x = $_POST["x"];
	    $y = $_POST["y"];
                $z = $_POST["z"];

	        $con = dbconnect();
	        
	        $sql = "INSERT INTO group74 VALUES('$x', '$y', '$z')";
    	    if ($con->query($sql) == TRUE)
    	   	{  echo "New record added successfully"; }
    	    else
		    {	echo "Error: <br>" . $con->error; }

	        $con->close();
    }
?>
