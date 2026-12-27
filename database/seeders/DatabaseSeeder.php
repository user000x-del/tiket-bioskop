<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cinema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       // Akun admin (untuk latihan)
       User::create([
        'name'      => 'Admin',
        'email'     => 'admin@example.com',
        'password'  => 'password',
        'role'      => 'admin',
       ]);

       $cinema = Cinema::create([
        'name'      => 'Layar Borneo',
        'city'      =>  'Banjarmasin',
        'address'   => 'Jl. Contoh No. 1',
       ]);

       foreach (['Studio 1', 'Studio 2'] as $namaStudio){
            $studio = $cinema->studios()->create(['name' => $namaStudio]);

            foreach (['A','B','C','D','E'] as $baris){
                for ($nomor = 1; $nomor <=10; $nomor++){
                        $studio->seats()->create([
                        'row_label' => $baris,
                        'number' => $nomor
                        ]);
            }
        }
       }
    }
}
