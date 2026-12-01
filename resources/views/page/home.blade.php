@extends('layouts.app')

@section('title', 'Home - UNPAM Prodi SI')

@section('content')
<div class="container">
    <h1>Selamat Datang</h1>
    <p class="text-secondary">ini halaman utama web profile mahasiswa prodi SI UNPAM</p>
    <a href="{{ route('profile.index') }}" class="btn btn-success">Lihat Profile</a>
</div>
@endsection