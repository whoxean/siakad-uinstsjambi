<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\MataKuliah;
use App\Models\Ruangan;
use App\Models\Khs;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Mahasiswa
        $mhs = User::create([
            'nim' => '701230001',
            'name' => 'Mahasiswa UIN Jambi',
            'email' => 'mahasiswa@uinjambi.ac.id',
            'prodi' => 'Sistem Informasi',
            'fakultas' => 'Sains dan Teknologi',
            'semester_aktif' => 'Ganjil 2026/2027',
            'role' => 'mahasiswa',
            'password' => Hash::make('password123'),
        ]);

        // Akun Admin
        User::create([
            'nim' => '199001012020',
            'name' => 'Admin Akademik',
            'email' => 'admin@uinjambi.ac.id',
            'prodi' => 'Akademik Pusat',
            'fakultas' => 'Rektorat',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // Data Mata Kuliah
        $ruanganLab1 = Ruangan::firstOrCreate(['nama_ruangan' => 'Lab Komputer 1']);
        $ruanganFst204 = Ruangan::firstOrCreate(['nama_ruangan' => 'Ruang FST-204']);
        $ruanganLab2 = Ruangan::firstOrCreate(['nama_ruangan' => 'Lab Komputer 2']);

        $mk1 = MataKuliah::create([
            'kode_mk' => 'SI301',
            'nama_mk' => 'Pemrograman Web II',
            'sks' => 3,
            'semester' => 3,
            'dosen_pengampu' => 'Ahmad Fauzi, M.Kom',
            'hari' => 'Senin',
            'jam' => '08:00 - 10:30',
            'ruangan_id' => $ruanganLab1->id,
        ]);

        $mk2 = MataKuliah::create([
            'kode_mk' => 'SI302',
            'nama_mk' => 'Struktur Data dan Algoritma',
            'sks' => 3,
            'semester' => 3,
            'dosen_pengampu' => 'Siti Rahma, M.Cs',
            'hari' => 'Selasa',
            'jam' => '10:30 - 13:00',
            'ruangan_id' => $ruanganFst204->id,
        ]);

        $mk3 = MataKuliah::create([
            'kode_mk' => 'SI303',
            'nama_mk' => 'Basis Data Relasional',
            'sks' => 3,
            'semester' => 3,
            'dosen_pengampu' => 'Budi Santoso, M.T',
            'hari' => 'Rabu',
            'jam' => '13:30 - 16:00',
            'ruangan_id' => $ruanganLab2->id,
        ]);

        // Contoh Data KHS Mahasiswa
        Khs::create([
            'user_id' => $mhs->id,
            'mata_kuliah_id' => $mk1->id,
            'tahun_akademik' => '2026/2027 Ganjil',
            'nilai_angka' => 88,
            'nilai_huruf' => 'A',
            'bobot' => 4.00,
        ]);

        Khs::create([
            'user_id' => $mhs->id,
            'mata_kuliah_id' => $mk2->id,
            'tahun_akademik' => '2026/2027 Ganjil',
            'nilai_angka' => 80,
            'nilai_huruf' => 'B+',
            'bobot' => 3.50,
        ]);
    }
}