<?php 

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../includes/cek_session.php';

    $tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
    $tanggal = mysqli_real_escape_string($koneksi, $tanggal);

    $sql = "SELECT t.no_transaksi, t.tanggal, t.total_bayar, u.nama_lengkap AS nama_kasir
            FROM tbl_transaksi t
            JOIN tbl_user u ON t.id_kasir = u.id_user
            WHERE DATE(t.tanggal) = '$tanggal' ORDER BY t.tanggal ASC";
    $hasil = mysqli_query($koneksi, $sql);

    $total_harian = 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Harian</title>
</head>
<body>

    <h2>Laporan Harian</h2>
    <form method="GET">
        Tanggal: <input type="date" name="tanggal" value="<?= $tanggal; ?>">
        <input type="submit" value="Tampilkan">
    </form>

    <table border="1" cellpadding="6">
        <tr>
            <th>No</th>
            <th>Waktu</th>
            <th>Kasir</th>
            <th>Total Bayar</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($hasil)) { $total_harian += $row['total_bayar']; ?>

        <tr>
            <td><?= $row['no_transaksi']; ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td><?= $row['nama_kasir']; ?></td>
            <td><?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
        </tr>

        <?php } ?>

        <tr>
            <td colspan="3"> Total pendapatan Hari ini</td>
            <td><?= number_format($total_harian['total_harian'], 0, ',', '.') ?></td>
        </tr>
    </table>
    
</body>
</html>