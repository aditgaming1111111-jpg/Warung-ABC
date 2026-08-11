<?php 

    require_once __DIR__ . '/../includes/cek_session.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah pelanggan</title>
</head>
<body>

    <h2>Tambah Pelanggan</h2>

    <form action="../proses//proses_tambah_pelanggan.php" method="POST">

        <table>
            <tr>
                <td>Nama Pelanggan</td>
                <td>:</td>
                <td><input type="text" name="nama_pelanggan" requirted></td>
            </tr>
            <tr>
                <td>No HP</td>
                <td>:</td>
                <td><input type="text" name="no_hp" requirted></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><input type="text" name="alamat" requirted></td>
            </tr>
            <tr>
                <td colspan="3"><input type="submit" value="Simpan"></td>
            </tr>
        </table>

    </form>

    <p><a href="data_pelanggan.php"></a></p>
    
</body>
</html>