<?php
	session_start();
	require_once "db.php";
    $sid = $_POST['sid'];
    $med = $_POST['med'];
    $salt = $_POST['salt'];
    $stock = $_POST['stock'];
    $rate = $_POST['rate'];
    $p_id = $_SESSION['p_id'];
    //echo $sid;

    $sql = "SELECT pharm_id FROM pharm WHERE p_id = '$p_id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
    $pharm_id = $row['pharm_id'];

    $sql1 = "SELECT med_id FROM medicines WHERE name = '$med'";
    $result1 = mysqli_query($conn, $sql1);
    $row1 = mysqli_fetch_array($result1);
    $med_id = $row1['med_id'];

    $sql2 = "UPDATE stock SET stock = '$stock', rate = '$rate' WHERE stock_id = '$sid' AND pharm_id = '$pharm_id' AND med_id = '$med_id'";
    $result2 = mysqli_query($conn, $sql2);

    if($result2){
        header("Location: pharm.php?success=successful");
        return;
    }
    else{
        header("Location: pharm.php?error=unsuccessful");
        return;
    }
?>