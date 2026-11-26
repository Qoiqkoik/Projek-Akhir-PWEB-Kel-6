@extends('layouts.app')

@section('title', 'Login FauzanKos')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white text-center fw-bold">
                Login FauzanKos
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </form>

                <hr>
                <div class="text-center">
                    <small class="text-muted d-block mb-2">Calon penghuni baru?</small>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm w-100">Daftar Akun Penghuni</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
