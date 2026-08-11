<?php 

    session_start();

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../includes/cek_session.php';

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $sql = "INSERT INTO tbl_pelanggan (nama_pelanggan, no_hp, alamat) VALUES ('$nama','$hp','$alamat')";

    if ( mysqli_query($koneksi, $sql)) {
        $id_user = $_SESSION['id_user'];
        $waktu = date('Y-m-d H:i:s');
        $aktivitas = "Tambah Pelanggan: $nama";
        $log = "INSERT INTO tbl_log (id_user, aktivitas, waktu) VALUES ('$id_user','$aktivitas','$waktu')";
        mysqli_query($koneksi, $sql);

        header("Location: ../pelanggan/data_pelanggan.php");
        exit;
    } else {
        echo 'Gagal menyimpan data: ' . mysqli_error($koneksi);
    }

?>