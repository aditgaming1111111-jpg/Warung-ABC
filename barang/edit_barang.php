<?php 

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../includes/cek_session.php';

    $id = $_GET['id'];
    $sql = "SELECT * FROM tbl_barang WHERE id_barang = '$id' ";
    $hasil = mysqli_query($koneksi, $sql);
    $data = mysqli_fetch_assoc($hasil);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit barang</title>
</head>
<body>

    <h2>Edit Barang</h2>

    <form action="../proses/proses_edit_barang.php" method="POST">
        <input type="hidden" name="id_barang" value="<?= $data['id_barang']; ?>">
        
        <table>
            <tr>
                <td>Kode Barang</td>
                <td>:</td>
                <td><input type="text" name="kode_barang" value="<?= $data['kode_barang']; ?>" required></td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td>:</td>
                <td><input type="text" name="nama_barang" value="<?= $data['nama_barang']; ?>" required></td>
            </tr>
            <tr>
                <td>Harga Satuan</td>
                <td>:</td>
                <td><input type="number" name="harga_satuan" value="<?= $data['harga_satuan']; ?>" required></td>
            </tr>
            <tr>
                <td>Stok</td>
                <td>:</td>
                <td><input type="number" name="stok" value="<?= $data['stok']; ?>" required></td>
            </tr>
            <tr>
                <td>Tanggal Kadaluarsa</td>
                <td>:</td>
                <td><input type="date" name="tanggal_kadaluarsa" value="<?= $data['tanggal_kadaluarsa']; ?>" required></td>
            </tr>
            <tr>
                <td colspan="3"><input type="submit" value="Update"></td>
            </tr>
        </table>
    </form>

    <a href="data_barang.php">Kembali</a>
    
</body>
</html>