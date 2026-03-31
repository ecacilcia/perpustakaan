<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class FixUserNamesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update user yang name-nya berisi email
        $users = User::all();
        
        foreach ($users as $user) {
            // Jika name berisi @ (kemungkinan email), ambil bagian sebelum @
            if (strpos($user->name, '@') !== false) {
                $namePart = explode('@', $user->name)[0];
                // Capitalize first letter
                $user->name = ucfirst($namePart);
                $user->save();
                
                echo "Updated: {$user->email} -> {$user->name}\n";
            }
        }
        
        echo "User names fixed!\n";
    }
}
