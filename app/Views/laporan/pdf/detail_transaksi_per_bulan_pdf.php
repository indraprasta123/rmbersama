<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi Bulanan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        h3 {
            margin-bottom: 5px;
        }
    </style>
</head>
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<body
    class="vertical-layout page-header-light vertical-menu-collapsible vertical-gradient-menu preload-transitions 2-columns   "
    data-open="click" data-menu="vertical-gradient-menu" data-col="2-columns">
    <div class="card-content">
        <h3>Detail Transaksi Bulanan</h3>
        <p>Bulan: <?= date('F Y', strtotime($bulan . '-01')) ?></p>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Customer</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php $totalSeluruh = 0; ?>
                <?php if (count($transaksis) > 0): ?>
                    <?php foreach ($transaksis as $i => $t): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($t->nama) ?></td>
                            <td><?= strtoupper($t->metode_pembayaran) ?></td>
                            <td>Rp<?= number_format($t->total_harga, 0, ',', '.') ?></td>
                            <td><?= ucfirst($t->status) ?></td>
                            <td><?= date('d-m-Y', strtotime($t->tgl_pembayaran)) ?></td>
                        </tr>
                        <?php $totalSeluruh += $t->total_harga; ?>
                    <?php endforeach; ?>
                    <tr>
                        <th colspan="3">Total Penjualan</th>
                        <th colspan="3">Rp<?= number_format($totalSeluruh, 0, ',', '.') ?></th>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">Tidak ada transaksi pada bulan
                            ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>

</html>