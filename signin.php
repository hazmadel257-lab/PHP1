<?php
        if(isset($_POST['signin']))
        {
            $t = $_POST['t'];
            $u = $_POST['u'];
            $p = $_POST['p'];
            include 'utilities.php';
     		$con = dbconnect();
     		$sql = "Select * From users Where Usertype='$t' And Username='$u' And Password='$p'";
     		$res = $con -> query($sql);
		    if($res -> num_rows>0)
		    {
                    session_start();
                    $_SESSION['username']=$u;
                    $_SESSION['usertype']=$t;
                    header("Location:main.php");                     
            }
        	else
		    {
		         echo "Invalid Usertype/Username/Password";
            }
        }
?>
