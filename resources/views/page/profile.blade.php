@extends('layouts.app')

@section('title', 'Profile Mahasiswa')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white text-center py-4">
                    <div class="d-flex justify-content-center mb-3">
                        <img src="{{ asset('images/razzib.jpeg') }}" alt="Foto Razzib Juliansyah"
                             class="rounded-circle img-thumbnail"
                             style="width: 120px; height: 120px; object-fit: cover;">
                    </div>
                    <h5 class="card-title mb-4">Profile Mahasiswa</h5>
                    <span class="badge bg-success">Aktif</span>
                </div>
                <div class="card-body text-center">
                    <p class="card-text"><strong>Nama:</strong> Razzib Juliansyah</p>
                    <p class="card-text"><strong>NIM:</strong> 251011701057</p>
                    <p class="card-text"><strong>Prodi:</strong> Sistem Informasi</p>
                    <p class="card-text"><strong>Email:</strong> razib@gmail.com</p>
                    <p class="card-text"><strong>Kampus:</strong> Universitas Pamulang (UNPAM)</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection