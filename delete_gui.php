<?php
    include 'utilities.php';
    check2();
?>
<html>
	<body>
		<h2> Delete an existing record </h2>
		<form action = "delete.php" method="post">
			Enter Seepage: <input name="x" required/> <br><br>
			<input type="submit" value = 'delete' name = "delete"/>
		</form>
	</body>
</html>
