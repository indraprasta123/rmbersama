<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi - <?= esc($tanggal) ?></title>
</head>
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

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
                        <li class="active"><a class="active" href="<?= base_url('/laporan/penjualan/harian') ?>"><i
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
                        <h5>Detail Transaksi Tanggal <?= date('d-m-Y', strtotime($tanggal)) ?></h5>
                        <a href="<?= base_url('transaksiAdmin') ?>" class="btn">← Kembali</a>
                        <table border="1" cellpadding="10" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Customer</th>
                                    <th>Metode</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Bukti Transfer</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($transaksis) > 0): ?>
                                    <?php foreach ($transaksis as $i => $t): ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><?= esc($t->nama) ?></td>
                                            <td><?= strtoupper($t->metode_pembayaran) ?></td>
                                            <td>Rp<?= number_format($t->total_harga, 0, ',', '.') ?></td>
                                            <td><?= ucfirst($t->status) ?></td>
                                            <td>
                                                <?php if (!empty($t->bukti)): ?>
                                                    <a href="<?= base_url('uploads/bukti_transfer/' . $t->bukti) ?>"
                                                        target="_blank">Lihat Bukti</a>
                                                <?php else: ?>
                                                    <em>-</em>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" align="center">Tidak ada transaksi pada tanggal ini.</td>
                                    </tr>
                                <?php endif ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?= $this->endSection(); ?>
    <?= $this->section('custom_js'); ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if (session()->getFlashdata('success')): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Sukses',
                text: '<?= session()->getFlashdata('success') ?>',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    <?php endif ?>

    <?php if (session()->getFlashdata('error')): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= session()->getFlashdata('error') ?>',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    <?php endif ?>
    <?= $this->endSection(); ?>
</body>

</html>