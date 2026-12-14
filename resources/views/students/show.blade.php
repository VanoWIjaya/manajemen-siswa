@extends('layouts.app')
@section('title', 'Detail Siswa')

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
        <div>
            <h3 class="fw-bold mb-1">
                Detail Siswa
            </h3>
            <p class="text-muted mb-0">
                Informasi lengkap siswa.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">
                Edit Siswa
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0">
                Informasi {{ $student->nama_lengkap }}
            </h5>
        </div>
        <div class="card-body p-4">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="35%">
                            Nomor Induk
                        </th>
                        <td>
                            {{ $student->nomor_induk }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Nama Lengkap
                        </th>
                        <td>
                            {{ $student->nama_lengkap }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Jenis Kelamin
                        </th>
                        <td>
                            {{ $student->jenis_kelamin }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Tempat Lahir
                        </th>
                        <td>
                            {{ $student->tempat_lahir }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Tanggal Lahir
                        </th>
                        <td>
                            {{ $student->tanggal_lahir }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Alamat
                        </th>
                        <td>
                            {{ $student->alamat }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Nomor Telepon
                        </th>
                        <td>
                            {{ $student->nomor_telepon }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Email
                        </th>
                        <td>
                            {{ $student->email }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
