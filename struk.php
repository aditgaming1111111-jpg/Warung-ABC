<?php 

    require_once __DIR__ . '/config/koneksi.php';
    require_once __DIR__ . '/includes/cek_session.php';

    $id_transaksi = $_GET['id'];

    $sql_header = "SELECT t.*, u.nama_lengkap AS nama_kasir, p.nama_pelanggan
                    FROM tbl_transaksi t
                    JOIN tbl_user u ON t.id_kasir = u.id_user
                    LEFT JOIN tbl_pelanggan p ON t.id_pelanggan = p.id_pelanggan
                    WHERE t.id_transaksi = '$id_transaksi'";
    $transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, $sql_header));

    $sql_detail = "SELECT d.jumlah, d.subtotal, b.nama_barang, b.harga_satuan
                    FROM tbl_detail_transaksi d
                    JOIN tbl_barang b ON d.id_barang = b.id_barang
                    WHERE d.id_transaksi = '$id_transaksi'";
    $detail = mysqli_query($koneksi, $sql_detail);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi</title>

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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            padding: 40px 20px;
        }

        .struk {
            background-color: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            width: 100%;
            max-width: 380px;
            padding: 28px 24px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06), 0 1px 3px rgba(0, 0, 0, 0.04);
            height: fit-content;
        }

        .struk-header {
            text-align: center;
            padding-bottom: 16px;
            border-bottom: 1px dashed var(--border);
            margin-bottom: 16px;
        }

        .struk-header h2 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main);
        }

        .struk-header span {
            font-size: 12px;
            color: var(--text-muted);
        }

        .info-transaksi {
            font-size: 13px;
            color: var(--text-main);
            line-height: 1.9;
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px dashed var(--border);
        }

        .info-transaksi span {
            color: var(--text-muted);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin-bottom: 16px;
        }

        th {
            text-align: left;
            padding: 6px 4px;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
        }

        th:last-child,
        td:last-child {
            text-align: right;
        }

        td {
            padding: 8px 4px;
            vertical-align: top;
        }

        .item-nama {
            font-weight: 500;
        }

        .total-row td {
            border-top: 1px dashed var(--border);
            padding-top: 12px;
            font-weight: 700;
            font-size: 14px;
            color: var(--primary);
        }

        .aksi {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 4px;
        }

        .btn-cetak {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            padding: 11px 16px;
            border: 1px solid var(--primary);
            border-radius: 8px;
            background-color: var(--primary);
            color: #fff;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }

        .btn-cetak:hover {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .link-kembali {
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
            text-decoration: none;
        }

        .link-kembali:hover {
            color: var(--primary);
        }

        @media print {
            body {
                background-color: #fff;
                padding: 0;
                display: block;
            }

            .struk {
                box-shadow: none;
                border: none;
                max-width: 100%;
                border-radius: 0;
            }

            .aksi {
                display: none;
            }
        }

        @media (max-width: 420px) {
            .struk {
                padding: 22px 18px;
            }
        }
    </style>
</head>
<body>

    <div class="struk">

        <div class="struk-header">
            <h2>Warung ABC</h2>
            <span>Struk Transaksi</span>
        </div>

        <div class="info-transaksi">
            <span>No Transaksi:</span> <?= $transaksi['no_transaksi']; ?><br>
            <span>Tanggal:</span> <?= $transaksi['tanggal']; ?><br>
            <span>Kasir:</span> <?= $transaksi['nama_kasir']; ?><br>
            <span>Pelanggan:</span> <?= $transaksi['nama_pelanggan'] ? $transaksi['nama_pelanggan'] : 'Umum'; ?>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Harga</th>
                    <th>Jml</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while($item = mysqli_fetch_assoc($detail)) { ?>
                <tr>
                    <td class="item-nama"><?= $item['nama_barang']; ?></td>
                    <td><?= number_format( $item['harga_satuan'], 0, ',', '.'); ?></td>
                    <td><?= $item['jumlah']; ?></td>
                    <td><?= number_format( $item['subtotal'], 0, ',', '.'); ?></td>
                </tr>
                <?php } ?>
                <tr class="total-row">
                    <td colspan="3">Total Bayar</td>
                    <td>Rp <?= number_format($transaksi['total_bayar'], 0, ','); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="aksi">
            <button onclick="window.print();" class="btn-cetak">🖨 Cetak Struk</button>
            <a href="transaksi/riwayat_transaksi.php" class="link-kembali">← Kembali ke Riwayat Transaksi</a>
        </div>

    </div>

</body>
</html>
    