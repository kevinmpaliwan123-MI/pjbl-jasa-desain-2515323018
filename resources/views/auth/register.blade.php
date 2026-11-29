@extends('layouts.app')

@section('title', 'Daftar — Jasa Desain')

@section('content')
    <h1 class="mb-4">Daftar Akun Pelanggan</h1>

    <form action="{{ route('register') }}" method="POST" style="max-width: 420px;">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" id="name" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" autofocus>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password (minimal 8 karakter)</label>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Ulangi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Daftar</button>
        <a href="{{ route('login') }}" class="btn btn-link">Sudah punya akun? Login</a>
    </form>
@endsection
