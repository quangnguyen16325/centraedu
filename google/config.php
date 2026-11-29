<?php
	session_start();
	
	require_once "googleAPI/vendor/autoload.php";
	
	$gClient = new Google_Client();
	$gClient->setClientId("466830169372-qhj20v18kohqe0t5gmucc2esvhtlggee.apps.googleusercontent.com");
	
	$gClient->setClientSecret("s0CuhXZva0eXN0vSKjw5t-7l");
	$gClient->setApplicationName("CP Login");
	$gClient->setRedirectUri("http://localhost/sict_daotao/g-callback.php");
	$gClient->setIncludeGrantedScopes(false);
	$gClient->addScope(['https://www.googleapis.com/auth/userinfo.email','https://www.googleapis.com/auth/userinfo.profile']);

?>