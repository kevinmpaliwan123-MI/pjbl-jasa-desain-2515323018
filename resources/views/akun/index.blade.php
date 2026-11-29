@extends('layouts.app')

@section('title', 'Akun Saya — Jasa Desain')

@section('content')
    <h1 class="mb-3">Akun Saya</h1>
    <p>Halo, {{ auth()->user()->name }}. Anda login sebagai <strong>{{ auth()->user()->role }}</strong>.</p>
    <p class="text-muted">Riwayat transaksi Anda akan tampil di halaman ini mulai milestone 12.</p>
@endsection
