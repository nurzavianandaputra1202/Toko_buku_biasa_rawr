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
        $result = DB::select("SELECT * FROM v_pengadaan WHERE id = ?", [$id]);
        $header = $result [0];

        if (!$header) {
            return redirect()->route('pengadaan.index')->withErrors(['error' => 'Data pengadaan tidak ditemukan.']);
        }

        $detail = DB::select("SELECT * FROM v_detail_pengadaan WHERE idpengadaan = ? ORDER BY iddetail_pengadaan ASC", [$id]);
        return view('pengadaan.show', compact('header', 'detail'));

    }

    public function batal($id){
    $data = DB::select("SELECT status_pengadaan FROM v_pengadaan WHERE id = ?", [$id]);

    if (empty($data)) {
        return back()->with('error', 'Pengadaan tidak ditemukan');
    }

    if ($data[0]->status_pengadaan !== 'Proses') {
        return back()->with('error', 'Hanya pengadaan berstatus Proses yang bisa dibatalkan');
    }
        DB::statement("CALL sp_batal_pengadaan(?)", [$id]);
    
        return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil dibatalkan');
    }

    public function edit(string $id)
    {
      
    }

    public function update(Request $request, string $id)
    {
        
    }

    public function destroy(string $id)
    {
       
    }
}