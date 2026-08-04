<?php 

    include 'config/koneksi.php';
    include 'includes/cek_session.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">


    <style>

        body {
            font-family: 'poppins', sans-serif; 
              
        }

    </style>

</head>
<body>

    <h2>Selamat datang, <?php echo $_SESSION['nama_lengkap']; ?></h2>
    <p>Anda login sebagai: <?php echo $_SESSION['role']; ?></p>

    || <a href="logout.php">Logout</a>

    <ul>
        <?php if ( $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'gudang') { ?>
            <li><a href="barang/data_barang.php">Data Barang</a></li>
        <?php } ?>

        <?php if ( $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'kasir') { ?>
            <li><a href="transaksi/transaksi.php">Transaksi Kasir</a></li>
            <li><a href="transaksi/riwayat_transaksi.php">Riwayat Transaksi</a></li>
        <?php } ?>
    </ul>
    
</body>
</html>