<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Projects;


class ProjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Projects::insert([
            [
                'title' => 'Website Toko Kue',
                'description' => 'Aplikasi PHP MVC dengan login multi-role, manajemen produk, restock, dan database MySQL.',
                'created_at' => now(),
            ],
            [
                'title' => 'Website Art Market',
                'description' => 'Marketplace karya seni dengan sistem transaksi,landing page modern, dan UI eksklusif.',
                'created_at' => now(),
            ],
            [
                'title' => 'Website Fate Manip Wiki (WIP)',
                'description' => 'Website wiki untuk server minecraft bernama Fate Manip dengan fitur pencarian, kategori, dan database MySQL.',
                'created_at' => now(),
            ],
            [
                'title' => 'Website Ocean Resto',
                'description' => 'Sebuah website restoran yang memiliki tampilan mewah serta enak dipandang, memiliki banyak fitur seperti reservasi, order food, manajemen restoran melalui dashboard. oceanresto.my.id',
                'created_at' => now(),
            ]
        ]);
    }
}
