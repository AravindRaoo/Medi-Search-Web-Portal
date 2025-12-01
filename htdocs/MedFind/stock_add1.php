<?php
    session_start();
    require_once "db.php";
    if (isset($_POST['p_id']) && (isset($_POST['m_id'])) && (isset($_POST['stock'])) && (isset($_POST['rate']))) {
        $pid = $_POST['p_id'];
        $mid = $_POST['m_id'];
        $s = $_POST['stock'];
        $r = $_POST['rate'];
        $sql = "INSERT INTO stock(stock, rate, med_id, pharm_id) VALUES ('$s', '$r', '$mid', '$pid')";
        $result = mysqli_query($conn, $sql);
        if($result){
            header("Location: pharm.php?success=successful");
            return;
        }
        else{
            $_SESSION['sgnerr'] = "Unsuccessful";
            header("Location: stock_add.php?error=unsuccessful");
            return;
        }
    }
?>