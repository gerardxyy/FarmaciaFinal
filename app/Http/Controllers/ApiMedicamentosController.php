<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiMedicamentosController extends Controller
{
    /**
     * Mostrar vista principal de la API
     */
    public function index()
    {
        return view('api.medicamentos');
    }

    /**
     * Buscar medicamentos en la API de OpenFDA
     * Endpoint: GET /api-medicamentos/buscar?nombre=aspirin
     */
    public function buscar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|min:2|max:100',
        ]);

        $nombre = trim($request->input('nombre'));

        try {
            // Intentar búsqueda por brand_name primero
            $response = Http::timeout(15)
                ->withHeaders(['Accept' => 'application/json'])
                ->get('https://api.fda.gov/drug/label.json', [
                    'search' => 'brand_name:"' . $nombre . '"',
                    'limit'  => 5,
                ]);

            // Si no hay resultados por brand_name, buscar por generic_name
            if ($response->failed() || count($response->json('results', [])) === 0) {
                $response = Http::timeout(15)
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get('https://api.fda.gov/drug/label.json', [
                        'search' => 'openfda.brand_name:"' . $nombre . '"+openfda.generic_name:"' . $nombre . '"',
                        'limit'  => 5,
                    ]);
            }

            // Último intento: búsqueda libre
            if ($response->failed() || count($response->json('results', [])) === 0) {
                $response = Http::timeout(15)
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get('https://api.fda.gov/drug/label.json', [
                        'search' => $nombre,
                        'limit'  => 5,
                    ]);
            }

            $results = $response->json('results', []);

            if (empty($results)) {
                return response()->json([
                    'error'   => true,
                    'mensaje' => 'No se encontraron resultados para "' . $nombre . '". La API FDA solo acepta nombres en inglés (ej: aspirin, ibuprofen, amoxicillin).',
                    'datos'   => [],
                ]);
            }

            $resultados = collect($results)->map(function ($item) {
                $openfda = $item['openfda'] ?? [];
                return [
                    'nombre_marca'    => $openfda['brand_name'][0]          ?? ($item['id'] ?? 'No disponible'),
                    'nombre_generico' => $openfda['generic_name'][0]        ?? 'No disponible',
                    'fabricante'      => $openfda['manufacturer_name'][0]   ?? 'No disponible',
                    'ruta_admin'      => $openfda['route'][0]               ?? 'No disponible',
                    'proposito'       => isset($item['purpose'])
                                            ? mb_substr($item['purpose'][0], 0, 200)
                                            : (isset($item['indications_and_usage'])
                                                ? mb_substr($item['indications_and_usage'][0], 0, 200)
                                                : 'No disponible'),
                    'advertencias'    => isset($item['warnings'])
                                            ? mb_substr($item['warnings'][0], 0, 200)
                                            : 'No disponible',
                ];
            })->filter(fn($r) => $r['nombre_marca'] !== 'No disponible')->values();

            if ($resultados->isEmpty()) {
                return response()->json([
                    'error'   => true,
                    'mensaje' => 'Resultados encontrados pero sin datos procesables. Intenta con otro término.',
                    'datos'   => [],
                ]);
            }

            return response()->json([
                'error'    => false,
                'busqueda' => $nombre,
                'total'    => $resultados->count(),
                'datos'    => $resultados,
            ]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'error'   => true,
                'mensaje' => 'No se pudo conectar con OpenFDA. Verifica tu conexión a internet.',
                'datos'   => [],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => true,
                'mensaje' => 'Error inesperado: ' . $e->getMessage(),
                'datos'   => [],
            ]);
        }
    }

    /**
     * Importar medicamento desde API al sistema
     */
    public function importar(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:255',
            'fabricante'  => 'required|string|max:255',
            'ruta_admin'  => 'required|string|max:255',
        ]);

        \App\Models\Medicamento::create([
            'nombre'              => $request->nombre,
            'fabricante'          => $request->fabricante,
            'gramaje'             => 'Por definir',
            'tipo_administracion' => $request->ruta_admin,
            'proveedor'           => 'Importado via API',
            'lote'                => 'API-' . strtoupper(substr(md5(time()), 0, 8)),
            'fecha_expiracion'    => now()->addYear()->format('Y-m-d'),
        ]);

        return redirect()->route('api.medicamentos')
            ->with('success', '✅ Medicamento "' . $request->nombre . '" importado correctamente al sistema.');
    }
}
