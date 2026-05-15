<?php

namespace App\Services;

use App\Contracts\IAlgoritmoEstimacion;
use App\Strategy\AlgoritmoTablaReferencia;
use App\Strategy\AlgoritmoYolov8;
use App\Strategy\ResultadoEstimacion;

class EstimadorPesoService
{
    public function __construct(
        private IAlgoritmoEstimacion $algoritmo,
    ) {}

    public function estimar(array $datosEntrada): ResultadoEstimacion
    {
        return $this->algoritmo->ejecutar($datosEntrada);
    }

    /**
     * Cambia a tabla de referencia si YOLOv8 no está disponible (fallback en tiempo de ejecución).
     */
    public function estimarConFallback(array $datosEntrada): ResultadoEstimacion
    {
        if ($this->algoritmo instanceof AlgoritmoYolov8 && !$this->yolov8Disponible()) {
            $this->algoritmo = new AlgoritmoTablaReferencia();
        }

        return $this->algoritmo->ejecutar($datosEntrada);
    }

    public function setAlgoritmo(IAlgoritmoEstimacion $algoritmo): void
    {
        $this->algoritmo = $algoritmo;
    }

    private function yolov8Disponible(): bool
    {
        // Simula verificación de conectividad al servicio YOLOv8
        return false;
    }
}
