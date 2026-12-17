@extends('layouts.app')
@section('title', 'Cari Katering')

@section('content')
<h4 class="mb-3">Cari Katering Makan Siang</h4>

<form action="{{ route('customer.marketplace') }}" method="GET" class="card shadow-sm p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="Cari nama menu atau katering...">
        </div>
        <div class="col-md-3">
            <input type="text" name="location" value="{{ request('location') }}" class="form-control" placeholder="Lokasi / Kota...">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Semua Jenis Makanan</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary w-100">Cari</button>
            <a href="{{ route('customer.marketplace') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="row g-3">
    @forelse($menus as $menu)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('storage/' . $menu->image) }}" class="card-img-top" alt="{{ $menu->name }}" style="height: 180px; object-fit: cover;">
                <div class="card-body">
                    <span class="badge bg-info text-dark mb-1">{{ $menu->category }}</span>
                    <h5 class="card-title mb-1">{{ $menu->name }}</h5>
                    <p class="text-muted small mb-2">{{ $menu->merchant->company_name }} &bull; {{ $menu->merchant->address }}</p>
                    <p class="card-text small">{{ str($menu->description)->limit(85) }}</p>
                    <p class="fw-bold text-success mb-0">Rp {{ number_format($menu->price, 0, ',', '.') }} / porsi</p>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('customer.orders.create', $menu) }}" class="btn btn-primary w-100">Pesan Sekarang</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning">Menu katering tidak ditemukan sesuai kriteria pencarian.</div>
        </div>
    @endforelse
</div>
@endsection
