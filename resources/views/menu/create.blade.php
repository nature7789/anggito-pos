@extends('layouts.app')

@section('title', 'Tambah Menu')

@section('content')
    <h1 class="h3 fw-bold mb-4">Tambah Menu</h1>

    <div class="card-panel form-panel p-4">
        <form method="POST" action="{{ route('menu.store') }}" novalidate>
            @csrf
            @include('menu._form')
        </form>
    </div>
@endsection
