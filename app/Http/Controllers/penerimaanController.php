<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class penerimaanController extends Controller

{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $antrean = DB::select("SELECT * FROM v_antrean_penerimaan ORDER BY id ASC");
        $penerimaan = DB::select("SELECT * FROM v_penerimaan ORDER BY waktu ASC");

        return view('penerimaan.index', compact('antrean', 'penerimaan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $pengadaan = DB::select("SELECT * FROM v_antrean_penerimaan WHERE id = ?", [$id]);

        if (empty($pengadaan)) {
            return redirect()->route('penerimaan.index')
                ->with('error', 'Pengadaan tidak ditemukan atau sudah tidak menunggu barang');
        }

        $barang = DB::select("SELECT * FROM v_sisa_penerimaan WHERE idpengadaan = ? AND sisa > 0", [$id]);
        $user   = DB::select("SELECT * FROM user ORDER BY username ASC");

        return view('penerimaan.create', [
            'pengadaan' => $pengadaan[0],
            'barang'    => $barang,
            'user'      => $user,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id)
    {
            $request->validate([
            'iduser'     => 'required|integer',
            'idbarang'   => 'required|array|min:1',
            'idbarang.*' => 'required|integer',
            'jumlah'     => 'required|array',
            'jumlah.*'   => 'nullable|integer|min:0',
            'harga'      => 'required|array',
            'harga.*'    => 'nullable|integer|min:0',
        ]);

        // Pengadaan harus masih menunggu barang
        $pengadaan = DB::select("SELECT id FROM v_antrean_penerimaan WHERE id = ?", [$id]);
        if (empty($pengadaan)) {
            return redirect()->route('penerimaan.index')
                ->with('error', 'Pengadaan tidak ditemukan atau sudah tidak menunggu barang');
        }

        // Sisa dibaca ulang dari database, bukan dari form
        $sisaBarang = [];
        foreach (DB::select("SELECT idbarang, nama_barang, sisa FROM v_sisa_penerimaan WHERE idpengadaan = ?", [$id]) as $s) 
        {
            $sisaBarang[$s->idbarang] = $s;
        }

        $items = [];
        foreach ($request->idbarang as $i => $idBarang) {
            $jumlah = (int) ($request->jumlah[$i] ?? 0);
            if ($jumlah <= 0) {
                continue;
            }

            if (!isset($sisaBarang[$idBarang])) {
                return back()->withInput()->with('error', 'Ada barang yang tidak termasuk dalam pengadaan ini');
            }

            if ($jumlah > $sisaBarang[$idBarang]->sisa) {
                return back()->withInput()->with('error',
                    'Jumlah ' . $sisaBarang[$idBarang]->nama_barang . ' melebihi sisa (' . $sisaBarang[$idBarang]->sisa . ')');
            }

            $items[] = [
                'idbarang' => (int) $idBarang,
                'jumlah'   => $jumlah,
                'harga'    => (int) ($request->harga[$i] ?? 0),
            ];
        }

        if (empty($items)) {
            return back()->withInput()->with('error', 'Isi jumlah minimal pada satu barang');
        }

        try {
            DB::transaction(function () use ($id, $request, $items) {
                $hasil = DB::select("CALL sp_buat_penerimaan(?, ?)", [(int) $id, (int) $request->iduser]);
                $idPenerimaan = $hasil[0]->idpenerimaan;

                foreach ($items as $item) {
                    DB::statement("CALL sp_tambah_detail_penerimaan(?, ?, ?, ?)", [
                        $idPenerimaan, $item['idbarang'], $item['jumlah'], $item['harga'],
                    ]);
                }
            });
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('penerimaan.index')->with('success', 'Penerimaan barang berhasil disimpan');
        }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $result = DB::select("SELECT * FROM v_penerimaan WHERE id = ?", [$id]);
        $header = $result[0] ?? null;

        if (!$header) {
            return redirect()->route('penerimaan.index')->withErrors(['error' => 'Data penerimaan tidak ditemukan.']);
        }

        $detail = DB::select("SELECT * FROM v_detail_penerimaan WHERE idpenerimaan = ? ORDER BY id ASC", [$id]);

        return view('penerimaan.show', compact('header', 'detail'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function tutup($id)
    {
        $data = DB::select("SELECT status_pengadaan FROM v_pengadaan WHERE id = ?", [$id]);

        if (empty($data)) {
            return back()->with('error', 'Pengadaan tidak ditemukan');
        }

        if ($data[0]->status_pengadaan !== 'Diterima sebagian') {
            return back()->with('error', 'Hanya pengadaan yang sudah menerima sebagian barang yang bisa ditutup');
        }

        try {
            DB::statement("CALL sp_tutup_pengadaan(?)", [$id]);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('penerimaan.index')->with('success', 'Pengadaan berhasil ditutup');
    }
}
