<?= $this->extend('/layouts/main'); ?>
<?= $this->section('content'); ?>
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
                    class="material-icons">content_paste</i><span class="menu-title" data-i18n="Pages">Pages</span></a>
            <div class="collapsible-body">
                <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                    <li class="active"><a class="active" href="#"><i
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
<div id="main">
    <div class="row">
        <div class="pt-3 pb-1" id="breadcrumbs-wrapper">
            <!-- Search for small screen-->
            <div class="container">
                <div class="row">
                    <div class="col s12 m6 l6">
                        <h5 class="breadcrumbs-title mt-0 mb-0"><span>Data Customer</span></h5>
                    </div>
                    <div class="col s12 m6 l6 right-align-md">
                        <ol class="breadcrumbs mb-0">
                            <li class="breadcrumb-item"><a href="index.html">Home</a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Form</a>
                            </li>
                            <li class="breadcrumb-item active"><a href="/dataCustomer">Kembali</a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="col s12">
            <div class="card-content">
                <form action="<?= base_url('/admin/dataCustomer/update/' . $user->id) ?>" method="post"
                    enctype="multipart/form-data">
                    <div class="card card card-default scrollspy">
                        <div class="card-content">
                            <h4 class="card-title">Form Edit Data Customer</h4>
                            <label>Username</label><br>
                            <input type="text" name="username" value="<?= esc($user->username) ?>" required><br>

                            <label>Nama</label><br>
                            <input type="text" name="nama" value="<?= esc($user->nama) ?>" required><br>

                            <label>Email</label><br>
                            <input type="email" name="email" value="<?= esc($user->email) ?>" required><br>

                            <label>No HP</label><br>
                            <input type="text" name="no_hp" value="<?= esc($user->no_hp) ?>" required><br>

                            <label>Alamat</label><br>
                            <textarea name="alamat" rows="4" required><?= esc($user->alamat) ?></textarea><br>

                            <label>Password (Kosongkan jika tidak diubah)</label><br>
                            <input type="password" name="password"><br>

                            <label>Foto Profil</label><br>
                            <?php if ($user->profil): ?>
                                <img src="<?= base_url('uploads/' . $user->profil) ?>" width="80"><br>
                            <?php endif ?>
                            <input type="file" name="profil" accept="image/*"><br><br>

                            <button class="btn cyan waves-effect waves-light right" type="submit">Submit
                                <i class="material-icons right">send</i></button>
                            <a href="<?= base_url('/admin/dataCustomer') ?>">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
<?= $this->section('custom_js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (session()->getFlashdata('error')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '<?= session()->getFlashdata('error') ?>'
        });
    </script>
<?php endif ?>

<?= $this->endSection(); ?>