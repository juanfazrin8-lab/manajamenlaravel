<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();



        User::create([
            'nama' => 'juan',
            'email' => 'juan@gmail.com',
            'jabatan' => 'admin',
            'password' => Hash::make('12345678'),
            'is_tugas' => false,
        ]);

        User::create([
            'nama' => 'baskoro',
            'email' => 'baskoro@gmail.com',
            'jabatan' => 'karyawan',
            'password' => Hash::make('12345678'),
            'is_tugas' => false,
        ]);
        User::create([
            'nama' => 'iko',
            'email' => 'iko@gmail.com',
            'jabatan' => 'karyawan',
            'password' => Hash::make('12345678'),
            'is_tugas' => false,
        ]);
        User::create([
            'nama' => 'bolang',
            'email' => 'bolang@gmail.com',
            'jabatan' => 'karyawan',
            'password' => Hash::make('12345678'),
            'is_tugas' => false,
        ]);
        User::create([
            'nama' => 'peron',
            'email' => 'peron@gmail.com',
            'jabatan' => 'karyawan',
            'password' => Hash::make('12345678'),
            'is_tugas' => false,
        ]);
    }
}
