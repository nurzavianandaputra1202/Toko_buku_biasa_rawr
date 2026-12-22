<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class vendorController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        if ($status === 'aktif') {
            $data = DB::select("SELECT * FROM v_vendor WHERE status COLLATE utf8mb4_unicode_ci = 'aktif' ORDER BY `no vendor` ASC");
        } elseif ($status === 'non aktif') {
            $data = DB::select("SELECT * FROM v_vendor WHERE status COLLATE utf8mb4_unicode_ci = 'non aktif' ORDER BY `no vendor` ASC");
        } else {
            $data = DB::select("SELECT * FROM v_vendor ORDER BY `no vendor` ASC");
        }

        return view('vendor.index', compact('data', 'status'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C,U',
            'status'      => 'required|in:0,1',
        ]);

        try {
            $nextId = DB::selectOne("SELECT COALESCE(MAX(idvendor), 0) + 1 AS id FROM vendor")->id;

            DB::insert("
                INSERT INTO vendor (idvendor, nama_vendor, badan_hukum, status) 
                VALUES (?, ?, ?, ?)
            ", [
                $nextId,
                $request->nama_vendor,
                $request->badan_hukum,
                (int) $request->status,
            ]);

            return redirect()->route('vendor.index')->with('success', 'Vendor berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal menambah vendor: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C,U',
            'status'      => 'required|in:0,1',
        ]);

        try {
            DB::update("
                UPDATE vendor 
                SET nama_vendor = ?, badan_hukum = ?, status = ? 
                WHERE idvendor = ?
            ", [
                $request->nama_vendor,
                $request->badan_hukum,
                (int) $request->status,
                $id,
            ]);

            return redirect()->route('vendor.index')->with('success', 'Vendor berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal memperbarui vendor: ' . $e->getMessage()]);
        }
    }

    public function destroy(string $id)
    {
       //
    }
}