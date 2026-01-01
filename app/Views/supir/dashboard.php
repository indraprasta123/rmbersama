<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Kurir</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
            font-size: 22px;
        }

        header a {
            color: #ecf0f1;
            text-decoration: none;
            font-weight: bold;
            background: #e74c3c;
            padding: 6px 14px;
            border-radius: 6px;
            transition: 0.3s;
        }

        header a:hover {
            background: #c0392b;
        }

        main {
            padding: 30px;
        }

        h3 {
            margin-bottom: 15px;
            color: #34495e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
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

        button {
            background: #2ecc71;
            border: none;
            padding: 8px 14px;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #27ae60;
        }

        input[type="file"] {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: #fff;
        }

        a.detail-link {
            display: inline-block;
            background: #f39c12;
            color: #fff;
            padding: 7px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        a.detail-link:hover {
            background: #d68910;
        }

        p {
            color: #7f8c8d;
        }
    </style>
</head>

<body>
    <header>
        <h2>Selamat datang, Pak Kurir <?= session('supir_nama') ?></h2>
        <a href="<?= base_url('/supir/logout') ?>">Logout</a>
    </header>

    <main>
        <h3>Daftar Pesanan Masuk</h3>
        <?php if (!empty($listTransaksi)): ?>
            <table>
                <tr>
                    <th>No</th>
                    <th>Tanggal Masuk</th> <!-- Tambahan kolom -->
                    <th>Nama Pelanggan</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Upload Bukti</th>
                    <th>Aksi</th>
                </tr>
                <?php $no = 1;
                foreach ($listTransaksi as $t): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($t->tgl_pembayaran)) ?></td> <!-- Menampilkan tgl -->
                        <td><?= esc($t->nama_pelanggan) ?></td>
                        <td><?= esc($t->no_hp_pelanggan) ?></td>
                        <td><?= esc($t->alamat_pelanggan) ?></td>
                        <td>Rp <?= number_format($t->total_harga, 0, ',', '.') ?></td>
                        <td><?= ucfirst($t->status) ?></td>
                        <td>
                            <form method="post" enctype="multipart/form-data"
                                action="<?= base_url('/supir/upload-foto/' . $t->id) ?>">
                                <input type="file" name="foto_diterima" required>
                                <button type="submit">Upload</button>
                            </form>
                        </td>
                        <td>
                            <a class="detail-link" href="<?= base_url('/supir/detail/' . $t->id) ?>">Lihat Detail</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Tidak ada pesanan pending.</p>
        <?php endif; ?>
    </main>

</body>

</html>