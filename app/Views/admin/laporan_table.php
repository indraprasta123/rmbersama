<?php if (!empty($laporan)): ?>
    <table>
        <tr>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Ongkir</th>
            <th>Total Penjualan + Ongkir</th>
            <th>Tanggal Penjualan</th>
            <th>Nama Customer</th>
        </tr>
        <?php foreach ($laporan as $r): ?>
            <tr>
                <td><?= esc($r->nama_produk) ?></td>
                <td><?= esc($r->jumlah) ?></td>
                <td>Rp <?= number_format($r->harga, 0, ',', '.') ?></td>
                <td>Rp <?= number_format($r->ongkir, 0, ',', '.') ?></td>
                <td>Rp <?= number_format(($r->subtotal + $r->ongkir), 0, ',', '.') ?></td>
                <td><?= date('d-m-Y', strtotime($r->tanggal_pembayaran)) ?></td>
                <td><?= esc($r->nama_customer) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Tidak ada data penjualan.</p>
<?php endif; ?>