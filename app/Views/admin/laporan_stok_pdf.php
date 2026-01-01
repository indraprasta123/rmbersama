<!DOCTYPE html>
<html>

<head>
    <title>Laporan Stok PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 6px;
            text-align: left;
        }

        h3 {
            text-align: center;
        }
    </style>
</head>

<body>
    <h3>Laporan Stok</h3>

    <h4>Data Per Hari</h4>
    <table>
        <tr>
            <th>Nama Produk</th>
            <th>Jumlah Keluar</th>
            <th>Tanggal</th>
        </tr>
        <?php foreach ($laporanHari as $row): ?>
            <tr>
                <td><?= $row['nama_produk'] ?></td>
                <td><?= $row['jumlah_keluar'] ?></td>
                <td><?= $row['tgl_pembayaran'] ?></td>
            </tr>
        <?php endforeach ?>
    </table>

    <h4>Data Per Bulan</h4>
    <table>
        <tr>
            <th>Nama Produk</th>
            <th>Jumlah Keluar</th>
            <th>Bulan</th>
        </tr>
        <?php foreach ($laporanBulan as $row): ?>
            <tr>
                <td><?= $row['nama_produk'] ?></td>
                <td><?= $row['jumlah_keluar'] ?></td>
                <td><?= $row['bulan'] ?></td>
            </tr>
        <?php endforeach ?>
    </table>

    <!-- <h4>Produk Terlaris Hari Ini</h4>
    <p><?= $produkTerlarisHari['nama_produk'] ?? '-' ?>
        (<?= $produkTerlarisHari['total_keluar'] ?? 0 ?> terjual)</p>

    <h4>Produk Terlaris Bulan Ini</h4>
    <p><?= $produkTerlarisBulan['nama_produk'] ?? '-' ?>
        (<?= $produkTerlarisBulan['total_keluar'] ?? 0 ?> terjual)</p> -->

</body>

</html>