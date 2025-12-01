<?php
	$servername = 'localhost';
	$username = 'root';
	$pass = '';
	$db = "medico";
	$conn = mysqli_connect($servername, $username, $pass, $db);
	if (!$conn) {
	    echo "Connection failed!<br/>";
	}
?>