<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         User::create([
            'name' => 'asim',
            'email' => 'asim@gmail.com',
            'password' => bcrypt('kalpiLikhon274'),
        ]);

        User::create([
            'name' => 'zalaliartstudio',
            'email' => 'nurzalali65@gmail.com',
            'password' => bcrypt('**p&*%rrlt&*'),
        ]);
    }
}
