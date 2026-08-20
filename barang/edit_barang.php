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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --bg: #f1f5f9;
            --card-bg: #ffffff;
            --border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            padding: 40px 20px;
        }

        .page {
            width: 100%;
            max-width: 480px;
        }

        h2 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        form {
            background-color: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px 26px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.04);
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table tr td {
            padding: 10px 0;
            vertical-align: middle;
            font-size: 14px;
        }

        table tr td:first-child {
            width: 42%;
            color: var(--text-muted);
            font-weight: 500;
        }

        table tr td:nth-child(2) {
            width: 16px;
            color: var(--text-muted);
        }

        input[type="text"],
        input[type="number"],
        input[type="date"] {
            width: 100%;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        table tr:last-child td {
            padding-top: 18px;
        }

        input[type="submit"] {
            width: 100%;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 600;
            padding: 12px 16px;
            border: 1px solid var(--primary);
            border-radius: 8px;
            background-color: var(--primary);
            color: #fff;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }

        input[type="submit"]:hover {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .back-link {
            display: inline-block;
            font-size: 14px;
            color: var(--text-muted);
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--primary);
        }

        @media (max-width: 480px) {
            form {
                padding: 22px 18px;
            }
        }
    </style>
</head>
<body>

    <div class="page">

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

        <a href="data_barang.php" class="back-link">← Kembali</a>

    </div>

</body>
</html>