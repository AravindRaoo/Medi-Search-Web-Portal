<?php
    session_start();
    require_once "db.php";
    if (!isset($_SESSION['status']) || !isset($_SESSION['p_id'])) {
        header('Location: plog.php?error=unsuccessful');
        return;
    }
    if(isset($_SESSION['p_id'])){
        $pid = $_SESSION['p_id'];
        $sql = "SELECT pharm.name AS name, medicines.name AS med, salt.name AS salt, stock_id, stock, rate FROM stock JOIN medicines JOIN salt JOIN pharm ON pharm.pharm_id = stock.pharm_id AND salt.salt_id = medicines.salt_id AND stock.med_id = medicines.med_id WHERE pharm.p_id = '$pid'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result);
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
    <title>MedFind: Pharmacy</title>
</head>
<body>
    <!-- Header of the Page!! -->
    <?php require_once "nav1.html"; 
        if($row){
    ?>

    <section class="profile-container p-med-info">
        <div class="member-top flexbox flexrow">
            <div class="member">
                <h1><?= $row['name']; ?></h1>
                <p>(MedFind Partner)</p>
            </div>
        </div>
        <hr>
        <div class="p-info">
            <h2>Medicines Stock</h2>
            <p>Edit medicines stock and rate</p>
            <br>
            <?php $res = mysqli_query($conn, $sql);
            while($r = mysqli_fetch_array($res)) { ?>
            <form class="p-info-form" method="post" action="update_stock.php">
                <div class="info-row p-info-row flexbox flexrow">
                    <input type="hidden" name="sid" value="<?= $r['stock_id']?>" required>
                    <div>
                        <label for="name"><h3>Medicine</h3></label>
                        <input type="text" name="med" value="<?= $r['med']?>" readonly>
                    </div>
                    <div>
                        <label for="name"><h3>Salt</h3></label>
                        <input type="text" name="salt" value="<?= $r['salt']?>" readonly>
                    </div>
                    <div>
                        <label for="name"><h3>Stock</h3></label>
                        <input type="number" name="stock" value="<?= $r['stock']?>" required>
                    </div>
                    <div>
                        <label for="name"><h3>Rate (in ₹)</h3></label>
                        <input type="number" step="0.1" name="rate" value="<?= $r['rate']?>" required>
                    </div>
                </div>
                <br>
                <div class="info-row flexbox flexrow">
                    <input type="submit" value="Update Stock">
                </div>
            </form>
            <hr class="ph-hr">
            <?php } ?>
        </div>
    </section>
    
    <?php }
        else{
    ?>

    <section class="profile-container p-med-info">
        <div class="p-info">
            <h2>Medicines Stock Not Available</h2>
        </div>
    </section>
    <?php } ?>
</body>
</html>