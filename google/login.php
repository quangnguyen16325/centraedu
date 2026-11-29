<?php
	session_start();
	if (isset($_SESSION['access_token']) && $_SESSION['access_token']['error'] == ''){
		
		header("Location: index.php");
		exit();
	}else{
		require_once "config.php";
		$loginUrl = $gClient->createAuthUrl();
		header("Location: ".$loginUrl);
		exit();
	}
?>