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

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi</title>
</head>
<body>

    <h2>Transaksi Penjualan</h2>

    <?php if (isset($_SESSION['pesan_error'])) {
        echo '<p>' . $_SESSION['pesan_error'] . '</p>';
        unset($_SESSION['pesan_error']);
    } ?>

    <h3>Pilih Barang</h3>
    <form action="../proses/proses_tambah_keranjang.php" method="POST">
        <select name="id_barang" required>
            <?php while ($b = mysqli_fetch_assoc($daftar_barang)) { ?>
            <option value="<?= $b['id_barang']; ?>">
                <?= $b['nama_barang'] . ' (stok: ' . $b['stok'] . ')'; ?>
            </option>
            <?php } ?>
        </select>
        Jumlah : <input type="number" name="jumlah" min="1" required>
        <input type="submit" value="Tambah ke keranjang">
    </form>

    <h3>Keranjang</h3>
    <table border="1" cellpadding="6">
        <tr>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($_SESSION['keranjang'] as $id_barang => $item) { ?>

        <tr>
            <td><?= $item['nama_barang']; ?></td>
            <td><?= number_format($item['harga'], 0, ',', '.'); ?></td>
            <td><?= $item['jumlah'] ?></td>
            <td><?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
            <td>
                <a href="hapus_keranjang.php"?id=<?= $id_barang; ?>>Hapus</a>
            </td>
        </tr>

        <?php } ?>

        <tr>
            <td colspan="3">Total</td>
            <td colspan="2"><?= number_format($total, 0, ',', '.'); ?></td>
        </tr>
    </table>

    <form action="../proses/proses_simpan_keranjang.php" method="POST">
        <input type="submit" value="Simpan Transaksi">
    </form>

    <p><a href="../dashboard.php">Kembali ke Dashboard</a></p>
    
</body>
</html>