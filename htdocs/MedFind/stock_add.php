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
    <title>MedFind: Pharmacy</title>
</head>
<body>
    <!-- Header of the Page!! -->
    <?php require_once "nav1.html"; ?>

    <section style="width: 50%; margin-left: 25%; margin-top: 3%;">
        <div class="main">
            <div class="signin">
                <h1 class="sn-h">ADD MEDICINE STOCK</h1>
                <?php
                    $pid = $_SESSION['p_id'];
                    $sql1 = "SELECT pharm_id FROM pharm WHERE p_id = '$pid'";
                    $res1 = mysqli_query($conn, $sql1);
                    $r1 = mysqli_fetch_array($res1);
                    $p_id = $r1['pharm_id'];
                    if (isset($_SESSION['sgnerr'])) { ?>
                <p class="errpass" style="margin-bottom: 35px;">*<?= $_SESSION['sgnerr'] ?></p>
                <?php
                        unset($_SESSION['sgnerr']);
                    }
                ?>
                <form method="post" action="stock_add1.php" class="signup-form">
                    <input type="text" name="p_id" id="p_id" value="<?php echo $p_id; ?>" style="display: none;">
                    <div class="sn-row flexbox flexrow">
                        <div>
                            <label for="m_id">Medicine Name</label>
                            <select name="m_id" id="m_id" style="width: 100%; height: 30px;" required>
                                <option value="0" selected>Select Medicine</option>
                                <?php 
                                    $sql = "SELECT * FROM medicines";
                                    $content = mysqli_query($conn, $sql);
                                    while($row = mysqli_fetch_array($content)){
                                ?>
                                <option value="<?php echo $row["med_id"]; ?>">
                                    <?php echo $row["name"]; ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="sn-row flexbox flexrow">
                        <div>
                            <label for="stock">Stock</label>
                            <input type="number" placeholder="Enter medicine stock" name="stock" id="stock" required>
                        </div>
                    </div>
                    <div class="sn-row flexbox flexrow">
                        <div>
                            <label for="rate">Rate</label>
                            <input type="number" placeholder="Enter medicine rate" name="rate" id="rate" required>
                        </div>
                    </div>

                    <input type="submit" value="ADD SALT"><br/><br/>
                </form>
            </div>
        </div>
    </section>
</body>
</html>