<?php
	session_start();
	
	if (!isset($_SESSION['access_token'])){
		header("Location: login.php");
		exit();
	}
?>

Email = <?php echo $_SESSION['email'];?>
<br/>
