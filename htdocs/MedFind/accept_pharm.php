<?php
	require_once "db.php";
	$d1 = $_POST['pharm_id'];

	$sql = "UPDATE pharm SET status = 'Accept' WHERE pharm_id = '$d1'";
	if(mysqli_query($conn, $sql)){
		header('Location: admin.php?success=successful');
		return;
	}
	else{
		header('Location: admin.php?error=unsuccessful');
		return;
	}
?>