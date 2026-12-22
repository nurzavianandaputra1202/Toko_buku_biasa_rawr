<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class dashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Data Master
        $barangAktif = DB::selectOne("SELECT COUNT(*) AS total FROM v_barang WHERE status COLLATE utf8mb4_unicode_ci = 'aktif'")->total ?? 0;
        $vendorAktif = DB::selectOne("SELECT COUNT(*) AS total FROM v_vendor WHERE status COLLATE utf8mb4_unicode_ci = 'aktif'")->total ?? 0;
        $totalUser   = DB::selectOne("SELECT COUNT(*) AS total FROM v_user")->total ?? 0;

        // 2. Statistik Pengadaan (Proses + Diterima sebagian = belum selesai)
        $pengadaanProses  = DB::selectOne("
            SELECT COUNT(*) AS total FROM v_pengadaan 
            WHERE status_pengadaan COLLATE utf8mb4_unicode_ci IN ('Proses', 'Diterima sebagian')
        ")->total ?? 0;
        $pengadaanSelesai = DB::selectOne("
            SELECT COUNT(*) AS total FROM v_pengadaan 
            WHERE status_pengadaan COLLATE utf8mb4_unicode_ci = 'Selesai'
        ")->total ?? 0;

        // 3. Statistik Penerimaan (dari v_penerimaan)
        $totalPenerimaan      = DB::selectOne("SELECT COUNT(*) AS total FROM v_penerimaan")->total ?? 0;

        // 4. Statistik Penjualan (aman meskipun tabel penjualan masih kosong)
        $totalPenjualan      = DB::selectOne("SELECT COUNT(*) AS total FROM penjualan")->total ?? 0;

        // 5. 5 Pengadaan Terbaru & 5 Penerimaan Terbaru
        $pengadaanTerbaru  = DB::select("SELECT * FROM v_pengadaan ORDER BY waktu DESC, id DESC LIMIT 5");
        $penerimaanTerbaru = DB::select("SELECT * FROM v_penerimaan ORDER BY waktu DESC, id DESC LIMIT 5");

        return view('dashboard', compact(
            'barangAktif',
            'vendorAktif',
            'totalUser',
            'pengadaanProses',
            'pengadaanSelesai',
            'totalPenerimaan',
            'totalPenjualan',
            'pengadaanTerbaru',
            'penerimaanTerbaru'
        ));
    }
}