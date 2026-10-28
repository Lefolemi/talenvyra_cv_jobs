<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::firstOrCreate(['name' => 'admin'], ['label' => 'System Administrator']);
        $recruiter = Role::firstOrCreate(['name' => 'recruiter'], ['label' => 'HR / Recruiter']);
        $applicant = Role::firstOrCreate(['name' => 'applicant'], ['label' => 'Job Applicant']);

        // Test HR User
        $hrUser = User::firstOrCreate(
            ['email' => 'hr@talenvyra.com'],
            ['name' => 'HR Manager', 'password' => Hash::make('password')]
        );
        $hrUser->assignRole('recruiter');

        // Test Candidate User
        $candidateUser = User::firstOrCreate(
            ['email' => 'applicant@talenvyra.com'],
            ['name' => 'John Applicant', 'password' => Hash::make('password')]
        );
        $candidateUser->assignRole('applicant');
    }
}