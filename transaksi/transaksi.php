<?php 

    session_start();

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../includes/cek_session.php';

    if ( !isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = array();
    }

    $daftar_barang = mysqli_query($koneksi, "SELECT * FROM tbl_barang WHERE stok > 0");
    $total = 0;
    foreach ($_SESSION['keranjang'] as $item) {
        $total += $item['subtotal'];
    }

    $sql_pelanggan = "SELECT * FROM tbl_pelanggan ORDER BY nama_pelanggan ASC";
    $hasil_pelanggan = mysqli_query($koneksi, $sql_pelanggan);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --danger: #ef4444;
            --danger-light: #fee2e2;
            --success: #16a34a;
            --success-light: #dcfce7;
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
        }

        .page {
            max-width: 960px;
            margin: 40px auto;
            padding: 0 24px 60px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-header h2 {
            font-size: 24px;
            font-weight: 700;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 9px 16px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background-color: var(--card-bg);
            color: var(--text-main);
            cursor: pointer;
            transition: border-color 0.2s ease, color 0.2s ease, background-color 0.2s ease, transform 0.15s ease;
        }

        .btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-primary {
            background-color: var(--primary);
            color: #fff;
            border: 1px solid var(--primary);
            font-weight: 600;
            width: 100%;
            justify-content: center;
            padding: 12px 16px;
            font-size: 15px;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .alert {
            background-color: var(--danger-light);
            color: var(--danger);
            border: 1px solid #fecaca;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.04);
            margin-bottom: 28px;
        }

        .card h3 {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 18px;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        select,
        input[type="number"] {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background-color: #fff;
            color: var(--text-main);
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        select {
            flex: 1;
            min-width: 220px;
        }

        input[type="number"] {
            width: 100px;
        }

        select:focus,
        input[type="number"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        .qty-label {
            font-size: 14px;
            color: var(--text-muted);
        }

        input[type="submit"] {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 8px;
            border: 1px solid var(--primary);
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

        .table-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.04);
            margin-bottom: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead {
            background-color: #f8fafc;
        }

        th {
            text-align: left;
            padding: 14px 18px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        .total-row td {
            border-bottom: none;
            border-top: 2px solid var(--border);
            font-weight: 700;
            font-size: 15px;
            background-color: #f8fafc;
        }

        .total-row .total-amount {
            color: var(--primary);
        }

        .link-hapus {
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            color: var(--danger);
            background-color: var(--danger-light);
            transition: background-color 0.2s ease;
        }

        .link-hapus:hover {
            background-color: #fecaca;
        }

        .empty-cart {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
        }

        .back-link {
            display: inline-block;
            font-size: 14px;
            color: var(--text-muted);
            text-decoration: none;
            margin-top: 8px;
        }

        .back-link:hover {
            color: var(--primary);
        }

        @media (max-width: 640px) {
            .table-card {
                overflow-x: auto;
            }

            table {
                min-width: 560px;
            }

            .form-row {
                flex-direction: column;
                align-items: stretch;
            }

            select,
            input[type="number"] {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="page">

        <div class="page-header">
            <h2>Transaksi Penjualan</h2>
        </div>

        <?php if (isset($_SESSION['pesan_error'])) { ?>
            <div class="alert"><?= $_SESSION['pesan_error']; ?></div>
            <?php unset($_SESSION['pesan_error']); ?>
        <?php } ?>

        <div class="card">
            <h3>Pilih Barang</h3>
            <form action="../proses/proses_tambah_keranjang.php" method="POST">
                <div class="form-row">
                    <select name="id_barang" required>
                        <?php while ($b = mysqli_fetch_assoc($daftar_barang)) { ?>
                        <option value="<?= $b['id_barang']; ?>">
                            <?= $b['nama_barang'] . ' (stok: ' . $b['stok'] . ')'; ?>
                        </option>
                        <?php } ?>
                    </select>
                    <span class="qty-label">Jumlah</span>
                    <input type="number" name="jumlah" min="1" required>
                    <input type="submit" value="Tambah ke Keranjang">
                </div>
            </form>
        </div>

        <div class="card">
            <h3>Keranjang</h3>

            <?php if (count($_SESSION['keranjang']) > 0) { ?>
                <div class="table-card">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['keranjang'] as $id_barang => $item) { ?>
                            <tr>
                                <td><?= $item['nama_barang']; ?></td>
                                <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                                <td><?= $item['jumlah']; ?></td>
                                <td>Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                <td>
                                    <a href="hapus_keranjang.php?id=<?= $id_barang; ?>" class="link-hapus">Hapus</a>
                                </td>
                            </tr>
                            <?php } ?>
                            <tr class="total-row">
                                <td colspan="3">Total</td>
                                <td colspan="2" class="total-amount">Rp <?= number_format($total, 0, ',', '.'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <form action="../proses/proses_simpan_keranjang.php" method="POST">
                    Pelanggan : 
                    <select name="id_pelanggan">
                        <option value=""> == Pelanggan Umum == </option>
                        <?php while ($p = mysqli_fetch_assoc($hasil_pelanggan)) { ?>
                        <option value="<?= $p['id_pelanggan']; ?>"></option>
                        <?php } ?>
                    </select>

                    <input type="submit" class="btn-primary" value="Simpan Transaksi">
                </form>
            <?php } else { ?>
                <p class="empty-cart">Keranjang masih kosong.</p>
            <?php } ?>
        </div>

        <a href="../dashboard.php" class="back-link">← Kembali ke Dashboard</a>

    </div>

</body>
</html>