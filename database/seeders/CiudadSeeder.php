<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CiudadSeeder extends Seeder
{
    public function run(): void
    {
        $ciudades = [
            ['nombre' => 'Quito', 'pais' => 'Ecuador', 'latitud' => -0.1807, 'longitud' => -78.4678],
            ['nombre' => 'Guayaquil', 'pais' => 'Ecuador', 'latitud' => -2.1894, 'longitud' => -79.8891],
            ['nombre' => 'Cuenca', 'pais' => 'Ecuador', 'latitud' => -2.9001, 'longitud' => -79.0059],
            ['nombre' => 'Ambato', 'pais' => 'Ecuador', 'latitud' => -1.2543, 'longitud' => -78.6167],
            ['nombre' => 'Manta', 'pais' => 'Ecuador', 'latitud' => -0.9677, 'longitud' => -80.7088],
            ['nombre' => 'Loja', 'pais' => 'Ecuador', 'latitud' => -3.9931, 'longitud' => -79.2042],
            ['nombre' => 'Machala', 'pais' => 'Ecuador', 'latitud' => -3.2581, 'longitud' => -79.9553],
            ['nombre' => 'Portoviejo', 'pais' => 'Ecuador', 'latitud' => -1.0559, 'longitud' => -80.4549],
            ['nombre' => 'Riobamba', 'pais' => 'Ecuador', 'latitud' => -1.6635, 'longitud' => -78.6548],
            ['nombre' => 'Esmeraldas', 'pais' => 'Ecuador', 'latitud' => 0.9677, 'longitud' => -79.6519],
            ['nombre' => 'Ibarra', 'pais' => 'Ecuador', 'latitud' => 0.3519, 'longitud' => -78.1228],
            ['nombre' => 'Santo Domingo', 'pais' => 'Ecuador', 'latitud' => -0.2504, 'longitud' => -79.1750],
        ];

        DB::table('ciudades')->insert($ciudades);
    }
}
