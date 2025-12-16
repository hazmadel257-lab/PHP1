<?php
    include 'utilities.php';
    check1();


    echo "Select an operation <br><br>";
    $type = $_SESSION['usertype'];
    if($type==2)
    {
         echo "<a href = 'insert_gui.php' target='_blank'> Insert New Record</a> <br>";
         echo "<a href = 'update_gui.php' target='_blank'>Update Existing Record</a> <br>";
         echo "<a href = 'delete_gui.php' target='_blank'>Delete Existing Record</a> <br>";
    }
    echo "<a href = 'display_all_records.php' target='_blank'> Display All Records</a> <br>";
    echo "<a href='signout.php'>Sign out</a><br>";
?>
