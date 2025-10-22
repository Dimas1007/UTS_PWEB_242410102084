@extends('layouts.app')

@section('content')
<div class="text-center">
    <h2>Profil {{ $username ?? 'Pengguna' }}</h2>
    <p>Chocoffey adalah usaha kuliner berbasis coklat dan kopi yang berdiri untuk memberikan rasa manis dan energi dalam setiap tegukan.</p>
    <p><b>Visi:</b> Menjadi brand minuman dan makanan coklat–kopi nomor satu di hati pelanggan.</p>
</div>
@endsection
