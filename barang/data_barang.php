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
            max-width: 1080px;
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

        .actions {
            display: flex;
            gap: 10px;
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
            transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }

        .btn-secondary {
            background-color: var(--card-bg);
            color: var(--text-main);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-primary {
            background-color: var(--primary);
            color: #fff;
            border: 1px solid var(--primary);
        }

        .btn-primary:hover {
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

        .kode {
            font-family: monospace;
            font-weight: 600;
            color: var(--primary);
            background-color: #eef2ff;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 13px;
        }

        .harga {
            font-weight: 600;
        }

        .stok {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            background-color: var(--success-light);
            color: var(--success);
        }

        .stok.low {
            background-color: var(--danger-light);
            color: var(--danger);
        }

        .aksi {
            display: flex;
            gap: 8px;
        }

        .link-edit,
        .link-hapus {
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            transition: background-color 0.2s ease;
        }

        .link-edit {
            color: var(--primary);
            background-color: #eef2ff;
        }

        .link-edit:hover {
            background-color: #e0e7ff;
        }

        .link-hapus {
            color: var(--danger);
            background-color: var(--danger-light);
        }

        .link-hapus:hover {
            background-color: #fecaca;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }

        @media (max-width: 768px) {
            .table-card {
                overflow-x: auto;
            }

            table {
                min-width: 700px;
            }
        }
    </style>
</head>
<body>

    <div class="page">

        <div class="page-header">
            <h2>Data Barang</h2>
            <div class="actions">
                <a href="../dashboard.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
                <a href="tambah_barang.php" class="btn btn-primary">+ Tambah Barang</a>
            </div>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Stok</th>
                        <th>Kadaluarsa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($hasil) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
                        <tr>
                            <td><span class="kode"><?= $row['kode_barang']; ?></span></td>
                            <td><?= $row['nama_barang']; ?></td>
                            <td class="harga">Rp <?= number_format($row['harga_satuan'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="stok <?= $row['stok'] <= 5 ? 'low' : ''; ?>">
                                    <?= $row['stok']; ?>
                                </span>
                            </td>
                            <td><?= $row['tanggal_kadaluarsa']; ?></td>
                            <td>
                                <div class="aksi">
                                    <a href="edit_barang.php?id=<?= $row['id_barang']; ?>" class="link-edit">Edit</a>
                                    <a href="hapus_barang.php?id=<?= $row['id_barang']; ?>" class="link-hapus"
                                        onclick="return confirm('Yakin hapus barang ini?');">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="empty-state">Belum ada data barang.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>