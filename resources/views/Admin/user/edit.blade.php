@extends('layouts.admin.app')
@section('title', 'Edit User')
@section('icon', 'bi-person-gear')
@section('heading', 'Edit User')
@section('subheading', 'Form untuk mengubah data user.')
@section('actions')
  <a href="{{ route('user.index') }}" class="btn btn-primary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
@endsection

@section('content')
<form action="{{ route('user.update', $dataUser->id) }}" method="POST">
  @csrf
  @method('PUT')
  <div class="row g-3">
    <div class="col-lg-6 col-sm-12">
      <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $dataUser->name) }}">
        @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="text" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $dataUser->email) }}">
        @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <label for="role" class="form-label">Role</label>
        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
          @foreach (['Admin', 'Pelanggan'] as $r)
            <option value="{{ $r }}" {{ old('role', $dataUser->role) === $r ? 'selected' : '' }}>{{ $r }}</option>
          @endforeach
        </select>
        @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
      </div>
    </div>
    <div class="col-lg-6 col-sm-12">
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
        @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
        <div class="form-text">Kosongkan jika tidak ingin mengubah password.</div>
      </div>
      <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
      </div>
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('user.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
    </div>
  </div>
</form>
@endsection
