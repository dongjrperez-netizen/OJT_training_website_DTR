<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrivilegeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('privileges')->insert([

            // ── ADMIN ROLE ──────────────────────────────────────────
            ['name' => 'Admin Dashboard',          'role' => 'admin', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'User Management',           'role' => 'admin', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create User',               'role' => 'admin', 'actions' => 'create', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Update User',               'role' => 'admin', 'actions' => 'edit',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete User',               'role' => 'admin', 'actions' => 'delete', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Privileges',                'role' => 'admin', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Roles',                     'role' => 'admin', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Intern DRT Request',        'role' => 'admin', 'actions' => 'view', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Update Role',               'role' => 'admin', 'actions' => 'edit',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Role',               'role' => 'admin', 'actions' => 'delete', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Trainees',                  'role' => 'admin', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Attendance',                'role' => 'admin', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'QR Code',                   'role' => 'admin', 'actions' => 'manage', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Intern Tasks',              'role' => 'admin', 'actions' => 'manage', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Settings',                  'role' => 'admin', 'actions' => 'manage', 'created_at' => now(), 'updated_at' => now()],

            // ── SUPERVISOR ROLE ──────────────────────────────────────
            ['name' => 'Supervisor Dashboard',      'role' => 'supervisor', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'View Interns',              'role' => 'supervisor', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'View Intern Tasks',         'role' => 'supervisor', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'View Intern DTR',           'role' => 'supervisor', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Add Task',                  'role' => 'supervisor', 'actions' => 'create', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Update Task',               'role' => 'supervisor', 'actions' => 'edit',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Task',               'role' => 'supervisor', 'actions' => 'delete', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'View Intern DTR Request',   'role' => 'supervisor', 'actions' => 'view', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Supervisor Settings',        'role' => 'supervisor', 'actions' => 'view', 'created_at' => now(), 'updated_at' => now()],

            // ── TRAINEE ROLE ─────────────────────────────────────────
            ['name' => 'Trainee Dashboard',         'role' => 'trainee', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'View Tasks',                'role' => 'trainee', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'View Logs',                 'role' => 'trainee', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Scan QR',                   'role' => 'trainee', 'actions' => 'create', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'View Settings',             'role' => 'trainee', 'actions' => 'view',   'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}