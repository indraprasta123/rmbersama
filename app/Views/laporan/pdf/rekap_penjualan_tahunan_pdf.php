<!DOCTYPE html>
<html>

<head>
    <title>Rekap Penjualan Tahunan</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
    </style>
</head>

<body>
    <h3>Rekap Penjualan Tahunan</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tahun</th>
                <th>Jumlah Transaksi</th>
                <th>Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($rekap as $item): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $item->tahun ?></td>
                    <td><?= $item->jumlah_transaksi ?></td>
                    <td>Rp<?= number_format($item->total_penjualan, 0, ',', '.') ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</body>

</html>