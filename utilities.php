<?php
    function dbconnect()
    {
              $con = new mysqli("localhost", "root","","mydb");
              if($con -> connect_error)
              {
                  	die("Connection failed ".$con -> connect_error);
              }
              return $con;
    }
     
    function check1()
	{
	     session_start();
             $name = $_SESSION['username'];
             if($name=="")
             {
                 header("Location:signin_gui.php");
                 exit;
             }
	}
	function check2()
	{
	     session_start();
             $name = $_SESSION['username'];
             $type = $_SESSION['usertype'];
             if(($name=="") || ($type!=2))
             {
                 header("Location:signin_gui.php");
                 exit;
             }
	}
?>