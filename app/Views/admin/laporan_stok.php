<?php
$bulanIndo = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember',
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
</head>
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
    h4 {
        margin-bottom: 15px;
        font-size: 1.6rem;
        color: #212529;
        border-left: 6px solid #007bff;
        padding-left: 10px;
    }

    form {
        margin-bottom: 25px;
        padding: 15px;
        background: #fff;
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    label {
        font-weight: 600;
        margin-right: 8px;
    }

    input[type="date"],
    input[type="month"] {
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        outline: none;
        transition: 0.3s;
    }

    input[type="date"]:focus,
    input[type="month"]:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
    }

    button,
    .btn {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        transition: transform 0.2s ease, background 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    button:hover,
    .btn:hover {
        transform: translateY(-2px);
    }

    button {
        background: #007bff;
        color: #fff;
    }

    button[type="button"] {
        background: #6c757d;
    }

    .btn-success {
        background: #28a745;
        color: #fff;
        padding: 0px 16px;
    }

    .btn-danger {
        background: #dc3545;
        color: #fff;
        padding: 0px 16px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        animation: fadeIn 0.6s ease;
    }

    th,
    td {
        padding: 12px 15px;
        text-align: left;
    }

    th {
        background: #007bff;
        color: #fff;
        font-weight: bold;
        text-transform: uppercase;
        font-size: 0.9rem;
    }

    tr:nth-child(even) {
        background: #f8f9fa;
    }

    tr:hover {
        background: #eef4ff;
        transition: background 0.3s ease;
    }

    .highlight {
        font-weight: bold;
        color: #28a745;
    }

    /* Animasi Fade In */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<body
    class="vertical-layout page-header-light vertical-menu-collapsible vertical-gradient-menu preload-transitions 2-columns   "
    data-open="click" data-menu="vertical-gradient-menu" data-col="2-columns">
    <aside
        class="sidenav-main nav-expanded nav-lock nav-collapsible sidenav-dark gradient-45deg-deep-purple-blue sidenav-gradient sidenav-active-rounded">
        <div class="brand-sidebar">
            <h1 class="logo-wrapper"><a class="brand-logo darken-1" href="index.html"><img class="hide-on-med-and-down "
                        src="<?= base_url('RM-Bersama/public/images/logo/bersama.png') ?>"
                        style="width: 30px; height: 30px;" alt="Bersama logo" /><img
                        class="show-on-medium-and-down hide-on-med-and-up"
                        src="<?= base_url('boostrap/assets/app-assets/images/logo/materialize-logo-color.png') ?>"
                        alt="materialize logo" /><span style="position: relative; bottom: 8px;"
                        class="logo-text hide-on-med-and-down">Bersama</span></a><a class="navbar-toggler" href="#"><i
                        class="material-icons">radio_button_checked</i></a></h1>
        </div>
        <ul class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out"
            data-menu="menu-navigation" data-collapsible="menu-accordion">
            <li><a href="<?= base_url('admin/dashboard') ?>">
                    <span>Dashboard</span></a>
            </li>
            <li class="bold"><a class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)"><i
                        class="material-icons">content_paste</i><span class="menu-title"
                        data-i18n="Pages">Pages</span></a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li><a href="<?= base_url('/dataCustomer') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Contact">Data
                                    Customer</span></a>
                        </li>
                        <li><a href="<?= base_url('/daftarMenu') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Blog">Data Daftar
                                    Menu</span></a>
                        </li>
                        <li><a href="<?= base_url('admin/pesanan') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Search">Data
                                    Pesanan</span></a>
                        </li>
                        <li><a href="<?= base_url('transaksiAdmin') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Knowledge">Data
                                    Transaksi</span></a>
                        </li>
                        <li><a href="<?= base_url('admin/ongkir') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Knowledge">Data
                                    Ongkir</span></a>
                        </li>
                        <li><a href="<?= base_url('admin/dataStok') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Knowledge">Data
                                    Stok</span></a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="active bold"><a class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)"><i
                        class="material-icons">content_paste</i><span class="menu-title" data-i18n="Pages">Laporan
                        Rekap</span></a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li><a href="<?= base_url('/laporan/penjualan/harian') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Contact">Rekap
                                    Harian</span></a>
                        </li>
                        <li><a href="<?= base_url('/laporan/penjualan/bulanan') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Blog">Rekap
                                    Bulanan</span></a>
                        </li>
                        <li><a href="<?= base_url('/laporan/penjualan/tahunan') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Search">Rekap
                                    Tahunan</span></a>
                        </li>
                        <li><a href="<?= base_url('/admin/laporan-penjualan') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Search">Laporan
                                    Penjualan</span></a>
                        </li>
                        <li class="active"><a class="active" href="<?= base_url('/admin/laporan-stok') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Search">Laporan
                                    Stok</span></a>
                        </li>
                    </ul>
                </div>
            </li>
            <li><a href="<?= base_url('/logout') ?>"><i style="color: white;" class="material-icons">keyboard_tab</i>
                    Logout</a></li>
        </ul>
        <div class="navigation-background"></div><a
            class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only"
            href="#" data-target="slide-out"><i class="material-icons">menu</i></a>
    </aside>
    <div id="main">
        <div class="row">
            <div class="pt-3 pb-1" id="breadcrumbs-wrapper" style="padding: 20px;">
                <div class="card">
                    <div class="card-content">
                        <h4>Laporan Stok Per Penjualan</h4>

                        <form method="get" action="">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" value="<?= esc(service('request')->getGet('tanggal')) ?>">

                            <label>Bulan</label>
                            <input type="month" name="bulan" value="<?= esc(service('request')->getGet('bulan')) ?>">

                            <button type="submit">Filter</button>
                            <a href="<?= site_url('admin/laporan-stok') ?>">
                                <button type="button">Reset</button>
                            </a>

                            <a href="<?= site_url('admin/laporan-stok/export-excel') ?>" class="btn btn-success">📊
                                Export Excel</a>
                            <a href="<?= site_url('admin/laporan-stok/export-pdf') ?>" class="btn btn-danger">📄 Export
                                PDF</a>
                        </form>

                        <h4>Data Per Hari</h4>
                        <table>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Jumlah Keluar</th>
                                <th>Tanggal</th>
                            </tr>
                            <?php if (!empty($laporanHari)): ?>
                                <?php foreach ($laporanHari as $row): ?>
                                    <tr>
                                        <td><?= esc($row['nama_produk']) ?></td>
                                        <td><?= esc($row['jumlah_keluar']) ?></td>
                                        <td><?= esc($row['tgl_pembayaran']) ?></td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3">Tidak ada data</td>
                                </tr>
                            <?php endif ?>
                        </table>

                        <h4>Data Per Bulan</h4>
                        <table>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Jumlah Keluar</th>
                                <th>Bulan</th>
                            </tr>
                            <?php if (!empty($laporanBulan)): ?>
                                <?php foreach ($laporanBulan as $row): ?>
                                    <?php
                                    $parts = explode('-', $row['bulan']); // contoh: 2025-09
                                    $tahun = $parts[0] ?? '';
                                    $angkaBulan = str_pad($parts[1] ?? '', 2, '0', STR_PAD_LEFT);
                                    $namaBulan = $bulanIndo[$angkaBulan] ?? $row['bulan'];
                                    ?>
                                    <tr>
                                        <td><?= esc($row['nama_produk']) ?></td>
                                        <td><?= esc($row['jumlah_keluar']) ?></td>
                                        <td><?= $namaBulan . ' ' . $tahun ?></td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3">Tidak ada data</td>
                                </tr>
                            <?php endif ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?= $this->endSection(); ?>
    <?= $this->section('custom_js'); ?>
    <?= $this->endSection(); ?>
    <script>
        // Efek animasi kecil saat klik tombol
        document.querySelectorAll("button, .btn").forEach(btn => {
            btn.addEventListener("click", function () {
                this.style.transform = "scale(0.95)";
                setTimeout(() => this.style.transform = "scale(1)", 150);
            });
        });
    </script>
</body>

</html>