<?php
    require_once "db.php";
    if (isset($_POST['address']) && isset($_POST['uid'])) {
        $uid = $_POST['uid'];
        $ad = $_POST['address'];
        $sql = "SELECT * FROM cart WHERE user_id = '$uid'";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_array($result)){
            $sid = $row['stock_id'];
            $stock = $row['stock'];
            $cid = $row['cart_id'];

            $sql1 = "INSERT INTO orders(user_id, stock_id, stock, status, address) VALUES ('$uid', '$sid', '$stock', 0, '$ad')";
            $result1 = mysqli_query($conn, $sql1);
            if($result1){
                $sql2 = "DELETE FROM cart WHERE cart_id = '$cid'";
                $result2 = mysqli_query($conn, $sql2);
                
                if($result2){
                    $sql3 = "UPDATE stock SET stock = stock - '$stock' WHERE stock_id = '$sid'";
                    $result3 = mysqli_query($conn, $sql3);
                    if($result3){
                        header("Location: index.php?success=Order Places successfully!!..");
                        return;
                    }
                    else{
                        header("Location: profile.php?error=Order Placement is not done!!");
                        return;
                    }
                }
                else{
                    header("Location: profile.php?error=Order Placement is not done!!");
                    return;
                }
            }
            else{
                header("Location: profile.php?error=Order Placement is not done!!");
                return;
            }
        }
    }
    else{
        header("Location: profile.php?error=Order Placement is not done!!");
        return;
    }
?>