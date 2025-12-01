<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedFind: Pharmacy Registration</title>
    <link rel="stylesheet" href="static/css/style.css">
    <link rel="icon" type="image/x-icon" href="static/imgs/favicon.ico">
    <style>
    body {
        background: rgba(142, 116, 255,.1);
        justify-content: center;
        align-items: center;
        display: flex;
        min-height: 100vh;
    } 
    </style>
</head>
<body>
    <div class="main">
        <div class="signin">
            <h1 class="sn-h">PHARMACY REGISTRATION</h1>
            <?php
                if (isset($_SESSION['sgnerr'])) { ?>
            <p class="errpass" style="margin-bottom: 35px;">*<?= $_SESSION['sgnerr'] ?></p>
            <?php
                    unset($_SESSION['sgnerr']);
                } ?>
            <form method="post" action="pharm_reg.php" class="signup-form">
                <div class="sn-row flexbox flexrow">
                    <div>
                        <label for="name">Pharmacy Name</label>
                        <input type="text" placeholder="Enter pharmacy name" name="name" id="name" required>
                    </div>
                </div>

                <div class="sn-row flexbox flexrow">
                    <div>
                        <label for="address">Address</label>
                        <input type="text" placeholder="Enter pharmacy address" name="address" id="address" required>
                    </div>
                </div>

                <div class="sn-row flexbox flexrow">
                    <div>
                        <label for="contact">Contact No.</label>
                        <input type="number" placeholder="Enter pharmacy phone number" name="contact" id="contact" required>
                    </div>
                </div>
                    
                <h2>Location Details</h2><hr>
                <div class="sn-row flexbox flexrow">
                    <div>
                        <label for="lat">Latitude</label>
                        <input type="text" placeholder="Latitude" name="lat" id="lat" required>
                    </div>
                    <div>
                        <label for="long">Longitude</label>
                        <input type="text" placeholder="Longitude" name="long" id="long" required>
                    </div>
                </div>
                <h2>Login Details</h2><hr>
                <div class="sn-row flexbox flexrow">
                    <div>
                        <label for="uname">Username</label>
                        <input type="text" placeholder="Enter username" name="uname" id="uname" required>
                    </div>
                </div>

                <div class="sn-row flexbox flexrow">
                    <div>
                        <label for="pass">Password</label>
                        <input type="password" placeholder="Enter your password" name="pass" id="pass" required>
                    </div>
                    <div>
                        <label for="cpass">Confirm Password</label>
                        <input type="password" placeholder="Re-enter your password" name="cpass" id="cpass" required>
                    </div>
                </div>

                <input type="submit" value="Register"><br/><br/>
                <p>Go Back to Home page? <a href="index.php">Home</a></p>
            </form>
        </div>
    </div>
</body>
</html>