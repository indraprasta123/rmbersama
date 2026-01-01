<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Nota - RM Bersama</title>
    <style>
        * {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
        }

        body {
            width: 58mm;
            /* Bisa disesuaikan: 58mm / 80mm */
            margin: 0 auto;
            padding: 5px;
        }

        .kop {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 5px;
        }

        .info {
            margin-bottom: 8px;
        }

        .info table {
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 2px 0;
            text-align: left;
        }

        th {
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
        }

        tfoot td {
            border-top: 1px dashed #000;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 10px;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="kop">
        RM BERSAMA<br>
        Jl. Contoh Alamat No.123<br>
        WA: 0812-3456-7890
    </div>

    <div class="info">
        <table>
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
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Jml</th>
                <th>Harga</th>
                <th>Sub</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($riwayat as $item): ?>
                <tr>
                    <td><?= esc($item->nama_produk) ?></td>
                    <td><?= $item->jumlah ?></td>
                    <td><?= number_format($item->harga) ?></td>
                    <td><?= number_format($item->subtotal) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">Total</td>
                <td>Rp <?= number_format($transaksi->total_harga) ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Terima kasih atas pesanan Anda!<br>
        ~ RM BERSAMA ~
    </div>
</body>

</html>