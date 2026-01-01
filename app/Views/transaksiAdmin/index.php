<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="author" content="ThemeSelect">
<link rel="apple-touch-icon" href="<?= base_url('RM-Bersama/public/images/logo/bersama.png') ?>">
<link rel="shortcut icon" type="image/x-icon" href="<?= base_url('RM-Bersama/public/images/logo/bersama.png') ?>">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<!-- BEGIN: VENDOR CSS-->
<link rel="stylesheet" type="text/css" href="<?= base_url('boostrap/assets/app-assets/vendors/vendors.min.css') ?>">
<link rel="stylesheet" type="text/css"
    href="<?= base_url('boostrap/assets/app-assets/vendors/flag-icon/css/flag-icon.min.css') ?>">
<link rel="stylesheet" type="text/css"
    href="<?= base_url('boostrap/assets/app-assets/vendors/data-tables/css/jquery.dataTables.min.css') ?>">
<link rel="stylesheet" type="text/css"
    href="<?= base_url('boostrap/assets/app-assets/vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') ?>">
<link rel="stylesheet" type="text/css"
    href="<?= base_url('boostrap/assets/app-assets/vendors/data-tables/css/select.dataTables.min.css') ?>">
<!-- END: VENDOR CSS-->
<!-- BEGIN: Page Level CSS-->
<link rel="stylesheet" type="text/css"
    href="<?= base_url('boostrap/assets/app-assets/css/themes/vertical-gradient-menu-template/materialize.css') ?>">
<link rel="stylesheet" type="text/css"
    href="<?= base_url('boostrap/assets/app-assets/css/themes/vertical-gradient-menu-template/style.css') ?>">
<link rel="stylesheet" type="text/css" href="<?= base_url('boostrap/assets/app-assets/css/pages/data-tables.css') ?>">
<!-- END: Page Level CSS-->
<!-- BEGIN: Custom CSS-->
<link rel="stylesheet" type="text/css" href="<?= base_url('boostrap/assets/app-assets/css/custom/custom.css') ?>">
<!-- END: Custom CSS-->
</head>
<!-- END: Head-->
<style>
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 20px;
        font-family: 'Roboto', sans-serif;
    }

    .pagination a {
        background: transparent;
        padding: 4px 12px;
    }

    .pagination li.active {
        background-color: #2196f3;
        height: 100%;
    }

    .pagination-wrapper nav {
        background: unset;
        box-shadow: unset;
    }

    .pagination-wrapper ul {
        list-style: none;
        padding: 0;
        display: flex;
        gap: 8px;
    }

    .pagination-wrapper ul li {
        display: inline-block;
    }

    .pagination-wrapper ul li a,
    .pagination-wrapper ul li span {
        display: block;
        padding: 8px 14px;
        border-radius: 5px;
        border: 1px solid #6a5acd;
        /* warna ungu lembut */
        color: #6a5acd;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.3s, color 0.3s;
    }

    .pagination-wrapper ul li a:hover {
        background-color: #2196f3;
        color: #fff;
    }

    .pagination-wrapper ul li.active span {
        background-color: #6a5acd;
        color: #fff;
        border-color: #6a5acd;
        font-weight: 700;
    }

    .pagination-wrapper ul li.disabled span {
        color: #ccc;
        border-color: #eee;
        cursor: not-allowed;
    }

    .file-input {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }

    .file-input__input {
        width: 0.1px;
        height: 0.1px;
        opacity: 0;
        overflow: hidden;
        position: absolute;
        z-index: -1;
    }

    .file-input__label {
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 600;
        color: #fff;
        font-size: 14px;
        padding: 10px 12px;
        background-color: #4245a8;
        box-shadow: 0px 0px 2px rgba(0, 0, 0, 0.25);
    }

    .file-input__label svg {
        height: 16px;
        margin-right: 4px;
    }

    /* Style Search Box */
    .dataTables_wrapper .dataTables_filter {
        text-align: left;
    }

    .dataTables_filter input {
        width: 300px;
        padding: 8px 12px;
        border-radius: 20px;
        border: 1px solid #ccc;
        transition: 0.3s;
        font-size: 14px;
    }

    .dataTables_filter input:focus {
        border-color: #4245a8;
        box-shadow: 0 0 8px rgba(66, 69, 168, 0.5);
        outline: none;
    }

    /* Style pagination buttons */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        display: none;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        display: none;
    }

    table.dataTable {
        border-collapse: collapse;
    }

    table.dataTable tbody th,
    table.dataTable tbody td {
        padding: 20px 10px;
    }
</style>

<body
    class="vertical-layout page-header-light vertical-menu-collapsible vertical-gradient-menu preload-transitions 2-columns   "
    data-open="click" data-menu="vertical-gradient-menu" data-col="2-columns">

    <!-- BEGIN: Header-->
    <header class="page-topbar" id="header">
        <div class="navbar navbar-fixed">
            <nav class="navbar-main navbar-color nav-collapsible sideNav-lock navbar-light">
                <div class="nav-wrapper">
                    <div class="header-search-wrapper hide-on-med-and-down"><span style="color: black;">RM.
                            BERSAMA</span>
                    </div>
                    
                    <!-- translation-button-->
                    <!-- notifications-dropdown-->
                    <!-- profile-dropdown-->
                    <ul class="dropdown-content" id="profile-dropdown">
                    </ul>
                </div>
            </nav>
        </div>
    </header>
    <!-- END: Header-->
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
                        <li><a href="/admin/dataCustomer"><i class="material-icons">radio_button_unchecked</i><span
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
                        <li class="active"><a class="active" href="<?= base_url('transaksiAdmin') ?>"><i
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
            <li><a href="<?= base_url('/logout') ?>"><i style="color: white;"
                                    class="material-icons">keyboard_tab</i> Logout</a></li>
        </ul>
        <div class="navigation-background"></div><a
            class="sidenav-trigger btn-sidenav-toggle btn-floating btn-medium waves-effect waves-light hide-on-large-only"
            href="#" data-target="slide-out"><i class="material-icons">menu</i></a>
    </aside>
    <div style="margin-top: 30px;" id="main">
        <div class="col s12" style="padding: 0px 10px;" >
            <div class="card">
                <div class="card-content">
                    <span>Data Transaksi Pengguna</span>
                    <div class="col s12">
                        <table id="transaksiTable" style="margin: 20px;" border="1" cellpadding="10" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama User</th>
                                <th>Nama Rekening</th>
                                <th>Nama Bank</th>
                                <th>Metode</th>
                                <th>Total</th>
                                <th>Tanggal Pembayaran</th>
                                <th>Bukti Transfer</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($transaksis) > 0): ?>
                                <?php foreach ($transaksis as $index => $transaksi): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= esc($transaksi->nama) ?></td>

                                        <td>
                                            <?= ($transaksi->metode_pembayaran == 'cod') ? '-' : esc($transaksi->nama_rekening ?? '-') ?>
                                        </td>
                                        <td>
                                            <?= ($transaksi->metode_pembayaran == 'cod') ? '-' : esc($transaksi->transfer_ke ?? '-') ?>
                                        </td>
                                        <td><?= esc(strtoupper($transaksi->metode_pembayaran)) ?></td>
                                        <td>Rp<?= number_format($transaksi->total_harga, 0, ',', '.') ?></td>
                                        <td>
                                            <?php if ($transaksi->metode_pembayaran == 'cod'): ?>
                                                <?= date('d-m-Y', strtotime($transaksi->tgl_pembayaran)) ?>
                                            <?php else: ?>
                                                <?= isset($transaksi->tanggal_transfer) ? date('d-m-Y', strtotime($transaksi->tanggal_transfer)) : '-' ?>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($transaksi->metode_pembayaran == 'cod' && empty($transaksi->bukti)): ?>
                                                <form action="<?= base_url('/transaksiAdmin/uploadBukti/' . $transaksi->id) ?>"
                                                    method="post" enctype="multipart/form-data">
                                                    <div class="file-input">
                                                        <input type="file" name="bukti" id="file-input" class="file-input__input" />
                                                        <label class="file-input__label" for="file-input">
                                                            <span>Upload file</span></label>
                                                        <button class="btn" type="submit">Upload</button>
                                                    </div>
                                                </form>
                                            <?php elseif (!empty($transaksi->bukti)): ?>
                                                <a href="<?= base_url('uploads/bukti_transfer/' . $transaksi->bukti) ?>"
                                                    target="_blank">Lihat
                                                    Bukti</a>
                                                <?php if (!empty($transaksi->bukti_ulang)): ?>
                                                    <br>
                                                    <a href="<?= base_url('uploads/bukti_transfer/' . $transaksi->bukti_ulang) ?>"
                                                        target="_blank">Lihat Bukti Ulang</a>
                                                <?php endif; ?>
                                            <?php elseif (!empty($transaksi->konfirmasi) && !empty($transaksi->konfirmasi->bukti)): ?>
                                                <a href="<?= base_url('uploads/bukti_transfer/' . $transaksi->konfirmasi->bukti) ?>"
                                                    target="_blank">Lihat Bukti</a>
                                            <?php else: ?>
                                                <em>Belum Dikirim</em>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?= esc(ucfirst($transaksi->status)) ?>
                                        </td>
                                        <td>
                                            <?php if ($transaksi->status == 'sukses'): ?>
                                                <span><?= ucfirst($transaksi->status) ?></span>
                                            <?php else: ?>
                                                <?php if ($transaksi->status !== 'sukses'): ?>
                                                    <form action="<?= base_url('/transaksiAdmin/ubahStatus/' . $transaksi->id) ?>"
                                                        method="post">
                                                        <select name="status">
                                                            <option value="pending" <?= $transaksi->status == 'pending' ? 'selected' : '' ?>>
                                                                Pending</option>
                                                            <option value="sukses" <?= $transaksi->status == 'sukses' ? 'selected' : '' ?>>
                                                                Sukses</option>
                                                            <option value="gagal" <?= $transaksi->status == 'gagal' ? 'selected' : '' ?>>Gagal
                                                            </option>
                                                        </select>
                                                        <br>
                                                        <textarea name="catatan_admin"
                                                            placeholder="Isi alasan jika gagal"><?= esc($transaksi->catatan_admin ?? '') ?></textarea>
                                                        <button class="btn" type="submit">Ubah</button>
                                                    </form>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                            <a href="<?= base_url('/transaksiAdmin/cetak/' . $transaksi->id) ?>" class="btn-cetak"
                                                target="_blank">Cetak Nota</a>

                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" align="center">Belum ada transaksi</td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </div>
                    </table>
                    <div class="pagination-wrapper">
                        <li>
                            <?= $pager->links() ?>
                        </li>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SweetAlert CDN -->
    <!-- JS Vendor & Theme -->
    <script src="<?= base_url('boostrap/assets/app-assets/js/vendors.min.js') ?>"></script>
    <script
        src="<?= base_url('boostrap/assets/app-assets/vendors/data-tables/js/jquery.dataTables.min.js') ?>"></script>
    <script
        src="<?= base_url('boostrap/assets/app-assets/vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') ?>"></script>
    <script
        src="<?= base_url('boostrap/assets/app-assets/vendors/data-tables/js/dataTables.select.min.js') ?>"></script>

    <script src="<?= base_url('boostrap/assets/app-assets/js/plugins.js') ?>"></script>
    <script src="<?= base_url('boostrap/assets/app-assets/js/search.js') ?>"></script>
    <script src="<?= base_url('boostrap/assets/app-assets/js/custom/custom-script.js') ?>"></script>
    <script src="<?= base_url('boostrap/assets/app-assets/js/scripts/data-tables.js') ?>"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function () {
            $('#transaksiTable').DataTable({
                "pagingType": "simple_numbers",
                "language": {
                    "paginate": {
                        "previous": "<",
                        "next": ">"
                    },
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data tidak ditemukan",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data tersedia",
                    "infoFiltered": "(disaring dari _MAX_ total data)"
                },
                "responsive": true,
                "autoWidth": false,
                "lengthMenu": [5, 10, 25, 50],
                "pageLength": 10
            });
        });

        <?php if (session()->getFlashdata('swal_success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= session()->getFlashdata('swal_success') ?>',
                timer: 2500,
                showConfirmButton: false
            });
        <?php elseif (session()->getFlashdata('swal_error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= session()->getFlashdata('swal_error') ?>',
                timer: 2500,
                showConfirmButton: false
            });
        <?php endif; ?>
    </script>
</body>

</html>