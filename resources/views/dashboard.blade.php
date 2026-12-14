@extends('layouts.app')
@section('title', 'Dashboard')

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
    <div class="mx-auto">
        <div class="row row-cols-1 row-cols-md-3 g-4 mb-3">
            <div class="col-sm-4">
                <div class="card border-primary border-1 rounded-bottom-5 rounded-end-5">
                    <div class="card-body">
                        <h5 class="card-title mb-5">Jumlah Siswa Laki-laki :</h5>
                        <h1 class="card-text my-5">{{ $jumlahLaki }}</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card border-primary border-1 rounded-bottom-5 rounded-end-5">
                    <div class="card-body ">
                        <h5 class="card-title mb-5">Jumlah Siswa Perempuan :</h5>
                        <h1 class="card-text my-5">{{ $jumlahPerempuan }}</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-4 mb-3">
                <div class="card bg-primary border-1 rounded-bottom-5 rounded-end-5">
                    <div class="card-body text-white">
                        <h5 class="card-title mb-5">Jumlah Siswa :</h5>
                        <h1 class="card-text my-5">{{ $jumlahSiswa }}</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid mx-0">
            <a href="{{ route('students.index') }}" class="btn btn-success">Lihat Data Siswa</a>
            <a href="{{ route('students.create') }}" class="btn btn-outline-success">Tambah Siswa</a>
        </div>
    </div>
@endsection
