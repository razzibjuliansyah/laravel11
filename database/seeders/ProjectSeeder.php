<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus tanda // di bawah ini kalau mau MENGHAPUS semua project lama dulu
        // Project::truncate();

        $projects = [
            [
                'title'       => 'Sistem Inventaris Kampus',
                'tech'        => 'Laravel & Livewire',
                'description' => 'Pengelolaan sarana dan prasarana barang inventaris kampus secara terpusat, mulai dari pencatatan hingga pelaporan.',
                'status'      => 'Selesai',
                'image'       => 'project10.jpg',
            ],
            [
                'title'       => 'Desain Prototipe Mobile App',
                'tech'        => 'Figma & Adobe XD',
                'description' => 'Perancangan wireframe dan UI kit untuk aplikasi pembayaran dan dompet digital berbasis mobile.',
                'status'      => 'In Progress',
                'image'       => 'project9.jpg',
            ],
            [
                'title'       => 'Sistem Kasir (POS) Toko',
                'tech'        => 'Java Swing & MySQL',
                'description' => 'Aplikasi pencatatan transaksi penjualan dan manajemen stok barang untuk toko dan kafe.',
                'status'      => 'Selesai',
                'image'       => 'project7.jpg',
            ],
            [
                'title'       => 'Audit & Monitoring SEO Web',
                'tech'        => 'Ahrefs & Google Analytics',
                'description' => 'Analisis performa halaman web dan peningkatan lalu lintas pengunjung melalui optimasi SEO.',
                'status'      => 'Selesai',
                'image'       => 'project8.jpg',
            ],
            [
                'title'       => 'Dashboard Landing Page UMKM',
                'tech'        => 'HTML, CSS, JS & Bootstrap',
                'description' => 'Pembuatan profil usaha dan katalog produk lokal berbasis web yang responsif.',
                'status'      => 'Selesai',
                'image'       => 'project6.jpg',
            ],
            [
                'title'       => 'Portal Berita Mahasiswa',
                'tech'        => 'Laravel & Bootstrap',
                'description' => 'Platform publikasi artikel dan kegiatan kampus berbasis web dengan pengelolaan konten oleh admin.',
                'status'      => 'In Progress',
                'image'       => 'project4.jpg',
            ],
            [
                'title'       => 'Sistem Informasi Akademik',
                'tech'        => 'Laravel & MySQL',
                'description' => 'Aplikasi pengelolaan data mahasiswa, jadwal kuliah, dan nilai perkuliahan berbasis web.',
                'status'      => 'Selesai',
                'image'       => 'project1.jpg',
            ],
            [
                'title'       => 'Toko Online Produk Fashion',
                'tech'        => 'Laravel & Bootstrap',
                'description' => 'Platform e-commerce untuk katalog produk, keranjang belanja, dan analisis penjualan toko online.',
                'status'      => 'In Progress',
                'image'       => 'project2.jpg',
            ],
            [
                'title'       => 'Katalog Perpustakaan Digital',
                'tech'        => 'PHP & MySQL',
                'description' => 'Sistem katalog dan peminjaman buku referensi teknologi informasi untuk mahasiswa.',
                'status'      => 'Selesai',
                'image'       => 'project3.jpg',
            ],
            [
                'title'       => 'Dashboard Monitoring Admin',
                'tech'        => 'PHP & Bootstrap',
                'description' => 'Dashboard administrasi untuk memantau data dan statistik kegiatan secara ringkas dan real-time.',
                'status'      => 'In Progress',
                'image'       => 'project5.jpg',
            ],
        ];

        // updateOrCreate: kalau seeder dijalankan ulang, data dengan judul yang sama
        // diperbarui, bukan dobel.
        foreach ($projects as $project) {
            Project::updateOrCreate(['title' => $project['title']], $project);
        }
    }
}