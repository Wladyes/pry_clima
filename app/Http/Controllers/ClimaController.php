<?php

namespace App\Http\Controllers;

use App\Models\Clima;
use App\Models\Ciudad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ClimaController extends Controller
{
    /**
     * Mostrar página principal con lista de ciudades
     */
    public function index()
    {
        // Obtener ciudades de Ecuador para el selector
        $ciudades = Ciudad::orderBy('nombre')->get();
        
        // Obtener historial de consultas
        $climas = Clima::orderBy('fecha_consulta', 'desc')->paginate(10);
        
        return view('clima.index', compact('climas', 'ciudades'));
    }

    /**
     * Consultar clima (híbrido: selector o manual)
     */
    public function consultar(Request $request)
    {
        // Determinar qué opción eligió el usuario
        $tipoConsulta = $request->input('tipo_consulta', 'selector');
        
        if ($tipoConsulta === 'selector') {
            // OPCIÓN A: Usuario seleccionó ciudad de Ecuador
            $request->validate([
                'ciudad_id' => 'required|exists:ciudades,id',
            ]);
            
            $ciudad = Ciudad::findOrFail($request->ciudad_id);
            $nombreCiudad = $ciudad->nombre;
            $lat = $ciudad->latitud;
            $lon = $ciudad->longitud;
            
        } else {
            // OPCIÓN B: Usuario ingresó datos manualmente
            $request->validate([
                'ciudad' => 'required|string|max:100',
                'latitud' => 'required|numeric|between:-90,90',
                'longitud' => 'required|numeric|between:-180,180',
            ]);
            
            $nombreCiudad = $request->ciudad;
            $lat = $request->latitud;
            $lon = $request->longitud;
        }

        try {
            // Consultar API Open-Meteo
            $response = Http::timeout(10)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $lat,
                'longitude' => $lon,
                'current_weather' => true,
                'hourly' => 'relativehumidity_2m',
                'timezone' => 'auto'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $current = $data['current_weather'];
                $humedad = $data['hourly']['relativehumidity_2m'][0] ?? null;

                // Guardar en base de datos
                Clima::create([
                    'ciudad' => $nombreCiudad,
                    'latitud' => $lat,
                    'longitud' => $lon,
                    'temperatura' => $current['temperature'],
                    'viento' => $current['windspeed'],
                    'codigo_clima' => $current['weathercode'],
                    'humedad' => $humedad,
                    'descripcion' => $this->obtenerDescripcionClima($current['weathercode']),
                    'fecha_consulta' => now()
                ]);

                return redirect()->route('clima.index')
                    ->with('success', "✅ Clima de {$nombreCiudad} guardado: {$current['temperature']}°C");
            }

            return redirect()->back()
                ->with('error', 'Error al consultar la API de clima')
                ->withInput();

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Traducir código de clima
     */
    private function obtenerDescripcionClima($codigo)
    {
        $descripciones = [
            0 => 'Despejado',
            1 => 'Mayormente despejado',
            2 => 'Parcialmente nublado',
            3 => 'Nublado',
            45 => 'Niebla',
            48 => 'Niebla con escarcha',
            51 => 'Llovizna ligera',
            53 => 'Llovizna moderada',
            55 => 'Llovizna densa',
            61 => 'Lluvia ligera',
            63 => 'Lluvia moderada',
            65 => 'Lluvia intensa',
            71 => 'Nevada ligera',
            73 => 'Nevada moderada',
            75 => 'Nevada intensa',
            80 => 'Chubascos ligeros',
            81 => 'Chubascos moderados',
            82 => 'Chubascos violentos',
            95 => 'Tormenta',
            96 => 'Tormenta con granizo',
            99 => 'Tormenta severa',
        ];

        return $descripciones[$codigo] ?? "Código: {$codigo}";
    }
}
