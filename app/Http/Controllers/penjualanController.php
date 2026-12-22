<?php

namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;

    class PenjualanController extends Controller
    {
        public function index()
        {
            $penjualan = DB::select("
                SELECT * FROM v_penjualan
                ORDER BY id asc
            ");

            return view('penjualan.index', compact('penjualan'));
        }

        public function create()
        {
            $users = DB::select("SELECT * FROM v_user");

            $marginAktif = DB::selectOne("SELECT idmargin_penjualan, persen FROM margin_penjualan WHERE status = 1 LIMIT 1");

            $barangs = DB::select("SELECT * FROM v_stok WHERE stok_barang > 0 ORDER BY nama_barang");

            return view('penjualan.create', compact('users', 'marginAktif', 'barangs'));
        }

        public function store(Request $request)
        {
            $request->validate([
                'iduser'           => 'required|integer',
                'items'            => 'required|array|min:1',
                'items.*.idbarang' => 'required|integer',
                'items.*.jumlah'   => 'required|integer|min:1',
            ]);

            $margin = DB::selectOne("SELECT idmargin_penjualan, persen FROM margin_penjualan WHERE status = 1 LIMIT 1");
            if (!$margin) {
                return back()->withInput()->with('error', 'Belum ada margin aktif. Tambahkan margin terlebih dahulu.');
            }

            $diminta = [];
            foreach ($request->items as $item) {
                $id = (int) $item['idbarang'];
                $diminta[$id] = ($diminta[$id] ?? 0) + (int) $item['jumlah'];
            }

            foreach ($diminta as $idBarang => $jumlah) {
                $barang = DB::selectOne("SELECT * FROM v_stok WHERE idbarang = ?", [$idBarang]);

                if (!$barang) {
                    return back()->withInput()->with('error', 'Ada barang yang tidak ditemukan atau tidak aktif.');
                }
                if ($barang->stok_barang <= 0) {
                    return back()->withInput()->with('error', 'Stok ' . $barang->nama_barang . ' habis.');
                }
                if ($jumlah > $barang->stok_barang) {
                    return back()->withInput()->with('error',
                        'Jumlah ' . $barang->nama_barang . ' melebihi stok (tersedia ' . $barang->stok_barang . ').');
                }
            }

            try {
                DB::beginTransaction();

                $hasil = DB::select("CALL sp_tambah_penjualan(?)", [(int) $request->iduser]);
                $idPenjualan = $hasil[0]->idpenjualan;

                foreach ($request->items as $item) {
                    DB::statement("CALL sp_tambah_detail_penjualan(?, ?, ?)", [
                        $idPenjualan,
                        (int) $item['idbarang'],
                        (int) $item['jumlah'],
                    ]);
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Gagal menyimpan penjualan: ' . $e->getMessage());
            }

            return redirect()->route('penjualan.index')
                ->with('success', "Transaksi penjualan #{$idPenjualan} berhasil disimpan.");
        }

        public function show($id)
        {
            $penjualan = DB::selectOne("SELECT * FROM v_penjualan WHERE id = ?", [$id]);

            if (!$penjualan) {
                return redirect()->route('penjualan.index')->with('error', 'Data penjualan tidak ditemukan.');
            }

            $details = DB::select("SELECT * FROM v_detail_penjualan WHERE idpenjualan = ?", [$id]);

            return view('penjualan.show', compact('penjualan', 'details'));
        }
    }