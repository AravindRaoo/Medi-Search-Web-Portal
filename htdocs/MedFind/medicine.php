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
                <h1 class="sn-h">ADD MEDICINE</h1>
                <?php
                    if (isset($_SESSION['sgnerr'])) { ?>
                <p class="errpass" style="margin-bottom: 35px;">*<?= $_SESSION['sgnerr'] ?></p>
                <?php
                        unset($_SESSION['sgnerr']);
                    }
                ?>
                <form method="post" action="med_add.php" class="signup-form">
                    <div class="sn-row flexbox flexrow">
                        <div>
                            <label for="name">Medicine Name</label>
                            <input type="text" placeholder="Enter medicine name" name="name" id="name" required>
                        </div>
                    </div>
                    <div class="sn-row flexbox flexrow">
                        <div>
                            <label for="s_id">Salt Category</label><br/><br/>
                            <select name="s_id" id="s_id" style="width: 100%; height: 30px;" required>
                                <option value="0" selected>Select Salt</option>
                                <?php 
                                    $sql = "SELECT * FROM salt";
                                    $content = mysqli_query($conn, $sql);
                                    while($row = mysqli_fetch_array($content)){
                                ?>
                                <option value="<?php echo $row["salt_id"]; ?>">
                                    <?php echo $row["name"]; ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <input type="submit" value="ADD SALT"><br/><br/>
                </form>
            </div>
        </div>
    </section>
</body>
</html>