<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'John Doe',
                'username' => 'johndoe',
                'email'    => 'john@example.com',
                'password' => Hash::make('password'),
                'bio'      => 'Just a regular dev who loves coding and coffee ☕',
                'location' => 'New York, USA',
                'website'  => 'https://johndoe.dev',
            ],
            [
                'name'     => 'Jane Smith',
                'username' => 'janesmith',
                'email'    => 'jane@example.com',
                'password' => Hash::make('password'),
                'bio'      => 'Designer & developer. Making the web beautiful one pixel at a time.',
                'location' => 'San Francisco, CA',
                'website'  => 'https://janesmith.design',
            ],
            [
                'name'     => 'Tech Guru',
                'username' => 'techguru',
                'email'    => 'tech@example.com',
                'password' => Hash::make('password'),
                'bio'      => 'Tweeting about technology, startups, and the future',
                'location' => 'Silicon Valley',
            ],
            [
                'name'     => 'Alice Wonder',
                'username' => 'alicewonder',
                'email'    => 'alice@example.com',
                'password' => Hash::make('password'),
                'bio'      => 'Curious about everything. Bookworm. Cat person',
                'location' => 'London, UK',
            ],
            [
                'name'     => 'Bob Builder',
                'username' => 'bobbuilder',
                'email'    => 'bob@example.com',
                'password' => Hash::make('password'),
                'bio'      => 'Full-stack developer. Laravel enthusiast. Open source contributor.',
                'location' => 'Toronto, Canada',
                'website'  => 'https://github.com/bobbuilder',
            ],
        ];

        foreach ($users as $data) {
            User::create($data);
        }
    }
}