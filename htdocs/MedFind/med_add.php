<?php 
    require_once "db.php";
    session_start();

    if (isset($_POST['name']) && (isset($_POST['s_id']))) {
        $n = $_POST['name'];
        $s = $_POST['s_id'];
        $sql = "INSERT INTO medicines(name, salt_id) VALUES ('$n', '$s')";
        $result = mysqli_query($conn, $sql);
        if($result){
            header("Location: admin.php?success=successful");
            return;
        }
        else{
            $_SESSION['sgnerr'] = "Unsuccessful";
            header("Location: medicine.php?error=unsuccessful");
            return;
        }
    }
?>