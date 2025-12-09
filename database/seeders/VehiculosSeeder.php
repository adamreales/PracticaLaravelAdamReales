<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehiculosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('vehiculos')->insert([
            'marca' => 'Toyota',
            'modelo' => 'Corolla',
            'matricula' => '1234ABC',
            'any' => 2020,
            'foto' => '6374e887-d065-4ad4-827f-f59fd25db266_LHD-Toyota-Corolla-exterior.png',
            'propietario' => 'adam.br2003@gmail.com'
        ]);
    }
}
