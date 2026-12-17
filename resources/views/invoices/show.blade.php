@extends('layouts.app')
@section('title', 'Invoice ' . $order->invoice_number)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
                <div>
                    <h3 class="fw-bold mb-1">INVOICE</h3>
                    <div class="text-muted">{{ $order->invoice_number }}</div>
                </div>
                <div class="text-end">
                    <span class="badge bg-primary text-uppercase mb-1">{{ $order->status }}</span>
                    <div class="small text-muted">Tanggal Pesan: {{ $order->created_at->format('d M Y') }}</div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-muted mb-1">Dari (Katering):</h6>
                    <div class="fw-bold">{{ $order->merchant->company_name }}</div>
                    <div class="small">{{ $order->merchant->address }}</div>
                    <div class="small">Telp: {{ $order->merchant->phone }}</div>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <h6 class="text-muted mb-1">Ditagihkan Kepada (Kantor):</h6>
                    <div class="fw-bold">{{ $order->customer->name }}</div>
                    <div class="small">{{ $order->customer->email }}</div>
                    <div class="small">Tgl. Pengiriman: <strong>{{ \Carbon\Carbon::parse($order->delivery_date)->format('d M Y') }}</strong></div>
                </div>
            </div>

            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Menu</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-center">Jumlah Porsi</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $order->menu->name }}</div>
                            <div class="small text-muted">{{ $order->menu->category }}</div>
                        </td>
                        <td class="text-end">Rp {{ number_format($order->menu->price, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $order->quantity }}</td>
                        <td class="text-end">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total Tagihan</th>
                        <th class="text-end text-success">Rp {{ number_format($order->total_price, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>

            @if($order->notes)
                <div class="mt-2 small">
                    <strong>Catatan:</strong> {{ $order->notes }}
                </div>
            @endif

            <div class="d-flex justify-content-between mt-4 no-print">
                <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
                <button onclick="window.print()" class="btn btn-success">Cetak / Simpan PDF</button>
            </div>
        </div>
    </div>
</div>
@endsection
