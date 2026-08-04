<?php 

    session_start();

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../includes/cek_session.php';

    $kode = mysqli_real_escape_string($koneksi, $_POST['kode_barang']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga = $_POST['harga_satuan'];
    $stok = $_POST['stok'];
    $exp = $_POST['tanggal_kadaluarsa'];
    $exp_sql = $exp === ''? 'NULL' : "'$exp'";

    $sql = "INSERT INTO tbl_barang (kode_barang, nama_barang, harga_satuan, stok, tanggal_kadaluarsa) VALUES
        ('$kode','$nama','$harga','$stok','$exp_sql')";

    if ( mysqli_query($koneksi, $sql)) {
        $id_user = $_SESSION['id_user'];
        $waktu = date('Y-m-d H:i:s');
        $aktivitas = "Tambah barang: $nama";
        $log = "INSERT INTO tbl_log (id_user, aktivitas, waktu) VALUES ('$id_user','$aktivitas','$waktu')";
        mysqli_query($koneksi, $sql);

        header("Location: ../barang/data_barang.php");
        exit;
    } else {
        echo 'Gagal menyimpan data: ' . mysqli_error($koneksi);
    }

?>