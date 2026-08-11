<?php 

    session_start();

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../includes/cek_session.php';

    $id = $_GET['id'];
    $sql_cek = "SELECT nama_pelanggan FROM tbl_pelanggan WHERE id_pelanggan = '$id'";
    $cek = mysqli_query($koneksi, $sql_cek);
    $data = mysqli_fetch_assoc($cek);

    $sql = "DELETE FROM tbl_pelanggan WHERE id_pelanggan = '$id'";

    if ( mysqli_query($koneksi, $sql)) {
        $id_user = $_SESSION['id_user'];
        $waktu = date('Y-m-d H:i:s');
        $aktivitas = "Hapus pelanggan:" . $data['nama_barang'];
        $log = "INSERT INTO tbl_log (id_user, aktivitas, waktu) VALUES ('$id_user','$aktivitas','$waktu')";
        mysqli_query($koneksi, $log);
    }

    header('Location: data_pelanggan.php');
    exit;


?>