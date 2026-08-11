<?php 

    require_once __DIR__ . '/../config/koneksi.php';
    require_once __DIR__ . '/../includes/cek_session.php';

    $sql = "SELECT * FROM tbl_pelanggan ORDER BY nama_pelanggan ASC";
    $hasil = mysqli_query($koneksi, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data pelanggan</title>
</head>
<body>

    <div class="page">

        <div class="page-header">
            <h2>Data Pelanggan</h2>
            <div class="actions">
                <a href="../dashboard.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
                <a href="tambah_barang.php" class="btn btn-primary">+ Tambah Pelanggan</a>
            </div>
        </div>

        <div class="table-card">
            <table border="1" cellpadding="6">
                <thead>
                    <tr>
                        <th>Nama Pelanggan</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                        <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
                        <tr>
                            <td><?= $row['nama_pelanggan']; ?></span></td>
                            <td><?= $row['no_hp']; ?></td>
                            <td><?= $row['alamat']; ?></td>
                                <div class="aksi">
                                    <a href="edit_barang.php?id=<?= $row['id_barang']; ?>" class="link-edit">Edit</a>
                                    <a href="hapus_barang.php?id=<?= $row['id_barang']; ?>" class="link-hapus"
                                        onclick="return confirm('Yakin hapus barang ini?');">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        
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