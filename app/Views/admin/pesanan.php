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
            <div class="card">
                <div class="card-content">
                    <form style="margin: 20px;" method="get" action="<?= base_url('/admin/pesanan') ?>"
                        class="mb-3 row g-2">
                        <div class="col-md-3">
                            <input type="text" name="q" class="form-control" placeholder="Cari nama atau produk..."
                                value="<?= esc($q) ?>">
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="sukses" <?= $status == 'sukses' ? 'selected' : '' ?>>Sukses</option>
                                <option value="gagal" <?= $status == 'gagal' ? 'selected' : '' ?>>Gagal</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="start" class="form-control" value="<?= esc($start) ?>">
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="end" class="form-control" value="<?= esc($end) ?>">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary">Filter</button>
                            <a href="<?= base_url('/admin/pesanan') ?>" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>No HP</th>
                                <th>Alamat</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Foto terima</th> <!-- 🔥 kolom baru -->
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($listTransaksi)): ?>
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($listTransaksi as $trx): ?>
                                    <tr>
                                        <td><?= esc($trx['nama']) ?></td>
                                        <td><?= esc($trx['no_hp']) ?></td>
                                        <td><?= esc($trx['alamat']) ?></td>
                                        <td><?= date('d-m-Y H:i', strtotime($trx['tgl_pembayaran'])) ?></td>
                                        <td>Rp<?= number_format($trx['total_harga'], 0, ',', '.') ?></td>
                                        <td>
                                            <span
                                                style="color:<?= $trx['status'] == 'sukses' ? 'green' : ($trx['status'] == 'pending' ? 'orange' : 'red') ?>">
                                                <?= ucfirst($trx['status']) ?>
                                            </span>
                                        </td>

                                        <!-- 🔥 Foto bukti diterima -->
                                        <td>
                                            <?php if (!empty($trx['foto_diterima'])): ?>
                                                <img src="<?= base_url('uploads/bukti/' . $trx['foto_diterima']) ?>"
                                                    alt="Bukti Diterima" width="80" style="border-radius:5px;">
                                            <?php else: ?>
                                                <span style="color:red;">Belum ada</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?= base_url('/admin/pesanan/detail/' . $trx['id']) ?>"
                                                class="btn btn-sm btn-info">Detail</a>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            <?php endif ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>