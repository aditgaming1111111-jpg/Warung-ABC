<?php 

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../includes/cek_session.php';

    $id = $_GET['id'];
    $sql = "SELECT * FROM tbl_pelanggan WHERE id_pelanggan = '$id'";
    $hasil = mysqli_query($koneksi, $sql);
    $data = mysqli_fetch_assoc($hasil);



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit pelanggan</title>
</head>
<body>

    <h2>Edit Pelanggan</h2>

    <form action="../proses/proses_edit_pelanggan.php" method="POST">

        <input type="hidden" name="id_pelanggan" value="<?= $data['id_pelanggan'] ?>">

        <table>
            <tr>
                <td>Nama Pelanggan</td>
                <td>:</td>
                <td><input type="text" name="nama_pelanggan" value="<?= $data['nama_pelanggan']; ?> required"></td>
            </tr>
            <tr>
                <td>No HP</td>
                <td>:</td>
                <td><input type="text" name="no_hp" value="<?= $data['no_hp']; ?> "></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><input type="text" name="alamat" value="<?= $data['alamat']; ?> "></td>
            </tr>
            <tr>
                <td colspan="3"><input type="submit" value="Update">
                </td>
            </tr>
        </table>

    </form>


    <p><a href="data_pelanggan.php"></a></p>
    
</body>
</html>