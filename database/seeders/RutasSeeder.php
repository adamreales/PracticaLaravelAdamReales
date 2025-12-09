<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;  

class RutasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('rutas')->insert([
            [
                'dia' => '2025-12-20',
                'origen' => 'Barcelona',
                'desti' => 'Granada',
                'vehicle' =>'4015CBX',
                'places' => '4',
                'price' => '20'
            ]  ,
            [
                'dia' => '2025-12-21',
                'origen' => 'Madrid',
                'desti' => 'Valencia',
                'vehicle'=> '1234ABC',
                'places' => 3,
                'price' => 15.00
            ]
            ]);
    }
}
