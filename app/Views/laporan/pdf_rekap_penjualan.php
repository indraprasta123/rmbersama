<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Rekap Penjualan Harian</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: center
        }
    </style>
</head>

<body>
    <h2>Rekap Penjualan Harian</h2>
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
            foreach ($rekapHarian as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d-m-Y', strtotime($row->tanggal)) ?></td>
                    <td><?= $row->jumlah_transaksi ?></td>
                    <td>Rp<?= number_format($row->total_penjualan, 0, ',', '.') ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</body>

</html>