<?php

namespace App\Http\Controllers\Admin;

use App\Models\MenuItem;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    // 1. LIHAT DATA (Read)
    public function index()
    {
        $menus = MenuItem::all();
        return view('admin.menu.index', compact('menus'));
    }

    // 2. TAMPILKAN FORM TAMBAH (Create)
    public function create()
    {
        return view('admin.menu.create');
    }

    // 3. SIMPAN DATA BARU (Store)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|integer',
            'image' => 'required',
        ]);

        MenuItem::create($request->all());

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    // 4. TAMPILKAN FORM EDIT (Edit) - PASTIKAN VARIABELNYA $menu
    public function edit(MenuItem $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    // 5. SIMPAN PERUBAHAN EDIT (Update) - PASTIKAN VARIABELNYA $menu
    public function update(Request $request, MenuItem $menu)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|integer',
            'image' => 'required',
        ]);

        $menu->update($request->all());

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui!');
    }

    // 6. HAPUS DATA (Delete) - PASTIKAN VARIABELNYA $menu
    public function destroy(MenuItem $menu)
    {
        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus!');
    }
}