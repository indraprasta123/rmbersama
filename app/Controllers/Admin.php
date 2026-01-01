<?php

namespace App\Controllers;
use App\Models\MakananModel;
use App\Models\MenuMinumanModel;
use App\Models\PaketAqiqahModel;
use App\Models\TransaksiModel;
use App\Models\UserLoginModel;
use App\Models\DaftarMenuModel;

class Admin extends BaseController
{
    public function dashboard()
    {
        $makananModel = new \App\Models\daftarMenuModel();
        $minumanModel = new \App\Models\MenuMinumanModel();
        $aqiqahModel = new \App\Models\PaketAqiqahModel();
        $transaksiModel = new \App\Models\TransaksiModel();
        $userModel = new \App\Models\UserLoginModel();

        // Hitung semua data menu
        $totalMakanan = $makananModel->countAll();
        $totalMinuman = $minumanModel->countAll();
        $totalAqiqah = $aqiqahModel->countAll();
        $totalSemuaMenu = $totalMakanan + $totalMinuman + $totalAqiqah;

        // Hitung transaksi sukses
        $totalTransaksiSukses = $transaksiModel->where('status', 'sukses')->countAllResults();

        // Hitung total pendapatan dari transaksi sukses
        $totalPendapatan = $transaksiModel->selectSum('total_harga')->where('status', 'sukses')->get()->getRow()->total_harga ?? 0;

        // Hitung total customer
        $totalCustomer = $userModel->countAll();

        // Ambil 5 transaksi terbaru
        $transaksiTerbaru = $transaksiModel->select('transaksi.*, userLogin.nama')
            ->join('userLogin', 'userLogin.id = transaksi.user_id')
            ->orderBy('transaksi.tgl_pembayaran', 'DESC')
            ->limit(5)
            ->get()
            ->getResult();

        // Data grafik pendapatan per bulan (transaksi sukses)
        $builder = $transaksiModel->select("MONTH(tgl_pembayaran) as bulan, SUM(total_harga) as pendapatan")
            ->where('status', 'sukses')
            ->groupBy('MONTH(tgl_pembayaran)')
            ->orderBy('MONTH(tgl_pembayaran)', 'ASC')
            ->get()
            ->getResult();

        $bulan = [];
        $pendapatan = [];

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        foreach ($builder as $row) {
            $bulan[] = $namaBulan[(int) $row->bulan];
            $pendapatan[] = (int) $row->pendapatan;
        }

        return view('admin/dashboard', [
            'totalMakanan' => $totalMakanan,
            'totalMinuman' => $totalMinuman,
            'totalAqiqah' => $totalAqiqah,
            'totalSemuaMenu' => $totalSemuaMenu,
            'totalTransaksiSukses' => $totalTransaksiSukses,
            'totalPendapatan' => $totalPendapatan,
            'totalCustomer' => $totalCustomer,
            'transaksiTerbaru' => $transaksiTerbaru,
            'bulan' => $bulan,
            'pendapatan' => $pendapatan
        ]);
    }

}