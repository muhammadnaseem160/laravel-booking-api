<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        $services = [
            ['name' => 'Consultation', 'description' => 'One-to-one consultation session.', 'price' => 50, 'duration_minutes' => 30],
            ['name' => 'Website Audit', 'description' => 'Full website speed and UX audit.', 'price' => 80, 'duration_minutes' => 60],
            ['name' => 'Project Kickoff', 'description' => 'Kickoff call for a new web project.', 'price' => 0, 'duration_minutes' => 45],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['name' => $service['name']], $service);
        }
    }
}
