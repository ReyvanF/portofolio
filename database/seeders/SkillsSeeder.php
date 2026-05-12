<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Skills;

class SkillsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Skills::insert([
            ['title' => 'PHP Native & MVC'],
            ['title' => 'Python'],
            ['title' => 'HTML & CSS'],
            ['title' => 'JavaScript'],
            ['title' => 'SQL'],
            ['title' => 'Laravel'],
        ]);
    }
}
