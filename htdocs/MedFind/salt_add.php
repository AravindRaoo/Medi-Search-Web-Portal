<?php 
    require_once "db.php";
    session_start();

    if (isset($_POST['name'])) {
        $n = $_POST['name'];
        $sql = "INSERT INTO salt(name) VALUES ('$n')";
        $result = mysqli_query($conn, $sql);
        if($result){
            header("Location: admin.php?success=successful");
            return;
        }
        else{
            $_SESSION['sgnerr'] = "Unsuccessful";
            header("Location: salt.php?error=unsuccessful");
            return;
        }
    }
?>