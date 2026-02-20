<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrivilegeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('privileges')->insert([
            [
                'name' => 'view dashboard',
                'description' => 'Can delete users',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'view supervisor',
                'description' => 'Can view supervisor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'edit supervisor',
                'description' => 'Can delete users',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'add supervisor',
                'description' => 'Can add supervisor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'delete supervisor',
                'description' => 'Can delete supervisor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'view privilege',
                'description' => 'Can delete users',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'view role',
                'description' => 'Can view roles',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'delete role',
                'description' => 'Can delete users',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'edit role',
                'description' => 'Can delete users',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'add role',
                'description' => 'Can delete users',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'view trainees',
                'description' => 'Can view trainees',
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name' => 'view dtr',
                'description' => 'Can view dtr',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name'        => 'manage qr',
                'description' => 'Can generate QR codes for attendance',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],

            [
                'name' => 'view task',
                'description' => 'Can view task list',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'delete task',
                'description' => 'Can delete users',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'edit task',
                'description' => 'Can delete users',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'add task',
                'description' => 'Can add task',
                'created_at' => now(),
                'updated_at' => now(),
            ],
             [
                'name' => 'view supervisor dashboard',
                'description' => 'Can view user list',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'view intern dashboard',
                'description' => 'Can create new users',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'view trainee task',
                'description' => 'Can view task',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'supervisor trainee',
                'description' => 'supervisor can see her/his own intern',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'view intern log',
                'description' => 'intern logs',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'manage trainee task',
                'description' => 'intern logs',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
