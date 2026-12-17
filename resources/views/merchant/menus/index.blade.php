@extends('layouts.app')
@section('title', 'Kelola Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Menu Katering</h4>
    <a href="{{ route('merchant.menus.create') }}" class="btn btn-primary">+ Tambah Menu</a>
</div>

<div class="row g-3">
    @forelse($menus as $menu)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('storage/' . $menu->image) }}" class="card-img-top" alt="{{ $menu->name }}" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">{{ $menu->category }}</span>
                    <h5 class="card-title">{{ $menu->name }}</h5>
                    <p class="card-text text-muted small">{{ str($menu->description)->limit(80) }}</p>
                    <p class="fw-bold text-success mb-0">Rp {{ number_format($menu->price, 0, ',', '.') }} / porsi</p>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <a href="{{ route('merchant.menus.edit', $menu) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('merchant.menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada menu yang ditambahkan.</div>
        </div>
    @endforelse
</div>
@endsection
