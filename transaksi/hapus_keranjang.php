<?php 

    session_start();

    require_once __DIR__ . '/../includes/cek_session.php';

    if ( isset($_GET['id']) && isset($_SESSION['keranjang'][$_GET['id']]) ) {
        unset($_SESSION['keranjang'][$_GET['id']]);
    }

    header('Location: transaksi.php');
    exit;

?>