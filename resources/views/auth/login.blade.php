@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <style>
        #password::-ms-reveal {
            display: none;
        }

        #password::-ms-clear {
            display: none;
        }
    </style>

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
                <div class="input-group">
                    <input type="password" id="password" name="password" @class(['form-control', 'is-invalid' => $errors->has('password')]) autocomplete="current-password" required>
                    <button type="button" id="tombol-password" class="btn btn-outline-secondary" aria-label="Tampilkan password" aria-controls="password">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>

    <script>
        const inputPassword = document.getElementById('password');
        const tombolPassword = document.getElementById('tombol-password');
        const ikonPassword = tombolPassword.querySelector('i');

        tombolPassword.addEventListener('click', () => {
            const tampilkan = inputPassword.type === 'password';
            inputPassword.type = tampilkan ? 'text' : 'password';
            ikonPassword.classList.toggle('bi-eye', !tampilkan);
            ikonPassword.classList.toggle('bi-eye-slash', tampilkan);
            tombolPassword.setAttribute('aria-label', tampilkan ? 'Sembunyikan password' : 'Tampilkan password');
        });
    </script>
@endsection
