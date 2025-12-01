<?php 
    require_once "db.php";
    session_start();
    if ((isset($_COOKIE['lat']) && isset($_COOKIE['long']))) {
        $_SESSION['lat'] = $_COOKIE['lat'];
        $_SESSION['long'] = $_COOKIE['long'];
        unset($_COOKIE['lat']);
        unset($_COOKIE['long']);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="static/css/style.css">
    <link rel="stylesheet" href="static/css/nav.css">
    <link rel="icon" type="image/x-icon" href="static/imgs/favicon.ico">
    <title>MedFind: Locate Nearby Hospitals</title>
</head>
<body onload="getLocation()">
    <!-- Header of the Page!! -->
    <?php require_once "nav.html"; ?>

    <section>
        <?php
            if (isset($_SESSION['lat']) && isset($_SESSION['long'])) {
                $sql = "SELECT * FROM hospitals";
                $long1 = deg2rad($_SESSION['long']);
                $lat1 = deg2rad($_SESSION['lat']);
                $result = mysqli_query($conn, $sql);
                
                while ($row = mysqli_fetch_array($result)){
                    $long2 = deg2rad($row['longitude']);
                    $lat2 = deg2rad($row['latitude']);
                    
                    //Haversine Formula
                    $dlong = $long2 - $long1;
                    $dlati = $lat2 - $lat1;
                    $val = pow(sin($dlati/2),2)+cos($lat1)*cos($lat2)*pow(sin($dlong/2),2);
                    $res = 2 * asin(sqrt($val));
                    $radius = 3958.756;
                    $distance = $res * $radius;
        ?>
        <div class="hpt-card flexbox">
            <div>
                <h2><a href="<?= $row['site'] ?>" class="hptl"><?= $row['name'] ?></a></h2>
                <p><?= $row['address'] ?></p>
                <p><a href="tel:<?= $row['contact'] ?>"> Contact </a></p>
            </div>
        </div>
        <?php
            }}
            
            else {
        ?>
        <div class="head ref flexbox">
            <h1>OOPS! MedFind is unable to detect your location</h1>
            <h2>Allow location access from your browser settings and Refresh the page</h2>
            <button class="ref" onclick="location.reload()">Refresh</button>
        </div>
        <?php
            }
        ?>
    </section>
    <script src="location.js"></script>
</body>
</html>