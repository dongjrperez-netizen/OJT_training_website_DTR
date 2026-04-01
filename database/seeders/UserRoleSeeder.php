<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 14; $i++) {
            DB::table('user_roles')->insert([
                'privilegeID' => $i,
                'roleID' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        

        $supervisorPrivileges = [
            'Supervisor Dashboard',
            'View Interns',
            'View Intern Tasks',
            'View Intern DTR',
            'Add Task',
            'Update Task',
            'Delete Task',
            'View Intern DTR Request',
            'Supervisor Settings',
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