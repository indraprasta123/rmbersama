<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Nota Pesanan - RM Bersama</title>
    <style>
        * {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
        }

        body {
            width: 58mm;
            margin: auto;
            padding: 0;
        }

        .nota {
            padding: 10px;
            border: 1px dashed #000;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            font-size: 16px;
        }

        .header small {
            font-size: 10px;
            display: block;
        }

        .info {
            margin-bottom: 10px;
        }

        .info td {
            padding: 2px 0;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
        }

        .items th,
        .items td {
            padding: 4px 0;
            text-align: left;
        }

        .items td:last-child,
        .items th:last-child {
            text-align: right;
        }

        .items th {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }

        .items tfoot td {
            border-top: 1px dashed #000;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            font-size: 10px;
            margin-top: 10px;
            border-top: 1px dashed #000;
            padding-top: 5px;
        }

        @media print {
            body {
                margin: 0;
            }

            .nota {
                border: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="nota">
        <div class="header">
            <h2>RM BERSAMA</h2>
            <small>Jl. Contoh No.123, Purworejo</small>
            <small>WA: 0812-3456-7890</small>
        </div>

        <table class="info">
            <tr>
                <td>Pelanggan</td>
                <td>: <?= esc($transaksi->nama) ?></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: <?= date('d/m/Y', strtotime($transaksi->tgl_pembayaran)) ?></td>
            </tr>
            <tr>
                <td>Metode</td>
                <td>: <?= strtoupper($transaksi->metode_pembayaran) ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>: <?= ucfirst($transaksi->status) ?></td>
            </tr>
            <tr>
                <td>No HP</td>
                <td>: <?= esc($transaksi->no_hp) ?></td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Jml</th>
                    <th>Harga</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($riwayat as $item): ?>
                    <tr>
                        <td><?= esc($item->nama_produk) ?></td>
                        <td><?= $item->jumlah ?></td>
                        <td><?= number_format($item->harga, 0, ',', '.') ?></td>
                        <td><?= number_format($item->subtotal, 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3">Total</td>
                    <td>Rp <?= number_format($transaksi->total_harga, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            Terima kasih atas pesanan Anda!<br>
            ~ RM BERSAMA ~
        </div>
    </div>
</body>

</html>