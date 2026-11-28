@extends('layouts.guest.app')

@section('title', 'Lupa Password | Jahitkan')

@section('content')
<div class="auth_section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="auth_card">
                    <h2>Lupa Password</h2>

                    @include('layouts.guest.alert')

                    <form action="{{ route('password.reset.process') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ old('email') }}" placeholder="Email akun Anda" required autofocus>
                        </div>
                        <div class="form-group">
                            <label for="password">Password Baru</label>
                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Minimal 8 karakter" required>
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control" placeholder="Ulangi password baru" required>
                        </div>
                        <button type="submit" class="btn btn-auth">Reset Password</button>
                    </form>

                    <p class="mt-3 mb-0 text-center"><a href="{{ route('login') }}">Kembali ke Login</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
