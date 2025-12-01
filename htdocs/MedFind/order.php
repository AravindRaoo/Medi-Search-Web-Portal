<?php 
    session_start();
    require_once "db.php";

    if(isset($_POST['med']) && isset($_POST['stock']) && isset($_POST['stock_id']) && isset($_SESSION['uname'])){
        $un = $_SESSION['uname'];
        $med = $_POST['med'];
        $sid = $_POST['stock_id'];
        $stock = $_POST['stock'];

        $sql = "SELECT user_id FROM users WHERE username = '$un'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result);
        $uid = $row['user_id'];

        $sql1 = "SELECT med_id FROM medicines WHERE name = '$med'";
        $result1 = mysqli_query($conn, $sql1);
        $row1 = mysqli_fetch_array($result1);
        $mid = $row1['med_id'];

        $sql2 = "SELECT cart_id FROM cart WHERE user_id = '$uid' AND stock_id = '$sid'";
        $result2 = mysqli_query($conn, $sql2);
        $row2 = mysqli_fetch_array($result2);
        $cid = $row2['cart_id'];

        if ($cid > 0) {
            $sql3 = "UPDATE cart SET  stock = '$stock' WHERE cart_id = '$cid'";
            $result3 = mysqli_query($conn, $sql3);
            if($result3){
                header("Location: profile.php?success=successful!!");
                return;
            }
        }
        
        else {
            $sql4 = "INSERT INTO cart(user_id, stock_id,stock, status) VALUES ('$uid', '$sid', '$stock', 0)";
            $result4 = mysqli_query($conn, $sql4);
            if($result4){
                header("Location: profile.php?success=successful!!");
                return;
            }
        }
    }
    else {
        header("Location: meds.php?error=unsuccessful...");
        return;
    }

?>