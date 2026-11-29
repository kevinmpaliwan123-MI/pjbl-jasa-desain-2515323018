@extends('layouts.app')

@section('title', 'Beranda — Jasa Desain')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3">
        <h1 class="display-5 fw-bold">Jasa Desain</h1>
        <p class="fs-5">Layanan jasa desain grafis, UI/UX, dan branding profesional untuk kebutuhan usaha dan personal Anda. Ajukan pemesanan desain dan pantau progresnya secara mudah.</p>
        @guest
            <a href="{{ route('register') }}" class="btn btn-primary">Daftar sebagai pelanggan</a>
            <a href="{{ route('login') }}" class="btn btn-outline-secondary">Login</a>
        @endguest
    </div>
@endsection
