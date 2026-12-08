@extends('layouts.guest')

@section('title', 'Akses Ditolak')

@section('content')
    <div class="card-panel kartu-login text-center p-4 p-sm-5">
        <div class="display-5 fw-bold text-primary">403</div>
        <h1 class="h4 fw-bold mt-2">Akses Ditolak</h1>
        <p class="text-body-secondary mb-4">Anda tidak memiliki akses ke halaman ini.</p>
        <a href="{{ url('/') }}" class="btn btn-primary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
@endsection
