<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class roleController extends Controller
{
    public function index()
    {
        $data = DB::select("SELECT CONCAT ('ROL-', LPAD(idrole, 3, '0')) as kode_role, role.* 
                            FROM role 
                            ORDER BY idrole ASC");
        return view('role.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100',
        ]);

        try {
            $nextId = DB::selectOne("SELECT COALESCE(MAX(idrole), 0) + 1 AS id FROM role")->id;

            DB::insert("INSERT INTO role (idrole, nama_role) VALUES (?, ?)", [
                $nextId,$request->nama_role,
            ]);

            return redirect()->route('role.index')->with('success', 'Role berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal menambah role: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request, string$id)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100',
        ]);

        try {
            DB::update("UPDATE role SET nama_role = ? WHERE idrole = ?", [
                $request->nama_role,$id,
            ]);

            return redirect()->route('role.index')->with('success', 'Role berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal memperbarui role: ' . $e->getMessage()]);
        }
    }

    public function destroy(string $id)
    {
        try {
            DB::delete("DELETE FROM role WHERE idrole = ?", [$id]);

            return redirect()->route('role.index')->with('success', 'Role berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal menghapus role (kemungkinan sedang dipakai oleh user): ' . $e->getMessage()]);
        }
    }
}