<?php 

session_start();
if(isset($_SESSION['användarnamn'])){
    session_destroy();
    header("location: index.php");
    exit();
}
else{
    header("Location: index.php");
    exit();
}
?>