<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@pjbl.test']);
        $admin->name = 'Admin';
        $admin->password = 'password';
        $admin->role = 'admin';
        $admin->save();
    }
}
