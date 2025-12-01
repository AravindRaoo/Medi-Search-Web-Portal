<?php
    session_start();
    require_once "db.php";
    if (!isset($_SESSION['status']) || !isset($_SESSION['uname'])) {
        header('Location: login.php');
        return;
    }
    else {
        $un = $_SESSION['uname'];
        $sql = "SELECT user_id, fname, lname, email, dob FROM users WHERE username = '$un'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result);
        $uid = $row['user_id'];
    }

    if (isset($_POST['fname']) && isset($_POST['lname']) && isset($_POST['email']) && isset($_POST['dob'])) {
        if ($_POST['fname'] != $row['fname'] || $_POST['lname'] != $row['lname'] || $_POST['email'] != $row['email'] || $_POST['dob'] != $row['dob']) {
            $fn = $_POST['fname'];
            $ln = $_POST['lname'];
            $em = $_POST['email'];
            $db = $_POST['dob'];
            $sql = "UPDATE users SET fname='$fn', lname='$ln', email='$em', dob='$db' WHERE username='$un'";
            $result = mysqli_query($conn, $sql);
            if($result){
                header("Location: profile.php");
                return;
            }
            else{
                header("Location: profile.php");
                return;
            }
        } 
        header("Location: profile.php");
        return;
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
    <title>MedFind: User Profile</title>
</head>
<body>
    <!-- Header of the Page!! -->
    <?php require_once "nav.html"; ?>

    <section class="profile-container">
        <div class="member-top flexbox flexrow">
            <div class="member">
                <h1><?= $row['fname'], " ", $row['lname']; ?></h1>
                <p>(MedFind User)</p>
            </div>
        </div>
        <hr>
        <div class="p-info">
            <h2>Personal Information</h2>
            <p>Edit Personal Informations</p><hr>
            <br>
            <form class="p-info-form" method="post" action="profile.php">
                <div class="info-row flexbox flexrow">
                    <div>
                        <label for="name"><h3>First Name</h3></label>
                        <input type="text" name="fname" value="<?= $row['fname']; ?>" required>
                    </div>
                    <div>
                        <label for="name"><h3>Last Name</h3></label>
                        <input type="text" name="lname" value="<?= $row['lname']; ?>" required>
                    </div>
                </div>
                <br>
                <div class="info-row flexbox flexrow">
                    <div>
                        <label for="name"><h3>Email Address</h3></label>
                        <input type="email" name="email" value="<?= $row['email']; ?>" required>
                    </div>
                    <div>
                        <label for="dob"><h3>Date of Birth</h3></label>
                        <input type="date" name="dob" value="<?= date('Y-m-d', strtotime($row['dob'])); ?>" required>
                    </div>
                </div>
                <div class="info-row flexbox flexrow">
                    <input type="submit" value="Make Changes">
                </div>
            </form>
        </div>
        <hr>
        <div class="records">
            <div>
                <h2>Cart</h2>
                <?php 
                    $sql1 = "SELECT cart.status as stat, cart.stock_id as stock_id, medicines.name as med, cart.stock AS cstock,stock.stock AS stock, stock.rate AS rate FROM cart JOIN stock JOIN medicines ON medicines.med_id = stock.med_id AND cart.stock_id = stock.stock_id WHERE cart.user_id = '$uid'";
                    $result1 = mysqli_query($conn, $sql1);

                    $count = 0;
                    while ($row1 = mysqli_fetch_array($result1)){
                        if ($row1['cstock'] > 0 && $row1['stat'] == 0) {
                            $count++;
                ?>
                <div class="med-cards flexbox">
                    <div class="med-card">
                        <div class="med-ord flexbox">
                            <div class="med-det flexbox">
                                <h3><?= $row1['med'] ?></h3>
                                <h2>₹<?= $row1['rate'] ?></h2>
                                <p><?= $row1['stock']?> Pieces Available</p>
                            </div>
                            <p style="color: red;"><i>*If any change in quantity of the medicine, please update!!..</i></p>
                            <form class="flexbox" method="post" action="order.php">
                                <input type="hidden" name="med" value="<?= $row1['med'] ?>">
                                <input type="hidden" name="stock_id" value="<?= $row1['stock_id'] ?>">
                                <label for="quant">Qty:</label>
                                <input type="number" name="stock" id="quant" value="<?= $row1['cstock'] ?>" class="quant" min="0" max ="<?= $row1['stock']?>" required>
                                <input type="submit" value="Update" class="sub">
                            </form>
                        </div>
                    </div>
                </div>
                <?php }}
                    if($count == 0){
                ?>
                <p style="text-align: center;">OOPS!! Empty Cart... </p>
                <?php } ?>

                <div class="head flexbox order">
                    <form method="post" action="ordercart.php" class="get-med-form flexbox flexrow">
                        <input type="text" class="get-med" name="address" placeholder="Enter delivery address" required>
                        <input type="hidden" class="get-med" name="uid" value="<?= $uid ?>" required>
                        <input type="submit" value="Confirm Order">
                    </form>
                </div>
            </div>
        </div>
        <hr>
    </section>
    <?php require_once "footer.html"; ?>
</body>
</html>