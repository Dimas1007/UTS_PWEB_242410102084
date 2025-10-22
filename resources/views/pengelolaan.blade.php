@extends('layouts.app')

@section('content')
<h3 class="text-center mb-4">Daftar Menu Chocoffey</h3>
<div class="row justify-content-center">
@foreach ($produk as $item)
  <div class="col-md-3 mb-3">
    <div class="card shadow-sm">
      <div class="card-body text-center">
        <h5 class="card-title">{{ $item['nama'] }}</h5>
        <img 
          src="{{ asset($item['png']) }}" 
          alt="{{ $item['nama'] }}" 
          class="mx-auto mb-3"
          style="width:120px; height:120px; object-fit:cover; border-radius:10px;"
        >
        <p class="text-muted">{{ $item['jenis'] }}</p>
        <p>{{ $item['deskripsi'] }}</p>
        <span class="badge bg-brown text-light" style="background-color:#4E342E;">Rp{{ $item['harga'] }}</span>
      </div>
    </div>
  </div>
@endforeach
</div>
@endsection

