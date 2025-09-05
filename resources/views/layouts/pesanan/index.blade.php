@extends('layouts.app')
@section('title', 'Daftar Pesanan')

@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
<h1 class="mb-4">Daftar Pesanan</h1>

<table class="table table-bordered shadow-sm">
  <thead class="table-danger text-center">
    <tr>
      <th>No</th>
      <th>Nama Pelanggan</th>
      <th>Meja</th>
      <th>Menu Pesanan</th>
      <th>Total Harga</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($orders as $order)
    <tr>
      <td class="text-center">{{ $loop->iteration }}</td>
      <td>{{ $order->customer_name }}</td>
      <td class="text-center">{{ $order->table_number }}</td>
      <td>
        @foreach($order->orderItems as $item)
        {{ $item->menu->name }} ({{ $item->quantity }}x)<br>
        @endforeach
      </td>
      <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
      <td><span class="badge bg-success">Diterima</span></td>
      <td><a href="{{ route('orders.receipt', $order->id) }}" class="btn btn-info btn-sm">Lihat Struk</a></td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
