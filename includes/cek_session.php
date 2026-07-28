<?php 

    // include /cek session

    session_start();

    if(!isset($_SESSION['login']) || $_SESSION['login'] !== true ) {
        header('Location: login.php');
        exit;
    }

?>