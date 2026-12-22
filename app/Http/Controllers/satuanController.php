<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class satuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');

        if ($status === 'aktif') {
            $data = DB::select("SELECT * FROM v_satuan WHERE status COLLATE utf8mb4_unicode_ci  = 'aktif'");
        } elseif ($status === 'non aktif') {
            $data = DB::select("SELECT * FROM v_satuan WHERE status COLLATE utf8mb4_unicode_ci = 'non aktif'");
        } else {
            $data = DB::select("SELECT * FROM v_satuan");
        }
        return view('satuan.index', compact('data', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status'      => 'required|in:0,1',
        ]);

        
            $nextId = DB::selectOne("SELECT COALESCE(MAX(idsatuan), 0) + 1 AS id FROM satuan")->id;

            DB::insert("INSERT INTO satuan (idsatuan, nama_satuan, status) VALUES (?, ?, ?)", [
                $nextId,
                $request->nama_satuan,
                $request->status,
            ]);

            return redirect()->route('satuan.index')->with('success', 'Satuan berhasil ditambahkan');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
        $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status'      => 'required|in:0,1',
        ]);

        
        DB::update("UPDATE satuan SET nama_satuan = ?, status = ? WHERE idsatuan = ?", [
            $request->nama_satuan,
            $request->status,
            $id,
        ]);

        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil diperbarui');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
            DB::delete("DELETE FROM satuan WHERE idsatuan = ?", [$id]);

            return redirect()->route('satuan.index')->with('success', 'Satuan berhasil dihapus');
        
    }
}
