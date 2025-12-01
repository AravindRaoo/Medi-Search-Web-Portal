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
                <h1 class="sn-h">ADD PHARMACY DRUGS (SALTS)</h1>
                <?php
                    if (isset($_SESSION['sgnerr'])) { ?>
                <p class="errpass" style="margin-bottom: 35px;">*<?= $_SESSION['sgnerr'] ?></p>
                <?php
                        unset($_SESSION['sgnerr']);
                    }
                ?>
                <form method="post" action="salt_add.php" class="signup-form">
                    <div class="sn-row flexbox flexrow">
                        <div>
                            <label for="name">Salt Name</label>
                            <input type="text" placeholder="Enter salt name" name="name" id="name" required>
                        </div>
                    </div>

                    <input type="submit" value="ADD SALT"><br/><br/>
                </form>
            </div>
        </div>
    </section>
</body>
</html>