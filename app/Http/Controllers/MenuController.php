<?php

namespace App\Http\Controllers;

use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $kategori = KategoriMenu::orderBy('nama_kategori')->get();

        $idKategori = $request->integer('kategori');
        $kategoriAktif = $idKategori ? KategoriMenu::find($idKategori) : null;

        $menu = Menu::with('kategori')
            ->when($kategoriAktif, fn ($query) => $query->where('id_kategori', $kategoriAktif->id_kategori))
            ->orderBy('nama_menu')
            ->get();

        return view('menu.index', compact('menu', 'kategori', 'kategoriAktif'));
    }

    public function create(): View
    {
        $kategori = KategoriMenu::orderBy('nama_kategori')->get();

        return view('menu.create', compact('kategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        Menu::create($this->validasi($request));

        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan');
    }

    public function edit(Menu $menu): View
    {
        $kategori = KategoriMenu::orderBy('nama_kategori')->get();

        return view('menu.edit', compact('menu', 'kategori'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $menu->update($this->validasi($request));

        return redirect()->route('menu.index')->with('success', 'Menu berhasil diupdate');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        if ($menu->detailTransaksi()->exists()) {
            return redirect()->route('menu.index')->with('error', 'Menu tidak dapat dihapus karena sudah pernah ditransaksikan');
        }

        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_menu' => ['required', 'string', 'max:100'],
            'id_kategori' => ['required', 'exists:kategori_menu,id_kategori'],
            'harga' => ['required', 'integer', 'min:1'],
        ], [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'nama_menu.max' => 'Nama menu maksimal 100 karakter.',
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists' => 'Kategori tidak valid.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka positif',
            'harga.min' => 'Harga harus berupa angka positif',
        ]);
    }
}
