<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use LogicException;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('Akun demonstrasi hanya boleh dibuat di local/testing. Provision akun produksi secara aman.');
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@panti.test'],
            [
                'name' => 'Administrator Panti',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
        );
    }
}
