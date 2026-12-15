<?php

namespace App\Http\Controllers;

use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(): View
    {
        $kategori = KategoriMenu::orderBy('nama_kategori')->get();

        $menu = Menu::with('kategori')->orderBy('nama_menu')->get();

        return view('transaksi.index', compact('kategori', 'menu'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', 'exists:menu,id_menu'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:999'],
            'diskon' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'metode_bayar' => ['required', Rule::in(['tunai', 'qris'])],
            'bayar_tunai' => ['nullable', 'required_if:metode_bayar,tunai', 'integer', 'min:0', 'max:100000000'],
        ], [
            'items.required' => 'Keranjang masih kosong',
            'items.array' => 'Keranjang masih kosong',
            'items.min' => 'Keranjang masih kosong',
            'items.*.menu_id.required' => 'Menu tidak valid',
            'items.*.menu_id.integer' => 'Menu tidak valid',
            'items.*.menu_id.exists' => 'Menu tidak valid',
            'items.*.jumlah.required' => 'Jumlah harus bilangan bulat minimal 1',
            'items.*.jumlah.integer' => 'Jumlah harus bilangan bulat minimal 1',
            'items.*.jumlah.min' => 'Jumlah harus bilangan bulat minimal 1',
            'items.*.jumlah.max' => 'Jumlah maksimal 999 per menu',
            'diskon.integer' => 'Diskon harus berupa angka bulat',
            'diskon.min' => 'Diskon tidak boleh negatif',
            'diskon.max' => 'Diskon maksimal Rp 100.000.000',
            'metode_bayar.required' => 'Metode bayar wajib dipilih',
            'metode_bayar.in' => 'Metode bayar tidak valid',
            'bayar_tunai.required_if' => 'Uang yang diterima wajib diisi',
            'bayar_tunai.integer' => 'Uang yang diterima harus berupa angka bulat',
            'bayar_tunai.min' => 'Uang yang diterima tidak boleh negatif',
            'bayar_tunai.max' => 'Uang yang diterima maksimal Rp 100.000.000',
        ]);

        $jumlahPerMenu = [];
        foreach ($data['items'] as $item) {
            $idMenu = (int) $item['menu_id'];
            $jumlahPerMenu[$idMenu] = ($jumlahPerMenu[$idMenu] ?? 0) + (int) $item['jumlah'];
        }

        $daftarMenu = Menu::whereIn('id_menu', array_keys($jumlahPerMenu))->get()->keyBy('id_menu');

        $rincian = [];
        $subtotal = 0;
        foreach ($jumlahPerMenu as $idMenu => $jumlah) {
            if (! $daftarMenu->has($idMenu)) {
                throw ValidationException::withMessages(['items' => 'Menu tidak valid']);
            }

            if ($jumlah > 999) {
                throw ValidationException::withMessages(['items' => 'Jumlah maksimal 999 per menu']);
            }

            $harga = $daftarMenu[$idMenu]->harga;
            $subtotal += $harga * $jumlah;
            $rincian[] = [
                'menu_id' => $idMenu,
                'jumlah' => $jumlah,
                'harga_saat_transaksi' => $harga,
            ];
        }

        $diskon = (int) ($data['diskon'] ?? 0);
        if ($diskon > $subtotal) {
            throw ValidationException::withMessages(['diskon' => 'Diskon tidak boleh melebihi subtotal']);
        }

        $total = $subtotal - $diskon;
        $tunai = $data['metode_bayar'] === 'tunai';
        $bayarTunai = $tunai ? (int) $data['bayar_tunai'] : 0;

        if ($tunai && $bayarTunai < $total) {
            throw ValidationException::withMessages(['bayar_tunai' => 'Uang yang diterima kurang dari total']);
        }

        $transaksi = DB::transaction(function () use ($request, $data, $bayarTunai, $tunai, $total, $diskon, $rincian) {
            $transaksi = Transaksi::create([
                'kasir_id' => $request->user()->id,
                'tanggal' => now(),
                'metode_bayar' => $data['metode_bayar'],
                'bayar_tunai' => $bayarTunai,
                'bayar_qris' => $tunai ? 0 : $total,
                'total' => $total,
                'diskon' => $diskon,
            ]);

            $transaksi->detailTransaksi()->createMany($rincian);

            return $transaksi;
        });

        return redirect()->route('transaksi.struk', $transaksi)->with('success', 'Transaksi berhasil disimpan');
    }

    public function struk(Transaksi $transaksi): View
    {
        $transaksi->load(['kasir', 'detailTransaksi.menu']);

        $subtotal = $transaksi->detailTransaksi->sum(fn ($detail) => $detail->harga_saat_transaksi * $detail->jumlah);

        return view('transaksi.struk', compact('transaksi', 'subtotal'));
    }
}
