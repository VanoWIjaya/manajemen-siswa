@extends('layouts.app')
@section('title', 'Daftar Siswa')

@section('navbar')
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid align-items-center">
            <a class="navbar-brand fs-6 align-self-center m-0" href="{{ route('students.index') }}">Manajemen Siswa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse ms-3 navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('students.index') }}" class="nav-link">Data Siswa</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('students.create') }}" class="nav-link">Tambah Data</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="btn btn-outline-danger" href="{{ route('welcome') }}">Log out</a>
                        </li>
                    </ul>
                </form>
            </div>
        </div>
    </nav>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="container">
            <h3 class="fw-bold mb-1">
                Data Siswa
            </h3>

            <p class="text-muted mb-0">
                Daftar Seluruh Siswa
            </p>

            <div class="d-flex justify-content-between container px-0 py-3">
                <div class="container mx-0 p-0 align-content-center">
                    <a href="{{ route('students.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i>Tambah
                        Siswa</a>
                </div>

                {{-- Form Pencarian --}}
                <div class="container mx-0 p-0">
                    <form action="{{ route('students.index') }}" method="GET" class="row g-2">
                        <div class="col-md-8 col-6">
                            <label for="search" class="visually-hidden">
                                Cari siswa
                            </label>
                            <input type="search" name="search" id="search" class="form-control"
                                placeholder="Cari nomor induk, nama, atau email..." value="{{ $search ?? '' }}"
                                maxlength="100">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">Cari</button>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                Daftar Siswa
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive border-rounded">
                <table class="table table-striped table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>No.</th>
                            <th>Nomor Induk</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Email</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-group-divider">
                        @forelse ($students as $student)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $student->nomor_induk }}</td>
                                <td>{{ $student->nama_lengkap }}</td>
                                <td>{{ $student->jenis_kelamin }}</td>
                                <td>{{ $student->email }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        {{-- Detail --}}
                                        <a href="{{ route('students.show', $student->id) }}"
                                            class="btn btn-primary btn-sm text-white">Detail</a>

                                        {{-- Edit --}}
                                        <a href="{{ route('students.edit', $student->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>

                                        {{-- Delete --}}
                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                            @csrf

                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center py-4" colspan="6">
                                    @if ($search !== '')
                                        <p class="text-muted mb-0">
                                            Tidak ditemukan siswa dengan kata pencarian:
                                            <strong>{{ $search }}</strong>
                                        </p>
                                    @else
                                        <p class="text-muted mb-0">
                                            Belum ada data siswa.
                                        </p>
                                        <a href="{{ route('students.create') }}">
                                            Tambahkan data pertama.
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
