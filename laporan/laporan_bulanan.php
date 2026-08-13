<?php 

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../includes/cek_session.php';

    $bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');
    $bulan = mysqli_real_escape_string($koneksi, $bulan);

    $sql = "SELECT t.no_transaksi, t.tanggal, t.total_bayar, u.nama_lengkap AS nama_kasir
            FROM tbl_transaksi t JOIN tbL_user u ON t.id_kasir = u.id_user 
            WHERE DATE_FORMAT(t.tanggal, '%Y - %m') = '$bulan' ORDER BY t.tanggal ASC";
    $hasil = mysqli_query($koneksi, $sql);

    $total_bulanan = 0;
    $jumlah_transaksi = 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan bulanan</title>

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

        .filter-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        .filter-card form {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 12px;
        }

        .filter-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .filter-field label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .filter-field input[type="month"] {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .filter-field input[type="month"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        .filter-card input[type="submit"] {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 18px;
            border: 1px solid var(--primary);
            border-radius: 8px;
            background-color: var(--primary);
            color: #fff;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }

        .filter-card input[type="submit"]:hover {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .summary-box {
            border-radius: 16px;
            padding: 20px 22px;
        }

        .summary-box.pendapatan {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
        }

        .summary-box.jumlah {
            background-color: var(--card-bg);
            border: 1px solid var(--border);
            color: var(--text-main);
        }

        .summary-box .label {
            font-size: 13px;
            opacity: 0.8;
            margin-bottom: 6px;
            display: block;
        }

        .summary-box .value {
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
                min-width: 560px;
            }

            .filter-card form {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>

    <div class="page">

        <div class="page-header">
            <h2>Laporan Transaksi Bulanan</h2>
        </div>

        <div class="filter-card">
            <form method="GET">
                <div class="filter-field">
                    <label for="bulan">Bulan</label>
                    <input type="month" id="bulan" name="bulan" value="<?= $bulan; ?>">
                </div>
                <input type="submit" value="Tampilkan">
            </form>
        </div>

        <div class="summary-grid">
            <div class="summary-box pendapatan">
                <span class="label">Total Pendapatan Bulan Ini</span>
                <span class="value">Rp <?= number_format($total_bulanan, 0, ',', '.'); ?></span>
            </div>
            <div class="summary-box jumlah">
                <span class="label">Jumlah Transaksi</span>
                <span class="value"><?= $jumlah_transaksi; ?></span>
            </div>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>No Transaksi</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($hasil) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($hasil)) { 

                        $total_bulanan += $row['total_bayar'];
                        $jumlah_transaksi++;

                        ?>
                        <tr>
                            <td><span class="no-transaksi"><?= $row['no_transaksi']; ?></span></td>
                            <td><?= $row['tanggal']; ?></td>
                            <td><?= $row['nama_kasir']; ?></td>
                            <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="4" class="empty-state">Tidak ada transaksi pada bulan ini.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <a href="../dashboard.php" class="back-link">← Kembali ke Dashboard</a>

    </div>

</body>
</html>