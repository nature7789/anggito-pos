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
            <div class="card-panel panel-keranjang p-3">
                <h2 class="h5 fw-bold mb-0">Keranjang</h2>

                <div id="itemKeranjang"></div>
                <p class="text-center text-body-secondary py-5 mb-0" id="keranjangKosong">Keranjang masih kosong</p>

                <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-1">
                    <span class="fw-semibold">Total</span>
                    <span class="total-keranjang" id="totalKeranjang">Rp 0</span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var daftarMenu = @json($menu);
            var keranjang = [];

            var wadahItem = document.getElementById('itemKeranjang');
            var pesanKosong = document.getElementById('keranjangKosong');
            var elemenTotal = document.getElementById('totalKeranjang');

            function formatRupiah(angka) {
                return 'Rp ' + angka.toLocaleString('id-ID');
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

            function cariItem(id) {
                return keranjang.find(function (item) {
                    return item.id_menu === id;
                });
            }

            function tambahKeKeranjang(id) {
                var item = cariItem(id);
                if (item) {
                    item.jumlah += 1;
                } else {
                    var menu = daftarMenu.find(function (m) {
                        return Number(m.id_menu) === id;
                    });
                    if (!menu) {
                        return;
                    }
                    keranjang.push({
                        id_menu: id,
                        nama_menu: menu.nama_menu,
                        harga: Number(menu.harga),
                        jumlah: 1
                    });
                }
                render();
            }

            function ubahJumlah(id, selisih) {
                var item = cariItem(id);
                if (!item) {
                    return;
                }
                item.jumlah = Math.max(1, item.jumlah + selisih);
                render();
            }

            function hapusItem(id) {
                keranjang = keranjang.filter(function (item) {
                    return item.id_menu !== id;
                });
                render();
            }

            function render() {
                wadahItem.replaceChildren();

                var total = 0;

                keranjang.forEach(function (item) {
                    var subtotal = item.harga * item.jumlah;
                    total += subtotal;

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
                    pengatur.appendChild(tombolKurang);
                    pengatur.appendChild(buatElemen('span', 'input-group-text bg-white jumlah-item', String(item.jumlah)));
                    pengatur.appendChild(buatTombol('btn btn-outline-secondary', 'tambah', item.id_menu, 'Tambah jumlah ' + item.nama_menu, buatElemen('i', 'bi bi-plus-lg')));
                    bawah.appendChild(pengatur);
                    bawah.appendChild(buatElemen('span', 'fw-semibold', formatRupiah(subtotal)));

                    baris.appendChild(atas);
                    baris.appendChild(bawah);
                    wadahItem.appendChild(baris);
                });

                pesanKosong.classList.toggle('d-none', keranjang.length > 0);
                elemenTotal.textContent = formatRupiah(total);
            }

            document.querySelectorAll('.kartu-menu').forEach(function (kartu) {
                kartu.addEventListener('click', function () {
                    tambahKeKeranjang(Number(kartu.dataset.id));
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
