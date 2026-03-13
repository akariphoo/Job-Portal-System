<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Category;

class JobSeeder extends Seeder
{
    public function run(): void
    {

        $employer = User::where('email', 'employer@gmail.com')->first();

        $categories = Category::all();

        DB::table('jobs')->insert([

            [
                'user_id' => $employer->id,
                'category_id' => $categories->where('name', 'Software Development')->first()->id,
                'title' => 'Senior PHP/Laravel Developer',
                'description' => 'We are looking for an experienced Laravel developer with strong backend skills(PHP, Laravel).',
                'location' => 'Yangon',
                'status' => 'active',
                'expires_at' => Carbon::now()->addDays(30),
                'created_at' => now()
            ],

            [
                'user_id' => $employer->id,
                'category_id' => $categories->where('name', 'Software Development')->first()->id,
                'title' => 'Mid PHP/Laravel Stack Developer',
                'description' => 'We are looking for an experienced Full Stack developer with strong React and Laravel.',
                'location' => 'Yangon',
                'status' => 'active',
                'expires_at' => Carbon::now()->addDays(30),
                'created_at' => now()
            ],

            [
                'user_id' => $employer->id,
                'category_id' => $categories->where('name', 'Information Technology')->first()->id,
                'title' => 'System Administrator',
                'description' => 'Manage Linux servers, security, and cloud infrastructure.',
                'location' => 'Yangon',
                'status' => 'active',
                'expires_at' => Carbon::now()->addDays(25),
                'created_at' => now()
            ],

            [
                'user_id' => $employer->id,
                'category_id' => $categories->where('name', 'Marketing')->first()->id,
                'title' => 'Digital Marketing Specialist',
                'description' => 'Handle social media marketing campaigns and SEO.',
                'location' => 'Yangon',
                'status' => 'active',
                'expires_at' => Carbon::now()->addDays(20),
                'created_at' => now()
            ],

            [
                'user_id' => $employer->id,
                'category_id' => $categories->where('name', 'Finance & Accounting')->first()->id,
                'title' => 'Junior Accountant',
                'description' => 'Responsible for financial reports and accounting tasks.',
                'location' => 'Yangon',
                'status' => 'active',
                'expires_at' => Carbon::now()->addDays(15),
                'created_at' => now()
            ],

        ]);
    }
}
