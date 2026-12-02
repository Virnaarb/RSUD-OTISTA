<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super-admin',
                'description' => 'Administrator sistem dengan akses penuh',
                'permissions' => ['*'], // Semua akses
            ],
            [
                'name' => 'Humas',
                'slug' => 'humas',
                'description' => 'Bagian Humas - Menerima dan mendistribusikan keluhan',
                'permissions' => [
                    'view_all_complaints',
                    'receive_complaints',
                    'assign_complaints',
                    'forward_complaints',
                    'respond_to_public',
                    'view_all_responses',
                ],
            ],
            [
                'name' => 'Wakil Direktur',
                'slug' => 'wakil-direktur',
                'description' => 'Wakil Direktur RSUD',
                'permissions' => [
                    'view_all_complaints',
                    'view_reports',
                    'view_statistics',
                    'assign_complaints',
                    'view_all_departments',
                    'approve_responses',
                ],
            ],
            [
                'name' => 'Kepala Bagian',
                'slug' => 'kepala-bagian',
                'description' => 'Kepala Bagian',
                'permissions' => [
                    'view_department_complaints',
                    'manage_department_complaints',
                    'assign_to_staff',
                    'view_department_reports',
                    'respond_complaints',
                    'respond_to_humas',
                ],
            ],
            [
                'name' => 'Kepala Bidang',
                'slug' => 'kepala-bidang',
                'description' => 'Kepala Bidang',
                'permissions' => [
                    'view_department_complaints',
                    'manage_department_complaints',
                    'assign_to_staff',
                    'view_department_reports',
                    'respond_complaints',
                    'respond_to_humas',
                ],
            ],
            [
                'name' => 'Staff',
                'slug' => 'staff',
                'description' => 'Staff bagian/bidang',
                'permissions' => [
                    'view_assigned_complaints',
                    'respond_complaints',
                    'update_complaint_status',
                ],
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
