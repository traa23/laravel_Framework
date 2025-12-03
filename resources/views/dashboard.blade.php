@extends('layout.admin.auth.app')
@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h1>Selamat Datang di Dashboard</h1>
            <p>Halo, <strong>{{ auth()->user()->name }}</strong>!</p>
            <p>Role: <span class="badge bg-primary">{{ auth()->user()->role }}</span></p>

            <hr>

            <h4 class="mt-4 mb-3">Menu Utama:</h4>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-primary btn-lg w-100">
                        Data Pelanggan
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="{{ route('user.index') }}" class="btn btn-success btn-lg w-100">
                        Data User
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="{{ route('products.index') }}" class="btn btn-info btn-lg w-100">
                        Products
                    </a>
                </div>
            </div>

            <hr>

            <div class="mt-4">
                <form action="{{ route('auth.logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
