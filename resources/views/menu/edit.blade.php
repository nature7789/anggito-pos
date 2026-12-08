@extends('layouts.app')

@section('title', 'Ubah Menu')

@section('content')
    <h1 class="h3 fw-bold mb-4">Ubah Menu</h1>

    <div class="card-panel form-panel p-4">
        <form method="POST" action="{{ route('menu.update', $menu) }}" novalidate>
            @csrf
            @method('PUT')
            @include('menu._form')
        </form>
    </div>
@endsection
