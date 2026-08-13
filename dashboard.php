<?php 

    include 'config/koneksi.php';
    include 'includes/cek_session.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --danger: #ef4444;
            --danger-light: #fee2e2;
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

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 16px 32px;
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border);
        }

        .logout {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            color: var(--danger);
            background-color: var(--danger-light);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        .logout:hover {
            background-color: #fecaca;
            transform: translateY(-1px);
        }

        .dashboard {
            max-width: 960px;
            margin: 40px auto;
            padding: 0 24px;
        }

        .welcome-card {
            background-color: var(--card-bg);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.04);
            margin-bottom: 32px;
            border: 1px solid var(--border);
        }

        .welcome-card h2 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .role-badge {
            display: inline-block;
            margin-top: 8px;
            padding: 4px 14px;
            background-color: #eef2ff;
            color: var(--primary);
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            text-transform: capitalize;
            letter-spacing: 0.3px;
        }

        .menu-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 14px;
        }

        .menu-grid {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .menu-grid li {
            display: flex;
        }

        .nav {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px;
            background-color: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            text-decoration: none;
            color: var(--text-main);
            font-weight: 500;
            font-size: 15px;
            transition: border-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }

        .nav::before {
            content: "→";
            font-size: 18px;
            color: var(--primary);
            font-weight: 700;
        }

        .nav:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.12);
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            .dashboard {
                margin: 20px auto;
            }

            .welcome-card {
                padding: 24px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

</head>
<body>

    <div class="topbar">
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="dashboard">

        <div class="welcome-card">
            <h2>Selamat datang, <?php echo $_SESSION['nama_lengkap']; ?></h2>
            <p>Anda login sebagai:</p>
            <span class="role-badge"><?php echo $_SESSION['role']; ?></span>
        </div>

        <p class="menu-title">Menu</p>
        <ul class="menu-grid">
            <?php if ( $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'gudang') { ?>
                <li><a href="barang/data_barang.php" class="nav">Data Barang</a></li>
            <?php } ?>

            <?php if ( $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'kasir') { ?>
                <li><a href="transaksi/transaksi.php" class="nav">Transaksi Kasir</a></li>
                <li><a href="transaksi/riwayat_transaksi.php" class="nav">Riwayat Transaksi</a></li>
                <li><a href="laporan/laporan_harian.php" class="nav">Laporan Harian</a></li>
                <li><a href="laporan/laporan_bulanan.php" class="nav">Laporan Bulanan</a></li>
            <?php } ?>
        </ul>

    </div>

</body>
</html>