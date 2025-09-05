@extends('layouts.app')
@section('title', 'Form Pesanan')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
<h1 class="mb-4">Format Pesanan</h1>

<form action="{{ route('orders.store') }}" method="POST" class="card p-4 shadow-sm">
  @csrf
  <div class="mb-3">
    <label for="customer_name" class="form-label">Nama Pelanggan</label>
    <input type="text" name="customer_name" id="customer_name" class="form-control" required>
  </div>

  <div class="mb-3">
    <label for="table_number" class="form-label">Nomor Meja</label>
    <input type="number" name="table_number" id="table_number" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Pilih Menu dan Jumlah</label>
    @foreach($menus as $menu)
    <div class="input-group mb-2">
      <span class="input-group-text">{{ $menu->name }} (Rp {{ number_format($menu->price, 0, ',', '.') }})</span>
      <input type="number" name="menus[{{ $menu->id }}]" class="form-control" min="0" value="0">
    </div>
    @endforeach
  </div>

  <button type="submit" class="btn btn-primary">Kirim Pesanan</button>
</form>
@endsection
