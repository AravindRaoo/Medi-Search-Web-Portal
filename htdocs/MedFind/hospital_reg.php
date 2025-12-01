<?php 
    require_once "db.php";
    session_start();

    if (isset($_POST['name']) && isset($_POST['address']) && isset($_POST['site']) && isset($_POST['contact']) && isset($_POST['lat']) && isset($_POST['long'])) {
        $n = $_POST['name'];
        $ad = $_POST['address'];
        $s = $_POST['site'];
        $cn = $_POST['contact'];
        $lat = $_POST['lat'];
        $long = $_POST['long'];
        $s1 = 'https://'.$s;
        //echo $n.' '.$ad.' '.$s.' '.$cn.' '.$lat.' '.$long;
        $sql = "INSERT INTO hospitals(name, address, site, latitude, longitude, contact) VALUES ('$n', '$ad', '$s1', '$lat', '$long', '$cn')";
        $result = mysqli_query($conn, $sql);
        if($result){
            header("Location: admin.php?success=successful");
            return;
        }
        else{
            $_SESSION['sgnerr'] = "Unsuccessful";
            header("Location: hospital.php?error=unsuccessful");
            return;
        }
    }
?>