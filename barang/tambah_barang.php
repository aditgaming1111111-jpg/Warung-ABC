<?php 

    require_once __DIR__ . '/../includes/cek_session.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah barang</title>
</head>
<body>

    <h2>Tambah barang</h2>

    <form action="../proses/proses_tambah_barang.php" method="POST">
        <table>
            <tr>
                <td>Kode Barang</td>
                <td>:</td>
                <td><input type="text" name="kode_barang" required></td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td>:</td>
                <td><input type="text" name="nama_barang" required></td>
            </tr>
            <tr>
                <td>Harga Satuan</td>
                <td>:</td>
                <td><input type="number" name="harga_satuan" step="0.01" required></td>
            </tr>
            <tr>
                <td>Stok</td>
                <td>:</td>
                <td><input type="number" name="stok" required></td>
            </tr>
            <tr>
                <td>Tanggal Kadaluarsa</td>
                <td>:</td>
                <td><input type="date" name="tanggal_kadaluarsa"></td>
            </tr>
            <tr>
                <td colspan="3"><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>

    <a href="data_barang.php">Kembali</a>
    
</body>
</html>