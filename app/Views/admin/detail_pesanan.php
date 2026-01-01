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
                    <li><a href="/admin/dataCustomer"><i class="material-icons">radio_button_unchecked</i><span
                                data-i18n="Contact">Data
                                Customer</span></a>
                    </li>
                    <li><a href="<?= base_url('/daftarMenu') ?>"><i
                                class="material-icons">radio_button_unchecked</i><span data-i18n="Blog">Data Daftar
                                Menu</span></a>
                    </li>
                    <li class="active"><a class="active" href="<?= base_url('admin/pesanan') ?>"><i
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
            <div class="container">
                <div class="row">
                    <div class="col s12 m6 l6">
                        <h5 class="breadcrumbs-title mt-0 mb-0"><span>Data Pesanan</span></h5>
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
                <h4>Detail Pesanan</h4>

                <p><strong>Nama:</strong> <?= esc($transaksi->nama) ?></p>
                <p><strong>No HP:</strong> <?= esc($transaksi->no_hp) ?></p>
                <p><strong>Alamat:</strong> <?= esc($transaksi->alamat) ?></p>
                <p><strong>Tanggal Pesan:</strong> <?= date('d-m-Y H:i', strtotime($transaksi->tgl_pembayaran)) ?></p>
                <p><strong>Status:</strong> <?= ucfirst($transaksi->status) ?></p>
                <p><strong>Total Harga:</strong> Rp<?= number_format($transaksi->total_harga, 0, ',', '.') ?></p>
                <!-- 🔥 Foto bukti diterima -->
                <?php if (!empty($transaksi->foto_diterima)): ?>
                    <p><strong>Foto Bukti Diterima:</strong></p>
                    <img src="<?= base_url('uploads/bukti/' . $transaksi->foto_diterima) ?>" alt="Bukti Diterima"
                        width="250" style="border:1px solid #ddd; border-radius:8px; padding:4px;">
                <?php else: ?>
                    <p><strong>Foto Bukti Diterima:</strong> <span style="color:red;">Belum ada</span></p>
                <?php endif; ?>
                <hr>
                <h4>Detail Produk</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detail as $item): ?>
                            <tr>
                                <td><?= esc($item->nama_produk) ?></td>
                                <td><?= $item->jumlah ?></td>
                                <td>Rp<?= number_format($item->harga, 0, ',', '.') ?></td>
                                <td>Rp<?= number_format($item->subtotal, 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>

                <a href="<?= base_url('/admin/pesanan') ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>