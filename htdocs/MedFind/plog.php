<?php 
    require_once "db.php";
    session_start();
    if (isset($_SESSION['p_id'])) {
        header('Location: pharm.php?error=unsuccessful');
        return;
    }
    if (isset($_SESSION['status'])) {
        if ($_SESSION['status'] != 'Invalid') {
            $_SESSION['status'] = 'ud';
        }
    }
    if (isset($_POST['p_id']) && isset($_POST['pass'])) {
        unset($_SESSION['p_id']);
        $pid = $_POST['p_id'];
        $psw = $_POST['pass'];

        $sql = "SELECT p_id FROM pharm";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_array($result)) {
            $_SESSION['status'] = 'Invalid';
            if ($row['p_id'] == $pid) {
                $_SESSION['status'] = 'ud';
                break;
            }
        }
        if ($_SESSION['status'] != 'Invalid') {
            $sql1 = "SELECT password, status FROM pharm WHERE p_id = '$pid'";
            $result1 = mysqli_query($conn, $sql1);

            $row1 = mysqli_fetch_array($result1);
            if (($row1['password'] == $psw) && ($row1['status'] == 'Accept')) {
                //print_r($row1['password']);
                $_SESSION['p_id'] = $pid;
                $_SESSION['status'] = 'Logged in';
                header('Location: pharm.php?success=successful');
                return;
            }
            else {
                $_SESSION['status'] = 'Invalid';
                header('Location: plog.php?error=unsuccessful');
                return;
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedFind: Pharmacy Login</title>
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
            <h1>MedFind Partner Login</h1>
            <?php
                if (isset($_SESSION['status']) && $_SESSION['status'] =='Invalid') {
                    echo "<p class='errpass' style='margin-bottom:10px;'>*Incorrect Username/Password or User not valid!!</p>";
                    unset($_SESSION['status']);
                }
                if (isset($_SESSION['sgn'])) {
                    print("<p style='color:green;margin-bottom:10px;'>".$_SESSION['sgn']."</p>");
                    unset($_SESSION['sgn']);
                }
            ?>
            <form method="post" action="" class="login-form">
                <label for="p_id">Pharmacy ID</label>
                <input type="text" placeholder="Enter your pharmacy ID" name="p_id" id="p_id" required>
                <label for="pass">Password</label>
                <input type="password" placeholder="Enter your password" name="pass" id="pass" required>
                <input type="submit" value="Login">
                <p>Register for new pharmacy? <a href="pharm_signup.php">Register Now</a></p>
                <p><a href="index.php">Home</a></p>
            </form>
        </div>
    </div>
</body>
</html>