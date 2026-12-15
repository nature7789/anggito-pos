@extends('layouts.app')

@section('title', 'Struk ' . sprintf('TRX-%06d', $transaksi->id))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 d-print-none">
        <h1 class="h3 fw-bold mb-0">Struk</h1>
    </div>

    <div class="card-panel struk mx-auto p-4">
        <div class="text-center mb-3">
            <div class="fw-bold fs-5">Street Coffee Tambak Boyo</div>
            <div class="text-body-secondary">Anggito POS</div>
        </div>

        <div class="border-top border-bottom py-2 mb-3">
            <div class="d-flex justify-content-between gap-2">
                <span class="text-body-secondary">No. Transaksi</span>
                <span class="fw-semibold">{{ sprintf('TRX-%06d', $transaksi->id) }}</span>
            </div>
            <div class="d-flex justify-content-between gap-2">
                <span class="text-body-secondary">Tanggal</span>
                <span>{{ $transaksi->tanggal->format('d/m/Y H:i') }}</span>
            </div>
            <div class="d-flex justify-content-between gap-2">
                <span class="text-body-secondary">Kasir</span>
                <span class="text-end">{{ $transaksi->kasir->nama_lengkap }}</span>
            </div>
        </div>

        <table class="table table-sm align-middle mb-3">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-center">Jml</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi->detailTransaksi as $detail)
                    <tr>
                        <td>
                            <div>{{ $detail->menu->nama_menu }}</div>
                            <div class="text-body-secondary small">Rp {{ number_format($detail->harga_saat_transaksi, 0, ',', '.') }}</div>
                        </td>
                        <td class="text-center">{{ $detail->jumlah }}</td>
                        <td class="text-end text-nowrap">Rp {{ number_format($detail->harga_saat_transaksi * $detail->jumlah, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between">
            <span>Subtotal</span>
            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Diskon</span>
            <span>- Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between border-top pt-2 mt-2">
            <span class="fw-bold">Total</span>
            <span class="total-keranjang">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
        </div>

        <div class="border-top pt-2 mt-2">
            <div class="d-flex justify-content-between">
                <span>Metode bayar</span>
                <span>{{ $transaksi->metode_bayar === 'tunai' ? 'Tunai' : 'QRIS' }}</span>
            </div>
            @if ($transaksi->metode_bayar === 'tunai')
                <div class="d-flex justify-content-between">
                    <span>Uang diterima</span>
                    <span>Rp {{ number_format($transaksi->bayar_tunai, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Kembalian</span>
                    <span class="fw-semibold">Rp {{ number_format($transaksi->bayar_tunai - $transaksi->total, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <p class="text-center text-body-secondary mt-4 mb-0">Terima kasih</p>
    </div>

    <div class="d-flex justify-content-center gap-2 mt-3 d-print-none">
        <button type="button" class="btn btn-outline-primary" id="tombolCetak">
            <i class="bi bi-printer me-1"></i>Cetak
        </button>
        <a href="{{ route('transaksi.index') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Transaksi Baru
        </a>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('tombolCetak').addEventListener('click', function () {
            window.print();
        });
    </script>
@endpush
