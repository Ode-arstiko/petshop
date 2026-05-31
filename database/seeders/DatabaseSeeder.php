<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\table;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        DB::table('users')->insert([
            [
                'name' => 'Ode Arstiko',
                'email' => 'odearstiko@gmail.com',
                'password' => bcrypt('123123'),
                'role' => 'admin',
                'updated_at' => now(),
                'created_at' => now()
            ],
            [
                'name' => 'John Doe',
                'email' => 'johndoe@gmail.com',
                'password' => bcrypt('123123'),
                'role' => 'kasir',
                'updated_at' => now(),
                'created_at' => now()
            ],
            [
                'name' => 'Jane Doe',
                'email' => 'janedoe@gmail.com',
                'password' => bcrypt('123123'),
                'role' => 'dokter',
                'updated_at' => now(),
                'created_at' => now()
            ],
            [
                'name' => 'Mark',
                'email' => 'mark@gmail.com',
                'password' => bcrypt('123123'),
                'role' => 'customer_service',
                'updated_at' => now(),
                'created_at' => now()
            ],
        ]);

        DB::table('configurations')->insert([
            [
                'nama_toko' => 'Petshop',
                'alamat' => 'Jl. Meong No.123, Kota Petland, Karanganyar, Jawa Tengah',
                'telp' => '+62 856-4142-0566'
            ]
        ]);
    }
}
