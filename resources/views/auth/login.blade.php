@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="card-panel kartu-login p-4 p-sm-5">
        <div class="text-center mb-4">
            <div class="brand-logo fs-3">Anggito POS</div>
            <div class="brand-usaha">Street Coffee Tambak Boyo</div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger d-flex align-items-center gap-2 py-2" role="alert">
                <i class="bi bi-exclamation-circle"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" @class(['form-control', 'is-invalid' => $errors->has('username')]) autocomplete="username" required autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" @class(['form-control', 'is-invalid' => $errors->has('password')]) autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
@endsection
