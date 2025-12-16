<?php
    include 'utilities.php';
    check2();
?>
<html>
	<body>
		<h2> Insert New Record </h2>
		<form action = "insert.php" method="post">
			Opperss: <input name="x" required/><br><br>
			Seepage: <input name="y" /><br><br>
			Cushion: <input name="z" /><br><br>
			<input type="submit" name = "insert"/>
		</form>
	</body>
</html>
