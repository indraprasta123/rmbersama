<!DOCTYPE html>
<html>

<head>
    <title>Laporan PDF</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
        }
    </style>
</head>

<body>
    <h3>Laporan Penjualan Harian</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jumlah Transaksi</th>
                <th>Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($rekapHarian as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $r['tanggal'] ?></td>
                    <td><?= $r['jumlah_transaksi'] ?></td>
                    <td>Rp<?= number_format($r['total_penjualan'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</body>

</html>