@extends('layouts.app')

@section('title', 'Contact - Razzib Juliansyah')

@section('content')
<div class="container">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Contact</h2>
        <p class="text-muted mb-0">Hubungi saya melalui informasi di bawah ini</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-4">
                    <p class="card-text"><strong>Nama:</strong> Razzib Juliansyah</p>
                    <p class="card-text"><strong>Email:</strong> razib@gmail.com</p>
                    <p class="card-text"><strong>Prodi:</strong> Sistem Informasi</p>
                    <p class="card-text"><strong>Kampus:</strong> Universitas Pamulang (UNPAM)</p>
                    <a href="mailto:razib@gmail.com" class="btn btn-primary mt-2">Kirim Email</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection