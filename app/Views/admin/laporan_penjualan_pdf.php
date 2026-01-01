<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan PDF</title>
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

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }

        th {
            background: #ccc;
        }
    </style>
</head>

<body>
    <h2 style="text-align:center;">Laporan Penjualan Produk</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Tanggal Penjualan</th>
                <th>Nama Customer</th>
                <th>Total Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($laporan as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row->nama_produk ?></td>
                    <td><?= $row->jumlah ?></td>
                    <td><?= number_format($row->harga, 0, ',', '.') ?></td>
                    <td><?= date('d-m-Y H:i', strtotime($row->tanggal)) ?></td>
                    <td><?= $row->nama_customer ?></td>
                    <td><?= number_format($row->total_harga, 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>