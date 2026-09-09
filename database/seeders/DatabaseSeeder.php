<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder { public function run(): void { $email=env('ADMIN_EMAIL','admin@example.com'); $name=env('ADMIN_NAME','DemoHub Admin'); /* Admin login is separate from users and uses ADMIN_PASSWORD_HASH. */ User::firstOrCreate(['email'=>'customer@example.com'],['name'=>'Demo Customer','password'=>Hash::make('password')]); } }
