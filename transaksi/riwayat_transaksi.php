<?php 

    session_start();

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../includes/cek_session.php';

    $sql = "SELECT t.no_transaksi, t.tanggal, t.total_bayar, u.nama_lengkap AS nama_kasir
            FROM tbl_transaksi t
            JOIN tbl_user u ON t.id_kasir = u.id_user
            ORDER BY t.tanggal DESC";

    $hasil = mysqli_query($koneksi, $sql);



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
</head>
<body>

    <h2>Riwayat Transaksi</h2>

    <table border="1" cellpadding="6">
        <tr>
            <th>No Transaksi</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Total Bayar</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>

        <tr>
            <td><?= $row['no_transaksi']; ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td><?= $row['nama_kasir']; ?></td>
            <td><?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
        </tr>

        <?php } ?>
    </table>

    <p><a href="../dashboard.php">Kembali ke Dashboard</a></p>
    
</body>
</html>