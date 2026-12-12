@extends('layouts.app')
@section('title', 'Detail Siswa')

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
