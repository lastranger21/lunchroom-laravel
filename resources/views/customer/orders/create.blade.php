@extends('layouts.app')
@section('title', 'Pesan Menu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Form Pemesanan Katering</div>
            <div class="card-body">
                <div class="d-flex gap-3 mb-4 pb-3 border-bottom">
                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="rounded" style="width: 120px; height: 90px; object-fit: cover;">
                    <div>
                        <h5 class="mb-1">{{ $menu->name }}</h5>
                        <p class="text-muted small mb-1">{{ $menu->merchant->company_name }} ({{ $menu->merchant->address }})</p>
                        <p class="fw-bold text-success mb-0">Rp {{ number_format($menu->price, 0, ',', '.') }} / porsi</p>
                    </div>
                </div>

                <form action="{{ route('customer.orders.store', $menu) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah Porsi</label>
                            <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 10) }}" min="1" max="5000" class="form-control @error('quantity') is-invalid @enderror" required>
                            @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Pengiriman</label>
                            <input type="date" name="delivery_date" value="{{ old('delivery_date', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" class="form-control @error('delivery_date') is-invalid @enderror" required>
                            @error('delivery_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror" placeholder="Misal: tanpa pedas, kirim pukul 11.30 WIB">{{ old('notes') }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Buat Pesanan & Terbitkan Invoice</button>
                        <a href="{{ route('customer.marketplace') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
