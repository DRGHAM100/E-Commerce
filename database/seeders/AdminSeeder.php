<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email','admin@admin.com')->where('is_admin', 1)->exists();

        if(!$user)
        {
            User::create([
                'name' => 'Drgham',
                'email' => 'admin@admin.com',
                'password' => Hash::make("12345678"),
                'email_verified_at' => Carbon::now(),
                'is_admin' => true,
                'active' => true
            ]);
        }
    }
}
