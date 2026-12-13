<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'nomor_induk' => '2026001',
                'nama_lengkap' => 'Andi Setiawan',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Jombang',
                'tanggal_lahir' => '2008-03-14',
                'alamat' => 'Jl. Merdeka No. 12',
                'nomor_telepon' => '081234567801',
                'email' => 'andi@example.com',
            ],

            [
                'nomor_induk' => '2026002',
                'nama_lengkap' => 'Nabila Putri',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '2008-07-21',
                'alamat' => 'Jl. Diponegoro No. 5',
                'nomor_telepon' => '081234567802',
                'email' => 'nabila@example.com',
            ],

            [
                'nomor_induk' => '2026003',
                'nama_lengkap' => 'Bima Saputra',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Mojokerto',
                'tanggal_lahir' => '2009-01-10',
                'alamat' => 'Jl. Ahmad Yani No. 8',
                'nomor_telepon' => '081234567803',
                'email' => 'bima@example.com',
            ],

            [
                'nomor_induk' => '2026004',
                'nama_lengkap' => 'Siti Rahmawati',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Kediri',
                'tanggal_lahir' => '2008-11-05',
                'alamat' => 'Jl. Kartini No. 15',
                'nomor_telepon' => '081234567804',
                'email' => 'siti@example.com',
            ],

            [
                'nomor_induk' => '2026005',
                'nama_lengkap' => 'Fajar Ramadhan',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Malang',
                'tanggal_lahir' => '2009-04-18',
                'alamat' => 'Jl. Sudirman No. 20',
                'nomor_telepon' => '081234567805',
                'email' => 'fajar@example.com',
            ],
        ];

        foreach ($students as $student) {
            Student::firstOrCreate(
                ['nomor_induk' => $student['nomor_induk']],
                $student
            );
        }
    }
}
