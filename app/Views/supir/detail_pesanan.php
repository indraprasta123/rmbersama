<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan Supir</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        header {
            background: #2c3e50;
            color: #fff;
            padding: 15px 30px;
        }

        header h2 {
            margin: 0;
            font-size: 22px;
        }

        main {
            padding: 30px;
            max-width: 900px;
            margin: auto;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card h3 {
            margin-top: 0;
            color: #34495e;
            margin-bottom: 15px;
        }

        p {
            margin: 8px 0;
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        table th,
        table td {
            padding: 12px 15px;
            text-align: center;
        }

        table th {
            background: #3498db;
            color: #fff;
            font-weight: 600;
        }

        table tr:nth-child(even) {
            background: #f9f9f9;
        }

        table tr:hover {
            background: #ecf6ff;
        }

        input[type="file"] {
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background: #fff;
        }

        button {
            background: #2ecc71;
            border: none;
            padding: 8px 14px;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background: #27ae60;
        }

        a.back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #34495e;
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            transition: 0.3s;
        }

        a.back-link:hover {
            background: #2c3e50;
        }
    </style>
</head>

<body>
    <header>
        <h2>Detail Pesanan</h2>
    </header>

    <main>
        <div class="card">
            <p><b>Tanggal Masuk Pesanan:</b>
                <?= date('d-m-Y H:i', strtotime($transaksi->tgl_pembayaran)) ?>
            </p>
            <p><b>Nama Pelanggan:</b> <?= esc($transaksi->nama_pelanggan) ?></p>
            <p><b>No HP:</b> <?= esc($transaksi->no_hp_pelanggan) ?></p>
            <p><b>Alamat:</b> <?= esc($transaksi->alamat_pelanggan) ?></p>
            <p><b>Total Harga:</b> Rp <?= number_format($transaksi->total_harga, 0, ',', '.') ?></p>
            <p><b>Status:</b> <?= ucfirst($transaksi->status) ?></p>
        </div>


        <div class="card">
            <h3>Produk Dipesan</h3>
            <table>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
                <?php foreach ($detail as $d): ?>
                    <tr>
                        <td><?= $d->nama_produk ?></td>
                        <td>Rp <?= number_format($d->harga, 0, ',', '.') ?></td>
                        <td><?= $d->jumlah ?></td>
                        <td>Rp <?= number_format($d->subtotal, 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="card">
            <h3>Upload Bukti Penerimaan</h3>
            <form method="post" enctype="multipart/form-data"
                action="<?= base_url('/supir/upload-foto/' . $transaksi->id) ?>">
                <input type="file" name="foto_diterima" required>
                <br>
                <button type="submit">Upload</button>
            </form>
        </div>

        <a class="back-link" href="<?= base_url('/supir/dashboard') ?>">⬅ Kembali ke Dashboard</a>
    </main>
</body>

</html>