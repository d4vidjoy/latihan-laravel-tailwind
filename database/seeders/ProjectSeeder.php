<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project; // <--- PENTING: Panggil Model Project

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Masukkan data ke Database
        Project::create([
            'nama' => 'Toko Online',
            'deskripsi' => 'Aplikasi e-commerce lengkap dengan fitur keranjang.',
            'icon' => '🛒',
            'warna' => 'bg-blue-100 text-blue-500'
        ]);

        Project::create([
            'nama' => 'Sistem Sekolah',
            'deskripsi' => 'Website pendaftaran siswa baru (PPDB).',
            'icon' => '🏫',
            'warna' => 'bg-green-100 text-green-500'
        ]);

        Project::create([
            'nama' => 'Dashboard Admin',
            'deskripsi' => 'Template admin responsif untuk manajemen data.',
            'icon' => '📊',
            'warna' => 'bg-purple-100 text-purple-500'
        ]);
        
        // Kamu bisa tambah lagi...
    }
}