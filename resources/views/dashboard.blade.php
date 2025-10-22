@extends('layouts.app')

@section('content')
<div class="hero">
    <img src="{{ asset('uploads/photo.jpg') }}" alt="Beranda">
    <div class="overlay text-center">
        <h2>Selamat datang, {{ $username ?? 'Tamu' }}!</h2>
        <p>Chocoffey menghadirkan cita rasa coklat premium dan kopi khas terbaik untukmu</p>
    </div>
</div>
@endsection
