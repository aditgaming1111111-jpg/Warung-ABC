<?php 

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../includes/cek_session.php';

    $sql = "SELECT * FROM tbl_barang ORDER BY nama_barang ASC";
    $hasil = mysqli_query($koneksi, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
</head>
<body>

    <h2>Data Barang</h2>
    <p><a href="../dashboard.php">Kembali ke dashboard</a> | <a href="tambah_barang.php">Tambah Barang</a> </p>

    <table border="1" cellpadding="6">
        <tr>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Harga Satuan</th>
            <th>Harga Satuan</th>
            <th>Stok</th>
            <th>Kadaluarsa</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc(($hasil))) { ?>

        <tr>
            <td><?= $row['kode_barang']; ?></td>
            <td><?= $row['nama_barang']; ?></td>
            <td><?= number_format($row['harga_satuan'], 0, ',', '.'); ?></td>
            <td><?= $row['stok']; ?></td>
            <td><?= $row['tanggal_kadaluarsa']; ?></td>
            <td>
                <a href="edit_barang.php?id=<?= $row['id_barang']; ?>">Edit</a>
                <a href="hapus_barang.php?id=<?= $row['id_barang']; ?>"
                    onclick="return confirm('Yakin hapus barang ini?');">Hapus</a>
            </td>
        </tr>

        <?php } ?>
    </table>
    
</body>
</html>