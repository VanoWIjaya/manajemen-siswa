@extends('layouts.app')

@section('content')
    <div class="container py-5 m-auto">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <i class="bi bi-people-fill h1"></i>
                <h1 class="fw-bold mb-3">
                    Dashboard
                </h1>
                <p class="text-muted mb-4">
                    Selamat datang di Aplikasi Manajemen Data Siswa.
                </p>
                <a href="{{ route('students.index') }}" class="btn btn-outline-primary px-5">
                    Masuk
                </a>
            </div>
        </div>
    </div>
@endsection
