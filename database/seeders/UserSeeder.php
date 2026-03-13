<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'Admin')->first();
        $employerRole = Role::where('name', 'Employer')->first();
        $recruiterRole = Role::where('name', 'Recruiter')->first();
        $jobSeekerRole = Role::where('name', 'Job Seeker')->first();


        User::insert([

            [
                'name' => 'Admin User',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id
            ],

            [
                'name' => 'Employer User',
                'email' => 'employer@gmail.com',
                'password' => Hash::make('password'),
                'role_id' => $employerRole->id
            ],

            [
                'name' => 'Recruiter User',
                'email' => 'recruiter@gmail.com',
                'password' => Hash::make('password'),
                'role_id' => $recruiterRole->id
            ],

            [
                'name' => 'Job Seeker User',
                'email' => 'jobseeker@gmail.com',
                'password' => Hash::make('password'),
                'role_id' => $jobSeekerRole->id
            ],

        ]);
    }
}
