<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstNames = [
            'John', 'Jane', 'Michael', 'Sarah', 'David', 'Emma', 'Robert', 'Lisa',
            'James', 'Mary', 'William', 'Patricia', 'Richard', 'Jennifer', 'Joseph', 'Linda',
            'Thomas', 'Barbara', 'Charles', 'Susan', 'Christopher', 'Jessica', 'Daniel', 'Sarah',
            'Matthew', 'Karen', 'Anthony', 'Nancy', 'Mark', 'Lisa', 'Donald', 'Betty',
            'Steven', 'Margaret', 'Paul', 'Sandra', 'Andrew', 'Ashley', 'Joshua', 'Kimberly',
            'Kenneth', 'Donna', 'Kevin', 'Carol', 'Brian', 'Michelle', 'George', 'Amanda'
        ];

        $lastNames = [
            'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis',
            'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson',
            'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin', 'Lee', 'Perez', 'Thompson',
            'White', 'Harris', 'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson', 'Walker',
            'Young', 'Allen', 'King', 'Wright', 'Scott', 'Torres', 'Peterson', 'Phillips',
            'Campbell', 'Parker', 'Evans', 'Edwards', 'Collins', 'Reeves', 'Stewart', 'Morris'
        ];

        $roles = ['farmer', 'developer'];
        $domains = ['gmail.com', 'yahoo.com', 'outlook.com', 'example.com', 'test.com', 'mail.com'];

        for ($i = 1; $i <= 500; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $email = strtolower($firstName . '.' . $lastName . $i . '@' . $domains[array_rand($domains)]);

            DB::table('users')->insert([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => $roles[array_rand($roles)],
                'created_at' => now()->subDays(rand(0, 365)),
                'updated_at' => now(),
            ]);
        }
    }
}
