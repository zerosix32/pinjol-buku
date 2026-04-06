<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);

        User::firstOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => Hash::make('password123'),
            'is_admin' => false,
        ]);

        // Seed buku
        Buku::firstOrCreate([
            'judul' => 'Laravel untuk Pemula',
        ], [
            'penulis' => 'John Doe',
            'tahun_terbit' => 2023,
            'kategori' => 'Pemrograman',
            'stok' => 10,
            'deskripsi' => 'Panduan lengkap belajar Laravel dari nol.',
        ]);

        Buku::firstOrCreate([
            'judul' => 'Desain UI/UX Modern',
        ], [
            'penulis' => 'Jane Smith',
            'tahun_terbit' => 2022,
            'kategori' => 'Desain',
            'stok' => 5,
            'deskripsi' => 'Teknik desain antarmuka yang menarik dan user-friendly.',
        ]);

        Buku::firstOrCreate([
            'judul' => 'Manajemen Perpustakaan Digital',
        ], [
            'penulis' => 'Bob Johnson',
            'tahun_terbit' => 2024,
            'kategori' => 'Manajemen',
            'stok' => 8,
            'deskripsi' => 'Strategi mengelola perpustakaan di era digital.',
        ]);

        // Seed peminjaman
        $user = User::where('email', 'test@example.com')->first();
        $buku = Buku::where('judul', 'Laravel untuk Pemula')->first();
        if ($user && $buku) {
            Peminjaman::firstOrCreate([
                'user_id' => $user->id,
                'buku_id' => $buku->id,
                'tanggal_pinjam' => now()->subDays(5),
            ], [
                'status' => 'dipinjam',
            ]);
        }
    }
}
