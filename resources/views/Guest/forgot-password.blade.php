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

                    <form action="{{ route('password.email') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ old('email') }}" placeholder="Email akun Anda" required autofocus>
                        </div>
                        <button type="submit" class="btn btn-auth">Kirim Link Reset</button>
                    </form>

                    <p class="mt-3 mb-0 text-center"><a href="{{ route('login') }}">Kembali ke Login</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
