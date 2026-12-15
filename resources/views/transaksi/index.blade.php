@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 fw-bold mb-0">Transaksi</h1>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="nav nav-pills filter-kategori gap-2 mb-3" id="filterKategori">
                <button type="button" class="nav-link active" data-kategori="semua" aria-pressed="true">Semua</button>
                @foreach ($kategori as $item)
                    <button type="button" class="nav-link" data-kategori="{{ $item->id_kategori }}" aria-pressed="false">{{ $item->nama_kategori }}</button>
                @endforeach
            </div>

            @if ($menu->isEmpty())
                <div class="card-panel text-center text-body-secondary py-5">Belum ada menu.</div>
            @else
                <div class="row row-cols-2 row-cols-md-3 g-3" id="daftarMenu">
                    @foreach ($menu as $item)
                        <div class="col" data-kategori="{{ $item->id_kategori }}">
                            <button type="button" class="kartu-menu w-100 h-100" data-id="{{ $item->id_menu }}">
                                <span class="d-block fw-semibold">{{ $item->nama_menu }}</span>
                                <span class="badge badge-kategori mt-2">{{ $item->kategori->nama_kategori }}</span>
                                <span class="d-block harga-menu mt-2">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                            </button>
                        </div>
                    @endforeach
                </div>
                <div class="card-panel text-center text-body-secondary py-5 d-none" id="menuKosongKategori">Belum ada menu di kategori ini.</div>
            @endif
        </div>

        <div class="col-lg-4">
            <form method="POST" action="{{ route('transaksi.store') }}" class="card-panel panel-keranjang p-3" id="formBayar" novalidate>
                @csrf

                <h2 class="h5 fw-bold mb-0">Keranjang</h2>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 mt-3 mb-0" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach (array_unique($errors->all()) as $pesan)
                                <li>{{ $pesan }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="itemKeranjang"></div>
                <p class="text-center text-body-secondary py-5 mb-0" id="keranjangKosong">Keranjang masih kosong</p>
                <div id="inputItem"></div>

                <div class="border-top pt-3 mt-1">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Subtotal</span>
                        <span class="fw-semibold" id="subtotalKeranjang">Rp 0</span>
                    </div>

                    <label for="diskon" class="form-label mb-1">Diskon</label>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control @error('diskon') is-invalid @enderror" id="diskon" name="diskon" min="0" max="100000000" step="1" inputmode="numeric" value="{{ old('diskon', 0) }}">
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold">Total</span>
                        <span class="total-keranjang" id="totalKeranjang">Rp 0</span>
                    </div>

                    <div class="mb-1" id="labelMetode">Metode bayar</div>
                    <div class="btn-group w-100 mb-3" role="group" aria-labelledby="labelMetode">
                        <input type="radio" class="btn-check" name="metode_bayar" id="metodeTunai" value="tunai" autocomplete="off" @checked(old('metode_bayar', 'tunai') === 'tunai')>
                        <label class="btn btn-outline-primary" for="metodeTunai"><i class="bi bi-cash me-1"></i>Tunai</label>
                        <input type="radio" class="btn-check" name="metode_bayar" id="metodeQris" value="qris" autocomplete="off" @checked(old('metode_bayar') === 'qris')>
                        <label class="btn btn-outline-primary" for="metodeQris"><i class="bi bi-qr-code me-1"></i>QRIS</label>
                    </div>

                    <div id="bagianTunai">
                        <label for="bayarTunai" class="form-label mb-1">Uang diterima</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control @error('bayar_tunai') is-invalid @enderror" id="bayarTunai" name="bayar_tunai" min="0" max="100000000" step="1" inputmode="numeric" value="{{ old('bayar_tunai') }}">
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3" id="barisKembalian">
                            <span id="labelKembalian">Kembalian</span>
                            <span class="fw-semibold" id="kembalian">Rp 0</span>
                        </div>
                    </div>

                    <p class="text-body-secondary mb-3 d-none" id="bagianQris">Scan QRIS di meja, konfirmasi setelah pembayaran diterima</p>

                    <button type="submit" class="btn btn-primary w-100" id="tombolBayar" disabled>
                        <i class="bi bi-check-lg me-1"></i>Bayar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var JUMLAH_MAKS = 999;
            var NOMINAL_MAKS = 100000000;

            var daftarMenu = @json($menu);
            var itemLama = @json(old('items') ?? []);
            var keranjang = [];

            var formBayar = document.getElementById('formBayar');
            var wadahItem = document.getElementById('itemKeranjang');
            var wadahInput = document.getElementById('inputItem');
            var pesanKosong = document.getElementById('keranjangKosong');
            var elemenSubtotal = document.getElementById('subtotalKeranjang');
            var elemenTotal = document.getElementById('totalKeranjang');
            var inputDiskon = document.getElementById('diskon');
            var inputBayar = document.getElementById('bayarTunai');
            var bagianTunai = document.getElementById('bagianTunai');
            var bagianQris = document.getElementById('bagianQris');
            var barisKembalian = document.getElementById('barisKembalian');
            var labelKembalian = document.getElementById('labelKembalian');
            var elemenKembalian = document.getElementById('kembalian');
            var tombolBayar = document.getElementById('tombolBayar');
            var radioMetode = document.querySelectorAll('input[name="metode_bayar"]');

            function formatRupiah(angka) {
                return 'Rp ' + angka.toLocaleString('id-ID');
            }

            function nilaiAngka(input) {
                if (input.value.trim() === '') {
                    return 0;
                }
                var angka = Number(input.value);
                return Number.isInteger(angka) ? angka : NaN;
            }

            function metodeTerpilih() {
                var terpilih = document.querySelector('input[name="metode_bayar"]:checked');
                return terpilih ? terpilih.value : 'tunai';
            }

            function buatElemen(tag, kelas, teks) {
                var elemen = document.createElement(tag);
                if (kelas) {
                    elemen.className = kelas;
                }
                if (teks !== undefined) {
                    elemen.textContent = teks;
                }
                return elemen;
            }

            function buatTombol(kelas, aksi, id, label, isi) {
                var tombol = buatElemen('button', kelas);
                tombol.type = 'button';
                tombol.dataset.aksi = aksi;
                tombol.dataset.id = id;
                tombol.setAttribute('aria-label', label);
                tombol.appendChild(isi);
                return tombol;
            }

            function buatInputTersembunyi(nama, nilai) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = nama;
                input.value = nilai;
                return input;
            }

            function cariMenu(id) {
                return daftarMenu.find(function (menu) {
                    return Number(menu.id_menu) === id;
                });
            }

            function cariItem(id) {
                return keranjang.find(function (item) {
                    return item.id_menu === id;
                });
            }

            function masukkanItem(id, jumlah) {
                var item = cariItem(id);
                if (item) {
                    item.jumlah = Math.min(JUMLAH_MAKS, item.jumlah + jumlah);
                    return;
                }
                var menu = cariMenu(id);
                if (!menu) {
                    return;
                }
                keranjang.push({
                    id_menu: id,
                    nama_menu: menu.nama_menu,
                    harga: Number(menu.harga),
                    jumlah: Math.min(JUMLAH_MAKS, jumlah)
                });
            }

            function ubahJumlah(id, selisih) {
                var item = cariItem(id);
                if (!item) {
                    return;
                }
                item.jumlah = Math.min(JUMLAH_MAKS, Math.max(1, item.jumlah + selisih));
                render();
            }

            function hapusItem(id) {
                keranjang = keranjang.filter(function (item) {
                    return item.id_menu !== id;
                });
                render();
            }

            function hitung() {
                var subtotal = keranjang.reduce(function (jumlah, item) {
                    return jumlah + item.harga * item.jumlah;
                }, 0);

                var diskon = nilaiAngka(inputDiskon);
                var diskonValid = Number.isInteger(diskon) && diskon >= 0 && diskon <= NOMINAL_MAKS && diskon <= subtotal;
                var total = diskonValid ? subtotal - diskon : subtotal;

                var tunai = metodeTerpilih() === 'tunai';
                bagianTunai.classList.toggle('d-none', !tunai);
                bagianQris.classList.toggle('d-none', tunai);
                inputBayar.disabled = !tunai;

                var bayarKosong = inputBayar.value.trim() === '';
                var bayar = nilaiAngka(inputBayar);
                var bayarValid = !bayarKosong && Number.isInteger(bayar) && bayar >= 0 && bayar <= NOMINAL_MAKS;
                var bayarCukup = bayarValid && bayar >= total;

                elemenSubtotal.textContent = formatRupiah(subtotal);
                elemenTotal.textContent = formatRupiah(total);
                inputDiskon.classList.toggle('is-invalid', !diskonValid);

                if (bayarValid && !bayarCukup) {
                    labelKembalian.textContent = 'Kurang';
                    elemenKembalian.textContent = formatRupiah(total - bayar);
                } else {
                    labelKembalian.textContent = 'Kembalian';
                    elemenKembalian.textContent = formatRupiah(bayarCukup ? bayar - total : 0);
                }
                barisKembalian.classList.toggle('text-danger', bayarValid && !bayarCukup);
                inputBayar.classList.toggle('is-invalid', tunai && !bayarKosong && !bayarCukup);

                var siap = keranjang.length > 0 && diskonValid && (!tunai || bayarCukup);
                tombolBayar.disabled = !siap;
                return siap;
            }

            function render() {
                wadahItem.replaceChildren();
                wadahInput.replaceChildren();

                keranjang.forEach(function (item, indeks) {
                    var subtotal = item.harga * item.jumlah;

                    var baris = buatElemen('div', 'item-keranjang py-3 border-bottom');

                    var atas = buatElemen('div', 'd-flex justify-content-between align-items-start gap-2');
                    var info = buatElemen('div', 'text-break');
                    info.appendChild(buatElemen('div', 'fw-medium', item.nama_menu));
                    info.appendChild(buatElemen('div', 'text-body-secondary small', formatRupiah(item.harga)));
                    atas.appendChild(info);
                    atas.appendChild(buatTombol('btn btn-sm btn-outline-danger', 'hapus', item.id_menu, 'Hapus ' + item.nama_menu, buatElemen('i', 'bi bi-trash')));

                    var bawah = buatElemen('div', 'd-flex justify-content-between align-items-center mt-2');
                    var pengatur = buatElemen('div', 'input-group input-group-sm w-auto');
                    var tombolKurang = buatTombol('btn btn-outline-secondary', 'kurang', item.id_menu, 'Kurangi jumlah ' + item.nama_menu, buatElemen('i', 'bi bi-dash-lg'));
                    tombolKurang.disabled = item.jumlah <= 1;
                    var tombolTambah = buatTombol('btn btn-outline-secondary', 'tambah', item.id_menu, 'Tambah jumlah ' + item.nama_menu, buatElemen('i', 'bi bi-plus-lg'));
                    tombolTambah.disabled = item.jumlah >= JUMLAH_MAKS;
                    pengatur.appendChild(tombolKurang);
                    pengatur.appendChild(buatElemen('span', 'input-group-text bg-white jumlah-item', String(item.jumlah)));
                    pengatur.appendChild(tombolTambah);
                    bawah.appendChild(pengatur);
                    bawah.appendChild(buatElemen('span', 'fw-semibold', formatRupiah(subtotal)));

                    baris.appendChild(atas);
                    baris.appendChild(bawah);
                    wadahItem.appendChild(baris);

                    wadahInput.appendChild(buatInputTersembunyi('items[' + indeks + '][menu_id]', item.id_menu));
                    wadahInput.appendChild(buatInputTersembunyi('items[' + indeks + '][jumlah]', item.jumlah));
                });

                pesanKosong.classList.toggle('d-none', keranjang.length > 0);
                hitung();
            }

            Object.values(itemLama || {}).forEach(function (item) {
                if (!item || typeof item !== 'object') {
                    return;
                }
                var id = Number(item.menu_id);
                var jumlah = parseInt(item.jumlah, 10);
                if (Number.isInteger(id) && jumlah >= 1) {
                    masukkanItem(id, jumlah);
                }
            });

            document.querySelectorAll('.kartu-menu').forEach(function (kartu) {
                kartu.addEventListener('click', function () {
                    masukkanItem(Number(kartu.dataset.id), 1);
                    render();
                });
            });

            wadahItem.addEventListener('click', function (event) {
                var tombol = event.target.closest('button[data-aksi]');
                if (!tombol) {
                    return;
                }
                var id = Number(tombol.dataset.id);
                if (tombol.dataset.aksi === 'tambah') {
                    ubahJumlah(id, 1);
                } else if (tombol.dataset.aksi === 'kurang') {
                    ubahJumlah(id, -1);
                } else if (tombol.dataset.aksi === 'hapus') {
                    hapusItem(id);
                }
            });

            inputDiskon.addEventListener('input', hitung);
            inputBayar.addEventListener('input', hitung);
            radioMetode.forEach(function (radio) {
                radio.addEventListener('change', hitung);
            });

            formBayar.addEventListener('submit', function (event) {
                if (!hitung()) {
                    event.preventDefault();
                    return;
                }
                tombolBayar.disabled = true;
            });

            var tombolFilter = document.querySelectorAll('#filterKategori [data-kategori]');
            var kolomMenu = document.querySelectorAll('#daftarMenu [data-kategori]');
            var pesanKosongKategori = document.getElementById('menuKosongKategori');

            tombolFilter.forEach(function (tombol) {
                tombol.addEventListener('click', function () {
                    var pilihan = tombol.dataset.kategori;
                    var jumlahTampil = 0;

                    tombolFilter.forEach(function (lain) {
                        var aktif = lain === tombol;
                        lain.classList.toggle('active', aktif);
                        lain.setAttribute('aria-pressed', aktif ? 'true' : 'false');
                    });

                    kolomMenu.forEach(function (kolom) {
                        var tampil = pilihan === 'semua' || kolom.dataset.kategori === pilihan;
                        kolom.classList.toggle('d-none', !tampil);
                        if (tampil) {
                            jumlahTampil += 1;
                        }
                    });

                    if (pesanKosongKategori) {
                        pesanKosongKategori.classList.toggle('d-none', jumlahTampil > 0);
                    }
                });
            });

            render();
        })();
    </script>
@endpush
