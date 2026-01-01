<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <!-- <meta name="description"
        content="Materialize is a Material Design Admin Template,It's modern, responsive and based on Material Design by Google."> -->
    <!-- <meta name="keywords"
        content="materialize, admin template, dashboard template, flat admin template, responsive admin template, eCommerce dashboard, analytic dashboard"> -->
    <meta name="author" content="ThemeSelect">
    <title>Dashboard Admin RM Bersama</title>
    <link rel="apple-touch-icon" href="<?= base_url('RM-Bersama/public/images/logo/bersama.png') ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('RM-Bersama/public/images/logo/bersama.png') ?>">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- BEGIN: VENDOR CSS-->
    <link rel="stylesheet" type="text/css"
        href="<?= base_url('boostrap/assets/app-assets/vendors/vendors.min.css') ?>') ?>">
    <!-- END: VENDOR CSS-->
    <!-- BEGIN: Page Level CSS-->
    <link rel="stylesheet" type="text/css"
        href="<?= base_url('boostrap/assets/app-assets/css/themes/vertical-gradient-menu-template/materialize.css') ?>">
    <link rel="stylesheet" type="text/css"
        href="<?= base_url('boostrap/assets/app-assets/css/themes/vertical-gradient-menu-template/style.css') ?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('boostrap/assets/app-assets/css/pages/dashboard.css') ?>">
    <!-- END: Page Level CSS-->
    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="<?= base_url('boostrap/assets/app-assets/css/custom/custom.css') ?>">
    <!-- END: Custom CSS-->
</head>
<!-- END: Head-->
<style>
    #totalPendapatan {
        font-size: 2rem;
        font-weight: bold;
        color: #FFC107;
        text-align: center;
        margin-bottom: 20px;
    }

    h2 {
        font-size: 15px;
    }

    canvas {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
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
                    <ul class="navbar-list right">
                        <li><a class="waves-effect waves-block waves-light profile-button" href="javascript:void(0);"
                                data-target="profile-dropdown"><span class="avatar-status avatar-online"><img
                                        src="<?= base_url('boostrap/assets/app-assets/images/avatar/avatar-7.png') ?>"
                                        alt="avatar"><i></i></span></a></li>
                    </ul>
                    <!-- translation-button-->
                    <!-- notifications-dropdown-->
                    <!-- profile-dropdown-->
                    <ul class="dropdown-content" id="profile-dropdown">
                        <li><a class="grey-text text-darken-1" href="user-profile-page.html"><i
                                    class="material-icons">person_outline</i> Profile</a></li>
                        <?php if (session()->get('login')): ?>
                            <li>
                                <a class="grey-text text-darken-1" href="/logout"><i class="material-icons">keyboard_tab</i>
                                    Logout</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>
        </div>
    </header>
    <!-- END: Header-->
    <!-- BEGIN: SideNav-->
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
        <ul style="    display: flex; flex-direction: column; gap: 20px;margin-top: 40px;"
            class="sidenav sidenav-collapsible leftside-navigation collapsible sidenav-fixed menu-shadow" id="slide-out"
            data-menu="menu-navigation" data-collapsible="menu-accordion">
            <li class="active"><a class="active" href="#">
                    <span>Dashboard</span></a>
            </li>
            <li class="bold"><a class="collapsible-header waves-effect waves-cyan " href="JavaScript:void(0)"><i
                        class="material-icons">content_paste</i><span class="menu-title"
                        data-i18n="Pages">Pages</span></a>
                <div class="collapsible-body">
                    <ul class="collapsible collapsible-sub" data-collapsible="accordion">
                        <li><a href="<?= base_url('admin/dataCustomer') ?>"><i
                                    class="material-icons">radio_button_unchecked</i><span data-i18n="Contact">Data
                                    Customer</span></a>
                        </li>
                        <li><a href="<?= base_url('daftarMenu') ?>"><i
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
            <div class="col s12">
                <!-- Ringkasan Statistik -->
                <div class="row">
                    <div class="col s12 m6 l3">
                        <div class="card blue lighten-1 white-text center-align">
                            <div class="card-content">
                                <h5 class="white-text"><?= $totalTransaksiSukses ?></h5>
                                <p>Total Transaksi</p>
                            </div>
                        </div>
                    </div>

                    <div class="col s12 m6 l3">
                        <div class="card green lighten-1 white-text center-align">
                            <div class="card-content">
                                <h5 class="white-text"><?= $totalCustomer ?></h5>
                                <p>Total Customer</p>
                            </div>
                        </div>
                    </div>

                    <div class="col s12 m6 l3">
                        <div class="card orange lighten-1 white-text center-align">
                            <div class="card-content">
                                <h5 class="white-text">Rp<?= number_format($totalPendapatan, 0, ',', '.') ?></h5>
                                <p>Total Pendapatan</p>
                            </div>
                        </div>
                    </div>

                    <div class="col s12 m6 l3">
                        <div class="card red lighten-1 white-text center-align">
                            <div class="card-content">
                                <h5 class="white-text"><?= $totalSemuaMenu ?></h5>
                                <p>Total Semua Menu</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grafik Placeholder -->
                <div class="card">
                    <h2 style="padding-top: 20px; padding-left: 10px;">📈 Grafik Pendapatan</h2>
                    <div id="totalPendapatan">Total: Rp 0</div>
                    <canvas id="myChart" height="120"></canvas>
                </div>

                <!-- Tabel Transaksi Terakhir -->
                <div class="card">
                    <div class="card-content">
                        <span class="card-title">Transaksi Terbaru</span>
                        <table class="striped responsive-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama</th>
                                    <th>Metode</th>
                                    <th>Total</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transaksiTerbaru as $i => $t): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><?= esc($t->nama) ?></td>
                                        <td><?= strtoupper($t->metode_pembayaran) ?></td>
                                        <td>Rp<?= number_format($t->total_harga, 0, ',', '.') ?></td>
                                        <td><?= date('d-m-Y', strtotime($t->tgl_pembayaran)) ?></td>
                                        <td><?= ucfirst($t->status) ?></td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="content-overlay"></div>
            </div>
        </div>
    </div>
    <!-- END: Page Main-->

    <!-- BEGIN: Footer-->

    <footer class="page-footer footer footer-static footer-light navbar-border navbar-shadow">
        <div class="footer-copyright">
            <div class="container"><span>&copy; 2025 <a
                        href="http://themeforest.net/user/pixinvent/portfolio?ref=pixinvent"
                        target="_blank">Indraprasta</a> All rights reserved.</span><span
                    class="right hide-on-small-only">Design and Developed by <a
                        href="https://pixinvent.com/">Indraprasta</a></span></div>
        </div>
    </footer>

    <!-- END: Footer-->
    <!-- BEGIN VENDOR JS-->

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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data dari PHP
        const labels = <?= json_encode($bulan) ?>;          // Contoh: ['Januari', 'Februari', ...]
        const dataPendapatan = <?= json_encode($pendapatan) ?>;  // Contoh: [1000000, 1500000, ...]

        // Hitung total pendapatan
        const total = dataPendapatan.reduce((a, b) => a + b, 0);

        // Animasi angka total pendapatan
        let start = 0;
        const duration = 1500; // durasi animasi ms
        const increment = total / (duration / 16);

        function animateTotal() {
            start += increment;
            if (start >= total) start = total;
            document.getElementById("totalPendapatan").innerText = "Total: Rp " + Math.floor(start).toLocaleString('id-ID');
            if (start < total) requestAnimationFrame(animateTotal);
        }
        animateTotal();

        // Cari nilai max dan min untuk styling titik chart
        const maxValue = Math.max(...dataPendapatan);
        const minValue = Math.min(...dataPendapatan);

        // Buat chart dengan Chart.js
        new Chart(document.getElementById("myChart"), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan',
                    data: dataPendapatan,
                    borderColor: '#FFC107',
                    borderWidth: 3,
                    pointBackgroundColor: dataPendapatan.map(v =>
                        v === maxValue ? 'red' : v === minValue ? 'blue' : '#fff'
                    ),
                    pointBorderColor: '#FFC107',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 10,
                    fill: true,
                    backgroundColor: ctx => {
                        const gradient = ctx.chart.ctx.createLinearGradient(0, 0, 0, 300);
                        gradient.addColorStop(0, 'rgba(255, 193, 7, 0.3)');
                        gradient.addColorStop(1, 'rgba(255, 193, 7, 0)');
                        return gradient;
                    },
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        backgroundColor: '#fff',
                        titleColor: '#333',
                        bodyColor: '#000',
                        borderColor: '#FFC107',
                        borderWidth: 2,
                        displayColors: false,
                        callbacks: {
                            label: function (context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    },
                    legend: {
                        labels: {
                            color: '#333',
                            font: { weight: 'bold' }
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: function (value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    }
                }
            }
        });
    </script>
    <!-- END PAGE LEVEL JS-->
</body>

</html>