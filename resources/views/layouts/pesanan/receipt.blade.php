@extends('layouts.app')
@section('title', 'Struk Pesanan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card p-4 shadow-sm bg-light border-danger">
    <h2 class="text-center mb-4 text-danger">🍴 Struk Pesanan Diney Resto</h2>
    <p><strong>Nama Pelanggan:</strong> {{ $order->customer_name }}</p>
    <p><strong>Nomor Meja:</strong> {{ $order->table_number }}</p>
    <p><strong>Tanggal:</strong> {{ $order->created_at->format('d-m-Y H:i') }}</p>
    <hr class="border-danger">
    <table class="table table-bordered">
        <thead class="table-danger">
            <tr>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $item)
            <tr>
                <td>{{ $item->menu->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->menu->price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <hr class="border-danger">
    <h4 class="text-end text-danger">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</h4>
    <div class="text-center mt-4">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali ke Daftar Pesanan</a>
    </div>
            </div>
        </div>
    </div>
</div>
@endsection
