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
        
        

        $supervisorPrivileges = [12, 13,14, 15, 16, 17, 20];

        foreach ($supervisorPrivileges as $privilegeID) {
            DB::table('user_roles')->insert([
                'privilegeID' => $privilegeID,
                'roleID'      => 2,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}