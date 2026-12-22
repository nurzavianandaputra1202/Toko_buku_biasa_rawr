<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class marginController extends Controller
{
    public function index()
    {
        $margins = DB::select("
            SELECT m.*, u.username AS nama
            FROM margin_penjualan m
            JOIN user u ON m.iduser = u.iduser
            ORDER BY m.status DESC, m.idmargin_penjualan DESC
        ");

        $marginAktif = collect($margins)->firstWhere('status', 1);

        // Ambil daftar user untuk pilihan dropdown
        $users = DB::select("SELECT iduser, username FROM user ORDER BY username ASC");

        return view('margin.index', compact('margins', 'marginAktif', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'iduser' => 'required|integer',
        ], [
            'persen.required' => 'Persentase margin wajib diisi.',
            'persen.numeric'  => 'Persentase harus berupa angka.',
            'persen.min'      => 'Margin minimal 0%.',
            'persen.max'      => 'Margin maksimal 100%.',
            'iduser.required' => 'User pembuat wajib dipilih.',
        ]);

        try {
            $result = DB::select("CALL sp_tambah_margin(?, ?)", [
                (float) $request->persen,
                (int) $request->iduser,
            ]);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $newId = $result[0]->idmargin ?? '';

        return redirect()->route('margin.index')
            ->with('success', "Margin baru ({$request->persen}%) berhasil diaktifkan (ID: #{$newId}).");
    }
}