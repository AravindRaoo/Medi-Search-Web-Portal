<?php 
    require_once "db.php";
    session_start();
    if (isset($_SESSION['uname'])) {
        header('Location: index.php?error=unsuccessful');
        return;
    }
    if (isset($_POST['name']) && isset($_POST['address']) && isset($_POST['contact']) && isset($_POST['lat']) && isset($_POST['long']) && isset($_POST['uname']) && isset($_POST['pass']) && isset($_POST['cpass'])) {
        $n = $_POST['name'];
        $ad = $_POST['address'];
        $cn = $_POST['contact'];
        $lat = $_POST['lat'];
        $long = $_POST['long'];
        $un = $_POST['uname'];
        $psw = $_POST['pass'];
        $psw1 = $_POST['cpass'];
        //echo $n.' '.$ad.' '.$cn.' '.$lat.' '.$long.' '.$un.' '.$psw.' '.$psw1;

        if(strlen($psw) < 8) {
            $_SESSION['sgnerr'] = "Password must be atleast 8 characters";
            header("Location: pharm_signup.php?error=unsuccessful");
            return;
        }
        if ($psw != $psw1) {
            $_SESSION['sgnerr'] = "Passwords should not match";
            header("Location: pharm_signup.php?error=unsuccessful");
            return;
        }
        
        $sql = "SELECT p_id FROM pharm WHERE p_id = '$un'";
        $result = mysqli_query($conn, $sql);
        if ($row = mysqli_fetch_array($result)) {
            $_SESSION['sgnerr'] = "Username already exists. Choose a different one";
            header("Location: pharm_signup.php?error=unsuccessful");
            return;
        }
        $sql1 = "INSERT INTO pharm(name, address, contact, latitude, longitude, p_id, password, status) VALUES ('$n', '$ad', '$cn', '$lat', '$long', '$un', '$psw', 'Not Accept')";
        $result1 = mysqli_query($conn, $sql1);
        if($result1){
            $_SESSION['sgn'] = "Successfully registered to MedFind. Login to your account";
            header("Location: plog.php?success=successful");
            return;
        }
        else{
            $_SESSION['sgnerr'] = "Something went to wrong";
            header("Location: pharm.php?error=unsuccessful");
            return;
        }
    }
    else{
        $_SESSION['sgnerr'] = "Something went to wrong";
        header("Location: pharm.php?error=unsuccessful");
        return;
    }
?>