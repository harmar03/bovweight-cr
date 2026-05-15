<?php

namespace App\Http\Controllers;

use App\Services\EstimadorPesoService;
use App\Strategy\AlgoritmoRegresionLineal;
use App\Strategy\AlgoritmoTablaReferencia;
use App\Strategy\AlgoritmoYolov8;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EstimacionController extends Controller
{
    public function __construct(
        private readonly EstimadorPesoService $estimador,
    ) {}

    public function estimar(Request $request): JsonResponse
    {
        $resultado = $this->estimador->estimar($request->all());

        return response()->json([
            'peso_kg'              => $resultado->pesoKg,
            'confianza_porcentaje' => $resultado->confianzaPorcentaje,
            'metodo_usado'         => $resultado->metodoUsado,
        ]);
    }

    public function estimarConFallback(Request $request): JsonResponse
    {
        $resultado = $this->estimador->estimarConFallback($request->all());

        return response()->json([
            'peso_kg'              => $resultado->pesoKg,
            'confianza_porcentaje' => $resultado->confianzaPorcentaje,
            'metodo_usado'         => $resultado->metodoUsado,
        ]);
    }
}
