@extends('layouts.app')

@section('title', 'Kelola Menu')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 fw-bold mb-0">Kelola Menu</h1>
        <a href="{{ route('menu.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Menu
        </a>
    </div>

    <ul class="nav nav-pills filter-kategori gap-2 mb-3">
        <li class="nav-item">
            <a href="{{ route('menu.index') }}" @class(['nav-link', 'active' => ! $kategoriAktif]) @unless ($kategoriAktif) aria-current="page" @endunless>Semua</a>
        </li>
        @foreach ($kategori as $item)
            <li class="nav-item">
                <a href="{{ route('menu.index', ['kategori' => $item->id_kategori]) }}" @class(['nav-link', 'active' => $kategoriAktif?->is($item)]) @if ($kategoriAktif?->is($item)) aria-current="page" @endif>{{ $item->nama_kategori }}</a>
            </li>
        @endforeach
    </ul>

    <div class="card-panel">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="kolom-no ps-3">No</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menu as $item)
                        <tr>
                            <td class="ps-3">{{ $loop->iteration }}</td>
                            <td class="fw-medium">{{ $item->nama_menu }}</td>
                            <td><span class="badge badge-kategori">{{ $item->kategori->nama_kategori }}</span></td>
                            <td class="text-end text-nowrap">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="text-end text-nowrap pe-3">
                                <a href="{{ route('menu.edit', $item) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil me-1"></i>Ubah
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus" data-action="{{ route('menu.destroy', $item) }}" data-nama="{{ $item->nama_menu }}">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-body-secondary py-5">
                                {{ $kategoriAktif ? 'Belum ada menu di kategori ini.' : 'Belum ada menu.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="modalHapusLabel">Hapus Menu</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Hapus menu <strong id="namaMenuHapus"></strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="formHapus" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('modalHapus').addEventListener('show.bs.modal', function (event) {
            var tombol = event.relatedTarget;
            document.getElementById('formHapus').action = tombol.dataset.action;
            document.getElementById('namaMenuHapus').textContent = tombol.dataset.nama;
        });
    </script>
@endpush
