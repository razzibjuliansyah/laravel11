@extends('layouts.app')

@section('title', 'Portofolio Project - Razzib Juliansyah')

@section('content')
<div class="container">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Portofolio Project</h2>
        <p class="text-muted mb-0">Daftar Project yang dikerjakan oleh mahasiswa</p>
    </div>

    <!-- Form Pencarian -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-6">
            <form action="{{ route('projects.index') }}" method="GET" class="input-group">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari berdasarkan Title, Description dan Teknologi"
                       value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit">Cari</button>
            </form>
        </div>
    </div>

    <!-- Daftar Project -->
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @forelse($projects as $row)
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <img src="{{ asset('images/' . ($row->image ?? 'default.jpg')) }}"
                     class="card-img-top"
                     style="height: 200px; object-fit: cover;"
                     alt="{{ $row->title }}"
                     onerror="this.src='https://via.placeholder.com/400x200?text=No+Image'">

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title mb-3">{{ $row->title }}</h5>
                    <div><span class="badge bg-success mb-1">{{ $row->status }}</span></div>
                    <p class="card-text flex-grow-1">{{ Str::limit($row->description, 50) }}</p>
                    <p class="small mb-2">Tech : {{ $row->tech }}</p>
                    <a href="{{ route('projects.show', $row->id) }}" class="btn btn-primary w-100">Detail Project</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5">
            <p class="mb-0">
                @if(request('search'))
                    Project dengan kata kunci "{{ request('search') }}" tidak ditemukan.
                @else
                    Belum ada project yang ditampilkan.
                @endif
            </p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
        {{ $projects->links() }}
    </div>
</div>
@endsection