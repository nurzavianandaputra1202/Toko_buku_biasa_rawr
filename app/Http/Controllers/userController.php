<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class userController extends Controller
{
    public function index()
    {
        $data = DB::select("SELECT * FROM v_user ORDER BY `no_user` ASC");
        $role = DB::select("SELECT * FROM role ORDER BY idrole ASC");

        return view('user.index', compact('data', 'role'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'required|string|min:4',
            'idrole'   => 'required|integer',
        ]);

        try {
            $nextId = DB::selectOne("SELECT COALESCE(MAX(iduser), 0) + 1 AS id FROM `user`")->id;

            DB::insert("
                INSERT INTO `user` (iduser, username, password, idrole) 
                VALUES (?, ?, ?, ?)
            ", [
                $nextId,
                $request->username,
                Hash::make($request->password),
                (int) $request->idrole,
            ]);

            return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal menambah user: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'nullable|string|min:4',
            'idrole'   => 'required|integer',
        ]);

        try {
            if ($request->filled('password')) {
                DB::update("
                    UPDATE `user` 
                    SET username = ?, password = ?, idrole = ? 
                    WHERE iduser = ?
                ", [
                    $request->username,
                    Hash::make($request->password),
                    (int) $request->idrole,
                    $id,
                ]);
            } else {
                DB::update("
                    UPDATE `user` 
                    SET username = ?, idrole = ? 
                    WHERE iduser = ?
                ", [
                    $request->username,
                    (int) $request->idrole,
                    $id,
                ]);
            }

            return redirect()->route('user.index')->with('success', 'User berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal memperbarui user: ' . $e->getMessage()]);
        }
    }

    public function destroy(string $id)
    {
        try {
            DB::delete("DELETE FROM `user` WHERE iduser = ?", [$id]);

            return redirect()->route('user.index')->with('success', 'User berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal menghapus user (kemungkinan sudah dipakai di transaksi): ' . $e->getMessage()]);
        }
    }
}