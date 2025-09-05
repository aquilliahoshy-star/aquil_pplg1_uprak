<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Menampilkan daftar menu
    public function index()
    {
        $menus = Menu::all();
        return view('menus.index', compact('menus'));
    }

    // Form tambah menu
    public function create()
    {
        return view('menus.create');
    }

    // Simpan menu baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable',
        ]);

        // Simpan ke database dengan mapping ke kolom yang benar
        Menu::create([
            'name' => $request->nama,
            'category' => $request->kategori,
            'price' => $request->harga,
            'description' => $request->deskripsi,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan');
    }

    // Form edit menu
    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        return view('menus.edit', compact('menu'));
    }

    // Update menu
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable',
        ]);

        $menu = Menu::findOrFail($id);
        $menu->update([
            'name' => $request->nama,
            'category' => $request->kategori,
            'price' => $request->harga,
            'description' => $request->deskripsi,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui');
    }

    // Hapus menu
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        // Cek apakah menu sudah digunakan dalam pesanan
        if ($menu->orderItems()->count() > 0) {
            return redirect()->route('menus.index')->with('error', 'Menu tidak dapat dihapus karena sudah digunakan dalam pesanan');
        }

        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus');
    }
}
