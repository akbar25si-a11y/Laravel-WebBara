@extends('layouts.guest.app')

@section('title', 'Login | Jahitkan')

@section('content')
<div class="auth_section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="auth_card">
                    <h2>Login</h2>

                    @include('layouts.guest.alert')

                    <form action="{{ route('login.process') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ old('email') }}" placeholder="Email" required autofocus>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Password" required>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <label class="mb-0"><input type="checkbox" name="remember" value="1"> Remember me</label>
                            <a href="{{ route('password.request') }}">Lupa password?</a>
                        </div>
                        <button type="submit" class="btn btn-auth">Login</button>
                        <a href="{{ route('redirect.google') }}" class="btn btn-secondary w-100 mt-2">Login with Google</a>
                    </form>

                    <p class="mt-3 mb-0 text-center">Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
