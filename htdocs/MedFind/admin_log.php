<?php 
    require_once "db.php";
    if (isset($_SESSION['status'])) {
        if ($_SESSION['status'] != 'Invalid') {
        	$_SESSION['status'] = 'ud';
        }
    }
    if (isset($_POST['uname']) && isset($_POST['pass'])) {
        $un = $_POST['uname'];
        $sql = "SELECT username FROM med_admin";
        $result = mysqli_query($conn, $sql);
        
        while($row = mysqli_fetch_array($result)) {
            $_SESSION['status'] = 'Invalid';
            if ($row['username'] == $un) {
                $_SESSION['status'] = 'ud';
                break;
            }
        }
        
        if ($_SESSION['status'] != 'Invalid') {
            $un = $_POST['uname'];
            echo $un;
            $sql1 = "SELECT password FROM med_admin WHERE username = '$un'";
            $result1 = mysqli_query($conn, $sql1);
            $row1 = mysqli_fetch_array($result1);
            
            if ($row1['password'] == $_POST['pass']) {
                //print_r($row['password']);
                $_SESSION['uname'] = $_POST['uname'];
                $_SESSION['status'] = 'Logged In';
                header('Location: admin.php?success=successful');
                return;
            } 
            
            else {
                $_SESSION['status'] = 'Invalid';
                header('Location: admin_login.php?error=unsuccessful');
                return;
            }
        }
        
        else{
            $_SESSION['status'] = 'Invalid';
            header('Location: admin_login.php?error=unsuccessful');
            return;
        }
    }
?>