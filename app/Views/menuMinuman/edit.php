<!DOCTYPE html>
<html lang="en">

<head>
    <title>Edit Data Daftar Menu Minuman</title>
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
            <li class="active bold"><a class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)"><i
                        class="material-icons">content_paste</i><span class="menu-title"
                        data-i18n="Pages">Pages</span></a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li><a href="<?= base_url('admin/data_customer') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Contact">Data
                                    Customer</span></a>
                        </li>
                        <li class="active"><a class="active" href=""><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Blog">Data Daftar
                                    Menu</span></a>
                        </li>
                        <li><a href="<?= base_url('admin/data_pesanan') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Search">Data
                                    Pesanan</span></a>
                        </li>
                        <li><a href="<?= base_url('admin/data_transaksi') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Knowledge">Data
                                    Transaksi</span></a>
                        </li>
                        <li><a href="<?= base_url('admin/dataStok') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Knowledge">Data
                                    Stok</span></a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="bold"><a class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)"><i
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
    <!-- END: SideNav-->

    <!-- BEGIN: Page Main-->

    <div id="main">
        <div class="row">
            <div class="pt-3 pb-1" id="breadcrumbs-wrapper">
                <!-- Search for small screen-->
                <div class="container">
                    <div class="row">
                        <div class="col s12 m6 l6">
                            <h5 class="breadcrumbs-title mt-0 mb-0"><span>Data Daftar Menu</span></h5>
                        </div>
                        <div class="col s12 m6 l6 right-align-md">
                            <ol class="breadcrumbs mb-0">
                                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a>
                                </li>
                                <li class="breadcrumb-item"><a href="#">Table</a>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col s12">
                <div class="container">
                    <div class="card-content">
                        <form action="/menuMinuman/update/<?= $menuMinuman->id; ?>" method="post"
                            enctype="multipart/form-data">
                            <? csrf_field(); ?>
                            <div class="card card card-default scrollspy">
                                <div class="card-content">
                                    <h4 class="card-title">Form Edit Data Daftar Menu Makanan</h4>
                                    <?php if (session()->getFlashdata('sukses')): ?>
                                        <div class="alert">
                                            <?php echo session()->getFlashdata('sukses'); ?>
                                        </div>
                                    <?php endif ?>
                                    <?php if (session()->getFlashdata('gagal')): ?>
                                        <div class="alert">
                                            <?php echo session()->getFlashdata('gagal'); ?>
                                        </div>
                                    <?php endif ?>
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <input type="text" name="nama_menuMinuman" id="fn"
                                                value="<?= $menuMinuman->nama_menuMinuman; ?>">
                                            <label for="" class="">Name Menu</label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <input id="email" type="number" name="harga_minuman"
                                                value="<?= $menuMinuman->harga_minuman; ?>">
                                            <label for="" class="">Harga</label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <textarea class="materialize-textarea" id="menu_descMinuman" type="text"
                                                name="menu_descMinuman"
                                                value="<?= $menuMinuman->menu_descMinuman; ?>"></textarea>
                                            <label for="" class="">Deskripsi</label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <label for="">Foto Menu</label>
                                            <?php if ($menuMinuman->foto_minuman): ?>
                                                <img style="width: 200px;"
                                                    src="<?= site_url(); ?>uploads/<?= $menuMinuman->foto_minuman; ?>"
                                                    alt="">
                                            <?php endif ?>
                                            <input type="file" name="file_foto">
                                            <input type="hidden" name="foto_lama"
                                                value="<?= $menuMinuman->foto_minuman; ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <button class="btn cyan waves-effect waves-light right" type="submit"
                                                name="action">Submit
                                                <i class="material-icons right">send</i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="content-overlay"></div>
            </div>
        </div>
    </div>
    <footer class="page-footer footer footer-static footer-light navbar-border navbar-shadow">
        <div class="footer-copyright">
            <div class="container"><span>&copy; 2025 <a
                        href="http://themeforest.net/user/pixinvent/portfolio?ref=pixinvent"
                        target="_blank">Indraprasta</a> All rights reserved.</span><span
                    class="right hide-on-small-only">Design and Developed by <a
                        href="https://pixinvent.com/">Indraprasta</a></span></div>
        </div>
    </footer>
    <?= $this->endSection() ?>
</body>

</html>

</html> -->