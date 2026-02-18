<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('departments')->insert([
            [
                'name' => 'UI/UX',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Grapx',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sales',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Web Dev',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}