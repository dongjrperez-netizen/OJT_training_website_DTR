<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Admin (roleID 1) gets all privileges
        for ($i = 1; $i <= 13; $i++) {
            DB::table('user_roles')->insert([
                'privilegeID' => $i,
                'roleID' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        

        $supervisorPrivileges = [
            'view supervisor dashboard',
            'supervisor trainee',
            'supervisor trainee task',
            'add task',
            'edit task',
            'delete task',
            'view dtr',
        ];

        foreach ($supervisorPrivileges as $name) {
            $privilege = DB::table('privileges')->where('name', $name)->first();
            if ($privilege) {
                DB::table('user_roles')->insert([
                    'privilegeID' => $privilege->id,
                    'roleID'      => 2,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        }
    }
}