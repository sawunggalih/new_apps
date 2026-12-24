@extends('layouts.auth')

@section('title', 'Forgot password')
@section('heading', 'Reset your password')
@section('description', 'Enter your email address and, if an account exists, we will send you a password reset link.')

@section('content')
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Send reset link</button>
    </form>
@endsection

@section('footer')
    Remembered your password? <a href="{{ route('login') }}">Back to sign in</a>
@endsection
