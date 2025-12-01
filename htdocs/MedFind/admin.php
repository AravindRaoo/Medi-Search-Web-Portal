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
    <style type="text/css">
        #pharm {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }
        #pharm td, #pharm th {
            border: 1px solid #ddd;
            padding: 8px;
        }
        #pharm tr:nth-child(even){background-color: #f2f2f2;}
        #pharm tr:hover {background-color: #ddd;}
        #pharm th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: center;
            background-color: #04AA6D;
            color: white;
        }
        .btn{
            background-color: #04AA6D;
            border: none;
            color: white;
            padding: 16px 32px;
            text-decoration: none;
            margin: 4px 2px;
            cursor: pointer;
        }
        .btn1{
            background-color: #f44336;
            border: none;
            color: white;
            padding: 16px 32px;
            text-decoration: none;
            margin: 4px 2px;
            cursor: pointer;
        }
    </style>
</head>
<body>
	<!-- Header of the Page!! -->
    <?php require_once "nav2.html"; ?>

	<section>
        <div class="head flexbox">
            <h1>MEDFIND ADMIN</h1>
        </div>
    </section>

    <section class="profile-container p-med-info">
        <div class="p-info">
            <h2>Pharmacy Registration Requests</h2>
            <table id="pharm">
                <thead>
                    <tr>
                        <th>Pharmacy Name</th>
                        <th>Address</th>
                        <th>Contact</th>
                        <th colspan="2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $sql = "SELECT * FROM pharm";
                        $result = mysqli_query($conn, $sql);
                        while($row = mysqli_fetch_array($result)){
                            if ($row['status'] == 'Not Accept') {
                    ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['address']; ?></td>
                        <td><?php echo $row['contact']; ?></td>
                        <td>
                            <form method="POST" action="accept_pharm.php">
                                <input type="text" name="pharm_id" value="<?php echo $row['pharm_id']; ?>" style="display: none;"/>
                                <input type="submit" class="btn" value="ACCEPT">
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="deny_pharm.php">
                                <input type="text" name="pharm_id" value="<?php echo $row['pharm_id']; ?>" style="display: none;"/>
                                <input type="submit" class="btn1" value="DENY">
                            </form>
                        </td>
                    </tr>
                    <?php }} ?>
                </tbody>
            </table>
        </div>
    </section>
</body>
</html>