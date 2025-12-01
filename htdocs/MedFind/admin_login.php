<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedFind: Admin Login</title>
    <link rel="stylesheet" href="static/css/style.css">
    <link rel="icon" type="image/x-icon" href="static/imgs/favicon.ico">
    <style>
    body {
        background: rgba(142, 116, 255,.05);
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
            <h1>ADMIN LOGIN</h1>
            <?php
                if (isset($_SESSION['status']) && $_SESSION['status']=="Invalid") {
                    echo "<p class='errpass' style='margin-bottom:10px;'>*Incorrect Admin ID/ Password</p>";
                    unset($_SESSION['status']);
                }
            ?>
            <form method="post" action="admin_log.php" class="login-form">
                <label for="uname">Username</label>
                <input type="text" placeholder="Enter your username" name="uname" id="uname" required>
                <label for="pass">Password</label>
                <input type="password" placeholder="Enter your password" name="pass" id="pass" required>
                <input type="submit" value="Login">
                <p>Go Back to Home page? <a href="index.php">Home</a></p>
            </form>
        </div>
    </div>
</body>
</html>