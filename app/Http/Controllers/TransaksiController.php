<?php

namespace App\Http\Controllers;

use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(): View
    {
        $kategori = KategoriMenu::orderBy('nama_kategori')->get();

        $menu = Menu::with('kategori')->orderBy('nama_menu')->get();

        return view('transaksi.index', compact('kategori', 'menu'));
    }
}
