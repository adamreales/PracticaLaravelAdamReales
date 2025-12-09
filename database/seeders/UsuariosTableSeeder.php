<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;  

class UsuariosTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Aqui voy a rellenar la tabla usuarios con datos de prueba
            DB::table('usuarios')->insert([
                'nombre' => 'Adam Reales',
                'edad' => 22,
                'email' => 'adam.br2003@gmail.com',
                'telefono' => '684338527',
                'password' => bcrypt('Adam2003')
             ]);

             DB::table('usuarios')->insert([
                'nombre' => 'Adrian Reales',
                'edad' => 14,
                'telefono' => '684338526',
                'email' => 'aborrego1@milaifontanals.org',
                'password' => bcrypt(value: 'Adam2003')
             ]);

    }
}
