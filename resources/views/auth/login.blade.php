@extends('layouts.app')

@section('title', 'Login — Jasa Desain')

@section('content')
    <h1 class="mb-4">Login</h1>

    <form action="{{ route('login') }}" method="POST" style="max-width: 420px;">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" id="ingat" name="ingat" value="1" class="form-check-input">
            <label for="ingat" class="form-check-label">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-primary">Login</button>
        <a href="{{ route('register') }}" class="btn btn-link">Belum punya akun? Daftar</a>
    </form>
@endsection
