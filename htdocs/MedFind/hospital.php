<?php
    session_start();
    require_once "db.php";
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
    <title>MedFind: One step solution for your medical needs</title>
</head>
<body>
    <!-- Header of the Page!! -->
    <?php require_once "nav2.html"; ?>

    <section style="width: 50%; margin-left: 25%; margin-top: 3%;">
        <div class="main">
            <div class="signin">
                <h1 class="sn-h">HOSPITAL REGISTRATION</h1>
                <?php
                    if (isset($_SESSION['sgnerr'])) { ?>
                <p class="errpass" style="margin-bottom: 35px;">*<?= $_SESSION['sgnerr'] ?></p>
                <?php
                        unset($_SESSION['sgnerr']);
                    }
                ?>
                <form method="post" action="hospital_reg.php" class="signup-form">
                    <div class="sn-row flexbox flexrow">
                        <div>
                            <label for="name">Hospital Name</label>
                            <input type="text" placeholder="Enter hospital name" name="name" id="name" required>
                        </div>
                    </div>

                    <div class="sn-row flexbox flexrow">
                        <div>
                            <label for="address">Address</label>
                            <input type="text" placeholder="Enter hospital address" name="address" id="address" required>
                        </div>
                    </div>

                    <div class="sn-row flexbox flexrow">
                        <div>
                            <label for="site">Web Site</label>
                            <input type="text" placeholder="Enter hospital web address" name="site" id="site" required>
                        </div>
                    </div>

                    <div class="sn-row flexbox flexrow">
                        <div>
                            <label for="contact">Contact No.</label>
                            <input type="number" placeholder="Enter hospital phone number" name="contact" id="contact" required>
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

                    <input type="submit" value="Register"><br/><br/>
                </form>
            </div>
        </div>
    </section>
</body>
</html>