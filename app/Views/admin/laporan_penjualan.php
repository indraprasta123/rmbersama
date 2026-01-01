<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
</head>
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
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

    .exsport {
        margin: 30px 0px;
        display: flex;
        gap: 10px;
    }

    /* Bungkus filter */
    .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 15px 0;
        align-items: center;
    }

    /* Style semua input */
    .filter-form input[type="text"],
    .filter-form input[type="date"],
    .filter-form input[type="month"],
    .filter-form input[type="number"] {
        padding: 6px 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 13px;
        background: #fff;
        transition: all 0.2s ease;
    }

    /* Fokus efek */
    .filter-form input:focus {
        border-color: #2980b9;
        box-shadow: 0 0 4px rgba(41, 128, 185, 0.3);
        outline: none;
    }

    /* Tombol */
    .filter-form button {
        padding: 6px 14px;
        border: none;
        border-radius: 6px;
        background: #27ae60;
        color: #fff;
        font-size: 13px;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .filter-form button:hover {
        background: #219150;
    }

    /* Tombol reset */
    .filter-form .btn-reset {
        background: #e74c3c;
        padding: 5px 10px;
        border-radius: 5px;
        color: white;
    }

    .filter-form .btn-reset:hover {
        background: #c0392b;
    }

    /* Style khusus input bulan */
    .filter-form input[type="month"] {
        padding: 6px 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 13px;
        background: #fff;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    /* Fokus efek */
    .filter-form input[type="month"]:focus {
        border-color: #2980b9;
        box-shadow: 0 0 4px rgba(41, 128, 185, 0.3);
        outline: none;
    }

    /* Ubah warna icon default (biar lebih serasi) */
    .filter-form input[type="month"]::-webkit-calendar-picker-indicator {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23888888' viewBox='0 0 24 24'%3E%3Cpath d='M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z'/%3E%3Cpath d='M7 10h5v5H7z'/%3E%3C/svg%3E") no-repeat center;
        background-size: 18px;
        color: transparent;
        /* hilangkan bawaan */
        opacity: 0.6;
        cursor: pointer;
    }

    .filter-form input[type="month"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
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
                        <li><a href="#"><i class="material-icons">radio_button_unchecked</i><span
                                    data-i18n="Contact">Data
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
                        <li class="active"><a class="active" href="<?= base_url('/admin/laporan-penjualan') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Search">Laporan
                                    Penjualan</span></a>
                        </li>
                        <li><a href="<?= base_url('/admin/laporan-stok') ?>"><i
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
                        <h4>Laporan Penjualan Produk</h4>
                        <?php
                        $queryString = http_build_query([
                            'nama_produk' => $namaProduk ?? '',
                            'tanggal' => $filterTanggal ?? '',
                            'bulan' => $filterBulan ?? '',
                            'tahun' => $filterTahun ?? ''
                        ]);
                        ?>

                        <div class="exsport" style="margin-bottom:10px;">
                            <a href="<?= base_url('admin/laporan-penjualan/excel?' . $queryString) ?>"
                                style="padding:6px 12px;background:#2980b9;color:#fff;text-decoration:none;border-radius:4px;">
                                Export Excel
                            </a>
                            <a href="<?= base_url('admin/laporan-penjualan/pdf?' . $queryString) ?>"
                                style="padding:6px 12px;background:#8e44ad;color:#fff;text-decoration:none;border-radius:4px;">
                                Export PDF
                            </a>
                        </div>
                        <form method="get" action="<?= base_url('admin/laporan-penjualan') ?>" class="filter-form">
                            <input type="text" name="nama_produk" placeholder="Nama Produk"
                                value="<?= esc($namaProduk) ?>">
                            <input type="date" name="tanggal" value="<?= esc($filterTanggal) ?>">
                            <input type="month" name="bulan" value="<?= esc($filterBulan) ?>">
                            <p>Bulan</p>
                            <input type="number" name="tahun" placeholder="Tahun (YYYY)"
                                value="<?= esc($filterTahun) ?>">
                            <button type="submit">Filter</button>
                            <a href="<?= base_url('admin/laporan-penjualan') ?>" class="btn-reset">Reset</a>
                        </form>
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
                                <?php if ($laporan): ?>
                                    <?php $no = 1;
                                    foreach ($laporan as $row): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= esc($row->nama_produk) ?></td>
                                            <td><?= esc($row->jumlah) ?></td>
                                            <td>Rp <?= number_format($row->harga, 0, ',', '.') ?></td>
                                            <td><?= date('d-m-Y H:i', strtotime($row->tanggal)) ?></td>
                                            <td><?= esc($row->nama_customer) ?></td>
                                            <td>Rp <?= number_format($row->total_harga, 0, ',', '.') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7">Tidak ada data.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?= $this->endSection(); ?>
    <?= $this->section('custom_js'); ?>
    <?= $this->endSection(); ?>
</body>

</html>