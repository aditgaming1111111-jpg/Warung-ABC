<?php 

    session_start();

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../includes/cek_session.php';

    $sql = "SELECT t.no_transaksi, t.tanggal, t.total_bayar, u.nama_lengkap AS nama_kasir
            FROM tbl_transaksi t
            JOIN tbl_user u ON t.id_kasir = u.id_user
            ORDER BY t.tanggal DESC";

    $hasil = mysqli_query($koneksi, $sql);

    $sql = "SELECT t.id_transaksi, t.no_transaksi, t.tanggal, t.total_bayar, u.nama_lengkap AS nama_kasir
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
        }

        .page {
            max-width: 960px;
            margin: 40px auto;
            padding: 0 24px 60px;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-header h2 {
            font-size: 24px;
            font-weight: 700;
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

        tbody tr {
            transition: background-color 0.15s ease;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .no-transaksi {
            font-family: monospace;
            font-weight: 600;
            color: var(--primary);
            background-color: #eef2ff;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 13px;
        }

        .kasir {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .kasir::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: var(--primary);
        }

        .total {
            font-weight: 700;
            color: var(--text-main);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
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

        @media (max-width: 640px) {
            .table-card {
                overflow-x: auto;
            }

            table {
                min-width: 620px;
            }
        }
    </style>
</head>
<body>

    <div class="page">

        <div class="page-header">
            <h2>Riwayat Transaksi</h2>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>No Transaksi</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Total Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($hasil) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
                        <tr>
                            <td><span class="no-transaksi"><?= $row['no_transaksi']; ?></span></td>
                            <td><?= $row['tanggal']; ?></td>
                            <td><span class="kasir"><?= $row['nama_kasir']; ?></span></td>
                            <td class="total">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                            <td><a href="../struk.php?id=<?= $row['id_transaksi']; ?>">Cetak</a></td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="4" class="empty-state">Belum ada riwayat transaksi.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <a href="../dashboard.php" class="back-link">← Kembali ke Dashboard</a>

    </div>

</body>
</html>