<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class pengadaanController extends Controller
{
    public function index()
    {
        $data = DB::select("SELECT * FROM v_pengadaan ORDER BY id ASC");
        return view('pengadaan.index', compact('data'));
    }

    public function create()
    {
        $vendor = DB::select("SELECT * FROM vendor WHERE status = 1 ORDER BY nama_vendor ASC");
        $user   = DB::select("SELECT * FROM user ORDER BY username ASC");
        $barang = DB::select("
            SELECT b.*, s.nama_satuan 
            FROM barang b 
            JOIN satuan s ON b.idsatuan = s.idsatuan 
            WHERE b.status = 1
            ORDER BY b.nama ASC
        ");

        return view('pengadaan.create', compact('vendor', 'user', 'barang'));
    }

public function store(Request $request)
{
    $request->validate([
        'vendor_idvendor' => 'required|integer',
        'user_iduser'     => 'required|integer',
        'idbarang'        => 'required|array|min:1',
        'idbarang.*'      => 'required|integer',
        'jumlah'          => 'required|array|min:1',
        'jumlah.*'        => 'required|integer|min:1',
        ]);
        
    DB::transaction(function () use ($request) {
        $hasil = DB::select("CALL sp_buat_pengadaan(?, ?)", [
            (int) $request->user_iduser,
            (int) $request->vendor_idvendor,
            ]);
        $idPengadaan = $hasil[0]->idpengadaan;

        foreach ($request->idbarang as $i => $idBarang) {
            DB::statement("CALL sp_tambah_detail_pengadaan(?, ?, ?)", [
                $idPengadaan,
                (int) $idBarang,
                (int) $request->jumlah[$i],
                ]);
            }
    });

        return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil ditambahkan');
    }

    public function show (string $id){
        $header = DB::selectOne("SELECT * FROM v_pengadaan WHERE id = ?", [$id]);

        if (!$header) {
            return redirect()->route('pengadaan.index')->withErrors(['error' => 'Data pengadaan tidak ditemukan.']);
        }

        $detail = DB::select("SELECT * FROM v_detail_pengadaan WHERE idpengadaan = ? ORDER BY iddetail_pengadaan ASC", [$id]);
        return view('pengadaan.show', compact('header', 'detail'));
    }

    public function edit(string $id)
    {
        $pengadaan = DB::selectOne("SELECT * FROM pengadaan WHERE idpengadaan = ?", [$id]);
        $detail    = DB::select("SELECT * FROM detail_pengadaan WHERE idpengadaan = ?", [$id]);
        $vendor    = DB::select("SELECT * FROM vendor WHERE status IN ('1', 1, 'A')");
        $user      = DB::select("SELECT * FROM user");
        $barang    = DB::select("SELECT b.*, s.nama_satuan FROM barang b LEFT JOIN satuan s ON b.idsatuan = s.idsatuan WHERE b.status = 1");

        return view('pengadaan.edit', compact('pengadaan', 'detail', 'vendor', 'user', 'barang'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'vendor_idvendor' => 'required|integer',
            'user_iduser'     => 'required|integer',
            'status'          => 'required|string|max:1',
            'idbarang'        => 'required|array|min:1',
            'harga_satuan'    => 'required|array|min:1',
            'jumlah'          => 'required|array|min:1',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                DB::update("UPDATE pengadaan SET vendor_idvendor = ?, user_iduser = ?, status = ? WHERE idpengadaan = ?", [
                    $request->vendor_idvendor,
                    $request->user_iduser,
                    $request->status,
                    $id,
                ]);

                DB::delete("DELETE FROM detail_pengadaan WHERE idpengadaan = ?", [$id]);

                foreach ($request->idbarang as $i => $idBarang) {
                    DB::statement("CALL sp_tambah_detail_pengadaan(?, ?, ?, ?)", [
                        $id,
                        $idBarang,
                        (int) $request->harga_satuan[$i],
                        (int) $request->jumlah[$i],
                    ]);
                }
            });

            return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal update: ' . $e->getMessage()]);
        }
    }

    public function destroy(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                DB::delete("DELETE FROM detail_pengadaan WHERE idpengadaan = ?", [$id]);
                DB::delete("DELETE FROM pengadaan WHERE idpengadaan = ?", [$id]);
            });

            return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal hapus: ' . $e->getMessage()]);
        }
    }
}