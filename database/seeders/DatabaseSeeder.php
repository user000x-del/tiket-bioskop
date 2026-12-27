<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cinema;
use App\Models\Movie;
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

       Movie::create([
        'title' => 'DUNE : PART THREE',
        'synopsis' => 'Dune: Part Three is set nearly two decades after Paul Atreides 
                      (Timothee Chalamet) seized control of the Imperium. Now a ruthless Emperor, 
                      Paul must face the consequences of his reign as old allies return, 
                      terrifying new threats emerge, and betrayal lurks in every shadow. 
                      Haunted by visions of Imperial collapse and the reappearance of his long-lost love, 
                      Paul is drawn into a sweeping conspiracy, with Chani (Zendaya) at the heart of its unfolding mystery. 
                      As enemies close in, Paul must confront the true cost of power and the fate of those he loves the most.',
        'duration_minutes' => 230,
        'age_rating' => 'P 13+',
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
