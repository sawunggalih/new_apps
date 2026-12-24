@extends('layouts.auth')

@section('title', 'Masuk')
@section('heading', 'Selamat Datang !')
@section('description', 'Silahkan masuk menggunakan akun anda.')

@section('content')
    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <div class="row">
                <label for="password">Password</label>
                <a href="{{ route('password.request') }}">Lupa Password?</a>
            </div>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="row">
            <label class="remember" for="remember">
                <input id="remember" name="remember" type="checkbox" value="1">
                Ingat Saya
            </label>
        </div>

        <button type="submit">Masuk</button>
    </form>
@endsection

@section('footer')
    Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
@endsection
